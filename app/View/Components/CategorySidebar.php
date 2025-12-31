<?php

// app/View/Components/CategorySidebar.php

namespace App\View\Components;

use Illuminate\View\Component;

class CategorySidebar extends Component
{
    public $categories;

    public function __construct($categories)
    {
        $this->categories = $categories;
    }

    public function render()
    {
        return view('components.category-sidebar');
    }
}
