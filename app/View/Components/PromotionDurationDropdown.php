<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PromotionDurationDropdown extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
return view('components.promotion-duration-dropdown', [
        'options' => [
            ['label' => '6 Hours – 1000 WaPoints', 'value' => '6 hours'],
            ['label' => '12 Hours – 1500 WaPoints', 'value' => '12 hours'],
            ['label' => '24 Hours – 3000 WaPoints', 'value' => '24 hours'],
            ['label' => '48 Hours – 6000 WaPoints', 'value' => '48 hours'],
            ['label' => '72 Hours – 9000 WaPoints', 'value' => '72 hours'],
            ['label' => '120 Hours – 12000 WaPoints', 'value' => '120 hours'],
        ]
    ]);
    }
}
