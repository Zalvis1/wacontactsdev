<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use app\Models\User;
use App\Models\wallet; // Import the wallet model
use App\Models\deposit; // Import the deposit model
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
        public function savePayment(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'currency' => 'required|string',
            'reference' => 'required|string'
        ]);

        $deposit = new deposit;
        $deposit->user_id = Auth::id();
        $deposit->payment_id = $request->reference;
        $deposit->amount = $request->amount;
        $deposit->currency = $request->currency;
        $deposit->payment_status = 'Pending';
        $deposit->payment_method = 'TransactPay';
        $deposit->save();

        return response()->json([
            'success' => true,
            'deposit_id' => $deposit->id
        ]);
    }

    public function transactpayCallback(Request $request)
    {
        // Verify payment status from TransactPay
        $paymentData = $request->all();

        if ($paymentData['status'] === 'Successful') {
            // Find existing deposit record
            $deposit = deposit::where('id', $paymentData['deposit_id'])
                ->where('user_id', Auth::id())
                ->first();

            if ($deposit) {
                // Update deposit status
                $deposit->payment_status = 'Completed';
                $deposit->save();

                // Update wallet balance
                $wallet = wallet::where('user_id', Auth::id())->first();
                $wallet->balance += $deposit->amount;
                $wallet->save();

                return redirect()->route('home')->with('success', 'Payment successful!');
            } else {
                return redirect()->route('home')->with('error', 'Deposit record not found.');
            }
        } else {
            // // Update deposit status if payment failed
            $deposit = deposit::where('id', $paymentData['deposit_id'])
                ->where('user_id', Auth::id())
                ->first();

            if ($deposit) {
                $deposit->payment_status = 'Failed';
                $deposit->save();
            }

            return redirect()->route('home')->with('error', 'Payment failed or cancelled.');
        }
    }

    
    
    public function callback(Request $request)
    {
        $reference = $request->reference;
        $secret_key = env('PAYSTACK_SECRET_KEY');

        // Verify the payment
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://api.paystack.co/transaction/verify/" . $reference,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => array(
                "Authorization: Bearer $secret_key",
                "Cache-Control: no-cache",
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        $response = json_decode($response);

        if ($response->data->status == 'success') {

            // Create a new deposit record
            $obj = new deposit;
            $obj->user_id = Auth::id();
            $obj->payment_id = $reference;
            $obj->amount = $response->data->amount / 100; // Convert kobo to naira
            $obj->currency = $response->data->currency;
            $obj->payment_status = "Completed";
            $obj->payment_method = "Paystack";
            $obj->save();

            // Update user's wallet balance
            $userWallet = wallet::where('user_id', Auth::id())->first();
            $userWallet->balance += $obj->amount; // Credit the wallet
            $userWallet->save();

            return redirect()->route('home')->with('success', 'Payment successfully!');
        } else {
            return redirect()->route('home')->with('error', 'Payment Cancelled.');
        }
    }
    
       public function processPayment(Request $request)
{
    $user = auth::user(); // Get the authenticated user
    $wallet = Wallet::where('user_id', $user->id)->first(); // Get the user's wallet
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

public function transactpayWebhook(Request $request)
{
    // Use error_log for logging instead of Log facade
    error_log('TransactPay webhook received: ' . json_encode($request->all()));

    $paymentData = $request->all();

    // Validate required fields
    if (!isset($paymentData['status'], $paymentData['reference'])) {
        error_log('Invalid webhook payload: missing status or reference');
        return response()->json(['error' => 'Invalid payload'], 400);
    }

    // Find the deposit record by payment_id (reference)
    $deposit = deposit::where('payment_id', $paymentData['reference'])->first();

    if (!$deposit) {
        error_log('Deposit record not found for payment_id: ' . $paymentData['reference']);
        return response()->json(['error' => 'Deposit not found'], 404);
    }

    if ($paymentData['status'] === 'Successful') {
        $deposit->payment_status = 'Completed';
        $deposit->save();

        // Update wallet balance
        $wallet = wallet::where('user_id', $deposit->user_id)->first();
        if ($wallet) {
            $wallet->balance += $deposit->amount;
            $wallet->save();
        } else {
            error_log('Wallet not found for user ID: ' . $deposit->user_id);
        }

        error_log('Payment successful and wallet updated for payment_id: ' . $deposit->payment_id);

        return response()->json(['message' => 'Payment processed successfully'], 200);
    } else {
        $deposit->payment_status = 'Failed';
        $deposit->save();

        error_log('Payment failed or cancelled for payment_id: ' . $deposit->payment_id);

        return response()->json(['message' => 'Payment failed or cancelled'], 200);
    }
}

}
