<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SavedPromotionController extends Controller
{
   public function toggle()
{
    $promotions = auth()->user()
        ->savedPromotions()
        ->latest()
        ->paginate(12);

    return view('promotions.saved', compact('promotions'));
}

}
