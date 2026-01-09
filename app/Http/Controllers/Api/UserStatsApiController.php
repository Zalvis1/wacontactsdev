<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserStatsApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'stats' => [
                'wallet_balance'   => $user->wallet->balance ?? 0,
                'inbound_clicks'  => $user->promotion_user()->count() ?? 0,
                'outbound_clicks'  => $user->promotion_user()->count() ?? 0,
                'total_transactions' => $user->transactions()->count() ?? 0,
                'registered_on'    => $user->created_at->format('Y-m-d H:i:s')
            ]
        ]);
    }
}
