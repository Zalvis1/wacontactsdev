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
        $category = Category::where('slug', $slug)->firstOrFail();

        $categories = Category::withCount('promotions')->get();

        $locations = Promotion::select('state')
            ->distinct()
            ->whereNotNull('state')
            ->orderBy('state')
            ->get();

        $query = Promotion::where('category_id', $category->id);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('location')) {
            $query->where('state', $request->location);
        }

        match ($request->get('sort')) {
            'featured' => $query->where('featured', true),
            'verified' => $query->where('verified', true),
            default => $query->latest(),
        };

        $promotions = $query->paginate(12);

        return view('categories.show', compact(
            'category',
            'categories',
            'promotions',
            'locations'
        ));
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
