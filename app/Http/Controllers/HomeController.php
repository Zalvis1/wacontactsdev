<?php

namespace App\Http\Controllers;

use App\Models\Grouppromotion;
use App\Models\Promotion;
use App\Models\Transaction;
use App\Models\wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // Import DB facade
use App\Models\PushSubscription;
use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;

class HomeController extends Controller
{
    public function home()
    {
        $userId = Auth::id();

        // Get only the promotions that have not expired, are not used by the user, and are not created by the user
        $promotions = Promotion::where('expires_at', '>=', now())
            ->where('user_id', '!=', $userId) // Exclude promotions created by the user
            ->whereNotIn('id', function ($query) use ($userId) {
                $query->select('promotion_id')
                      ->from('promotion_user')
                      ->where('user_id', $userId);
            })
            ->inRandomOrder()
            ->get();
        $grouppromotions = Grouppromotion::where('expires_at', '>=', now())
            ->where('user_id', '!=', $userId) // Exclude promotions created by the user
            ->whereNotIn('id', function ($query) use ($userId) {
                $query->select('grouppromotion_id')
                      ->from('promotion_group')
                      ->where('user_id', $userId);
            })
            ->inRandomOrder()
            ->get();

        return view('pages.home', compact('promotions', 'grouppromotions'));
    }
    
       public function storePushSubscription(Request $request)
    {
        $request->validate([
            'endpoint' => 'required|url',
            'keys.p256dh' => 'required|string',
            'keys.auth' => 'required|string',
        ]);

        $userId = Auth::id();

        $subscription = PushSubscription::updateOrCreate(
            ['endpoint' => $request->endpoint],
            [
                'user_id' => $userId,
                'public_key' => $request->input('keys.p256dh'),
                'auth_token' => $request->input('keys.auth'),
                'content_encoding' => $request->input('contentEncoding', null),
            ]
        );

        return response()->json(['success' => true]);
    }

    public function sendPushNotification(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'body' => 'required|string',
        ]);

        $subscriptions = PushSubscription::all();

        $auth = [
            'VAPID' => [
                'publicKey' => "BCqOGztkNmkQ6CeYIGf0LMe_tpLtlc0_HcO1lvf8rrWzEvqRbpV6GoAGlP0sridn-1gR5R59kwY490n1l-IQHB4",
                'privateKey' => "2OvZ2cwFPoq40G_5Jwt0izgt5tDQJkqJm-O0Blho2Jw",
                'subject' => 'mailto:support@wacontacts.com',
            ],
        ];

        $webPush = new WebPush($auth);

        $report = [];

        foreach ($subscriptions as $sub) {
            $subscription = Subscription::create([
                'endpoint' => $sub->endpoint,
                'publicKey' => $sub->public_key,
                'authToken' => $sub->auth_token,
                'contentEncoding' => $sub->content_encoding,
            ]);

            $webPush->queueNotification(
                $subscription,
                json_encode([
                    'title' => $request->title,
                    'body' => $request->body,
                ])
            );
        }

        foreach ($webPush->flush() as $reportItem) {
            $endpoint = $reportItem->getRequest()->getUri()->__toString();

            if ($reportItem->isSuccess()) {
                $report[] = "✅ Message sent successfully to {$endpoint}.";
            } else {
                $report[] = "❌ Message failed for {$endpoint}: {$reportItem->getReason()}";

                // Optional cleanup for 410 Gone
                if ($reportItem->getResponse() && $reportItem->getResponse()->getStatusCode() === 410) {
                    PushSubscription::where('endpoint', $endpoint)->delete();
                    $report[] = "🗑️ Expired subscription {$endpoint} removed from database.";
                }
            }
        }

        return response()->json([
            'success' => true,
            'report' => $report,
        ]);

    }

    public function point(Request $request)
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        $tran_search = Transaction::when(
            $request->has('search'),
            function ($query) use ($request) {
                $query->where('id', 'LIKE', "%$request->search%")
                    ->orWhere('created_at', 'LIKE', "%$request->search%")
                    ->orWhere('amount', 'LIKE', "%$request->search%")
                    ->orWhere('transaction_type', 'LIKE', "%$request->search%")
                    ->orWhere('statuc', 'LIKE', "%$request->search%");
            }
        )->orderBy('id', $request->has('order') && $request->order == 'asc' ? 'ASC' : 'DESC')->get();
        return view('pages.points', compact('transactions', 'tran_search'));
    }

    public function profile()
    {
        return view('pages.profile');
    }

    public function ads()
    {
        $active_promotions = Promotion::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        $group_promotions = Grouppromotion::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        return view('pages.ads', compact('active_promotions', 'group_promotions'));
    }

    public function addContact(Request $request)
    {
        $request->validate([
            'promotion_id' => 'required|exists:promotions,id',
        ]);

               // Check if the promotion has already been used by the user
        if (!DB::table('promotion_user')->where('promotion_id', $request->promotion_id)->where('user_id', Auth::id())->exists()) {
            // Create an entry in the pivot table
            DB::table('promotion_user')->insert([
                'promotion_id' => $request->promotion_id,
                'user_id' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Update the user's wallet
            $wallet = wallet::where('user_id', Auth::id())->first();
            $wallet->balance += 10; // Add 5 to the wallet balance
            $wallet->save();
        }
                // Redirect to the external link
             return redirect($request->input('external_link'));
    }
    
    public function joinGroup(Request $request)
    {
        $request->validate([
            'grouppromotion_id' => 'required|exists:grouppromotions,id',
        ]);

               // Check if the promotion has already been used by the user
        if (!DB::table('promotion_group')->where('grouppromotion_id', $request->grouppromotion_id)->where('user_id', Auth::id())->exists()) {
            // Create an entry in the pivot table
            DB::table('promotion_group')->insert([
                'grouppromotion_id' => $request->grouppromotion_id,
                'user_id' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Update the user's wallet
            $wallet = wallet::where('user_id', Auth::id())->first();
            $wallet->balance += 10; // Add 10 to the wallet balance
            $wallet->save();
            
                // Redirect to the external link
             return redirect($request->input('external_link'));
        }

        return response()->json(['success' => true]);
    }
    
     public function privacy()
    {
        $wallet = wallet::where('user_id', Auth::id())->first();
        return view('pages.privacy', compact('wallet'));
    }
    public function terms()
    {
        $wallet = wallet::where('user_id', Auth::id())->first();
        return view('pages.terms', compact('wallet'));
    }
    
}