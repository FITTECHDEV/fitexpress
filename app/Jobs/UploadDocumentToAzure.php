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
use PDO;

class UploadDocumentToAzure implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 300;
    public $backoff = [60, 120, 300];

    protected $documentData;

    public function __construct(array $documentData)
    {
        $this->documentData = $documentData;
        $this->onConnection('database');
        $this->onQueue('dukqa-uploads');
    }

    public function handle()
    {
        $requestId = $this->documentData['request_id'] ?? 'unknown';
        $fileId    = $this->documentData['file_id'] ?? 'unknown';
        $uploadId  = $this->documentData['uploadId'] ?? null;

        Log::info("=== AZURE UPLOAD JOB START ===", [
            'request_id' => $requestId,
            'file_id'    => $fileId,
            'uploadId'   => $uploadId,
            'job_id'     => $this->job->getJobId() ?? 'n/a',
            'attempt'    => $this->attempts(),
            'filename'   => $this->documentData['original_filename'] ?? 'unknown',
        ]);

        try {
            if (!Storage::disk('local')->exists($this->documentData['local_path'])) {
                throw new \Exception("Staging file not found: {$this->documentData['local_path']}");
            }

            Log::info("Reading file from staging", [
                'request_id' => $requestId,
                'file_id'    => $fileId,
                'uploadId'   => $uploadId,
                'path'       => $this->documentData['local_path'],
            ]);

            $fileContents = Storage::disk('local')->get($this->documentData['local_path']);
            $fileSize = strlen($fileContents);

            Log::info("File read successfully", [
                'request_id' => $requestId,
                'file_id'    => $fileId,
                'uploadId'   => $uploadId,
                'size_bytes' => $fileSize,
            ]);

            $azurePath = $this->buildAzurePath();

            Log::info("Uploading to Azure", [
                'request_id' => $requestId,
                'file_id'    => $fileId,
                'uploadId'   => $uploadId,
                'azure_path' => $azurePath,
                'container'  => config('filesystems.disks.azure.container'),
            ]);

            $uploadStart = microtime(true);
            Storage::disk('azure')->put($azurePath, $fileContents);
            $uploadDuration = round((microtime(true) - $uploadStart) * 1000, 2);

            Log::info("Azure upload complete", [
                'request_id'  => $requestId,
                'file_id'     => $fileId,
                'uploadId'    => $uploadId,
                'duration_ms' => $uploadDuration,
            ]);

            if (!Storage::disk('azure')->exists($azurePath)) {
                throw new \Exception("File uploaded but verification failed");
            }

            Log::info("Azure upload verified", [
                'request_id' => $requestId,
                'file_id'    => $fileId,
                'uploadId'   => $uploadId,
            ]);

            Storage::disk('local')->delete($this->documentData['local_path']);

            // Update record on success
            $affected = DB::table('API_Integration_Stagging')
                ->where('id', $uploadId)
                ->update([
                    'azure_path'     => $azurePath,
                    'Status'         => 'success',
                    'UploadedOn'     => now(),
                    'LastModifiedOn' => now(),
                    'ResponseJson'   => json_encode([
                        'azure_path'  => $azurePath,
                        'duration_ms' => $uploadDuration,
                        'file_size'   => $fileSize,
                    ]),
                ]);

            // === NEW: Call SP to register path in SCM ===
            $this->notifySCMOfDocument($azurePath, $uploadId);

            Log::info("=== AZURE UPLOAD JOB SUCCESS ===", [
                'request_id'         => $requestId,
                'file_id'            => $fileId,
                'uploadId'           => $uploadId,
                'job_id'             => $this->job->getJobId() ?? 'n/a',
                'original_filename'  => $this->documentData['original_filename'],
                'azure_path'         => $azurePath,
                'reference_id'       => $this->documentData['reference_id'] ?? null, // NEW
                'upload_duration_ms' => $uploadDuration,
                'file_size_bytes'    => $fileSize,
                'affected_rows'      => $affected,
            ]);
        } catch (\Exception $e) {
            Log::error("=== AZURE UPLOAD JOB FAILED ===", [
                'request_id' => $requestId,
                'file_id'    => $fileId,
                'uploadId'   => $uploadId,
                'job_id'     => $this->job->getJobId() ?? 'n/a',
                'filename'   => $this->documentData['original_filename'],
                'attempt'    => $this->attempts(),
                'max_tries'  => $this->tries,
                'error'      => $e->getMessage(),
                'trace'      => $e->getTraceAsString(),
            ]);

            if ($uploadId) {
                DB::table('API_Integration_Stagging')
                    ->where('id', $uploadId)
                    ->update([
                        'Status'         => 'failed',
                        'error_message'  => substr($e->getMessage(), 0, 1000),
                        'LastModifiedOn' => now(),
                    ]);
            }

            throw $e;
        }
    }

    protected function notifySCMOfDocument($azurePath, $uploadId)
    {
        $shipmentNumber = $this->documentData['reference_id'] ?? 'unknown';
        $documentType   = $this->documentData['metadata']['document_type'] ?? 'Unknown';
        $submittedBy    = $this->documentData['metadata']['submitted_by'] ?? 'System';

        $inputJson = json_encode([
            'OperationType'     => 'DocumentationProcess',
            'SubmittedDatetime' => now()->format('YmdHis'),
            'SubmittedBy'       => $submittedBy,
            'Action'            => 'Update',
            'ReferenceNo'       => $shipmentNumber,
            'ReferenceType'     => 'Job',
            'DocumentType'      => $documentType,
            'FilePath'          => $azurePath,
        ], JSON_UNESCAPED_SLASHES);

        try {
            $pdo = DB::connection()->getPdo();

            $sql = "
            SET NOCOUNT ON;
            DECLARE @OutputJson NVARCHAR(MAX);
            EXEC [dbo].[sp_API_DocumentationProcess]
                @InputJson  = :inputJson,
                @OutputJson = @OutputJson OUTPUT;
            SELECT @OutputJson AS OutputJson;
        ";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':inputJson', $inputJson, PDO::PARAM_STR);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $output = $result['OutputJson'] ?? '{}';

            $parsed = json_decode($output, true) ?? [];

            Log::info("SCM notified of document upload", [
                'shipment_number' => $shipmentNumber,
                'azure_path'      => $azurePath,
                'uploadId'        => $uploadId,
                'sp_output'       => $parsed,
            ]);

            if (isset($parsed['Status']) && $parsed['Status'] === 'Success') {
                DB::table('API_Integration_Stagging')
                    ->where('id', $uploadId)
                    ->update([
                        'Description'    => 'SCM notified successfully',
                        'LastModifiedOn' => now(),
                    ]);
            }
        } catch (\Exception $e) {
            Log::error("Failed to notify SCM", [
                'shipment_number' => $shipmentNumber,
                'azure_path'      => $azurePath,
                'uploadId'        => $uploadId,
                'error'           => $e->getMessage(),
            ]);
            // Do NOT re-throw — SCM notification is secondary
        }
    }

    protected function buildAzurePath()
    {
        $date = date('Y/m/d');
        $referenceFolder = $this->documentData['reference_id'] ?? 'no-reference';
        $filename = basename($this->documentData['local_path']);

        return "dukqa-documents/{$date}/{$referenceFolder}/{$filename}";
    }

    public function failed(\Throwable $exception)
    {
        $requestId = $this->documentData['request_id'] ?? 'unknown';
        $fileId    = $this->documentData['file_id'] ?? 'unknown';
        $uploadId  = $this->documentData['uploadId'] ?? null;

        Log::error("=== AZURE UPLOAD JOB PERMANENTLY FAILED ===", [
            'request_id'     => $requestId,
            'file_id'        => $fileId,
            'uploadId'       => $uploadId,
            'job_id'         => $this->job->getJobId() ?? 'n/a',
            'filename'       => $this->documentData['original_filename'],
            'error'          => $exception->getMessage(),
            'reference_id'   => $this->documentData['reference_id'] ?? null,
            'total_attempts' => $this->tries,
        ]);

        if ($uploadId) {
            DB::table('API_Integration_Stagging')
                ->where('id', $uploadId)
                ->update([
                    'Status'         => 'failed',
                    'error_message'  => substr($exception->getMessage(), 0, 1000),
                    'LastModifiedOn' => now(),
                ]);
        }

        try {
            if (Storage::disk('local')->exists($this->documentData['local_path'])) {
                $failedPath = str_replace('dukqa-staging', 'dukqa-failed', $this->documentData['local_path']);

                $failedDir = dirname($failedPath);
                if (!Storage::disk('local')->exists($failedDir)) {
                    Storage::disk('local')->makeDirectory($failedDir);
                }

                Storage::disk('local')->move($this->documentData['local_path'], $failedPath);

                Log::info("Moved failed upload to failed folder", [
                    'request_id'  => $requestId,
                    'file_id'     => $fileId,
                    'uploadId'    => $uploadId,
                    'failed_path' => $failedPath
                ]);
            }
        } catch (\Exception $e) {
            Log::error("Failed to move file to failed folder", [
                'request_id' => $requestId,
                'file_id'    => $fileId,
                'uploadId'   => $uploadId,
                'error'      => $e->getMessage()
            ]);
        }
    }
}
