<?php

namespace App\Observers;

use App\Models\Promotion;

class PromotionObserver
{
    /**
     * Handle events before a promotion is saved (both creating and updating).
     */
    public function saving(Promotion $promotion): void
    {
        $user = $promotion->user()->first();

        if (!$user) {
            $promotion->featured = false;
            $promotion->verified = false;
            return;
        }

        // ✅ Featured if user has an active plan OR admin marked them verified/featured
        $promotion->featured =
            $user->hasActivePlan() ||
            $user->is_verified ||
            $user->is_featured;

        // ✅ Verified if user has the highest plan OR admin marked verified
        $promotion->verified =
            $user->hasHighestPlan() ||
            $user->is_verified;
    }
}
