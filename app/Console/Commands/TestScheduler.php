<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class TestScheduler extends Command
{
    protected $signature = 'test:scheduler';
    protected $description = 'Test command to verify Task Scheduler is working';

    public function handle()
    {
        $message = 'Scheduler test ran at: ' . now();

        Log::info($message);

        $this->info($message);
    }
}
