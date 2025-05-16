<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class wallet extends Model
{
    protected $fillable = [
        'user_id',
        'balance',
    ];

    public function deductPoints($amount)
    {
        if ($this->balance >= $amount) {
            $this->balance -= $amount;
            $this->save();
            return true;
        }
        return false; // Not enough balance
    }

    public function creditPoints($amount)
    {
        $this->balance += $amount;
        $this->save();
    }
}
