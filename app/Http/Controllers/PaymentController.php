<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;          // ← added
use App\Models\deposit;
use App\Models\wallet;                     // ← capital “W”
use App\Models\User;
use Paystack;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Store a pending deposit before launching checkout.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'amount'     => 'required|numeric|min:100',
            'firstName'  => 'required|string|max:100',
            'lastName'   => 'required|string|max:100',
        ]);

        $user      = Auth::user();
        $reference = (string) Str::ulid();   // ULID is collision‑safe

        deposit::create([
            'user_id'        => $user->id,
            'reference'      => $reference,
            'amount'         => $request->amount,
            'currency'       => 'NGN',
            'product_name' => 'Wallet Top-up for ' . $user->username,
            'payment_method'   => 'TransactPay',
            'quantity'       => 1,
            'payment_status' => 'pending',
            'status'         => 'pending',
        ]);

        return response()->json([
            'reference' => $reference,
            'message'   => 'Deposit initialized',
        ]);
    }

    /**
     * Verify a payment via TransactPay and credit the user’s wallet.
     */
    public function verify(Request $request): JsonResponse
    {
        // 1. Validate input
        $request->validate([
            'reference' => 'required|string',
        ]);

        $reference = $request->reference;

        // 2. Find the deposit
        $deposit = deposit::where('reference', $reference)->firstOrFail();

        if ($deposit->status === 'successful') {
            return response()->json(['status' => 'already_successful']);
        }

        // 3. Call TransactPay
        $response = Http::withHeaders([
            'accept'       => 'application/json',
            'content-type' => 'application/json',
            'api-key'      => config('services.transactpay.secret_key'),
        ])->post(
            'https://payment-api-service.transactpay.ai/payment/order/verify',
            ['reference' => $reference]
        );

        if ($response->failed()) {
            logger()->warning('TransactPay verify failed', [
                'reference' => $reference,
                'status'    => $response->status(),
                'body'      => $response->body(),
            ]);

            return response()->json(['error' => 'Unable to verify payment.'], 500);
        }

        // 4. Parse & decide
        $result       = $response->json();
        $overallOk    = ($result['statusCode'] ?? null) === '00';
        $statusIdOk   = ($result['data']['statusId'] ?? null) === 5;
        $statusTxtOk  = strtolower($result['data']['status'] ?? '') === 'successful';

        if ($overallOk && ($statusIdOk || $statusTxtOk)) {
            // 5. Mark deposit + credit wallet atomically
            DB::transaction(function () use ($deposit, $result) {
                $deposit->update([
                    'status'         => 'successful',
                    'payment_status' => 'successful',
                    'payment_id' => $result['data']['paymentReference'] ?? null,
                    'meta'           => $result,     // deposit::$casts should have 'meta' => 'array'
                ]);

                // Safe‑call (wallet may not exist) + atomic increment
                $deposit->user->wallet?->increment('balance', $deposit->amount);
            });

            if (session()->has('pending_promotion')) {
    session(['payment_state' => 'paid']);
}

            return response()->json(['status' => 'success']);

        }

        // 6. Anything else is treated as a failure
        return response()->json([
            'status' => 'failed',
            'data'   => $result,
        ]);
    }

    /**
     * Show the dashboard / home view.  Flashes a success message when redirected
     * from a successful payment page that contained ?paid={reference}.
     */
    public function index(Request $request)
    {
        if ($request->has('paid')) {
            $reference = $request->query('paid');
            session()->flash('success', "Payment Successful Kindly Refresh. Ref: {$reference}");
        }

        return view('home');
    }

       public function processPayment(Request $request)
{
    $user = auth::user(); // Get the authenticated user
    $wallet = wallet::where('user_id', $user->id)->first(); // Get the user's wallet
    $chargeAmount = 5000; // Amount to charge
    $user = user::where('id', $user->id)->first();


    if ($wallet && $wallet->deductPoints($chargeAmount)) {
        // Mark the user as having paid for the app
        $user->has_paid_for_app = true;
        $user->save();

        return redirect()->route('download-app'); // Using the download route
    } else {
        return redirect()->back()->with('error', 'Insufficient balance.');
    }
}


    public function redirectToGateway(Request $request)
    {
        try {
            return Paystack::getAuthorizationUrl()->redirectNow();
        } catch (\Exception $e) {
            return back()->withError('The paystack token has expired. Please refresh the page and try again.');
        }
    }

    public function handleGatewayCallback()
    {
        $paymentDetails = Paystack::getPaymentData();

        // Verify if transaction was successful
        if ($paymentDetails['data']['status'] === 'success') {
            $amount = $paymentDetails['data']['amount'] / 100; // Convert from kobo to Naira
            $email = $paymentDetails['data']['customer']['email'];

            // Find user
            $user = User::where('email', $email)->first();

            if ($user) {
                // Credit user's wallet
                $user->wallet_balance += $amount;
                $user->save();
            }
        }

        return redirect()->route('home')->with('success', 'Payment successful! Wallet credited.');
    }

}
