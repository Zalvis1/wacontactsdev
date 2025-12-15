<?php

namespace App\Support;

use App\Models\User;
use App\Models\Promotion;

class PromotionSync
{
    /**
     * Synchronize all promotions for a given user.
     *
     * This ensures that each promotion's 'featured' and 'verified' flags
     * match the user's plan and verification status.
     */
    public static function forUser(User $user): void
    {
        // Determine rules for featured and verified
        $featured = $user->hasActivePlan() || $user->is_verified || $user->is_featured;
        $verified = $user->hasHighestPlan() || $user->is_verified;

        // Bulk update all promotions belonging to this user
        Promotion::where('user_id', $user->id)->update([
            'featured' => $featured,
            'verified' => $verified,
        ]);
    }
}
