<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SavedPromotionController extends Controller
{
    public function toggle(Request $request)
{
    $request->validate([
        'promotion_id' => ['required', 'integer', 'exists:promotions,id'],
    ]);

    $user = $request->user();

    if (!$user) {
        return response()->json(['message' => 'Unauthenticated'], 401);
    }

    $result = $user->savedPromotions()->toggle($request->promotion_id);

    return response()->json([
        'saved' => !empty($result['attached']),
        'promotion_id' => (int) $request->promotion_id,
    ]);
}

    public function index()
    {
        $promotions = auth()->user()
            ->savedPromotions()
            ->latest()
            ->paginate(12);

        return view('promotions.saved', compact('promotions'));
    }
}
