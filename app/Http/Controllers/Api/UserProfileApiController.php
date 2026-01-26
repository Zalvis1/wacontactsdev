<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;

class UserProfileApiController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'message' => 'Profile retrieved successfully.',
            'data' => [
                'profile' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'fullname' => $user->fullname,
                    'gender' => $user->gender,
                    'state' => $user->state,
                    'profile_picture' => $user->profile_picture,
                    'account_type' => $user->account_type,
                    'is_verified' => $user->is_verified,
                    'is_featured' => $user->is_featured,
                    'plan_tier' => $user->plan_tier,
                    'plan_expires_at' => $user->plan_expires_at,
                    'created_at' => $user->created_at,
                    'updated_at' => $user->updated_at,
                ]
            ]
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'username'        => ['nullable', 'string', 'max:255', 'unique:users,username,' . $user->id],
            'email'           => ['nullable', 'email', 'unique:users,email,' . $user->id],
            'phone'           => ['nullable', 'string'],
            'fullname'        => ['nullable', 'string', 'max:255'],
            'gender'          => ['nullable', 'string'],
            'state'           => ['nullable', 'string'],
            'account_type'    => ['nullable', 'string', 'in:buyer,seller'],
            'profile_picture' => ['nullable', 'string'], // or image upload later
            'bio'             => ['nullable', 'string', 'max:500'],
        ]);

        $user->update($request->only([
            'username',
            'email',
            'phone',
            'fullname',
            'gender',
            'state',
            'account_type',
            'profile_picture'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully.',
            'data' => [
                'profile' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'fullname' => $user->fullname,
                    'gender' => $user->gender,
                    'state' => $user->state,
                    'profile_picture' => $user->profile_picture,
                    'account_type' => $user->account_type,
                    'is_verified' => $user->is_verified,
                    'is_featured' => $user->is_featured,
                    'plan_tier' => $user->plan_tier,
                    'plan_expires_at' => $user->plan_expires_at,
                    'created_at' => $user->created_at,
                    'updated_at' => $user->updated_at,
                ]
            ]
        ]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = $request->user();

        // Verify current password
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'message' => 'Current password is incorrect.',
            ], 422);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        Log::info('User password updated', ['user_id' => $user->id]);

        return response()->json([
            'success' => true,
            'message' => 'Password updated successfully.',
        ]);
    }
}
