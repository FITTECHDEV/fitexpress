<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\ShipmentController;
use App\Models\FIT_ExpressShipmentInfo;
use App\Models\FIT_ExpressTracking;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Carbon;
class SkyNetShipment extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'track:skynet-shipments';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tracking Skynet Shipment and updating Tracking Table';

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

        // Fetch shipments that meet specific conditions
        $shipments = FIT_ExpressShipmentInfo::where('ShipmentStatus', 'Submitted')
            ->whereNotNull('UPSTrackingNo')
            ->whereNotNull('UPSShipmentNo')
            ->where('ServiceProviderCode', 'SKY')
            ->get();


        // Create an instance of ShipmentController
        $shipmentController = app(ShipmentController::class);

        // Loop through each shipment and call the track function
        foreach ($shipments as $shipment) {
            $trackingData = $shipmentController->track($shipment->Id);

            // Retrieve $scan_results from the cache
            $trackResults = Cache::get('skynet_track_results');

            if ($trackResults) {
                foreach ($trackResults as $trackResult) {
                    // Update the FIT_ExpressTracking table
                    FIT_ExpressTracking::updateOrCreate(
                        ['ExpressShipmentID' => $shipment->Id],
                        [
                            'Id' => Str::uuid(),
                            'UPSShipmentNo' => $shipment->UPSShipmentNo,
                            'UPSTrackingNo' => $shipment->UPSTrackingNo,
                            'TrackDatetime' => "",
                            'TrackTimeZone' => "",
                            'Comments' => json_encode($trackResult),
                            'Address' => "",
                            'CountryName' =>  "",
                            'CountryCode' =>  "",
                            'ServiceProvider' => $shipment->ServiceProviderCode,
                            'UpdatedOn' => now(),
                        ]
                    );
                }
            }
            // Clear the cache after processing to avoid storing outdated data
            Cache::forget('skynet_track_results');
        }
    }
}
