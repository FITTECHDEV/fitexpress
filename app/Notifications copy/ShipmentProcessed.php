<?php

namespace App\Notifications;

use App\Channels\Messages\WhatsAppMessage;
use App\Channels\WhatsAppChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class ShipmentProcessed extends Notification
{
    use Queueable;


    public $shipment;
    public $to;

    public function __construct($shipment, $to)
    {
        $this->shipment = $shipment;
        $this->to = $to;
    }

    public function via($notifiable)
    {
        return [WhatsAppChannel::class];
    }

    public function toWhatsApp($notifiable)
    {
        $company = 'Freight In Time';

        $url = URL::temporarySignedRoute('awbAccess', now()->addMinutes(5), ['trackingNo' => $this->shipment['trackingNo']]);
        return (new WhatsAppMessage())
            ->content("Your shipment of *{$this->shipment['shipmentDescription']}* from *{$this->shipment['shipFrom']}* to  *{$this->shipment['shipTo']}* has been booked with Freight In Time - UPS.\n*{$this->shipment['trackingNo']}* is your tracking number.\n You can download your Air Waybill (AWB) here:\n*{$url}*\n(Link expires in 5 minutes.)");
    }
}
