<?php

namespace App\Http\Controllers;

use App\Http\Requests\PromotionStoreRequest;
use App\Models\Promotion;
use App\Models\wallet; // Import the wallet model
use App\Models\Transaction; // Import the transaction model
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail; // Import the Mail facade

class AdvertController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
    {
        $categories = Category::all();
        return view('pages.promotion.createads', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    }
    
    public function sendEmail($promotionId)
    {
        $promotion = Promotion::find($promotionId);
        if ($promotion) {
            $email = 'daraesinwang@gmail.com'; // Replace with the actual recipient's email
            Mail::to($email)->queue(new \App\Mail\PromotionMail($promotion));
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PromotionStoreRequest $request)
    {
        $promotion = new Promotion();

        if ($request->hasFile('image')) {
            // Store image
            $image = $request->file('image');
            $filename = $image->store('', 'public');
            $filepath = 'uploads/' . $filename;
            $promotion->image = $filepath;
        }

        $promotion->user_id = Auth::id(); // Store the authenticated user's ID
        $promotion->name = $request->name;
        $promotion->phone = $request->phone;
        $promotion->description = $request->description;
        $promotion->gender = $request->gender;
        $promotion->state = $request->state;
        $promotion->duration = $request->duration;

        // Calculate the expiration time based on the current time and the duration in hours
        $promotion->expires_at = now()->addHours($this->getexpires_atDuration($request->duration));  // assuming the duration is in hours
        $promotion->save();

        // Deduct points from the user's wallet
        $this->sendEmail($promotion->id); // Send email after promotion creation
        $userWallet = wallet::where('user_id', Auth::id())->first();
        $pointsToDeduct = $this->getPointsForDuration($request->duration); // Method to get points based on duration

        if ($userWallet && $userWallet->deductPoints($pointsToDeduct)) {
            // Record the transaction
            Transaction::create([
                'user_id' => Auth::id(),
                'amount' => $pointsToDeduct,
                'transaction_type' => 'debit',
                'description' => 'Promotion created: ' . $promotion->name,
                'status' => 'successfull' // Assuming the transaction is successful
            ]);

            $promotion->save();
            return redirect()->route('home')->with('success', 'Promotion created successfully!');
        } else {
            return redirect()->back()->with('error', 'Not enough points in your wallet.');
        }
    }

    private function getPointsForDuration($duration)
    {
        switch ($duration) {
            case '6 hours':
                return 1000;
            case '12 hours':
                return 1500;
            case '24 hours':
                return 3000;
            case '48 hours':
                return 6000;
            case '72 hours':
                return 9000;
            case '120 hours':
                return 12000;
            default:
                return 0;
        }
    }
    private function getexpires_atDuration($expires_at)
    {
        switch ($expires_at) {
            case '6 hours':
                return 6;
            case '12 hours':
                return 12;
            case '24 hours':
                return 24;
            case '48 hours':
                return 48;
            case '72 hours':
                return 72;
            case '120 hours':
                return 120;
            default:
                return 0;
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $promotion = Promotion::findOrFail($id);
        return view('pages.promotion.editads', compact('promotion'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $promotion = Promotion::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = $image->store('', 'public');
            $filepath = 'uploads/' . $filename;
            $promotion->image = $filepath;
        }

        $promotion->name = $request->name;
        $promotion->phone = $request->phone;
        $promotion->description = $request->description;
        $promotion->save();

        return redirect()->route('ads')->with('success', 'Promotion updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $promotion = Promotion::findOrFail($id);
        $promotion->delete();

        return redirect()->route('ads')->with('success', 'Promotion deleted successfully!');
    }
}
