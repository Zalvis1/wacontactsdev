<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Promotion; // Import the Promotion model

class UpdatePromotionStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-promotion-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update promotion statuses based on expiration time';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $promotions = Promotion::all(); // Retrieve all promotions

        foreach ($promotions as $promotion) {
            if (now()->greaterThan($promotion->expires_at)) {
                $promotion->status = 'inactive'; // Set status to inactive
                $promotion->save(); // Save the changes
            }
        }

        $this->info('Promotion statuses updated successfully.');
    }
}
