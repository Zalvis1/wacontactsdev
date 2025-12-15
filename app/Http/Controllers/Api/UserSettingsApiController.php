<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserSettingsApiController extends Controller
{
    public function show(Request $request)
    {
        return response()->json([
            'settings' => $request->user()->settings ?? []
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'language'        => ['nullable', 'string'],
            'theme'           => ['nullable', 'string', 'in:light,dark,system'],
            'notifications'   => ['nullable', 'boolean'],
        ]);

        $user = $request->user();

        // Merge with existing settings
        $settings = array_merge($user->settings ?? [], $request->only([
            'language', 'theme', 'notifications'
        ]));

        // Save (ensure your User table has a JSON column "settings")
        $user->update([
            'settings' => $settings
        ]);

        return response()->json([
            'message'   => 'Settings updated successfully.',
            'settings'  => $settings
        ]);
    }
}
