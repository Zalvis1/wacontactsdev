<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grouppromotion;
use App\Models\Category;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GroupPromotionController extends Controller
{
    /**
     * Display a listing of the group promotions.
     */
    public function index()
    {
        $grouppromotions = Grouppromotion::with(['category', 'location'])
            ->latest()
            ->paginate(10);

        return view('admin.grouppromotions.index', compact('grouppromotions'));
    }

    /**
     * Show the form for creating a new group promotion.
     */
    public function create()
    {
        $categories = Category::all();
        $locations = Location::all();

        return view('admin.grouppromotions.create', compact('categories', 'locations'));
    }

    /**
     * Store a newly created group promotion in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'location_id' => 'nullable|exists:locations,id',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'status' => 'required|string|in:active,inactive',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Handle file upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('uploads', 'public');
        }

        Grouppromotion::create($validated);

        return redirect()->route('admin.grouppromotions.index')
            ->with('success', 'Group Promotion created successfully!');
    }

    /**
     * Show the form for editing the specified group promotion.
     */
    public function edit(Grouppromotion $grouppromotion)
    {
        $categories = Category::all();
        $locations = Location::all();

        return view('admin.grouppromotions.edit', compact('grouppromotion', 'categories', 'locations'));
    }

    /**
     * Update the specified group promotion in storage.
     */
    public function update(Request $request, Grouppromotion $grouppromotion)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'location_id' => 'nullable|exists:locations,id',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'status' => 'required|string|in:active,inactive',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Handle new image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($grouppromotion->image && Storage::disk('public')->exists($grouppromotion->image)) {
                Storage::disk('public')->delete($grouppromotion->image);
            }

            $validated['image'] = $request->file('image')->store('uploads', 'public');
        }

        $grouppromotion->update($validated);

        return redirect()->route('admin.grouppromotions.index')
            ->with('success', 'Group Promotion updated successfully!');
    }

    /**
     * Remove the specified group promotion from storage.
     */
    public function destroy(Grouppromotion $grouppromotion)
    {
        // Delete image if exists
        if ($grouppromotion->image && Storage::disk('public')->exists($grouppromotion->image)) {
            Storage::disk('public')->delete($grouppromotion->image);
        }

        $grouppromotion->delete();

        return redirect()->route('admin.grouppromotions.index')
            ->with('success', 'Group Promotion deleted successfully!');
    }
}
