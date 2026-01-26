<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserSettingsApiController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'message' => 'Settings retrieved successfully.',
            'data' => [
                'settings' => $user->settings ?? $this->getDefaultSettings(),
                'account_type' => $user->account_type ?? 'buyer'
            ]
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'language'        => ['nullable', 'string', 'max:10'],
            'theme'           => ['nullable', 'string', 'in:light,dark,system'],
            'notifications'   => ['nullable', 'boolean'],
            'email_notifications' => ['nullable', 'boolean'],
            'push_notifications' => ['nullable', 'boolean'],
            'account_type'    => ['nullable', 'string', 'in:buyer,seller'],
        ]);

        $user = $request->user();

        // Handle account_type separately (stored in user table)
        if ($request->has('account_type')) {
            $user->update(['account_type' => $request->account_type]);
        }

        // Merge with existing settings
        $settings = array_merge($user->settings ?? $this->getDefaultSettings(), $request->only([
            'language',
            'theme',
            'notifications',
            'email_notifications',
            'push_notifications'
        ]));

        // Save settings
        $user->update(['settings' => $settings]);

        Log::info('User settings updated', ['user_id' => $user->id, 'settings' => $settings]);

        return response()->json([
            'success' => true,
            'message' => 'Settings updated successfully.',
            'data' => [
                'settings' => $settings,
                'account_type' => $user->account_type
            ]
        ]);
    }

    public function reset(Request $request)
    {
        $user = $request->user();

        $user->update([
            'settings' => $this->getDefaultSettings(),
            'account_type' => 'buyer' // default account type
        ]);

        return response()->json([
            'message'   => 'Settings reset to defaults successfully.',
            'settings'  => $this->getDefaultSettings(),
            'account_type' => 'buyer'
        ]);
    }

    private function getDefaultSettings()
    {
        return [
            'language' => 'en',
            'theme' => 'system',
            'notifications' => true,
            'email_notifications' => true,
            'push_notifications' => true,
        ];
    }
}
