<?php

namespace App\Http\Controllers;

use App\Models\deposit;
use App\Models\wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaystackController extends Controller
{
    /**
     * Initialize a Paystack payment and record a pending deposit.
     */
    public function initialize(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
        ]);

        $user = Auth::user();
        $amount = $request->amount;
        $reference = (string) Str::ulid();

        // Record deposit
        $deposit = Deposit::create([
            'user_id'        => $user->id,
            'reference'      => $reference,
            'amount'         => $amount,
            'currency'       => 'NGN',
            'product_name'   => 'Wallet Top-up for ' . $user->username,
            'payment_method' => 'Paystack',
            'quantity'       => 1,
            'payment_status' => 'pending',
            'status'         => 'pending',
        ]);

        // Initialize transaction with Paystack
        $response = Http::withToken(config('services.paystack.secret_key'))
            ->post('https://api.paystack.co/transaction/initialize', [
                'amount' => $amount * 100, // convert to kobo
                'email'  => $user->email,
                'reference' => $reference,
                'callback_url' => route('paystack.callback'),
            ]);

        if ($response->failed() || !($response->json('status') ?? false)) {
            $deposit->update(['status' => 'failed', 'payment_status' => 'failed']);
            return response()->json(['error' => 'Unable to initialize payment.'], 500);
        }

        return response()->json([
            'authorization_url' => $response->json('data.authorization_url'),
            'reference' => $reference,
        ]);
    }

    /**
     * Handle Paystack callback and credit user wallet if successful.
     */
    public function callback(Request $request)
    {
        $reference = $request->query('reference');

        $deposit = Deposit::where('reference', $reference)->firstOrFail();

        // Skip if already processed
        if ($deposit->status === 'successful') {
            return redirect()->route('home')->with('info', 'Payment already processed.');
        }

        // Verify with Paystack API
        $verify = Http::withToken(config('services.paystack.secret_key'))
            ->get("https://api.paystack.co/transaction/verify/{$reference}");

        if ($verify->failed()) {
            $deposit->update(['status' => 'failed', 'payment_status' => 'failed']);
            return redirect()->route('home')->with('error', 'Could not verify payment.');
        }

        $data = $verify->json('data');

        if (($data['status'] ?? '') === 'success') {
            DB::transaction(function () use ($deposit, $data) {
                $deposit->update([
                    'status'         => 'successful',
                    'payment_status' => 'successful',
                    'payment_id'     => $data['id'] ?? null,
                    'meta'           => $data,
                ]);

                // Credit wallet (create if missing)
                $wallet = Wallet::firstOrCreate(
                    ['user_id' => $deposit->user_id],
                    ['balance' => 0]
                );

                $wallet->increment('balance', $deposit->amount);
            });

            if (session()->has('pending_promotion')) {
                session(['payment_state' => 'paid']);
            }

            return redirect()->route('home')
                ->with('success', 'Payment successful! Wallet credited.')
                ->with('tiktok_purchase', [
                    'value' => $deposit->amount,          // e.g. 49.99
                    'currency' => 'NGN',
                    'order_id' => $deposit->id,           // UNIQUE
                    'event_id' => uniqid('ttk_', true),   // deduplication
                ]);
        }

        $deposit->update(['status' => 'failed', 'payment_status' => 'failed']);

        return redirect()->route('home')->with('error', 'Payment failed or cancelled.');
    }
}
