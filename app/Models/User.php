<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'email',
        'phone',
        'gender',
        'state',
        'password',
        'role',   // Add role field
        'status', // Add status field
    ];
    
public function pushSubscriptions()
{
    return $this->hasMany(PushSubscription::class);
}

public function deposits()
{
    return $this->hasMany(deposit::class)->latest(); // latest() ensures first() is the latest
}

public function wallet()
{
    return $this->hasOne(wallet::class);
}


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    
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
