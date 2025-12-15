<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule)
    {
        // Schedule the command to run every minute
        $schedule->command('app:update-promotion-status')->everyMinute();
    }
    
    

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');
    }
}
