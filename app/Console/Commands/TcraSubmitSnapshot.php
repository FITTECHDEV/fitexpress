<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\TcraSnapshotSubmissionService;
use Exception;

class TcraSubmitSnapshot extends Command
{
    protected $signature = 'tcra:submit-snapshot {date} {--office=AR}';
    protected $description = 'Submit snapshot to TCRA for a specific date';

    public function handle(TcraSnapshotSubmissionService $service)
    {
        $date = $this->argument('date');
        $officeCode = $this->option('office');

        $this->info("╔════════════════════════════════════════╗");
        $this->info("║   TCRA Snapshot Submission             ║");
        $this->info("╚════════════════════════════════════════╝");
        $this->line("");
        $this->info("📅 Date: {$date}");
        $this->info("🏢 Office: {$officeCode}");
        $this->line("");

        try {
            $this->info("⏳ Generating snapshot from database...");

            $result = $service->submitSnapshot($date, $officeCode);

            $this->line("");
            $this->info("╔════════════════════════════════════════╗");
            $this->info("║   ✅ SUCCESS                           ║");
            $this->info("╚════════════════════════════════════════╝");
            $this->line("");

            $this->line("📋 Message ID:");
            $this->line("   {$result['message_id']}");
            $this->line("");

            $this->line("🧾 TCRA Transaction ID:");
            $this->line("   " . ($result['tcra_response']['msgResponse']['txnId'] ?? 'N/A'));
            $this->line("");

            $this->line("📊 Response Code:");
            $this->line("   " . ($result['tcra_response']['msgResponse']['code'] ?? 'N/A'));
            $this->line("");

            $this->line("💬 Response Message:");
            $this->line("   " . ($result['tcra_response']['msgResponse']['message'] ?? 'N/A'));
            $this->line("");

            return 0;

        } catch (Exception $e) {
            $this->line("");
            $this->error("╔════════════════════════════════════════╗");
            $this->error("║   ❌ FAILED                            ║");
            $this->error("╚════════════════════════════════════════╝");
            $this->line("");
            $this->error("Error: {$e->getMessage()}");
            $this->line("");

            if ($this->option('verbose')) {
                $this->error("Stack Trace:");
                $this->error($e->getTraceAsString());
            }

            return 1;
        }
    }
}