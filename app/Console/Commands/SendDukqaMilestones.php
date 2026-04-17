<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DukqaFitLastMileService;
use Illuminate\Support\Facades\Log;

class SendDukqaMilestones extends Command
{
    protected $signature = 'dukqa:send-milestones'; //('dukqa:send-milestones')
    protected $description = 'Send pending milestones from API_Integration_Stagging to Dukqa';

    public function handle(DukqaFitLastMileService $service)
    {
        $this->info('🚀 Starting Dukqa Milestone Sender...');

        $sentCount = $service->sendPendingMilestones();

        if ($sentCount > 0) {
            $this->info("✅ Successfully sent {$sentCount} milestone(s) to Dukqa");
        } else {
            $this->info('ℹ️ No pending milestones found.');
        }

        return 0;
    }
}
