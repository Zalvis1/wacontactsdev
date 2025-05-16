<?php

namespace App\View\Components;

use App\Models\wallet;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        $wallet = Wallet::where('user_id', Auth::id())->first();
        return view('layouts.app', compact('wallet'));
    }
}
