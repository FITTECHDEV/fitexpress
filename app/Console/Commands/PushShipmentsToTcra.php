<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\TcraIntegrationService;

class PushShipmentsToTcra extends Command
{
    /**
     * The name and signature of the console command.
     *
     * Usage examples:
     *   php artisan tcra:push-shipments                        ← all pending
     *   php artisan tcra:push-shipments --limit=100            ← batch with custom limit
     *   php artisan tcra:push-shipments --retry-failed         ← include failed ones
     *   php artisan tcra:push-shipments --id=12345             ← single shipment by DB Id
     *   php artisan tcra:push-shipments --id=1ZXY123456        ← single shipment by AWB
     */
    protected $signature = 'tcra:push-shipments
                            {--id= : Push a single shipment by its DB Id or AWB number}
                            {--limit=50 : Maximum number of shipments to process per batch run}
                            {--retry-failed : Also retry previously Failed shipments (batch mode only)}';

    protected $description = 'Push pending shipments to TCRA. Use --id for a single shipment.';

    public function __construct(private TcraIntegrationService $tcraService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        // ── Single shipment mode ──────────────────────────────────────────────
        if ($this->option('id')) {
            return $this->pushSingle($this->option('id'));
        }

        // ── Batch mode ────────────────────────────────────────────────────────
        return $this->pushBatch();
    }

    // =========================================================================
    // Single shipment
    // =========================================================================
    private function pushSingle(string $identifier): int
    {
        $this->info("=== TCRA Single Shipment Push ===");
        $this->line("Identifier: {$identifier}");
        $this->newLine();

        // Id is a uniqueidentifier (GUID) in SQL Server.
        // Only compare against Id when the input is a valid GUID — otherwise SQL Server
        // throws a conversion error when it tries to cast an AWB string to uniqueidentifier.
        $isGuid = (bool) preg_match(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i',
            $identifier
        );

        $shipment = DB::connection('sqlsrv')
            ->table('TCRA_FITExpressShipmentInfo')
            ->select(['Id', 'UPSShipmentNo', 'Status'])
            ->where('IsDeleted', 0)
            ->where(function ($q) use ($identifier, $isGuid) {
                if ($isGuid) {
                    $q->where('Id', $identifier)
                      ->orWhere('UPSShipmentNo', $identifier);
                } else {
                    // AWB or house tracking number — never touch the GUID Id column
                    $q->where('UPSShipmentNo', $identifier)
                      ->orWhere('UPSTrackingNo', $identifier);
                }
            })
            ->first();

        if (!$shipment) {
            $this->error("No shipment found for identifier: {$identifier}");
            return Command::FAILURE;
        }

        $this->line("Found  : ID {$shipment->Id} | AWB {$shipment->UPSShipmentNo}");
        $this->line("Status : " . ($shipment->Status ?: 'Pending'));
        $this->newLine();

        // Warn if already submitted — but still allow it (useful for re-push)
        if ($shipment->Status === 'Success') {
            if (!$this->confirm("This shipment is already marked Success. Push again?", false)) {
                $this->info('Aborted.');
                return Command::SUCCESS;
            }
        }

        try {
            $this->info('Submitting to TCRA...');
            $result = $this->tcraService->sendShipmentEvent((string) $shipment->Id, 'OT01');

            $this->newLine();
            $this->info('✔ Submitted successfully!');
            $this->table(
                ['Field', 'Value'],
                [
                    ['Message ID',     $result['message_id']],
                    ['TCRA Txn ID',    $result['tcra_response']['msgResponse']['txnId']    ?? 'N/A'],
                    ['Response Code',  $result['tcra_response']['msgResponse']['code']     ?? 'N/A'],
                    ['Response Msg',   $result['tcra_response']['msgResponse']['message']  ?? 'N/A'],
                ]
            );

            return Command::SUCCESS;

        } catch (\Throwable $e) {
            $this->newLine();
            $this->error('✘ Submission failed: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }

    // =========================================================================
    // Batch mode
    // =========================================================================
    private function pushBatch(): int
    {
        $limit       = (int) $this->option('limit');
        $retryFailed = $this->option('retry-failed');

        $this->info('=== TCRA Batch Shipment Push ===');
        $this->line('Limit       : ' . $limit);
        $this->line('Retry failed: ' . ($retryFailed ? 'yes' : 'no'));
        $this->newLine();

        $shipments = DB::connection('sqlsrv')
            ->table('TCRA_FITExpressShipmentInfo')
            ->select(['Id', 'UPSShipmentNo', 'Status'])
            ->where('IsDeleted', 0)
            ->where(function ($q) use ($retryFailed) {
                $q->where(function ($inner) {
                    $inner->whereNull('Status')
                          ->orWhere('Status', '')
                          ->orWhereNotIn('Status', ['Success', 'Failed']);
                });

                if ($retryFailed) {
                    $q->orWhere('Status', 'Failed');
                }
            })
            ->orderBy('CreatedOn', 'asc')
            ->limit($limit)
            ->get();

        if ($shipments->isEmpty()) {
            $this->info('No shipments to process. Exiting.');
            return Command::SUCCESS;
        }

        $this->info("Found {$shipments->count()} shipment(s) to process.");
        $this->newLine();

        $successCount = 0;
        $failedCount  = 0;
        $errors       = [];

        $bar = $this->output->createProgressBar($shipments->count());
        $bar->start();

        foreach ($shipments as $shipment) {
            try {
                $this->tcraService->sendShipmentEvent((string) $shipment->Id, 'OT01');
                $successCount++;
            } catch (\Throwable $e) {
                $failedCount++;
                $errors[] = "ID {$shipment->Id} ({$shipment->UPSShipmentNo}): {$e->getMessage()}";
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $this->table(
            ['Metric', 'Count'],
            [
                ['Processed',    $shipments->count()],
                ['✔ Succeeded',  $successCount],
                ['✘ Failed',     $failedCount],
            ]
        );

        if (!empty($errors)) {
            $this->newLine();
            $this->warn('Errors:');
            foreach ($errors as $error) {
                $this->line("  • {$error}");
            }
        }

        Log::info('TCRA Command: Batch push complete', [
            'processed' => $shipments->count(),
            'success'   => $successCount,
            'failed'    => $failedCount,
        ]);

        return $failedCount === 0 ? Command::SUCCESS : Command::FAILURE;
    }
}