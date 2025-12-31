<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Location;
use App\Models\Promotion;
use App\Models\Grouppromotion;
use Illuminate\Support\Facades\Auth;

class ExploreController extends Controller
{
    /**
     * Display the explore page with all data.
     */


public function index(Request $request)
{
    $userId = Auth::check() ? Auth::id() : 'guest';

    $categories = Category::withCount('promotions')->get();

    // Unique locations
    $locations = Promotion::select('state')
        ->distinct()
        ->whereNotNull('state')
        ->orderBy('state')
        ->get();

    $savedIds = [];

if (auth()->check()) {
    $savedIds = auth()
        ->user()
        ->savedPromotions()
        ->pluck('promotions.id')
        ->toArray();
}
    /*
    |--------------------------------------------------------------------------
    | BASE QUERY FOR PROMOTIONS
    |--------------------------------------------------------------------------
    */
    $promotionQuery = Promotion::where('user_id', '!=', $userId)
        ->with('category');

    // 🔍 Search
    if ($search = $request->input('search')) {
        $promotionQuery->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhereHas('category', fn($cat) =>
              $cat->where('name', 'like', "%{$search}%")
              );
        });
    }

    // 📍 Location filter
    if ($request->filled('location')) {
        $promotionQuery->where('state', $request->location);
    }

    // 🔽 Sorting logic
    switch ($request->get('sort')) {
        case 'featured':
            $promotionQuery->where('featured', true);
            break;
        case 'verified':
            $promotionQuery->where('verified', true);
            break;
        case 'recent':
        default:
            $promotionQuery->latest();
            break;
    }

    /*
    |--------------------------------------------------------------------------
    | SAME LOGIC FOR GROUP PROMOTIONS
    |--------------------------------------------------------------------------
    */
    $groupQuery = GroupPromotion::where('user_id', '!=', $userId)
        ->with('category');

    // 🔍 Search
    if ($search) {
        $groupQuery->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhereHas('category', fn($cat) =>
                  $cat->where('name', 'like', "%{$search}%")
              );
        });
    }

    // 📍 Location filter
    if ($request->filled('location')) {
        $groupQuery->where('state', $request->location);
    }


    /*
    |--------------------------------------------------------------------------
    | PAGINATION
    |--------------------------------------------------------------------------
    */
    $promotions = $promotionQuery->paginate(12)->appends($request->query());
    $groupPromotions = $groupQuery->paginate(12)->appends($request->query());

    $wallet = Auth::check() ? Auth::user()->wallet : null;

    return view('explore', compact(
        'categories',
        'promotions',
        'groupPromotions',
        'locations',
        'wallet',
        'savedIds'
    ));
}


// 👇 Add this new method
    public function showPromotion($slug)
    {
        $promotion = Promotion::where('slug', $slug)
            ->with('category')
            ->firstOrFail();

        $relatedPromotions = Promotion::where('category_id', $promotion->category_id)
            ->where('id', '!=', $promotion->id)
            ->take(4)
            ->get();

$slug = $promotion->slug;


        return view('show', compact('promotion', 'relatedPromotions', 'slug' ));
    }

}
