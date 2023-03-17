<?php

namespace App\Console\Commands;

use App\Models\FIT_ExpressShipmentInfo;
use Illuminate\Console\Command;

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
        // todo:: update aramex awb track shipment info
        $submitted_shipments = FIT_ExpressShipmentInfo::where('ShipmentStatus', '=', 'Submitted')
            ->whereNotNull('UPSTrackingNo')
            ->whereNull('DeletedOn')
            ->where('IsActive', 1)
            ->where('IsDeleted', 0)
            ->select('Id', 'ShipmentStatus', 'UPSTrackingNo')->count();
            
            dd($submitted_shipments);

        return 0;
    }
}
