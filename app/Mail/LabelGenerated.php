<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LabelGenerated extends Mailable
{
    use Queueable, SerializesModels;

    protected $shipmentEmailDetails;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($shipmentEmailDetails)
    {
        $this->shipmentEmailDetails = $shipmentEmailDetails;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $message = $this->subject("Shipment " . $this->shipmentEmailDetails['shipmentInfo']['shipmentNo'] . " to " . $this->shipmentEmailDetails['shipToCountry'] . " has been confirmed")
            ->markdown('emails.shipment.label-generated')
            ->with([
                'attentionName' => $this->shipmentEmailDetails['mailToName'],
                'shipmentInfo' => $this->shipmentEmailDetails['shipmentInfo'],
                'paymentDetails' => $this->shipmentEmailDetails['paymentDetails'],
                "ServiceType" => $this->shipmentEmailDetails["ServiceType"],
                "ServiceClass" => $this->shipmentEmailDetails["ServiceClass"],
            ]);
        foreach ($this->shipmentEmailDetails['mailToAttachment'] as $attachment) {
            $message->attach($attachment);
        }
        return $message;
    }
}
