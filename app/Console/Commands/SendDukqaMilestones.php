<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DukqaFitLastMileService;
use Illuminate\Support\Facades\Log;

class SendDukqaMilestones extends Command
{
    protected $signature = 'send:dukqa-milestones';
    protected $description = 'Send all pending milestones to Dukqa FIT Last Mile';

    public function handle(DukqaFitLastMileService $service)
    {
        $this->info('Starting to send pending milestones to Dukqa...');

        $sentCount = $service->sendPendingMilestones();

        if ($sentCount > 0) {
            $this->info("✅ Successfully sent {$sentCount} milestone(s) to Dukqa");
            Log::info("Dukqa milestone command: Sent {$sentCount} records");
        } else {
            $this->info('ℹ️ No pending milestones found to send');
        }

        return 0;
    }
}
