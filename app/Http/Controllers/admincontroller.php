<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\WalletTransaction;
use App\Models\deposit;
use App\Notifications\CustomNotification;
use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
  public function tables(Request $request)
    {
        $search = $request->search;

        $users = User::where(function ($query) use ($search) {
            $query->when($search, function ($q) use ($search) {
                $q->where('username', 'like', "%$search%")
                    ->orWhereHas('deposits', function ($q2) use ($search) {
                        $q2->where('amount', 'like', "%$search%")
                            ->orWhere('payment_id', 'like', "%$search%")
                            ->orWhere('payment_status', 'like', "%$search%");
                    });
            });
        })
            ->with(['deposits' => function ($q) {
                $q->latest();
            }, 'wallet'])
            // ORDER USERS by latest deposit's created_at DESC
            ->join('deposits', 'users.id', '=', 'deposits.user_id')
            ->select('users.*')
            ->orderBy('deposits.created_at', 'desc')
            ->distinct()
            ->paginate(10);

        return view('admin.tables', compact('users', 'search'));
    }


//     public function credit(Request $request, User $user)
// {
//     $request->validate(['amount' => 'required|numeric|min:0.01']);
//     $wallet = $user->wallet;
//     $wallet->balance += $request->amount;
//     $wallet->save();

//     // Optional: log transaction
    
//       // Log wallet transaction
//         WalletTransaction::create([
//             'user_id' => $user->id,
//             'type' => 'credit',
//             'amount' => $request->amount,
//             'reason' => 'Wallet credited by admin',
//         ]);

//         // Send notification to user
//         $user->notify(new CustomNotification(
//             'Wallet credited',
//             'Your wallet has been credited with ' . $request->amount . ' Wapoints.'
//         ));

//       $transaction = deposit::where('user_id', $user->id)
//     ->where('amount', $request->amount)
//     ->where('payment_status', '!=', 'Completed')
//     ->orderByDesc('id') // or created_at
//     ->first();

// if ($transaction) {
//     $transaction->payment_status = 'Completed';
//     $transaction->save();
// }


//     return back()->with('success', 'Wallet credited successfully.');
// }

  public function credit(Request $request, User $user)
{
    $request->validate(['amount' => 'required|numeric|min:0.01']);

    // Update wallet balance
    $wallet = $user->wallet;
    $wallet->balance += $request->amount;
    $wallet->save();

    // Log wallet transaction
    WalletTransaction::create([
        'user_id' => $user->id,
        'type' => 'credit',
        'amount' => $request->amount,
        'reason' => 'Wallet credited by admin',
    ]);

    // Send Laravel notification
    $user->notify(new CustomNotification(
        'Wallet credited',
        'Your wallet has been credited with ' . $request->amount . ' Wapoints.'
    ));

    // Retrieve only the user's subscriptions
    $subscriptions = $user->pushSubscriptions; // assumes relationship is defined: $user->hasMany(PushSubscription::class)

    // Prepare WebPush with VAPID
    $auth = [
        'VAPID' => [
            'subject' => 'mailto:support@wacontacts.com',
            'publicKey' => config('webpush.vapid.public_key'),
            'privateKey' => config('webpush.vapid.private_key'),
        ],
    ];

    $webPush = new WebPush($auth);

    // Send web push notifications
    foreach ($subscriptions as $sub) {
        $subscription = Subscription::create([
            'endpoint' => $sub->endpoint,
            'publicKey' => $sub->public_key,
            'authToken' => $sub->auth_token,
            'contentEncoding' => $sub->content_encoding,
        ]);

        $payload = json_encode([
            'title' => 'Wallet credited',
            'body' => 'Your wallet has been credited with ' . $request->amount . ' Wapoints.',
        ]);

        $webPush->queueNotification($subscription, $payload);
    }

    // Send all queued notifications
    foreach ($webPush->flush() as $report) {
        if (!$report->isSuccess()) {
           Log::warning("Push notification failed: " . $report->getReason());
        }
    }

    // Update pending deposit if applicable
    $transaction = deposit::where('user_id', $user->id)
        ->where('amount', $request->amount)
        ->where('payment_status', '!=', 'Completed')
        ->orderByDesc('id')
        ->first();

    if ($transaction) {
        $transaction->payment_status = 'Completed';
        $transaction->save();
    }

    return back()->with('success', 'Wallet credited successfully.');
}

public function debit(Request $request, User $user)
{
    $request->validate(['amount' => 'required|numeric|min:0.01']);
    $wallet = $user->wallet;

    if ($wallet->balance < $request->amount) {
        return back()->with('error', 'Insufficient balance.');
    }

    $wallet->balance -= $request->amount;
    $wallet->save();

    // Optional: log transaction
      // Log wallet transaction
        WalletTransaction::create([
            'user_id' => $user->id,
            'type' => 'debit',
            'amount' => $request->amount,
            'reason' => 'Wallet debited by admin',
        ]);

        // // Send notification to user
        // $user->notify(new CustomNotification(
        //     'Wallet debited',
        //     'Your wallet has been debited by ' . $request->amount . ' by admin.'
        // ));

    return back()->with('success', 'Wallet debited successfully.');
}


}

