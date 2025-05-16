<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\wallet; // Import the wallet model
use App\Models\Promotion; // Import the pronotion model
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PromotionStoreRequest extends FormRequest
{
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    // Remove spaces, parentheses, dashes, etc.
                    $formattedPhone = preg_replace('/[^\d+]/', '', $value);

                    // Ensure it starts with "+"
                    if (!preg_match('/^\+/', $formattedPhone)) {
                        $formattedPhone = '+234' . ltrim($formattedPhone, '0');
                    }

                    // Validate length after cleanup (7-15 digits)
                    if (!preg_match('/^\+\d{7,15}$/', $formattedPhone)) {
                        $fail('The phone number format is invalid.');
                    }
                }
            ],
            'description' => 'required|string',
            'gender' => 'required|string',
            'state' => 'required|string',
            'duration' => 'required|string',
            'image' => 'nullable|image|max:2048', // Optional image validation
        ];
    }

    public function validateResolved()
    {
        parent::validateResolved();

        // Check if the user has enough points
        $userWallet = wallet::where('user_id', Auth::id())->first();
        $pointsToDeduct = $this->getPointsForDuration($this->duration);

        if ($userWallet && $userWallet->balance < $pointsToDeduct) {
            throw ValidationException::withMessages([
                'points' => ['Not enough points in your wallet.'],
            ]);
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
}
