<?php

namespace App\View\Components;

use Illuminate\View\Component;

class ContinuePromotionPrompt extends Component
{
    public function shouldRender()
    {
        return session('payment_state') === 'paid'
            && session()->has('pending_promotion');
    }

    public function render()
    {
        return view('components.continue-promotion-prompt');
    }
}
