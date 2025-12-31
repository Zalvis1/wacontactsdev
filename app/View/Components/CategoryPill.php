<?php

namespace App\View\Components;

use Illuminate\View\Component;

class CategoryPill extends Component
{
    public string $name;
    public ?string $slug;

    public function __construct(string $name, ?string $slug = null)
    {
        $this->name = $name;
        $this->slug = $slug;
    }

    public function render()
    {
        return view('components.category-pill');
    }
}
