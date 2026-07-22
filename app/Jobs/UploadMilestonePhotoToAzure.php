<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use MicrosoftAzure\Storage\Blob\BlobRestProxy;

class UploadMilestonePhotoToAzure implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $recordId;
    public $localPath;
    public $milestoneId;
    public $jobNumber;
    public $agentId;
    public $milestoneCode;   // Important for POD update
    public $allInputs;       // The exact all_inputs payload captured at dispatch time

    public function __construct(array $data)
    {
        $this->recordId      = $data['record_id'];
        $this->localPath     = $data['local_path'];
        $this->milestoneId   = $data['milestone_id'];
        $this->jobNumber     = $data['job_number'];
        $this->agentId       = $data['agent_id'];
        $this->milestoneCode = $data['milestone_code'] ?? null; // Required for POD
        $this->allInputs     = $data['all_inputs'] ?? [];       // Required for POD

        $this->onConnection('database');
        $this->onQueue('milestone-uploads');
    }

    public function handle()
    {
        Log::info("Starting Azure upload for milestone photo", [
            'record_id'     => $this->recordId,
            'job_number'    => $this->jobNumber,
            'milestone_code'=> $this->milestoneCode,
        ]);

        try {
            $accountName = env('AZURE_STORAGE_NAME');
            $accountKey  = env('AZURE_STORAGE_KEY');
            $container   = env('AZURE_STORAGE_CONTAINER', 'fituatrepository');

            $connectionString = "DefaultEndpointsProtocol=https;AccountName={$accountName};AccountKey={$accountKey};EndpointSuffix=core.windows.net";

            $blobClient = BlobRestProxy::createBlobService($connectionString);

            $contents = Storage::disk('local')->get($this->localPath);
            $azureFilename = 'milestones/' . date('Y-m-d') . '/' . $this->jobNumber . '/' . basename($this->localPath);

            $blobClient->createBlockBlob($container, $azureFilename, $contents);

            $azureUrl = "https://{$accountName}.blob.core.windows.net/{$container}/{$azureFilename}";

            // Update staging record
            DB::table('API_Integration_Stagging')
                ->where('Id', $this->recordId)
                ->update([
                    'AzurePath'    => $azureUrl,
                    'Status'       => 'completed',
                    'ProcessedOn'  => now(),
                    'CompletedOn'  => now(),
                ]);

            Log::info("Photo uploaded to Azure successfully", ['azure_url' => $azureUrl]);

            // === CRITICAL: Call SP with AzurePath for POD Milestone Update ===
            // This is the ONLY place the SP is called for a photo-attached milestone.
            if ($this->milestoneCode) {
                $this->completePodUpdate($azureUrl);
            }

            // Cleanup
            Storage::disk('local')->delete($this->localPath);

        } catch (\Exception $e) {
            Log::error("Azure upload failed", [
                'record_id' => $this->recordId,
                'error'     => $e->getMessage()
            ]);

            DB::table('API_Integration_Stagging')
                ->where('Id', $this->recordId)
                ->update([
                    'Status'       => 'failed',
                    'ErrorMessage' => $e->getMessage(),
                    'ProcessedOn'  => now(),
                ]);
        }
    }

        /**
     * Calls sp_API_WhatupMilestone_Processing with the exact same all_inputs the
     * controller would have sent on a direct (no-photo) call — the ONLY difference
     * is the AzurePath key added here once the Azure upload has completed.
     */
    private function completePodUpdate(string $azureUrl): void
    {
        try {
            $allInputs = $this->allInputs;

            // === CHANGED: Send relative path instead of full Azure URL ===
            $container = env('AZURE_STORAGE_CONTAINER', 'fituatrepository');
            $relativePath = parse_url($azureUrl, PHP_URL_PATH);
            $relativePath = ltrim($relativePath, '/');

            // Remove container name from the path if present
            if (str_starts_with($relativePath, $container . '/')) {
                $relativePath = substr($relativePath, strlen($container) + 1);
            }

            $allInputs['AzurePath'] = $relativePath;

            $inputJson = json_encode(['all_inputs' => $allInputs]);

            Log::info('SP Input Built (from job)', [
                'body'       => $allInputs['Body'] ?? null,
                'full_url'   => $azureUrl,
                'azure_path' => $relativePath,   // This is what will be sent to SP
            ]);

            $pdo = DB::connection('sqlsrv')->getPdo();
            $stmt = $pdo->prepare("
                DECLARE @out NVARCHAR(MAX);
                EXEC dbo.sp_API_WhatupMilestone_Processing @InputJson = ?, @OutputJson = @out OUTPUT;
                SELECT @out AS OutputJson;
            ");

            $stmt->execute([$inputJson]);

            $row = null;
            do {
                $current = $stmt->fetch(\PDO::FETCH_ASSOC);
                if ($current && !empty($current['OutputJson'])) {
                    $row = $current;
                    break;
                }
            } while ($stmt->nextRowset());

            $result = $row ? json_decode($row['OutputJson'], true) : null;

            if ($result && ($result['Status'] ?? '') === 'Success') {
                Log::info("POD Milestone updated successfully via Azure Job", [
                    'job_number' => $this->jobNumber,
                    'milestone'  => $this->milestoneCode,
                    'azure_path' => $relativePath
                ]);
            } else {
                Log::warning("POD SP update failed", ['result' => $result]);
            }
        } catch (\Exception $e) {
            Log::error("Failed to complete POD update", ['error' => $e->getMessage()]);
        }
    }
    
}
