<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\PromotionMail;


class Promotion extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'description',
        'image',
        'category_id',
        'duration',
        'gender',
        'state',
        'slug',
        'amount',
        'price',
        'plan',
        'tags',
        'is_active',
        'status',
        'expires_at',

    ];

     protected static function booted()
    {
        static::created(function ($promotion) {
            // Send email when a promotion is created
            try {
                Mail::to('daraesinwang@gmail.com')
                    ->queue(new PromotionMail($promotion));
            } catch (\Exception $e) {
                \Log::error('Email failed for Promotion ID '.$promotion->id.': '.$e->getMessage());
            }
        });
    }

    // Promotion.php
public function scopeExcludeUser($query, $userId)
{
    return $query->where('user_id', '!=', $userId);
}

public function scopeUnusedBy($query, $userId)
{
    return $query->whereNotIn('id', function ($q) use ($userId) {
        $q->select('promotion_id')->from('promotion_user')->where('user_id', $userId);
    });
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
    public function scopeActive($query)
    {
        return $query->where('expires_at', '>=', now());
    }
    public function usages()
{
     return $this->belongsToMany(User::class, 'promotion_user')->withTimestamps();
}

public function category()
{
    return $this->belongsTo(Category::class);
}

public function location()
{
    return $this->belongsTo(Location::class);
}
public function user()
    {
        return $this->belongsTo(User::class);
    }


public function views()
{
    return $this->hasMany(\App\Models\PromotionView::class);
}

public function likes()
{
    return $this->hasMany(\App\Models\PromotionLike::class);
}

public function reports()
{
    return $this->hasMany(\App\Models\PromotionReport::class);
}


public function isLikedBy($user)
{
    return $this->likes()->where('user_id', $user->id)->exists();
}

public function savedByUsers()
{
    return $this->belongsToMany(
        User::class,
        'saved_promotions'
    )->withTimestamps();
}



}
