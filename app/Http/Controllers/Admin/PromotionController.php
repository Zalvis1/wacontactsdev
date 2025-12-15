<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use App\Models\Category;
use App\Models\Location;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PromotionController extends Controller
{
    /** 
     * Display a listing of promotions
     */
    public function index()
    {
        $promotions = Promotion::with(['category', 'location'])->paginate(10);
        return view('admin.promotions.index', compact('promotions'));
    }

    /**
     * Show the form for creating a new promotion
     */
    public function create()
    {
        $categories = Category::all();
        $locations = Location::all();

        return view('admin.promotions.create', compact('categories', 'locations'));
    }

    /**
     * Store a newly created promotion in storage
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'nullable|exists:locations,id',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'price' => 'nullable|numeric|min:0',
            'gender' => 'nullable|string|max:20',
            'state' => 'nullable|string|max:100',
            'duration' => 'nullable|string|max:50',
            'status' => 'required|string|max:50',
            'expires_at' => 'nullable|date',
        ]);

        // Generate a slug for this promotion
        $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(8);

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = 'uploads/' . $request->file('image')->store('', 'public');
        } else {
            $validated['image'] = 'assets/images/wacontacts.webp'; // fallback default
        }

        // Create promotion
        Promotion::create($validated);

        return redirect()->route('admin.promotions.index')
            ->with('success', 'Promotion created successfully!');
    }

    /**
     * Show the form for editing the specified promotion
     */
    public function edit(Promotion $promotion)
    {
        $categories = Category::all();
        $locations = Location::all();

        return view('admin.promotions.edit', compact('promotion', 'categories', 'locations'));
    }

    /**
     * Update the specified promotion in storage
     */
    public function update(Request $request, Promotion $promotion)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'location_id' => 'nullable|string',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'status' => 'required|string|max:50',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Handle image upload if a new one is provided
        if ($request->hasFile('image')) {
            // Optionally delete the old image (if it's not the default one)
            if ($promotion->image && !str_contains($promotion->image, 'assets/images/wacontacts.webp')) {
                Storage::disk('public')->delete(str_replace('uploads/', '', $promotion->image));
            }

            $validated['image'] = 'uploads/' . $request->file('image')->store('', 'public');
        }

        // Update the promotion
        $promotion->update($validated);

        return redirect()->route('admin.promotions.edit', $promotion->id)
            ->with('success', 'Promotion updated successfully!');
    }

    /**
     * Remove the specified promotion from storage
     */
    public function destroy(Promotion $promotion)
    {
        // Delete associated image (if not default)
        if ($promotion->image && !str_contains($promotion->image, 'assets/images/wacontacts.webp')) {
            Storage::disk('public')->delete(str_replace('uploads/', '', $promotion->image));
        }

        $promotion->delete();

        return redirect()->route('admin.promotions.index')
            ->with('success', 'Promotion deleted successfully!');
    }
}
