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
    public $fileId;

    public function __construct(array $data)
{
    $this->recordId     = $data['record_id'];
    $this->localPath    = $data['local_path'];
    $this->milestoneId  = $data['milestone_id'];
    $this->jobNumber    = $data['job_number'];
    $this->agentId      = $data['agent_id'];
    $this->fileId       = $data['file_id'];

    $this->onConnection('database');
    $this->onQueue('milestone-uploads');
}

   public function handle()
{
    Log::info("Starting Azure upload for milestone photo", [
        'record_id'    => $this->recordId,
        'milestone_id' => $this->milestoneId,
        'job_number'   => $this->jobNumber,
    ]);

    try {
        $accountName = env('AZURE_STORAGE_NAME');
        $accountKey  = env('AZURE_STORAGE_KEY');
        $container   = env('AZURE_STORAGE_CONTAINER', 'fituatrepository');

        $connectionString = "DefaultEndpointsProtocol=https;AccountName={$accountName};AccountKey={$accountKey};EndpointSuffix=core.windows.net";

        $blobClient = BlobRestProxy::createBlobService($connectionString);

        // Read local file
        $contents = Storage::disk('local')->get($this->localPath);

        // Generate Azure filename
        $azureFilename = 'milestones/' . date('Y-m-d') . '/' . $this->jobNumber . '/' . basename($this->localPath);

        // Upload to Azure
        $blobClient->createBlockBlob($container, $azureFilename, $contents);

        $azureUrl = "https://{$accountName}.blob.core.windows.net/{$container}/{$azureFilename}";

        // Update staging table
        DB::table('API_Integration_Stagging')
            ->where('Id', $this->recordId)
            ->update([
                'AzurePath'    => $azureUrl,
                'Status'       => 'completed',
                'ProcessedOn'  => now(),
                'CompletedOn'  => now(),
            ]);

        

        Log::info("Milestone photo successfully uploaded to Azure", [
            'record_id'   => $this->recordId,
            'azure_url'   => $azureUrl,
            'milestone_id'=> $this->milestoneId,
        ]);

        // Delete local file after successful upload
        Storage::disk('local')->delete($this->localPath);

    } catch (\Exception $e) {
        Log::error("Azure upload failed for milestone photo", [
            'record_id' => $this->recordId,
            'error'     => $e->getMessage(),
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
}
