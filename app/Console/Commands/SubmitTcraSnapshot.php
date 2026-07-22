<?php

namespace App\Console\Commands;

use App\Services\TcraSnapshotSubmissionService;// adjust to your actual service class
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SubmitTcraSnapshot extends Command
{
    protected $signature = 'tcra:submit-snapshot';
    protected $description = 'Submit daily TCRA snapshot for office AR';

    protected const OFFICE = 'AR';

    public function __construct(protected TcraSnapshotSubmissionService $snapshotService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $date = Carbon::today()->toDateString();

        try {
            $result = $this->snapshotService->submitSnapshot($date, self::OFFICE);

            $this->info("Snapshot submitted for " . self::OFFICE . " on {$date} - message_id: {$result['message_id']}");

            Log::info('TCRA Snapshot Submitted (scheduled)', [
                'date' => $date,
                'office' => self::OFFICE,
                'message_id' => $result['message_id'],
                'tcra_txn_id' => $result['tcra_response']['msgResponse']['txnId'] ?? null,
            ]);

            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error("Failed for office " . self::OFFICE . ": {$e->getMessage()}");

            Log::error('TCRA Scheduled Snapshot Error', [
                'date' => $date,
                'office' => self::OFFICE,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return self::FAILURE;
        }
    }
}
