<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserStatsApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Inbound clicks: views on user's promotions
        $inbound_clicks = $user->promotions()->withCount('views')->get()->sum('views_count');

        // Outbound clicks: promotions user has used
        $outbound_clicks = $user->usedPromotions()->count();

        return response()->json([
            'success' => true,
            'message' => 'Stats retrieved successfully.',
            'data' => [
                'stats' => [
                    'wallet_balance'      => $user->wallet->balance ?? 0,
                    'inbound_clicks'      => $inbound_clicks,
                    'outbound_clicks'     => $outbound_clicks,
                    'total_promotions'    => $user->promotions()->count(),
                    'saved_promotions'    => $user->savedPromotions()->count(),
                    'total_transactions'  => $user->transactions()->count(),
                    'registered_on'       => $user->created_at->format('Y-m-d H:i:s')
                ]
            ]
        ]);
    }
}
