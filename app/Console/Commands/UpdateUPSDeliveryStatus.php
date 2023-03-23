<?php

namespace App\Console\Commands;

use App\Models\FIT_ExpressShipmentInfo;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UpdateUPSDeliveryStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Shipment:UpdateUPSDeliveryStatus';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Updates shipment Delivery status';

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
            ->whereNotNull('UPSTrackingNo')
            ->whereNull('DeletedOn')
            ->where('IsActive', 1)
            ->where('IsDeleted', 0)
            ->select('Id', 'ShipmentStatus', 'UPSTrackingNo')->get();

        try {
            $tracking = new \Ups\Tracking(env('UPS_ACCESS_KEY'), env('UPS_USER_ID'), env('UPS_PASSWORD'));
        } catch (Exception $e) {
            Log::warning($e);
        }
        foreach ($submitted_shipments as $key => $shipment) {
            try {
                $track_response = $tracking->track($shipment->UPSTrackingNo)->Package;

                $last_item = reset($track_response->Activity);
                $gmdate_gmtime = $last_item->GMTDate.' '.$last_item->GMTTime;
		        $new_time = date("Y-m-d H:i:s", strtotime('+3 hours', strtotime($gmdate_gmtime)));

                //  Update Delivered
                if (($last_item->Status->StatusType->Description == 'Delivered') && ($track_response->DeliveryIndicator == 'Y')) {                // update db
                    DB::table('FIT_ExpressShipmentInfo')
                        ->where('Id', $shipment->Id)
                        ->update([
                            'ShipmentStatus' => 'Delivered',
                            'DeliveredOn' => $new_time,
                        ]);
                }else{
                    // update voided
                    if (is_array($track_response->Activity)) {
                        $code = $track_response->Activity[0]->Status->StatusType->Code;
                    }else{
                        $code = $track_response->Activity->Status->StatusType->Code;
                    }

                    if ($code == "MV") {
                        DB::table('FIT_ExpressShipmentInfo')
                        ->where('Id', $shipment->Id)
                        ->update([
                            'ShipmentStatus' => 'Cancelled',
                            'CancelledOn' => Carbon::now(),
                        ]);
                    }
                }



            } catch (Exception $e) {
                continue;
            }
        }
    }
}
