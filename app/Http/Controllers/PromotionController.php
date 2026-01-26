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
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail; // Import the Mail facade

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

    function cleanupPendingPromotionImage()
    {
        if ($tempPath = session('pending_promotion.image')) {
            if (Storage::disk('public')->exists($tempPath)) {
                Storage::disk('public')->delete($tempPath);
            }

            session()->forget('pending_promotion.image');
        }
    }

    public function sendEmail($promotionId, $type = 'normal')
    {
        if ($type === 'group') {
            $promotion = Grouppromotion::find($promotionId);

            if ($promotion) {
                Mail::to('daraesinwang@gmail.com')
                    ->queue(new \App\Mail\GrouppromotionMail($promotion));
            }
        } else {
            $promotion = Promotion::find($promotionId);

            if ($promotion) {
                Mail::to('daraesinwang@gmail.com')
                    ->queue(new \App\Mail\PromotionMail($promotion));
            }
        }
    }


    /**
     * 🟩 Store Normal Promotion
     */
    private function storeNormalPromotion(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'plan'        => 'required|in:basic,featured,premium',
            'duration'    => 'required|string|in:6 hours,12 hours,24 hours,48 hours,72 hours,120 hours,30 days',
            'images'      => 'nullable|image|max:2048', // ONE image
            'price'       => 'nullable|numeric',
            'phone'       => 'required|string',
        ]);

        $user = Auth::user();

        if (!$user->wallet) {
            return back()->with('error', 'Wallet not found. Please contact support.');
        }

        $wallet   = $user->wallet;
        $plan     = $request->plan;
        $duration = $request->duration;
        $price    = $request->price ?? 0;

        // Calculate promotion charge
        [$amount, $expiresAt] = $user->calculatePromotionCharge($plan, $duration);

        /*
    |--------------------------------------------------------------------------
    | INSUFFICIENT BALANCE → STORE PENDING PROMOTION
    |--------------------------------------------------------------------------
    */
        if ($wallet->balance < $amount) {
            $shortfall   = $amount - $wallet->balance;
            $pendingData = $request->except('images');

            // Store ONE image temporarily if uploaded
            $tempImage = null;

            if ($request->hasFile('images')) {
                // Store in temp/promotions on the PUBLIC disk
                $tempImage = $request->file('images')->store('temp/promotions', 'public');
            }


            session([
                'pending_promotion' => [
                    'type'  => 'normal',
                    'data'  => $pendingData,
                    'image' => $tempImage, // singular
                ],
                'shortfall'     => $shortfall,
                'payment_state' => 'awaiting_payment',
            ]);

            return back()->with(
                'error',
                'Insufficient balance. Please fund your wallet with ₦' . number_format($shortfall) . ' to proceed.'
            );
        }

        /*
    |--------------------------------------------------------------------------
    | DETERMINE IMAGE SOURCE
    |--------------------------------------------------------------------------
    */
        $image = 'wacontacts.webp'; // default

        // Resume flow (temp image exists)
        if (session('pending_promotion.image')) {
            $tempPath = session('pending_promotion.image');

            if (Storage::exists($tempPath)) {
                $image = $tempPath; // still temp for now
            }

            // Normal flow (fresh upload)
        } elseif ($request->hasFile('images')) {
            $image = $request->file('images')->store('', 'public');
            $filepath = 'uploads/' . $image;
            $image = $filepath;
        }


        DB::beginTransaction();

        try {
            // Deduct wallet
            if ($amount > 0) {
                $wallet->decrement('balance', $amount);
            }

            // CREATE PROMOTION (capture instance!)
            $promotion = Promotion::create([
                'user_id'     => $user->id,
                'category_id' => $request->category_id,
                'name'        => $request->name,
                'slug'        => Str::slug($request->name) . '-' . uniqid(),
                'phone'       => $request->phone,
                'description' => $request->description,
                'gender'      => $request->gender ?? 'unspecified',
                'state'       => $request->location,
                'tags'        => collect(explode(',', $request->tags))
                    ->map(fn($t) => trim($t))
                    ->filter()
                    ->join(', '),
                'plan'        => $plan,
                'amount'      => $amount,
                'price'       => $price,
                'duration'    => $duration,
                'image'       => $image, // temp OR final
                'featured'    => false,
                'verified'    => false,
                'status'      => 'active',
                'is_active'   => true,
                'expires_at'  => $expiresAt,
            ]);

            $this->sendEmail($promotion->id); // Send email after promotion creation
            // Update user plan if needed
            if ($plan !== 'basic' && ($plan !== $user->plan_tier || !$user->hasActivePlan())) {
                $user->update([
                    'plan_tier'       => $plan,
                    'plan_expires_at' => $expiresAt,
                ]);
            }

            DB::commit();

            /*
        |--------------------------------------------------------------------------
        | MOVE TEMP IMAGE → uploads/
        |--------------------------------------------------------------------------
        */
            if ($tempPath = session('pending_promotion.image')) {
                if (Storage::disk('public')->exists($tempPath)) {
                    $filename = basename($tempPath); // get abc123.jpg
                    $finalPath = 'uploads/' . $filename;

                    Storage::disk('public')->move($tempPath, $finalPath);

                    $promotion->update([
                        'image' => $finalPath,
                    ]);
                }
            }


            // CLEANUP SESSION
            session()->forget([
                'pending_promotion',
                'shortfall',
                'payment_state',
            ]);

            return redirect()
                ->route('home')
                ->with('success', 'Promotion created successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Normal Promotion creation failed', [
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Could not create promotion.');
        }
    }


    /**
     * 🟦 Store Group Promotion
     */
    private function storeGroupPromotion(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'link'        => 'required|url',
            'plan'        => 'required|in:basic,featured,premium',
            'duration'    => 'required|string|in:6 hours,12 hours,24 hours,48 hours,72 hours,120 hours,30 days',
            'price'       => 'nullable|numeric',
            'images'      => 'nullable|image|max:2048', // ONE image
        ]);

        $user   = Auth::user();
        $wallet = $user->wallet;

        if (!$wallet) {
            return back()->with('error', 'Wallet not found.');
        }

        $plan     = $request->plan;
        $duration = $request->duration;
        $price    = $request->price ?? 0;

        // 🧠 Use helper
        [$amount, $expiresAt] = $user->calculatePromotionCharge($plan, $duration);

        /*
    |--------------------------------------------------------------------------
    | INSUFFICIENT BALANCE → STORE PENDING PROMOTION
    |--------------------------------------------------------------------------
    */
        if ($wallet->balance < $amount) {
            $shortfall   = $amount - $wallet->balance;
            $pendingData = $request->except('images');

            // Store ONE image temporarily if uploaded
            $tempImage = null;

            if ($request->hasFile('images')) {
                // Store in temp/promotions on the PUBLIC disk
                $tempImage = $request->file('images')->store('temp/grouppromotions', 'public');
            }

            session([
                'pending_promotion' => [
                    'type'  => 'group',
                    'data'  => $pendingData,
                    'image' => $tempImage,
                ],
                'shortfall'     => $shortfall,
                'payment_state' => 'awaiting_payment',
            ]);

            return back()->with(
                'error',
                'Insufficient balance. Please fund your wallet with ₦' . number_format($shortfall) . ' to proceed.'
            );
        }

        /*
    |--------------------------------------------------------------------------
    | DETERMINE IMAGE SOURCE
    |--------------------------------------------------------------------------
    */
        $image = 'wacontacts.webp'; // default

        // Resume flow
        if (session('pending_promotion.image')) {
            $tempPath = session('pending_promotion.image');

            if (Storage::exists($tempPath)) {
                $image = $tempPath;
            }

            // Normal flow
        } elseif ($request->hasFile('images')) {
            $image = $request->file('images')->store('', 'public');
            $filepath = 'uploads/' . $image;
            $image = $filepath;
        }

        DB::beginTransaction();

        try {
            // Deduct wallet
            if ($amount > 0) {
                $wallet->decrement('balance', $amount);
            }

            // CREATE GROUP PROMOTION (capture instance!)
            $groupPromotion = Grouppromotion::create([
                'user_id'     => $user->id,
                'name'        => $request->name,
                'category_id' => $request->category_id,
                'slug'        => Str::slug($request->name) . '-' . uniqid(),
                'description' => $request->description,
                'tags'        => collect(explode(',', $request->tags))
                    ->map(fn($t) => trim($t))
                    ->filter()
                    ->join(', '),
                'link'        => $request->link,
                'image'       => $image, // temp OR final
                'gender'      => $request->gender ?? 'unspecified',
                'state'       => $request->location,
                'plan'        => $plan,
                'duration'    => $duration,
                'amount'      => $amount,
                'price'       => $price,
                'status'      => 'active',
                'is_active'   => true,
                'expires_at'  => $expiresAt,
            ]);

            $this->sendEmail($groupPromotion->id); // Send email after promotion creation

            // Update user plan if needed
            if ($plan !== 'basic' && ($plan !== $user->plan_tier || !$user->hasActivePlan())) {
                $user->update([
                    'plan_tier'       => $plan,
                    'plan_expires_at' => $expiresAt,
                ]);
            }

            DB::commit();

            /*
        |--------------------------------------------------------------------------
        | MOVE TEMP IMAGE → uploads/
        |--------------------------------------------------------------------------
        */
            if ($tempPath = session('pending_promotion.image')) {
                if (Storage::disk('public')->exists($tempPath)) {
                    $filename = basename($tempPath); // get abc123.jpg
                    $finalPath = 'uploads/' . $filename;

                    Storage::disk('public')->move($tempPath, $finalPath);

                    $groupPromotion->update([
                        'image' => $finalPath,
                    ]);
                }
            }


            // CLEANUP SESSION
            session()->forget([
                'pending_promotion',
                'shortfall',
                'payment_state',
            ]);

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
                ->with('error', 'Failed to create group promotion.');
        }
    }


    /**
     * Resume pending promotion after payment
     */

    public function resume(Request $request)
    {
        $pending = session('pending_promotion');

        if (!$pending || session('payment_state') !== 'paid') {
            return redirect()
                ->route('promotions.create')
                ->with('error', 'No pending promotion to resume.');
        }

        // Rebuild request with stored data
        $resumeRequest = Request::create(
            '',
            'POST',
            $pending['data']
        );

        // Attach authenticated user
        $resumeRequest->setUserResolver(fn() => auth()->user());

        // Call correct store method
        $response = $pending['type'] === 'group'
            ? $this->storeGroupPromotion($resumeRequest)
            : $this->storeNormalPromotion($resumeRequest);

        // Cleanup session AFTER successful creation
        session()->forget([
            'pending_promotion',
            'payment_state',
        ]);

        return $response;
    }


    public function cancelResume()
    {

        $this->cleanupPendingPromotionImage();

        session()->forget([
            'pending_promotion',
            'shortfall',
            'payment_state',
        ]);

        return redirect()
            ->route('promotions.index')
            ->with('info', 'Promotion setup cancelled. You can start again anytime.');
    }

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
