<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Support\PromotionSync;

class AdminUserStatusController extends Controller
{
    public function verify(User $user)
    {
        $user->update(['is_verified' => true]);
        PromotionSync::forUser($user);

        return back()->with('success', 'User verified. Promotions updated.');
    }

    public function unverify(User $user)
    {
        $user->update(['is_verified' => false]);
        PromotionSync::forUser($user);

        return back()->with('success', 'User unverified. Promotions updated.');
    }

    public function feature(User $user)
    {
        $user->update(['is_featured' => true]);
        PromotionSync::forUser($user);

        return back()->with('success', 'User set to featured. Promotions updated.');
    }

    public function unfeature(User $user)
    {
        $user->update(['is_featured' => false]);
        PromotionSync::forUser($user);

        return back()->with('success', 'User un-featured. Promotions updated.');
    }
}

