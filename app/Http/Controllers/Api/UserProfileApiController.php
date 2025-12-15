<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserProfileApiController extends Controller
{
    public function show(Request $request)
    {
        return response()->json([
            'user' => $request->user()
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'fullname'        => ['nullable', 'string', 'max:255'],
            'gender'          => ['nullable', 'string'],
            'state'           => ['nullable', 'string'],
            'profile_picture' => ['nullable', 'string'], // or image upload later
        ]);

        $user = $request->user();

        $user->update([
            'fullname'        => $request->fullname ?? $user->fullname,
            'gender'          => $request->gender ?? $user->gender,
            'state'           => $request->state ?? $user->state,
            'profile_picture' => $request->profile_picture ?? $user->profile_picture,
        ]);

        return response()->json([
            'message' => 'Profile updated successfully.',
            'user'    => $user
        ]);
    }

}
