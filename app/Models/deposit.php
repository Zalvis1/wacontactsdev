<?php
// app/Models/Deposit.php            ←  PascalCase class name = table “deposits”
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Deposit extends Model
{
    protected $fillable = [
        'user_id',
        'reference',
        'amount',
        'currency',
        'payment_id',
        'product_name',
        'quantity',
        'payment_status',   // gateway’s wording (“success”, “failed”…)
        'payment_method',
        'status',           // our internal state: pending / successful / failed
        'meta',             // JSON blob of full gateway response
    ];

    protected $casts = [
        'meta'   => 'array',
        'amount' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Idempotent wallet credit */
    public function markSuccessful(array $gatewayPayload): void
    {
        if ($this->status === 'successful') return;   // already credited

        Log::info("markSuccessful called for deposit {$this->id} with amount {$this->amount}");

        DB::transaction(function () use ($gatewayPayload) {
            $this->update([
                'status'         => 'successful',
                'payment_status' => 'successful',
                'meta'           => $gatewayPayload,
            ]);

            $wallet = $this->user->wallet;
            if (!$wallet) {
                Log::warning("User {$this->user->id} has no wallet, creating one.");
                $wallet = $this->user->wallet()->create(['balance' => 0]);
            }

            try {
                $wallet->increment('balance', $this->amount);
                Log::info("Wallet balance incremented by {$this->amount} for user {$this->user->id}");
            } catch (\Exception $e) {
                Log::error("Failed to increment wallet balance for user {$this->user->id}: " . $e->getMessage());
                throw $e;
            }
        });
    }
}
