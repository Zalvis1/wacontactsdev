<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use App\Models\Promotion;
use App\Models\Grouppromotion;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'icon', 'description'];

    // Automatically set the slug when creating
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });

        static::updating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }



    public function promotions()
    {
        return $this->hasMany(Promotion::class);
    }
    public function grouppromotions()
    {
        return $this->hasMany(Grouppromotion::class);
    }
}

