<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Promotion;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('index', compact('categories'));
    }

   public function show($slug, Request $request)

    {
        $categories = Category::where('slug', $slug)->firstOrFail();

        // Get promotions related to this category (assuming you have relation)
        $promotions = Promotion::where('category_id', $categories->id)
            ->latest()
            ->paginate(12);
    $categories = Category::withCount('promotions')->get();

    // Get unique states directly from promotions
    $locations = Promotion::select('state')
        ->distinct()
        ->whereNotNull('state')
        ->orderBy('state', 'asc')
        ->get();

    // Base query for promotions
    $query = Promotion::query();

    // 🔍 Search functionality
    if ($search = $request->input('search')) {
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhereHas('category', function ($cat) use ($search) {
                  $cat->where('name', 'like', "%{$search}%");
              });
        });
    }

    // Apply location filter
    if ($request->filled('location')) {
        $query->where('state', $request->location);
    }

    // Apply sorting filter
    switch ($request->get('sort')) {
        case 'featured':
            $query->where('featured', true);
            break;
        case 'verified':
            $query->where('verified', true);
            break;
        case 'recent':
        default:
            $query->latest();
            break;
    }

    $wallet = Auth::check() ? Auth::user()->wallet : null;


    // Fetch promotions with pagination


        return view('categories.show', compact('categories', 'promotions', 'locations', 'wallet'));
    }

public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'icon' => 'nullable|string|max:255',
        'description' => 'nullable|string',
    ]);

    $validated['slug'] = Str::slug($validated['name']);

    Category::create($validated);

    return redirect()->back()->with('success', 'Category added successfully!');
}



}

