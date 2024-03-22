<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class EmiratesPost extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'track:emirates-shipments';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Track Emirates Shipment and Update Tracking Table';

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
       ->where('ServiceProviderCode', 'ARA')
       ->get();


        // Create an instance of ShipmentController
        $shipmentController = app(ShipmentController::class);

        // Loop through each shipment and call the track function
        foreach ($shipments as $shipment) {
            $trackingData = $shipmentController->track($shipment->Id);

            // Retrieve Tracking Result from the cache
            $trackResults = Cache::get('emirates_track_events');

            if ($trackResults) {
                foreach ($trackResults as $trackResult) {
                    // Update the FIT_ExpressTracking table
                    FIT_ExpressTracking::updateOrCreate(
                        ['ExpressShipmentID' => $shipment->Id],
                        [
                            'Id' => Str::uuid(),
                            'UPSShipmentNo' => $shipment->UPSShipmentNo,
                            'UPSTrackingNo' => $shipment->UPSTrackingNo,
                            'TrackDatetime' => '',
                            'TrackTimeZone' => '',
                            'Comments' => json_encode($trackResults),
                            'Address' => '',
                            'CountryName' => "",
                            'CountryCode' => "",
                            'ServiceProvider' => $shipment->ServiceProviderCode,
                            'UpdatedOn' => now(),
                        ]
                    );
                }
            }
            // Clear the cache after processing to avoid storing outdated data
            Cache::forget('emirates_track_events');
        }
    }
}
