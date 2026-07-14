<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use App\Jobs\UploadMilestonePhotoToAzure;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MilestonePhotoService
{
    protected $stagingDisk = 'local';
    protected $basePath    = 'milestones-staging';

    /**
     * Process photo from Twilio webhook
     */
    public function processPhoto($mediaUrl, $milestoneId, $jobNumber, $agentId, $metadata = [])
    {
        if (empty($mediaUrl)) {
            Log::info("No photo to process for milestone", ['milestone_id' => $milestoneId]);
            return null;
        }

        $fileId = uniqid('photo_');

        Log::info("Processing milestone photo", [
            'milestone_id' => $milestoneId,
            'job_number'   => $jobNumber,
            'file_id'      => $fileId,
            'media_url'    => $mediaUrl,
        ]);

        try {
            // Download from Twilio
            $contents = file_get_contents($mediaUrl);

            if ($contents === false) {
                throw new \Exception("Failed to download photo from Twilio");
            }

            // Organized folder structure
            $folderPath = $this->basePath . '/' . date('Y-m-d') . '/' . $jobNumber;

            // Unique filename
            $filename = 'milestone_' . $milestoneId . '_' . time() . '.jpg';

            $fullPath = $folderPath . '/' . $filename;

            // Store locally first (staging)
            $storedPath = Storage::disk('local')->put($fullPath, $contents);

            if (!$storedPath) {
                throw new \Exception("Failed to store photo locally");
            }

            // Generate record ID
            $recordId = (string) Str::uuid();

            // Insert into staging table (similar to Dukqa)
            DB::table('API_Integration_Stagging')->insert([
                'Id'                => $recordId,
                'PartnerRefID'      => $jobNumber,                    // Using job number as reference
                'ReferenceID'       => $milestoneId,
                'Filename'          => $filename,
                'Module'            => 'Milestone Photo',
                'StagedPath'        => $storedPath,
                'AzurePath'         => null,                         // Filled by job
                'FileType'          => 'image/jpeg',
                'FileSize'          => strlen($contents),
                'Status'            => 'queued',
                'Description'       => 'Milestone photo upload queued',
                'ErrorMessage'      => null,
                'CorespondenceJson' => json_encode($metadata),
                'ReceivedOn'        => now(),
                'ProcessedOn'       => null,
                'CompletedOn'       => null,
            ]);

            Log::info("Milestone photo staged successfully", [
                'milestone_id' => $milestoneId,
                'record_id'    => $recordId,
                'staged_path'  => $storedPath,
            ]);

            // Dispatch Azure upload job
            UploadMilestonePhotoToAzure::dispatch([
                'record_id'     => $recordId,
                'local_path'    => $storedPath,
                'milestone_id'  => $milestoneId,
                'job_number'    => $jobNumber,
                'agent_id'      => $agentId,
                'file_id'       => $fileId,
            ])->onQueue('milestone-uploads');

            return [
                'record_id'   => $recordId,
                'staged_path' => $storedPath,
                'status'      => 'queued',
            ];

        } catch (\Exception $e) {
            Log::error("Failed to process milestone photo", [
                'milestone_id' => $milestoneId,
                'error'        => $e->getMessage(),
            ]);

            return null;
        }
    }
}
