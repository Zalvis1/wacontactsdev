<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\wallet; // Import the wallet model
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class GroupPromotionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'link' => 'required|string|regex:/^https:\/\/chat\.whatsapp\.com/',
            'description' => 'nullable|string',
            'gender' => 'required|string',
            'state' => 'required|string',
            'duration' => 'required|string',
            'image' => 'required|image|max:2048',
        ];
    }
    public function messages()
    {
        return [
            'link.regex' => 'The URL must start with "https://chat.whatsapp.com".',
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
