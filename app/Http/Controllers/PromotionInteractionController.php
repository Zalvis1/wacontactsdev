<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Promotion;
use Illuminate\Support\Facades\Auth;

class PromotionInteractionController extends Controller
{
    /**
     * Record a view for the given promotion.
     * Prevents duplicate views from same user or IP.
     */
    // public function view(Request $request, Promotion $promotion)
    // {
    //     $ip = $request->ip();
    //     $userId = Auth::id();

    //     // Avoid duplicate counts
    //     $alreadyViewed = $promotion->views()
    //         ->where(function ($q) use ($ip, $userId) {
    //             $q->where('ip', $ip);
    //             if ($userId) {
    //                 $q->orWhere('user_id', $userId);
    //             }
    //         })
    //         ->exists();

    //     if (! $alreadyViewed) {
    //         $promotion->views()->create([
    //             'user_id' => $userId,
    //             'ip' => $ip,
    //         ]);

    //         $promotion->increment('views');
    //     }

    //     return response()->json([
    //         'success' => true,
    //         'views' => $promotion->views,
    //     ]);
    // }
    
public function view(Request $request, Promotion $promotion)
{
    $ip = $request->ip();
    $userId = auth()->id();

    $alreadyViewed = $promotion->views()
        ->where(function ($q) use ($ip, $userId) {
            $q->where('ip', $ip);
            if ($userId) $q->orWhere('user_id', $userId);
        })->exists();

    if (! $alreadyViewed) {
        $promotion->views()->create([
            'user_id' => $userId,
            'ip' => $ip,
        ]);
    }

    // ✅ Return the updated count from the related table
    $totalViews = $promotion->views()->count();

    return response()->json(['views' => $totalViews]);
}




    /**
     * Like or unlike a promotion.
     * Returns new like count and state.
     */
    public function toggleLike(Promotion $promotion)
    {
        $user = Auth::user();

        if (! $user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $existingLike = $promotion->likes()->where('user_id', $user->id)->first();

        if ($existingLike) {
            $existingLike->delete();
            $liked = false;
        } else {
            $promotion->likes()->create(['user_id' => $user->id]);
            $liked = true;
        }

        $count = $promotion->likes()->count();

        return response()->json([
            'success' => true,
            'liked' => $liked,
            'count' => $count,
        ]);
    }

    /**
     * Report a promotion for abuse/inappropriate content.
     */
    public function report(Request $request, Promotion $promotion)
{
    $request->validate([
        'reason' => 'nullable|string|max:255',
    ]);

    $promotion->reports()->create([
        'user_id' => auth()->id(),
        'reason' => $request->input('reason', 'Inappropriate'),
    ]);

    return response()->json(['message' => 'Reported successfully']);
}

}
