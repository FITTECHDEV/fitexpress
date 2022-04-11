<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class UploadFileToAzure implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $local_path;
    protected $remote_path;
    protected $contents;

    /**
     * Create a new job instance.
     *
     * @param $remote_path
     * @param $local_path
     * @param $contents
     */
    public function __construct($remote_path, $local_path, $contents)
    {
        $this->remote_path = $remote_path;
        $this->local_path = $local_path;
        $this->contents = $contents;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            // schedule file upload to azure
            Storage::disk('azure')->put($this->remote_path, $this->contents);
            //unlink from local storage
            File::delete($this->local_path);
        }catch (\Exception $e){
            Log::warning($e->getMessage());
        }

    }
}
