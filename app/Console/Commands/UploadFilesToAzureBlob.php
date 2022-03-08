<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class UploadFilesToAzureBlob extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Files:Upload {shipmentInfoID: Shipment Unique ID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Upload files to Azure Blob';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $shipmentInfoID = $this->argument('shipmentInfoID');
        // exec command 

    }
}
