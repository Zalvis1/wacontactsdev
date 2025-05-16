<?php

namespace App\View\Components;

use App\Models\wallet;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class DefultLayout extends Component
{

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $wallet = wallet::where('user_id', Auth::id())->first();
        return view('components.defult-layout', compact('wallet'));
    }
}
