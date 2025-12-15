<?php

namespace App\Http\Controllers;

use App\Models\Grouppromotion;
use App\Models\Promotion;
use App\Models\Transaction;
use App\Models\wallet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // Import DB facade
use App\Models\PushSubscription;
use App\Models\Category;
use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
use Illuminate\Support\Collection;


class HomeController extends Controller
{

    /**
     * Send web push notifications to all subscribers.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     * @return \Illuminate\View\View
     *

     */

    public function welcome()
{
    $promotions = Promotion::latest()->limit(5)->get();
    $grouppromotions = Grouppromotion::latest()->limit(5)->get();
    $stats = [
        'users'       => User::count(),
        'promotions'  => Promotion::count(),
    ];
    // 👇 Preview blocks for the landing page (small, teaser-sized sets)
    $preview = [
        'promotions'  => Promotion::latest()
                                  ->take(3)
                                  ->get(),
    ];
    return view('welcome', compact('promotions', 'stats', 'preview'));
}


    public function loadMore(Request $request)
    {
        $promotionOffset = $request->input('promotion_offset', 0);
        $groupOffset = $request->input('group_offset', 0);

        $promotions = Promotion::orderBy('created_at', 'desc')
            ->skip($promotionOffset)
            ->take(10)
            ->get();

        $grouppromotions = Grouppromotion::orderBy('created_at', 'desc')
            ->skip($groupOffset)
            ->take(5)
            ->get();

        return response()->json([
            'promotions' => $promotions,
            'grouppromotions' => $grouppromotions
        ]);
    }

// public function home(Request $request)
// {
//     $userId = Auth::id();
// $search = $request->get('search');
// $filter = $request->get('filter');

// // Base queries (exclude user’s own)
// $promotionsQuery = Promotion::query()->where('user_id', '!=', $userId);
// $groupPromotionsQuery = Grouppromotion::query()->where('user_id', '!=', $userId);

// // 🔍 Optional Search
// if ($search) {
//     $promotionsQuery->where('name', 'like', "%{$search}%")
//                     ->orWhere('description', 'like', "%{$search}%");
//     $groupPromotionsQuery->where('name', 'like', "%{$search}%")
//                          ->orWhere('description', 'like', "%{$search}%");
// }

// // 🏆 Featured + Premium + Manually Featured (Top Picks)
// $featuredPromotions = $promotionsQuery->clone()
//     ->where(function ($q) {
//         $q->where('featured', true)
//           ->orWhereIn('plan', ['featured', 'premium']);
//     })
//     ->latest()
//     ->take(8)
//     ->get();

// // 💬 Featured Groups
// $featuredGroups = $groupPromotionsQuery->clone()
//     ->where(function ($q) {
//         $q->where('featured', true)
//           ->orWhereIn('plan', ['featured', 'premium']);
//     })
//     ->latest()
//     ->take(5)
//     ->get();

// // Combine both (optional, if you want a single carousel)
// $topPicks = $featuredPromotions->concat($featuredGroups)->sortByDesc('created_at')->take(8);

// $user = auth()->user();

// // ===============================
// // 🔹 Unused (Not in pivot table)
// // ===============================
// $promotions = $promotionsQuery
//     ->where('featured', false)
//     ->whereNotIn('plan', ['featured', 'premium'])
//     ->when($user, function ($query) use ($user) {
//         $query->whereDoesntHave('usages', function ($q) use ($user) {
//             $q->where('user_id', $user->id);
//         });
//     })
//     ->inRandomOrder()
//     ->paginate(6);

// // ===============================
// // 🔸 Used (In pivot table)
// // ===============================

// $usedPromotions = Promotion::query()
//     ->where('user_id', '!=', $userId)
//     ->where('featured', false)
//     ->whereNotIn('plan', ['featured', 'premium'])
//     ->whereHas('usages', function ($q) use ($user) {
//         $q->where('user_id', $user->id);
//     })
//     ->inRandomOrder()
//     ->limit(6) // use limit instead of paginate with random
//     ->get();



// $groups = $groupPromotionsQuery
//     ->where('featured', false)
//     ->whereNotIn('plan', ['featured', 'premium'])
//     ->when($user, function ($query) use ($user) {
//         $query->whereDoesntHave('usages', function ($q) use ($user) {
//             $q->where('user_id', $user->id);
//         });
//     })
//     ->inRandomOrder()
//     ->paginate(6);

// $usedGroups = Grouppromotion::query()
//     ->where('user_id', '!=', $userId)
//     ->where('featured', false)
//     ->whereNotIn('plan', ['featured', 'premium'])
//     ->whereHas('usages', function ($q) use ($user) {
//         $q->where('user_id', $user->id);
//     })
//     ->inRandomOrder()
//     ->limit(6) // use limit instead of paginate with random
//     ->get();

    
//     $wallet = Wallet::where('user_id', $userId)->first();
//     $categories = Category::orderBy('name')->get();
    
//     return view('pages.home', [
//     'featuredPromotions' => $featuredPromotions,
//     'featuredGroups' => $featuredGroups,
//     'promotions' => $promotions,
//     'groups' => $groups,
//     'wallet' => $wallet,
//     'categories' => $categories,
//     'usedPromotions' => $usedPromotions,
//     'usedGroups' => $usedGroups,
// ]);

public function home(Request $request)
{
    $user = auth()->user();
    $userId = Auth::id();
    $search = $request->get('search');
    $filter = $request->get('filter');

    // Base queries (exclude user’s own)
    $promotionsQuery = Promotion::query()->where('user_id', '!=', $userId);
    $groupPromotionsQuery = Grouppromotion::query()->where('user_id', '!=', $userId);

    // 🔍 Optional Search
    if ($search) {
    $promotionsQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
    $groupPromotionsQuery->where('name', 'like', "%{$search}%")
                         ->orWhere('description', 'like', "%{$search}%");
}

    // ===============================
    // 🏷️ Apply Filters
    // ===============================
    if ($filter === 'featured') {
        // Only show featured/premium promos + groups
        $featuredPromotions = $promotionsQuery->clone()
            ->where(function ($q) {
                $q->where('featured', true)
                  ->orWhereIn('plan', ['featured', 'premium']);
            })
            ->latest()
            ->paginate(12);

        $featuredGroups = $groupPromotionsQuery->clone()
            ->where(function ($q) {
                $q->where('featured', true)
                  ->orWhereIn('plan', ['featured', 'premium']);
            })
            ->latest()
            ->paginate(12);

        // Hide others
        $promotions = collect();
        $groups = collect();
        $usedPromotions = collect();
        $usedGroups = collect();

    } elseif ($filter === 'verified') {
        // Only show verified promos + groups
        $featuredPromotions = $promotionsQuery->clone()->where('verified', true)->latest()->paginate(12);
        $featuredGroups = $groupPromotionsQuery->clone()->where('verified', true)->latest()->paginate(12);

        $promotions = collect();
        $groups = collect();
        $usedPromotions = collect();
        $usedGroups = collect();

    } elseif ($filter === 'groups') {
        // Only show group promotions (hide normal promotions)
        $featuredPromotions = collect();
        $promotions = collect();
        $usedPromotions = collect();

        $featuredGroups = $groupPromotionsQuery->clone()
            ->where(function ($q) {
                $q->where('featured', true)
                  ->orWhereIn('plan', ['featured', 'premium']);
            })
            ->latest()
            ->limit(5)
            ->get();

        $groups = $groupPromotionsQuery
            ->where('featured', false)
            ->whereNotIn('plan', ['featured', 'premium'])
            ->when($user, function ($query) use ($user) {
                $query->whereDoesntHave('usages', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                });
            })
            ->inRandomOrder()
            ->paginate(6);

        $usedGroups = Grouppromotion::query()
            ->where('user_id', '!=', $userId)
            ->where('featured', false)
            ->whereNotIn('plan', ['featured', 'premium'])
            ->whereHas('usages', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->inRandomOrder()
            ->limit(6)
            ->get();

    } else {
        // Default home logic (featured + all + used)
        // $featuredPromotions = $promotionsQuery->clone()
        //     ->where(function ($q) {
        //         $q->where('featured', true)
        //           ->orWhereIn('plan', ['featured', 'premium']);
        //     })
        //     ->latest()
        //     ->take(8)
        //     ->get();
        
        // First attempt: featured or premium
$featuredPromotions = $promotionsQuery->clone()
    ->where(function ($q) {
        $q->where('featured', true)
          ->orWhereIn('plan', ['basic', 'featured', 'premium']);
    })
    ->where('expires_at', '>', now()) // still valid
    ->where('user_id', '!=', $user->id) // not user’s current plan
    ->latest()
    ->take(8)
    ->get();


// If none found, fallback to basic or any other available plan
// if ($featuredPromotions->isEmpty()) {
    
//     $featuredPromotions = $promotionsQuery->clone()
//         ->where('expires_at', '>', now()) // still valid
//         ->where('user_id', '!=', $user->id) // not user’s current plan
//         ->latest()
//         ->take(8)
//         ->get();
// }


        $featuredGroups = $groupPromotionsQuery->clone()
            ->where(function ($q) {
                $q->where('featured', true)
                  ->orWhereIn('plan', ['basic', 'featured', 'premium']);
            })
            ->latest()
            ->take(5)
            ->get();

        $promotions = $promotionsQuery
            ->where('featured', false)
            ->whereNotIn('plan', ['featured', 'premium'])
            ->when($user, function ($query) use ($user) {
                $query->whereDoesntHave('usages', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                });
            })
            ->inRandomOrder()
            ->paginate(6);

        $usedPromotions = Promotion::query()
            ->where('user_id', '!=', $userId)
            ->whereHas('usages', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->inRandomOrder()
            ->limit(6)
            ->get();

        $groups = $groupPromotionsQuery
            ->where('featured', false)
            ->whereNotIn('plan', ['featured', 'premium'])
            ->when($user, function ($query) use ($user) {
                $query->whereDoesntHave('usages', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                });
            })
            ->inRandomOrder()
            ->paginate(6);

        $usedGroups = Grouppromotion::query()
            ->where('user_id', '!=', $userId)
            ->whereHas('usages', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->inRandomOrder()
            ->limit(6)
            ->get();
    }

    // Wallet + categories (no change)
    $wallet = Wallet::where('user_id', $userId)->first();
    $categories = Category::orderBy('name')->get();

    return view('pages.home', compact(
        'featuredPromotions', 'featuredGroups',
        'promotions', 'groups',
        'usedPromotions', 'usedGroups',
        'wallet', 'categories'
    ));
}



//     public function storePushSubscription(Request $request)
// {
//     $request->validate([
//         'endpoint' => 'required|url',
//         'keys.p256dh' => 'required|string',
//         'keys.auth' => 'required|string',
//         'contentEncoding' => 'nullable|string',
//     ]);

//     $userId = Auth::id();
//     if (!$userId) return response()->json(['error' => 'Unauthorized'], 401);

//     PushSubscription::updateOrCreate(
//         ['endpoint' => $request->endpoint, 'user_id' => $userId],
//         [
//             'public_key' => $request->input('keys.p256dh'),
//             'auth_token' => $request->input('keys.auth'),
//             'content_encoding' => $request->input('contentEncoding'),
//         ]
//     );

//     return response()->json(['success' => true]);
// }

public function storePushSubscription(Request $request)
{
    $data = $request->all();

    $user = auth()->user();

    PushSubscription::updateOrCreate(
        [
            'endpoint' => $data['endpoint'],
        ],
        [
            'user_id' => $user?->id,
            'public_key' => $data['keys']['p256dh'] ?? null,
            'auth_token' => $data['keys']['auth'] ?? null,
            'content_encoding' => 'aes128gcm',
        ]
    );

    return response()->json(['success' => true]);
}

   public function sendPushNotification(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:120',
        'body' => 'required|string|max:255',
        'icon' => 'nullable|url',
        'url' => 'nullable|url',
    ]);

    $subscriptions = PushSubscription::all();
    if ($subscriptions->isEmpty())
        return response()->json(['success' => false, 'message' => 'No active subscriptions.']);

    $webPush = new WebPush([
        'VAPID' => [
            'subject' => config('webpush.vapid.subject'),
            'publicKey' => config('webpush.vapid.public_key'),
            'privateKey' => config('webpush.vapid.private_key'),
        ],
    ]);

    foreach ($subscriptions as $sub) {
        $subscription = Subscription::create([
            'endpoint' => $sub->endpoint,
            'publicKey' => $sub->public_key,
            'authToken' => $sub->auth_token,
            'contentEncoding' => $sub->content_encoding,
        ]);

        $payload = json_encode([
            'notification' => [
                'title' => $request->title,
                'body'  => $request->body,
                'icon'  => $request->input('icon', asset('assets/images/logo_mow.png')),
                'data'  => [
                    'url' => $request->input('url', config('app.url'))
                ]
            ]
        ]);

        $webPush->queueNotification($subscription, $payload);
    }

    $webPush->flush();

    return response()->json(['success' => true]);
}

// public function sendPushNotification(Request $request)
// {
//     $request->validate([
//         'title' => 'required|string|max:120',
//         'body' => 'required|string|max:255',
//         'icon' => 'nullable|url',
//         'url' => 'nullable|url',
//     ]);

//     $subscriptions = PushSubscription::whereHas('user', fn($q) =>
//         $q->whereNotNull('email_verified_at')
//     )->get();

//     if ($subscriptions->isEmpty()) {
//         return response()->json(['success' => false, 'message' => 'No active subscriptions.']);
//     }

//     $auth = [
//         'VAPID' => [
//             'subject' => 'mailto:support@wacontacts.com',
//             'publicKey' => env('VAPID_PUBLIC_KEY'),
//             'privateKey' => env('VAPID_PRIVATE_KEY'),
//         ],
//     ];

//     $webPush = new WebPush($auth);

//     foreach ($subscriptions as $sub) {
//         $subscription = Subscription::create([
//             'endpoint' => $sub->endpoint,
//             'publicKey' => $sub->public_key,
//             'authToken' => $sub->auth_token,
//             'contentEncoding' => $sub->content_encoding,
//         ]);

//         $payload = json_encode([
//             'title' => $request->title,
//             'body' => $request->body,
//             'icon' => $request->input('icon', asset('assets/images/logo_mow.png')),
//             'url' => $request->input('url', config('app.url')),
//         ]);

//         $webPush->queueNotification($subscription, $payload);
//     }

//     $report = collect();
//     foreach ($webPush->flush() as $reportItem) {
//         $endpoint = $reportItem->getRequest()->getUri()->__toString();
//         $status = $reportItem->isSuccess();
//         $reason = $reportItem->getReason();

//         $report->push([
//             'endpoint' => Str::limit($endpoint, 60, '...'),
//             'status' => $status ? 'success' : 'failed',
//             'reason' => $reason,
//         ]);

//         if (!$status && $reportItem->getResponse()?->getStatusCode() === 410) {
//             PushSubscription::where('endpoint', $endpoint)->delete();
//         }
//     }

//     return response()->json(['success' => true, 'report' => $report]);
// }


    public function point(Request $request)
{
    $userId = Auth::id();

    // Get filters from request
    $search = $request->input('search');
    $status = $request->input('status');
    $type = $request->input('type');
    $perPage = 15;

    // 🎯 1️⃣ Transaction Table Query
    $transactionsQuery = Transaction::where('user_id', $userId)
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'LIKE', "%$search%")
                    ->orWhere('created_at', 'LIKE', "%$search%")
                    ->orWhere('amount', 'LIKE', "%$search%")
                    ->orWhere('transaction_type', 'LIKE', "%$search%")
                    ->orWhere('status', 'LIKE', "%$search%");
            });
        })
        ->when($status, fn($q) => $q->where('status', $status))
        ->when($type, fn($q) => $q->where('transaction_type', $type))
        ->get();

    // 🎯 2️⃣ Wallet Transactions Query
    $walletTransactionsQuery = DB::table('wallet_transactions')
        ->where('user_id', $userId)
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'LIKE', "%$search%")
                    ->orWhere('created_at', 'LIKE', "%$search%")
                    ->orWhere('amount', 'LIKE', "%$search%")
                    ->orWhere('type', 'LIKE', "%$search%")
                    ->orWhere('reason', 'LIKE', "%$search%");
            });
        })
        ->when($type, fn($q) => $q->where('type', $type))
        ->get();

    // 🎯 3️⃣ Normalize & Merge
    $normalizedTransactions = $transactionsQuery->map(function ($item) {
        return (object) [
            'id' => $item->id,
            'created_at' => $item->created_at,
            'amount' => $item->amount,
            'transaction_type' => $item->transaction_type,
            'status' => $item->status ?? null,
            'reason' => null,
            'source' => 'transaction',
        ];
    });

    $normalizedWalletTransactions = $walletTransactionsQuery->map(function ($item) {
        return (object) [
            'id' => $item->id,
            'created_at' => $item->created_at,
            'amount' => $item->amount,
            'transaction_type' => $item->type,
            'status' => null,
            'reason' => $item->reason,
            'source' => 'wallet',
        ];
    });

    // 🎯 4️⃣ Merge & Paginate (using Laravel's LengthAwarePaginator)
    $merged = $normalizedTransactions->merge($normalizedWalletTransactions)
        ->sortByDesc('created_at')
        ->values();

    $page = $request->input('page', 1);
    $paginated = new \Illuminate\Pagination\LengthAwarePaginator(
        $merged->forPage($page, $perPage),
        $merged->count(),
        $perPage,
        $page,
        ['path' => $request->url(), 'query' => $request->query()]
    );

    // 🎯 5️⃣ Wallet info
    $wallet = Wallet::where('user_id', $userId)->first();

    // 🎯 6️⃣ Return to view
    return view('pages.points', [
        'merged' => $paginated,
        'wallet' => $wallet,
        'search' => $search,
        'status' => $status,
        'type' => $type,
    ]);
}


    public function profile()
    {
        return view('pages.profile');
    }

    public function ads()
    {
            $active_promotions = Promotion::where('user_id', Auth::id())
    ->latest()
    ->paginate(9);

    $group_promotions = GroupPromotion::where('user_id', Auth::id())
    ->latest()
    ->paginate(9);

        return view('pages.ads', compact('active_promotions', 'group_promotions'));
    }

    // public function addContact(Request $request)
    // {
    //     $request->validate([
    //         'promotion_id' => 'required|exists:promotions,id',
    //     ]);

    //     // Check if the promotion has already been used by the user
    //     if (!DB::table('promotion_user')->where('promotion_id', $request->promotion_id)->where('user_id', Auth::id())->exists()) {
    //         // Create an entry in the pivot table
    //         DB::table('promotion_user')->insert([
    //             'promotion_id' => $request->promotion_id,
    //             'user_id' => Auth::id(),
    //             'created_at' => now(),
    //             'updated_at' => now(),
    //         ]);

    //         // Update the user's wallet
    //         $wallet = wallet::where('user_id', Auth::id())->first();

    //         if ($wallet) {
    //             $wallet->balance += 10; // Add 10 to the wallet balance
    //             $wallet->save();

    //             DB::table('wallet_transactions')->insert([
    //                 'user_id'    => Auth::id(),
    //                 'type'       => 'credit',
    //                 'amount'     => 10,
    //                 'reason'     => 'Add Contact',
    //                 'created_at' => now(),
    //                 'updated_at' => now(),
    //             ]);
    //         }
    //     }
    //     // Redirect to the external link
    //     return redirect($request->input('external_link'));
    // }


    public function addContact(Request $request)
    {
        $request->validate([
            'promotion_id' => 'required|exists:promotions,id',
            'external_link' => 'required|url',
        ]);

        $userId = Auth::id();

        // Check if the promotion has already been used by the user
        if (!DB::table('promotion_user')->where('promotion_id', $request->promotion_id)->where('user_id', $userId)->exists()) {

            // Create an entry in the pivot table
            DB::table('promotion_user')->insert([
                'promotion_id' => $request->promotion_id,
                'user_id' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Update wallet
            $wallet = Wallet::where('user_id', $userId)->first();

            if ($wallet) {
                $wallet->balance += 10;
                $wallet->save();

                DB::table('wallet_transactions')->insert([
                    'user_id'    => $userId,
                    'type'       => 'credit',
                    'amount'     => 10,
                    'reason'     => 'Add Contact',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Update cache: remove only the used promotion
            $cacheKey = "promotions_user_{$userId}";
            $cachedPromotions = Cache::get($cacheKey);

            if ($cachedPromotions && $cachedPromotions instanceof \Illuminate\Support\Collection) {
                $updatedPromotions = $cachedPromotions->reject(function ($promo) use ($request) {
                    return $promo->id == $request->promotion_id;
                });

                Cache::put($cacheKey, $updatedPromotions, now()->addHours(6));
            }
        }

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

            if ($wallet) {
                $wallet->balance += 20; // Add 20 to the wallet balance
                $wallet->save();

                DB::table('wallet_transactions')->insert([
                    'user_id'    => Auth::id(),
                    'type'       => 'credit',
                    'amount'     => 20,
                    'reason'     => 'Join Group',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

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

    public function sendNotificationToAllUsers(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'body' => 'required|string',
        ]);

        $title = $request->title;
        $body = $request->body;

        // Send internal notification to all users
        $users = \App\Models\User::all();
        foreach ($users as $user) {
            $user->notify(new \App\Notifications\CustomNotification($title, $body));
        }

        // Send push notifications to all subscriptions
        $subscriptions = PushSubscription::all();

        $auth = [
            'VAPID' => [
                'subject' => 'mailto:support@wacontacts.com',
                'publicKey' => env('VAPID_PUBLIC_KEY'),
                'privateKey' => env('VAPID_PRIVATE_KEY'),
            ],
        ];

        $webPush = new WebPush($auth);

        foreach ($subscriptions as $sub) {
            $subscription = Subscription::create([
                'endpoint' => $sub->endpoint,
                'publicKey' => $sub->public_key,
                'authToken' => $sub->auth_token,
                'contentEncoding' => $sub->content_encoding,
            ]);

            $payload = json_encode([
                'title' => $title,
                'body' => $body,
            ]);

            $webPush->queueNotification($subscription, $payload);
        }

        $webPush->flush();

        return response()->json(['success' => true, 'message' => 'Notifications sent to all users.']);
    }
}
