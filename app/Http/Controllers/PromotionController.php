<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Promotion;
use App\Models\Grouppromotion;

class PromotionController extends Controller
{
    /**
     * Handle both normal and group promotions.
     */
    public function store(Request $request)
    {
        try {
            $type = $request->input('promotion_type', 'normal');

            return $type === 'group'
                ? $this->storeGroupPromotion($request)
                : $this->storeNormalPromotion($request);

        } catch (\Throwable $e) {
            Log::error('Promotion store error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    /**
     * 🟩 Store Normal Promotion
     */
    private function storeNormalPromotion(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'plan' => 'required|in:basic,featured,premium',
            'duration' => 'required|string',
            'images' => 'image|max:2048',
            'price' => 'nullable|numeric',
            'phone' => 'required|string',
        ]);

        $user = Auth::user();

        if (!$user->wallet) {
            return back()->with('error', 'Wallet not found. Please contact support.');
        }

        $plan = $request->plan;
        $duration = $request->duration;
        $wallet = $user->wallet;
        $price = $request->price ?? 0;

        // 🧠 Use helper from User model
        [$amount, $expiresAt] = $user->calculatePromotionCharge($plan, $duration);

        if ($wallet->balance < $amount) {
            return back()->with('error', 'Insufficient balance. Please fund your wallet.');
        }

        $image = $request->hasFile('images')
    ? 'uploads/' . $request->file('images')->store('', 'public')
    : 'assets/images/wacontacts.webp';



        DB::beginTransaction();
        try {
            if ($amount > 0) {
                $wallet->decrement('balance', $amount);
            }

            Promotion::create([
                'user_id' => $user->id,
                'category_id' => $request->category_id,
                'name' => $request->name,
                'slug' => Str::slug($request->name ?? 'promotion') . '-' . uniqid(),
                'phone' => $request->phone,
                'description' => $request->description,
                'gender' => $request->gender ?? 'unspecified',
                'state' => $request->location,
                'tags' => collect(explode(',', $request->tags))
                    ->map(fn($t) => trim($t))
                    ->filter()
                    ->join(', '),
                'plan' => $plan,
                'amount' => $amount,
                'price' => $price,
                'duration' => $duration,
                'image' => $image,
                'featured' => false,
                'verified' => false,
                'status' => 'active',
                'is_active' => true,
                'expires_at' => $expiresAt,
            ]);

            // 🔁 Update plan if user upgrades or renews
            if ($plan !== 'basic' && ($plan !== $user->plan_tier || !$user->hasActivePlan())) {
                $user->update([
                    'plan_tier' => $plan,
                    'plan_expires_at' => $expiresAt,
                ]);
            }

            DB::commit();

            return redirect()
                ->route('home')
                ->with('success', 'Promotion created successfully.');

        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Normal Promotion creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Could not create promotion: ' . $e->getMessage());
        }
    }

    /**
     * 🟦 Store Group Promotion
     */
    private function storeGroupPromotion(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'link' => 'required|url',
            'plan' => 'required|in:basic,featured,premium',
            'duration' => 'required|string',
            'price' => 'nullable|numeric',
            'images' => 'image|max:2048',
        ]);

        $user = Auth::user();
        $wallet = $user->wallet;

        if (!$wallet) {
            return back()->with('error', 'Wallet not found.');
        }

        $plan = $request->plan;
        $duration = $request->duration;
        $price = $request->price ?? 0;

        // 🧠 Use helper again
        [$amount, $expiresAt] = $user->calculatePromotionCharge($plan, $duration);

        if ($wallet->balance < $amount) {
            return back()->with('error', 'Insufficient balance. Please fund your wallet.');
        }

       if ($request->hasFile('images')) {
    $image = 'uploads/' . $request->file('images')->store('', 'public');
}

        DB::beginTransaction();
        try {
            if ($amount > 0) {
                $wallet->decrement('balance', $amount);
            }

            Grouppromotion::create([
                'user_id' => $user->id,
                'name' => $request->name,
                'category_id' => $request->category_id,
                'slug' => Str::slug($request->name) . '-' . uniqid(),
                'description' => $request->description,
                'tags' => collect(explode(',', $request->tags))
                    ->map(fn($t) => trim($t))
                    ->filter()
                    ->join(', '),
                'link' => $request->link,
                'image' => $image,
                'gender' => $request->gender ?? 'unspecified',
                'state' => $request->location,
                'plan' => $plan,
                'duration' => $duration,
                'amount' => $amount,
                'price' => $price,
                'status' => 'active',
                'is_active' => true,
                'expires_at' => $expiresAt,
            ]);

            if ($plan !== 'basic' && ($plan !== $user->plan_tier || !$user->hasActivePlan())) {
                $user->update([
                    'plan_tier' => $plan,
                    'plan_expires_at' => $expiresAt,
                ]);
            }

            DB::commit();

            return redirect()
                ->route('home')
                ->with('success', 'Group promotion created successfully.');

        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Group Promotion creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Failed to create group promotion: ' . $e->getMessage());
        }
    }

    /**
     * 🟨 Show Promotion Details
     */
    // public function show($slug)
    // {
    //     $promotion = Promotion::where('slug', $slug)->firstOrFail();
    //     $grouppromotion = Grouppromotion::where('slug', $slug)->firstOrFail();

    //     $relatedPromotions = Promotion::where('category_id', $promotion->category_id)
    //         ->where('id', '!=', $promotion->id)
    //         ->take(4)
    //         ->get();

    //     return view('promotions.show', compact('promotion', 'grouppromotion',  'relatedPromotions'));
    // }
    
     public function show($slug)
    {
        // Try to find a regular promotion first
        $promotion = Promotion::where('slug', $slug)->with(['category', 'location'])->first();

        // If not found, try group promotion
        $groupPromotion = $promotion ? null : Grouppromotion::where('slug', $slug)->with(['category', 'location'])->first();

        // If neither found, abort 404
        if (!$promotion && !$groupPromotion) {
            abort(404, 'Promotion not found.');
        }

        // Get related promotions (optional)
        $relatedPromotions = $promotion 
            ? Promotion::where('category_id', $promotion->category_id)->where('id', '!=', $promotion->id)->take(4)->get()
            : Grouppromotion::where('category_id', $groupPromotion->category_id)->where('id', '!=', $groupPromotion->id)->take(4)->get();

        // Pass both variables to Blade
        return view('promotions.show', compact('promotion', 'groupPromotion', 'relatedPromotions'));
    }
}
