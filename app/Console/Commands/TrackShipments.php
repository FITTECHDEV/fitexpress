<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\ShipmentController;
use App\Models\FIT_ExpressShipmentInfo;
use App\Models\FIT_ExpressTracking;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Carbon;

class TrackShipments extends Command
{
    protected $signature = 'track:fedex-shipments';
    protected $description = 'Track Fedex shipments and update the tracking table';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
     
        // Fetch shipments that meet specific conditions
        $shipments = FIT_ExpressShipmentInfo::where('ShipmentStatus', 'Submitted')
            ->whereNotNull('UPSTrackingNo')
            ->whereNotNull('UPSShipmentNo')
            ->where('ServiceProviderCode', 'FED')
            ->get();


        // Create an instance of ShipmentController
        $shipmentController = app(ShipmentController::class);

        // Loop through each shipment and call the track function
        foreach ($shipments as $shipment) {
            $trackingData = $shipmentController->track($shipment->Id);

            // Retrieve $scan_results from the cache
            $scanResults = Cache::get('fedex_scan_results');

            if ($scanResults) {
                foreach ($scanResults as $scanResult) {
                    // Update the FIT_ExpressTracking table
                    FIT_ExpressTracking::updateOrCreate(
                        ['ExpressShipmentID' => $shipment->Id],
                        [
                            'Id' => Str::uuid(),
                            'UPSShipmentNo' => $shipment->UPSShipmentNo,
                            'UPSTrackingNo' => $shipment->UPSTrackingNo,
                            'TrackDatetime' => is_string($scanResult->date)
                                ? Carbon::parse($scanResult->date)->format('Y-m-d H:i:s')
                                : $scanResult->date->format('Y-m-d H:i:s'),
                            'TrackTimeZone' => '',
                            'Comments' => json_encode($scanResults),
                            'Address' => (
                                ($scanResult->scanLocation->city ?? "") . ' ' .
                                ($scanResult->scanLocation->postalCode ?? "") . ', ' .
                                ' ' .
                                ($scanResult->scanLocation->countryName ?? "") . ', ' .
                                ($scanResult->scanLocation->countryCode ?? "")
                            ),
                            'CountryName' => $scanResult->scanLocation->countryName ?? "",
                            'CountryCode' => $scanResult->scanLocation->countryCode ?? "",
                            'ServiceProvider' => $shipment->ServiceProviderCode,
                            'UpdatedOn' => now(),
                        ]
                    );
                }
            }
            // Clear the cache after processing to avoid storing outdated data
            Cache::forget('fedex_scan_results');
        }
    }
}
