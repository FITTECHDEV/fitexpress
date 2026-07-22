<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\TcraIntegrationService;
use Illuminate\Support\Facades\Log;

class TcraPushPendingShipments extends Command
{
    protected $signature   = 'tcra:push-pending';
    protected $description = 'Push up to 10 pending TCRA shipments using stored FileSubmissionJson';

    public function __construct(private TcraIntegrationService $tcraService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        // Log to default laravel.log
        Log::info('tcra:push-pending - STARTED');

        $this->info('TCRA: Starting pending shipments push...');

        try {
            $results = $this->tcraService->pushPendingShipments();

            // Log results to default laravel.log
            Log::info('tcra:push-pending - COMPLETED', [
                'success' => $results['success'],
                'failed' => $results['failed'],
                'skipped' => $results['skipped']
            ]);

            $this->table(
                ['Success', 'Failed', 'Skipped'],
                [[$results['success'], $results['failed'], $results['skipped']]]
            );

            if ($results['failed'] > 0) {
                Log::warning('tcra:push-pending - SOME FAILURES', [
                    'failed' => $results['failed'],
                    'skipped' => $results['skipped']
                ]);
                $this->warn("{$results['failed']} shipment(s) failed");
            }

            if ($results['skipped'] > 0) {
                $this->warn("{$results['skipped']} shipment(s) skipped");
            }

            $this->info('Done.');

            return $results['failed'] > 0 ? self::FAILURE : self::SUCCESS;

        } catch (\Exception $e) {
            // Log error to default laravel.log
            Log::error('tcra:push-pending - FAILED', [
                'error' => $e->getMessage()
            ]);

            $this->error('Error: ' . $e->getMessage());

            return self::FAILURE;
        }
    }
}
