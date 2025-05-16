<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use Illuminate\Http\Request;

class AdsController extends Controller
{
    public function getActiveAds()
    {
        return view('partials.active_ads'); // Return the active ads partial view
    }

    public function getInactiveAds()
    {
        return view('partials.inactive_ads'); // Return the inactive ads partial view

    }
}
