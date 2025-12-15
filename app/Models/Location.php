<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
    ];

    // Optional: if locations have many promotions
    public function promotions()
    {
        return $this->hasMany(Promotion::class);
    }
}
