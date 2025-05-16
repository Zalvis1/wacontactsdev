<?php

namespace App\Http\Controllers;

use App\Http\Requests\GroupPromotionRequest;
use App\Models\Grouppromotion;
use App\Models\wallet; // Import the wallet model
use App\Models\Transaction; // Import the transaction model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail; // Import the Mail facade


class GroupAdvertController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}
    
    public function sendEmail($promotionId)
    {
        $promotion = Grouppromotion::find($promotionId);
        if ($promotion) {
            $email = 'daraesinwang@gmail.com'; // Replace with the actual recipient's email
            Mail::to($email)->queue(new \App\Mail\GrouppromotionMail($promotion));
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GroupPromotionRequest $request)
    {
        $promotion = new Grouppromotion();

        if ($request->hasFile('image')) {
            // Store image
            $image = $request->file('image');
            $filename = $image->store('', 'public');
            $filepath = 'uploads/' . $filename;
            $promotion->image = $filepath;
        }

        $promotion->user_id = Auth::id(); // Store the authenticated user's ID
        $promotion->name = $request->name;
        $promotion->description = $request->description;
        $promotion->link = $request->link;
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
    
public function joinGroup(Request $request)
    {
        $request->validate([
            'grouppromotion_id' => 'required|exists:grouppromotions,id',
        ]);

        // Check if the user has already joined the group
        if (!DB::table('promotion_group')->where('grouppromotion_id', $request->grouppromotion_id)->where('user_id', Auth::id())->exists()) {
            // Create an entry in the pivot table
            DB::table('promotion_group')->insert([
                'grouppromotion_id' => $request->grouppromotion_id,
                'user_id' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Update the user's wallet
            $wallet = wallet::where('user_id', Auth::id())->first();
            if ($wallet) {
                $wallet->balance += 20; // Add 10 to the wallet balance
                $wallet->save();
            }
            
                // Redirect to the external link
             return redirect($request->input('external_link'));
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
