<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;
    use HasApiTokens, Notifiable;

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
        'provider_name',
        'provider_id',
        'role',   // Add role field
        'status', // Add status field
        'last_loadmore_at',
        'plan_tier',
        'plan_expires_at',
        'is_verified',
        'is_featured',
        'fullname',
        'profile_picture',
        'account_type',
        'settings', // JSON
        'bio',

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

    public function transactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function usedPromotions()
    {
        return $this->belongsToMany(Promotion::class, 'promotion_user')->withTimestamps();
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

    /**
     * Check if the user is a new user (created within the last X days)
     *
     * @param int $days
     * @return bool
     */
    public function isNewUser(int $days = 2): bool
    {
        return $this->created_at->gt(now()->subDays($days));
    }

    /**
     * Scope for new users
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $days
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeNewUsers($query, int $days = 2)
    {
        return $query->where('created_at', '>', now()->subDays($days));
    }
    protected $casts = [
        'last_loadmore_at' => 'datetime',
        'plan_expires_at' => 'datetime',
    ];


    // e.g. 'premium' is your highest tier
    public function hasActivePlan(): bool
    {
        // If no plan_tier or it's basic, skip
        if (empty($this->plan_tier) || $this->plan_tier === 'basic') {
            return false;
        }

        // If plan_expiration is null or in the past, it's inactive
        if (is_null($this->plan_expires_at)) {
            return false;
        }

        // Check if plan is still valid
        return now()->lt($this->plan_expires_at);
    }

    const PLANS = [
        'basic' => ['price' => 0, 'duration_days' => 0],
        'featured' => ['price' => 19999, 'duration_days' => 30],
        'premium' => ['price' => 39999, 'duration_days' => 30],
    ];

    public function planTierLevel(): int
    {
        return match ($this->plan_tier) {
            'basic' => 1,
            'featured' => 2,
            'premium' => 3,
            default => 0,
        };
    }

    public function calculatePromotionCharge(string $selectedPlan, ?string $duration = null): array
    {
        $prices = [
            'basic' => 0,
            'featured' => 19999,
            'premium' => 39999,
        ];

        $waRates = [
            '6 hours' => 1000,
            '12 hours' => 1500,
            '24 hours' => 3000,
            '48 hours' => 6000,
            '72 hours' => 9000,
            '120 hours' => 12000,
        ];

        $currentPlan = $this->plan_tier ?? 'basic';
        $amount = 0;
        $expiresAt = null;

        if ($selectedPlan === 'basic') {
            $amount = $waRates[$duration] ?? 0;
            $expiresAt = now()->addHours((int) filter_var($duration, FILTER_SANITIZE_NUMBER_INT));
        } else {
            $newPrice = $prices[$selectedPlan];
            $currentPrice = $prices[$currentPlan] ?? 0;

            if ($this->hasActivePlan()) {
                if ($selectedPlan === $currentPlan) {
                    $amount = 0; // same plan, no charge
                    $expiresAt = $this->plan_expires_at;
                } elseif ($this->planTierLevel() < match ($selectedPlan) {
                    'featured' => 2,
                    'premium' => 3,
                    default => 1,
                }) {
                    $amount = max(0, $newPrice - $currentPrice); // upgrade charge diff
                    $expiresAt = now()->addDays(30);
                } else {
                    $amount = $newPrice; // downgrade, new charge
                    $expiresAt = now()->addDays(30);
                }
            } else {
                $amount = $newPrice;
                $expiresAt = now()->addDays(30);
            }
        }

        return [$amount, $expiresAt];
    }


    public function hasHighestPlan(): bool
    {
        return $this->plan_tier === 'premium'; // adjust if you have a different label
    }

    public function promotions()
    {
        return $this->hasMany(Promotion::class);
    }

    public function savedPromotions()
    {
        return $this->belongsToMany(
            Promotion::class,
            'saved_promotions'
        )->withTimestamps();
    }
}
