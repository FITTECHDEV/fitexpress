<?php

namespace App\Console\Commands;

use App\Models\FIT_ExpressSubmissionDetail;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PushSCMDocument extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'SCM:PushDocument';

    

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
        $documentIDs = FIT_ExpressSubmissionDetail::where('FileRespondReceived', 'Success')
            ->where('DocumentRespond', '<>', 'All Documents Sucessfully Uploaded into SCM...........')
            ->orWhereNull('DocumentRespond')
            ->select('ExpressShipmentInfoID')
            ->get();
        // dd($documentIDs);
        // push  document sp
        foreach ($documentIDs as $key => $did) {
            $documentID = $did->ExpressShipmentInfoID;

            $doc_results = DB::select(
                'SET NOCOUNT ON;
            Declare
            @ShipmentInfoID as Uniqueidentifier,
            @Status as Varchar(30),
            @Remark as Varchar(1000)
                Exec [dbo].[Sp_AddDocumentRecord]
            @ShipmentInfoID = ?,
            @status=@status OUTPUT,
            @Remark =@Remark OUTPUT
            Select @Status as Status, @Remark as Remark',
                [$documentID]
            );
            if ($doc_results[0]->Status != 'Failed') {
                $this->info($documentID . " Document Pushed " . $doc_results[0]->Remark);
            } else {
                $this->warn($documentID . " Document Not Pushed " . $doc_results[0]->Remark);
            }
            // update DB Table
            FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $documentID)
                ->update([
                    "DocumentRespond" => $doc_results[0]->Remark,
                    "CreatedBy" => 'System',
                    "LastModifiedBy" => 'System',
                    "LastModifiedOn" => Carbon::now(),
                ]);
        }

        $this->info('Document Upload Complete !!');
    }
}
