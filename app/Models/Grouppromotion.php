<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use App\Mail\GrouppromotionMail;

class Grouppromotion extends Model
{
    protected $table = 'grouppromotions'; // or 'group_promotions' if that's your DB table name

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'description',
        'link',
        'image',
        'plan',
        'amount',
        'price',
        'duration',
        'gender',
        'state',
        'tags',
        'status',
        'is_active',
        'expires_at',
        'category_id',
        'location_id',
    ];
    
     protected static function booted()
    {
        static::created(function ($Grouppromotion) {
            try {
                Mail::to('daraesinwang@gmail.com')
                    ->queue(new GrouppromotionMail($Grouppromotion));
            } catch (\Exception $e) {
                \Log::error('Email failed for Grouppromotion ID '.$Grouppromotion->id.': '.$e->getMessage());
            }
        });
    }
    
    // grouppromotion.php
public function scopeExcludeUser($query, $userId)
{
    return $query->where('user_id', '!=', $userId);
}

public function scopeUnusedBy($query, $userId)
{
    return $query->whereNotIn('id', function ($q) use ($userId) {
        $q->select('grouppromotion_id')->from('promotion_group')->where('user_id', $userId);
    });
}


    public function scopeActive($query)
    {
        return $query->where('expires_at', '>=', now());
    }

    public function usages()
    {
        return $this->belongsToMany(User::class, 'promotion_group')->withTimestamps();
    }
    
     public function category() {
        return $this->belongsTo(Category::class);
    }
     public function location() {
        return $this->belongsTo(Category::class);
    }
}
