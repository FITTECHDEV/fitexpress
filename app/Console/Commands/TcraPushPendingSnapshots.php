<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\TcraSnapshotSubmissionService;
use Illuminate\Support\Facades\DB;

class TcraPushPendingSnapshots extends Command
{
    protected $signature = 'tcra:push-pending-snapshots {--days=7 : Number of days to look back}';
    protected $description = 'Push pending TCRA snapshot verifications that have not been submitted';

    public function __construct(private TcraSnapshotSubmissionService $snapshotService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $daysBack = (int) $this->option('days');

        $this->info("TCRA: Searching for pending snapshots (last {$daysBack} days)...");

        // Get dates that have shipments but no verification record
        $pendingDates = $this->getPendingDates($daysBack);

        if (empty($pendingDates)) {
            $this->info('No pending snapshot dates found.');
            return self::SUCCESS;
        }

        $this->info("Found " . count($pendingDates) . " pending date(s)");

        $success = 0;
        $failed = 0;

        foreach ($pendingDates as $dateInfo) {
            $date = $dateInfo->MessageDate;
            $officeCode = $dateInfo->OfficeCode;
            $shipmentCount = $dateInfo->ShipmentCount;

            $this->line("\n📅 Processing: {$date} (Office: {$officeCode}, Shipments: {$shipmentCount})");

            try {
                $result = $this->snapshotService->submitSnapshot($date, $officeCode);

                $this->info("   ✅ Success - TxnID: " . ($result['tcra_response']['msgResponse']['txnId'] ?? 'N/A'));
                $success++;

            } catch (\Exception $e) {
                $this->error("   ❌ Failed - " . $e->getMessage());
                $failed++;
            }

            // Small delay between submissions
            usleep(500000); // 500ms
        }

        $this->line("");
        $this->table(
            ['Success', 'Failed', 'Total'],
            [[$success, $failed, count($pendingDates)]]
        );

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function getPendingDates(int $daysBack): array
    {
        $cutoffDate = now()->subDays($daysBack)->startOfDay();

        return DB::connection('sqlsrv')->select("
            SELECT DISTINCT
                CAST(S.SendOn AS DATE) AS MessageDate,
                S.OfficeCode,
                COUNT(*) AS ShipmentCount
            FROM TCRA_FITExpressShipmentInfo S
            WHERE S.Status = 'Success'
                AND S.SendOn >= ?
                AND NOT EXISTS (
                    SELECT 1
                    FROM TCRA_FITExpressVerification V
                    WHERE CAST(V.MessageDate AS DATE) = CAST(S.SendOn AS DATE)
                )
            GROUP BY CAST(S.SendOn AS DATE), S.OfficeCode
            ORDER BY MessageDate DESC
        ", [$cutoffDate]);
    }
}
