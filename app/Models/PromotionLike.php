<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionLike extends Model
{

    protected $fillable = ['promotion_id', 'user_id', 'ip'];


}
