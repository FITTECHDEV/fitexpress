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
                'request_id'    => $requestId,
                'file_id'       => $fileId,
                'file_index'    => $index,
                'original_name' => $file->getClientOriginalName(),
                'size'          => $file->getSize(),
                'mime'          => $file->getMimeType(),
            ]);

            try {
                // Organized folder structure
                $folderPath = 'dukqa-staging/' . date('Y-m-d') . '/' . ($referenceId ?? 'no-ref');

                // Unique filename
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                $fullPath = $folderPath . '/' . $filename;

                // Store file locally
                $storedPath = Storage::disk('local')->putFileAs(
                    $folderPath,
                    $file,
                    $filename
                );

                if (!$storedPath) {
                    throw new \Exception("Failed to store file locally");
                }

                $fileSize = $file->getSize();
                $mimeType = $file->getMimeType();

                // Generate record ID
                $recordId = (string) Str::uuid();

                // === INSERT INTO NEW TABLE STRUCTURE ===
                DB::table('API_Integration_Stagging')->insert([
                    'Id'                => $recordId,
                    'PartnerRefID'      => $metadata['partner_ref_id'] ?? null,
                    'ReferenceID'       => $referenceId,                    // New column
                    'Filename'          => $file->getClientOriginalName(),  // New column
                    'Module'            => 'Document In',                         // As you requested earlier
                    'StagedPath'        => $storedPath,                     // New column
                    'AzurePath'         => null,                            // Will be filled later by job
                    'FileType'          => $mimeType,                       // New column
                    'FileSize'          => $fileSize,                       // New column
                    'Status'            => 'queued',
                    'Description'       => 'Dukqa document upload queued',
                    'ErrorMessage'      => null,
                    'CorespondenceJson' => json_encode($metadata),          // New column (was InboundJson)
                    'ReceivedOn'        => now(),
                    'ProcessedOn'       => null,
                    'CompletedOn'       => null,
                ]);

                Log::info("Initial record created in API_Integration_Stagging", [
                    'request_id' => $requestId,
                    'file_id'    => $fileId,
                    'record_id'  => $recordId,
                    'filename'   => $file->getClientOriginalName(),
                ]);

                // Dispatch job for Azure upload
                UploadDocumentToAzure::dispatch([
                    'record_id'         => $recordId,
                    'local_path'        => $storedPath,
                    'original_filename' => $file->getClientOriginalName(),
                    'reference_id'      => $referenceId,
                    'request_id'        => $requestId,
                    'file_id'           => $fileId,
                    'mime_type'         => $mimeType,
                    'file_size'         => $fileSize,

                    // ← Added / Improved for better document_type handling
                    'document_type'     => $metadata['document_type']
                        ?? $metadata['type']
                        ?? $metadata['DocumentType']
                        ?? 'Unknown',

                    'metadata'          => $metadata ?? [],   // Keep full metadata as backup
                ])->onQueue('dukqa-uploads');

                $processedDocuments[] = [
                    'filename'     => $file->getClientOriginalName(),
                    'staged_path'  => $storedPath,
                    'status'       => 'queued',
                    'reference_id' => $referenceId,
                    'record_id'    => $recordId,          // Returning new record_id
                ];
            } catch (\Exception $e) {
                Log::error("Failed to process file", [
                    'request_id' => $requestId,
                    'file_id'    => $fileId,
                    'error'      => $e->getMessage(),
                ]);

                $processedDocuments[] = [
                    'filename' => $file->getClientOriginalName(),
                    'status'   => 'failed',
                    'error'    => $e->getMessage()
                ];
            }
        }

        return $processedDocuments;
    }
}
