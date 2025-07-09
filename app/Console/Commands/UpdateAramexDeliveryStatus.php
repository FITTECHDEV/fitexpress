<?php

namespace App\Console\Commands;

use App\Models\FIT_ExpressShipmentInfo;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Octw\Aramex\Aramex;
use Illuminate\Support\Facades\DB;

class UpdateAramexDeliveryStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Shipment:UpdateAramexDeliveryStatus';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Updates aramex submitted status to delivered for delivered shipments';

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
        $submitted_shipments = FIT_ExpressShipmentInfo::where('ShipmentStatus', '=', 'Submitted')
            ->where('ProcessingStatus', '=', 'Processed')
            ->whereNotNull('UPSTrackingNo')
            ->whereNull('DeletedOn')
            ->where('IsActive', 1)
            ->where('IsDeleted', 0)
            ->where('ServiceProviderCode', 'ARA')
            ->select('Id', 'ShipmentStatus', 'UPSTrackingNo')->get();

        $count = 0;
        foreach ($submitted_shipments as $key => $submitted_shipment) {
            $track = $submitted_shipment->UPSTrackingNo;
            $data = Aramex::trackShipments([$track]);
            $this->info($track.' => '. count((array) $data->TrackingResults));
            $tracked = [];
            if (count((array) $data->TrackingResults) > 0) {
                $tracked = ((array) $data->TrackingResults->KeyValueOfstringArrayOfTrackingResultmFAkxlpY->Value->TrackingResult);
                foreach ($tracked as $key => $track_ship) {
                $test = (($track_ship->UpdateDescription == 'Delivered') ? 'true' : 'false');

                    if ($test == 'true') {
                        try{
                          DB::table('FIT_ExpressShipmentInfo')
                            ->where('Id', $submitted_shipment->Id)
                            ->update([
                                'ShipmentStatus' => 'Delivered',
                                'DeliveredOn' => Carbon::parse($track_ship->UpdateDateTime)->format('Y-m-d H:i:s'),
                            ]);
                            $count++;
                        }catch(Exception $ex){
                            Log::alert($ex->getMessage());
                        }

                    }
                }
            }
        }
        Log::notice('Updated ' . $count . ' shipments to delivered');
    }
}
