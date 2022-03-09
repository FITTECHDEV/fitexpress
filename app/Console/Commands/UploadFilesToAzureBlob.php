<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UploadFilesToAzureBlob extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Files:Upload';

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
        // get all files that have not been uploaded
        $files = DB::table('FIT_ExpressDocument')
                ->whereNull('UploadedOn')
                ->pluck('ExpressShipmentInfoID');

//        $results = DB::select('SET NOCOUNT;
//                    Declare
//                        @ShipmentInfoID as Uniqueidentifier
//                    exec Sp_AddDocumentRecord
//                        @ShipmentInfoID = ?'["397BDAA9-1F59-4F97-9947-320DC20CA0AB"]);

        Log::info("Sp_AddDocumentRecord procedure waits on booking automation to EXEC ".$files->count()." Shipments Awaits upload.");
    }
}
