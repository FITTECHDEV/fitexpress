<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RequestToCancelShipment extends Mailable
{
    use Queueable, SerializesModels;


    public $trackingNo;
    public $shipmentNo;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($trackingNumber, $shipmentNumber)
    {
        $this->trackingNo = $trackingNumber;
        $this->shipmentNo = $shipmentNumber;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('emails.shipment.request_to_cancel_shipment')->with([
           'trackingNo' => $this->trackingNo,
            'shipmentNo' => $this->shipmentNo,
            'username' => auth()->user()->full_name
        ]);
    }
}
