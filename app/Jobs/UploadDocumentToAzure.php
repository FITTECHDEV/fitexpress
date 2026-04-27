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
        $recordId  = $this->documentData['record_id'] ?? null;   // Use record_id from service

        Log::info("=== AZURE UPLOAD JOB START ===", [
            'request_id' => $requestId,
            'file_id'    => $fileId,
            'record_id'  => $recordId,                    // Updated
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
                'record_id'  => $recordId,
                'path'       => $this->documentData['local_path'],
            ]);

            $fileContents = Storage::disk('local')->get($this->documentData['local_path']);
            $fileSize = strlen($fileContents);

            Log::info("File read successfully", [
                'request_id' => $requestId,
                'file_id'    => $fileId,
                'record_id'  => $recordId,
                'size_bytes' => $fileSize,
            ]);

            $azurePath = $this->buildAzurePath();

            Log::info("Uploading to Azure", [
                'request_id' => $requestId,
                'file_id'    => $fileId,
                'record_id'  => $recordId,
                'azure_path' => $azurePath,
                'container'  => config('filesystems.disks.azure.container'),
            ]);

            $uploadStart = microtime(true);
            Storage::disk('azure')->put($azurePath, $fileContents);
            $uploadDuration = round((microtime(true) - $uploadStart) * 1000, 2);

            Log::info("Azure upload complete", [
                'request_id'  => $requestId,
                'file_id'     => $fileId,
                'record_id'   => $recordId,
                'duration_ms' => $uploadDuration,
            ]);

            if (!Storage::disk('azure')->exists($azurePath)) {
                throw new \Exception("File uploaded but verification failed");
            }

            Log::info("Azure upload verified", [
                'request_id' => $requestId,
                'file_id'    => $fileId,
                'record_id'  => $recordId,
            ]);

            // Delete local file after successful upload
            Storage::disk('local')->delete($this->documentData['local_path']);

            // === UPDATE RECORD USING NEW COLUMN NAMES ===
            $affected = DB::table('API_Integration_Stagging')
                ->where('Id', $recordId)                       // New: use 'Id'
                ->update([
                    'AzurePath'      => $azurePath,            // New column name
                    'FileSize'       => $fileSize,             // New column name
                    'Status'         => 'success',
                    'Description'    => 'Dukqa document uploaded to Azure successfully',
                    'ProcessedOn'    => now(),                 // New column
                    'CompletedOn'    => now(),                 // New column
                    'ResponseJson'   => json_encode([
                        'azure_path'  => $azurePath,
                        'duration_ms' => $uploadDuration,
                        'file_size'   => $fileSize,
                    ]),
                ]);

            // Notify SCM
            $this->notifySCMOfDocument($azurePath, $recordId);

            Log::info("=== AZURE UPLOAD JOB SUCCESS ===", [
                'request_id'         => $requestId,
                'file_id'            => $fileId,
                'record_id'          => $recordId,
                'job_id'             => $this->job->getJobId() ?? 'n/a',
                'original_filename'  => $this->documentData['original_filename'],
                'azure_path'         => $azurePath,
                'reference_id'       => $this->documentData['reference_id'] ?? null,
                'upload_duration_ms' => $uploadDuration,
                'file_size_bytes'    => $fileSize,
                'affected_rows'      => $affected,
            ]);
        } catch (\Exception $e) {
            Log::error("=== AZURE UPLOAD JOB FAILED ===", [
                'request_id' => $requestId,
                'file_id'    => $fileId,
                'record_id'  => $recordId,
                'job_id'     => $this->job->getJobId() ?? 'n/a',
                'filename'   => $this->documentData['original_filename'],
                'attempt'    => $this->attempts(),
                'max_tries'  => $this->tries,
                'error'      => $e->getMessage(),
            ]);

            if ($recordId) {
                DB::table('API_Integration_Stagging')
                    ->where('Id', $recordId)                   // New: use 'Id'
                    ->update([
                        'Status'         => 'failed',
                        'ErrorMessage'   => substr($e->getMessage(), 0, 1000),  // New column
                        'LastModifiedOn' => now(),             // You still have this column
                    ]);
            }

            throw $e;
        }
    }


// protected function notifySCMOfDocument($azurePath, $recordId)
// {
//     $shipmentNumber = $this->documentData['reference_id'] ?? 'unknown';
//     $documentType   = $this->documentData['metadata']['document_type'] ?? 'Unknown';
//     $submittedBy    = $this->documentData['metadata']['submitted_by'] ?? 'System';

//     $inputJson = json_encode([
//         'OperationType'     => 'DocumentationProcess',
//         'SubmittedDatetime' => now()->format('YmdHis'),
//         'SubmittedBy'       => $submittedBy,
//         'Action'            => 'Update',
//         'ReferenceNo'       => $shipmentNumber,
//         'ReferenceType'     => 'Job',
//         'DocumentType'      => $documentType,
//         'FilePath'          => $azurePath,
//     ], JSON_UNESCAPED_SLASHES);

//     Log::info("Sending payload to sp_API_DocumentationProcess", [
//         'shipment_number' => $shipmentNumber,
//         'record_id'       => $recordId,
//         'input_json'      => $inputJson,
//     ]);

//     try {
//         $pdo = DB::connection()->getPdo();

//         $sql = "
//             SET NOCOUNT ON;
//             DECLARE @OutputJson NVARCHAR(MAX);
//             EXEC [dbo].[sp_API_DocumentationProcess]
//                 @InputJson  = :inputJson,
//                 @OutputJson = @OutputJson OUTPUT;
//             SELECT @OutputJson AS OutputJson;
//         ";

//         $stmt = $pdo->prepare($sql);
//         $stmt->bindParam(':inputJson', $inputJson, PDO::PARAM_STR);
//         $stmt->execute();

//         $result = $stmt->fetch(PDO::FETCH_ASSOC);
//         $output = $result['OutputJson'] ?? '{}';

//         $parsed = json_decode($output, true) ?? [];

//         Log::info("SCM notified of document upload", [
//             'shipment_number' => $shipmentNumber,
//             'azure_path'      => $azurePath,
//             'record_id'       => $recordId,
//             'sp_output'       => $parsed,
//         ]);

//         if (isset($parsed['Status']) && $parsed['Status'] === 'Success') {
//             DB::table('API_Integration_Stagging')
//                 ->where('Id', $recordId)
//                 ->update([
//                     'Description'    => 'SCM notified successfully',
//                     'ReceivedOn'     => now(),
//                 ]);
//         }
//     } catch (\Exception $e) {
//         Log::error("Failed to notify SCM", [
//             'shipment_number' => $shipmentNumber,
//             'azure_path'      => $azurePath,
//             'record_id'       => $recordId,
//             'error'           => $e->getMessage(),
//         ]);
//     }
// }

protected function notifySCMOfDocument($azurePath, $recordId)
{
    $shipmentNumber = $this->documentData['reference_id'] ?? 'unknown';

    // Prioritize document_type from top level, then metadata
    $documentType = $this->documentData['document_type']
                 ?? $this->documentData['metadata']['document_type']
                 ?? $this->documentData['metadata']['type']
                 ?? $this->documentData['metadata']['DocumentType']
                 ?? basename($this->documentData['original_filename'] ?? 'Unknown');

    $submittedBy = $this->documentData['metadata']['submitted_by'] ?? 'System';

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

    Log::info("Sending payload to sp_API_DocumentationProcess", [
        'shipment_number' => $shipmentNumber,
        'record_id'       => $recordId,
        'document_type'   => $documentType,           // ← Now visible in logs
        'input_json'      => $inputJson,
    ]);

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
            'record_id'       => $recordId,
            'sp_output'       => $parsed,
        ]);

        if (isset($parsed['Status']) && $parsed['Status'] === 'Success') {
            DB::table('API_Integration_Stagging')
                ->where('Id', $recordId)
                ->update([
                    'Status'        => 'completed',
                    'Description'   => 'SCM notified successfully',
                    'CompletedOn'   => now(),
                    'ResponseJson'  => $output,
                ]);
        } else if (isset($parsed['Status']) && $parsed['Status'] === 'Failed') {
            DB::table('API_Integration_Stagging')
                ->where('Id', $recordId)
                ->update([
                    'Status'        => 'failed',
                    'Description'   => 'SCM notification failed',
                    'ErrorMessage'  => substr($parsed['Remark'] ?? 'Unknown error', 0, 1000),
                    'CompletedOn'   => now(),
                    'ResponseJson'  => $output,
                ]);
        }
    } catch (\Exception $e) {
        Log::error("Failed to notify SCM", [
            'shipment_number' => $shipmentNumber,
            'azure_path'      => $azurePath,
            'record_id'       => $recordId,
            'error'           => $e->getMessage(),
        ]);

        DB::table('API_Integration_Stagging')
            ->where('Id', $recordId)
            ->update([
                'Status'        => 'failed',
                'Description'   => 'Exception occurred during SCM notification',
                'ErrorMessage'  => substr($e->getMessage(), 0, 1000),
                'CompletedOn'   => now(),
            ]);
    }
}

    protected function buildAzurePath()
    {
        $date = date('Y/m/d');
        $referenceFolder = $this->documentData['reference_id'] ?? 'no-reference';
        $filename = basename($this->documentData['local_path']);

        return "dukqa-documents/{$date}/{$referenceFolder}/{$filename}";
    }

    // public function failed(\Throwable $exception)
    // {
    //     $requestId = $this->documentData['request_id'] ?? 'unknown';
    //     $fileId    = $this->documentData['file_id'] ?? 'unknown';
    //     $recordId  = $this->documentData['record_id'] ?? null;

    //     Log::error("=== AZURE UPLOAD JOB PERMANENTLY FAILED ===", [
    //         'request_id'     => $requestId,
    //         'file_id'        => $fileId,
    //         'record_id'      => $recordId,
    //         'job_id'         => $this->job->getJobId() ?? 'n/a',
    //         'filename'       => $this->documentData['original_filename'],
    //         'error'          => $exception->getMessage(),
    //         'reference_id'   => $this->documentData['reference_id'] ?? null,
    //         'total_attempts' => $this->tries,
    //     ]);

    //     if ($recordId) {
    //         DB::table('API_Integration_Stagging')
    //             ->where('Id', $recordId)
    //             ->update([
    //                 'Status'         => 'failed',
    //                 'ErrorMessage'   => substr($exception->getMessage(), 0, 1000),
    //                 'LastModifiedOn' => now(),
    //             ]);
    //     }

    //     try {
    //         if (Storage::disk('local')->exists($this->documentData['local_path'])) {
    //             $failedPath = str_replace('dukqa-staging', 'dukqa-failed', $this->documentData['local_path']);

    //             $failedDir = dirname($failedPath);
    //             if (!Storage::disk('local')->exists($failedDir)) {
    //                 Storage::disk('local')->makeDirectory($failedDir);
    //             }

    //             Storage::disk('local')->move($this->documentData['local_path'], $failedPath);

    //             Log::info("Moved failed upload to failed folder", [
    //                 'request_id'  => $requestId,
    //                 'file_id'     => $fileId,
    //                 'record_id'   => $recordId,
    //                 'failed_path' => $failedPath
    //             ]);
    //         }
    //     } catch (\Exception $e) {
    //         Log::error("Failed to move file to failed folder", [
    //             'request_id' => $requestId,
    //             'file_id'    => $fileId,
    //             'record_id'  => $recordId,
    //             'error'      => $e->getMessage()
    //         ]);
    //     }
    // }

    public function failed(\Throwable $exception)
{
    $requestId = $this->documentData['request_id'] ?? 'unknown';
    $fileId    = $this->documentData['file_id'] ?? 'unknown';
    $recordId  = $this->documentData['record_id'] ?? null;

    Log::error("=== AZURE UPLOAD JOB PERMANENTLY FAILED ===", [
        'request_id'     => $requestId,
        'file_id'        => $fileId,
        'record_id'      => $recordId,
        'job_id'         => $this->job->getJobId() ?? 'n/a',
        'filename'       => $this->documentData['original_filename'],
        'error'          => $exception->getMessage(),
        'reference_id'   => $this->documentData['reference_id'] ?? null,
        'total_attempts' => $this->tries,
    ]);

    if ($recordId) {
        DB::table('API_Integration_Stagging')
            ->where('Id', $recordId)
            ->update([
                'Status'         => 'failed',
                'ErrorMessage'   => substr($exception->getMessage(), 0, 1000),
                'CompletedOn'    => now(),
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
                'record_id'   => $recordId,
                'failed_path' => $failedPath
            ]);
        }
    } catch (\Exception $e) {
        Log::error("Failed to move file to failed folder", [
            'request_id' => $requestId,
            'file_id'    => $fileId,
            'record_id'  => $recordId,
            'error'      => $e->getMessage()
        ]);
    }
}
}
