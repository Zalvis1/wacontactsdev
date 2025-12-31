<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class GuestExplore extends Component
{
    public $title;
    public $metaDescription;

    public function __construct($title = null, $metaDescription = null)
    {
        $this->title = $title;
        $this->metaDescription = $metaDescription;
    }

    public function render(): View|Closure|string
    {
        return view('components.guest-explore');
    }
}
