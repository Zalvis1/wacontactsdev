<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grouppromotion extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'image',
        'duration',
        'gender',
        'state',
        'link',
        'status',
        'expires_at'
    ];
}
