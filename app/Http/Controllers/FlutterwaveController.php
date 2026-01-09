<?php

namespace App\Http\Controllers;

use App\Models\deposit;
use App\Models\wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class FlutterwaveController extends Controller
{
    /**
     * Initialize a Flutterwave payment and record a pending deposit.
     */
    public function initialize(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
        ]);

        $user = Auth::user();
        $amount = $request->amount;
        $reference = (string) Str::ulid();

        // Create pending deposit
        $deposit = Deposit::create([
            'user_id'        => $user->id,
            'reference'      => $reference,
            'amount'         => $amount,
            'currency'       => 'NGN',
            'product_name'   => 'Wallet Top-up for ' . $user->username,
            'payment_method' => 'Flutterwave',
            'quantity'       => 1,
            'payment_status' => 'pending',
            'status'         => 'pending',
        ]);

        // Initialize payment via Flutterwave
        $response = Http::withToken(config('services.flutterwave.secret_key'))
            ->post('https://api.flutterwave.com/v3/payments', [
                'tx_ref' => $reference,
                'amount' => $amount,
                'currency' => 'NGN',
                'redirect_url' => route('flutterwave.callback'),
                'customer' => [
                    'email' => $user->email,
                    'name' => $user->name ?? $user->username,
                ],
                'customizations' => [
                    'title' => 'Wallet Top-up',
                    'description' => 'Wallet funding via Flutterwave',
                ],
            ]);

        if ($response->failed() || !($response->json('status') ?? false)) {
            $deposit->update(['status' => 'failed', 'payment_status' => 'failed']);
            return response()->json(['error' => 'Unable to initialize payment.'], 500);
        }

        return response()->json([
            'authorization_url' => $response->json('data.link'),
            'reference' => $reference,
        ]);
    }

    /**
     * Handle Flutterwave callback and credit wallet.
     */
    public function callback(Request $request)
    {
        $tx_ref = $request->query('tx_ref');
        $transaction_id = $request->query('transaction_id');

        $deposit = Deposit::where('reference', $tx_ref)->firstOrFail();

        if ($deposit->status === 'successful') {
            return redirect()->route('home')->with('info', 'Payment already processed.');
        }

        if (!$transaction_id) {
            $deposit->update(['status' => 'failed', 'payment_status' => 'failed']);
            return redirect()->route('home')->with('error', 'Missing transaction ID.');
        }

        $verify = Http::withToken(config('services.flutterwave.secret_key'))
            ->get("https://api.flutterwave.com/v3/transactions/{$transaction_id}/verify");

        if ($verify->failed()) {
            $deposit->update(['status' => 'failed', 'payment_status' => 'failed']);
            return redirect()->route('home')->with('error', 'Verification failed.');
        }

        $data = $verify->json('data') ?? [];

        if (($data['status'] ?? '') === 'successful' && ($data['currency'] ?? '') === 'NGN') {
            DB::transaction(function () use ($deposit, $data) {
                $deposit->update([
                    'status'         => 'successful',
                    'payment_status' => 'successful',
                    'payment_id'     => $data['id'] ?? null,
                    'meta'           => $data,
                ]);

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
