<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use App\Jobs\UploadDocumentToAzure;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DukqaDocumentService
{
    protected $stagingDisk = 'local';
    protected $basePath = 'dukqa-staging';

    public function processDocuments($files, $metadata = [], $referenceId = null, $requestId = null)
    {
        $processedDocuments = [];

        Log::info("Processing documents batch", [
            'request_id'   => $requestId,
            'file_count'   => count($files),
            'reference_id' => $referenceId,
        ]);

        foreach ($files as $index => $file) {
            $fileId = uniqid('file_');

            Log::info("Processing individual file", [
                'request_id'     => $requestId,
                'file_id'        => $fileId,
                'file_index'     => $index,
                'original_name'  => $file->getClientOriginalName(),
                'size'           => $file->getSize(),
                'mime'           => $file->getMimeType(),
            ]);

            try {
                // Organized folder structure
                $folderPath = $this->basePath . '/' .
                             date('Y-m-d') . '/' .
                             ($referenceId ?? 'no-ref');

                // Unique filename
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                // Store locally
                $fullPath = $file->storeAs($folderPath, $filename, $this->stagingDisk);

                if (!$fullPath) {
                    throw new \Exception("Failed to store file in staging");
                }

                Log::info("File staged successfully", [
                    'request_id'        => $requestId,
                    'file_id'           => $fileId,
                    'original_filename' => $file->getClientOriginalName(),
                    'staged_path'       => $fullPath,
                    'file_size'         => $file->getSize(),
                ]);

                // Generate GUID for id
                $uploadId = (string) Str::uuid();

                // Create initial record
                DB::table('API_Integration_Stagging')->insert([
                    'id'                => $uploadId,
                    'Reference_id'      => $referenceId,
                    'original_filename' => $file->getClientOriginalName(),
                    'Module'            => 'fitex',                          // adjust if needed
                    'staged_path'       => $fullPath,
                    'mime_type'         => $file->getMimeType(),
                    'file_size_bytes'   => $file->getSize(),
                    'Status'            => 'queued',
                    'Description'       => 'Dukqa document upload queued',
                    'InboundJson'       => json_encode($metadata),
                    'CreatedOn'         => now(),
                    'LastModifiedOn'    => now(),
                ]);

                Log::info("Initial upload record created", [
                    'request_id' => $requestId,
                    'file_id'    => $fileId,
                    'uploadId'   => $uploadId,
                ]);

                // Queue job with uploadId
                $jobData = [
                    'request_id'        => $requestId,
                    'file_id'           => $fileId,
                    'local_path'        => $fullPath,
                    'original_filename' => $file->getClientOriginalName(),
                    'file_size'         => $file->getSize(),
                    'mime_type'         => $file->getMimeType(),
                    'reference_id'      => $referenceId,
                    'metadata'          => $metadata,
                    'uploadId'          => $uploadId,
                ];

                UploadDocumentToAzure::dispatch($jobData);

                Log::info("Job dispatched to queue", [
                    'request_id' => $requestId,
                    'file_id'    => $fileId,
                    'uploadId'   => $uploadId,
                    'queue'      => 'dukqa-uploads',
                ]);

                $processedDocuments[] = [
                    'filename'     => $file->getClientOriginalName(),
                    'staged_path'  => $fullPath,
                    'status'       => 'queued',
                    'reference_id' => $referenceId,
                    'uploadId'     => $uploadId,  // included in response
                ];

            } catch (\Exception $e) {
                Log::error("Failed to process file", [
                    'request_id' => $requestId,
                    'file_id'    => $fileId,
                    'error'      => $e->getMessage(),
                    'trace'      => $e->getTraceAsString(),
                ]);

                $processedDocuments[] = [
                    'filename' => $file->getClientOriginalName(),
                    'status'   => 'failed',
                    'error'    => $e->getMessage()
                ];
            }
        }

        Log::info("Documents batch processing complete", [
            'request_id'   => $requestId,
            'total_files'  => count($files),
            'successful'   => count(array_filter($processedDocuments, fn($doc) => $doc['status'] === 'queued')),
            'failed'       => count(array_filter($processedDocuments, fn($doc) => $doc['status'] === 'failed')),
        ]);

        return $processedDocuments;
    }
    
}
