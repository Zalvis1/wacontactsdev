<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'description',
        'image',
        'duration',
        'gender',
        'state',
        'link',
        'status',
    ];
    
    public function setPhoneAttribute($value)
    {
        // Remove all non-numeric characters except +
        $cleanedPhone = preg_replace('/[^\d+]/', '', $value);

        // If the number does not start with "+", assume it's a Nigerian number
        if (!preg_match('/^\+/', $cleanedPhone)) {
            $cleanedPhone = '+234' . ltrim($cleanedPhone, '0'); // Remove leading 0 if present
        }

        $this->attributes['phone'] = $cleanedPhone;
    }
}
