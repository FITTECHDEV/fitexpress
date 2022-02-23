<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LabelGenerated extends Mailable
{
    use Queueable, SerializesModels;

    protected $shipmentEmailDetaiils;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($shipmentEmailDetaiils)
    {
        $this->shipmentEmailDetaiils = $shipmentEmailDetaiils;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('emails.shipment.label-generated')
                    ->with([
                        'attentionName' =>$this->shipmentEmailDetaiils['mailToName']
                    ])
                    ->attach($this->shipmentEmailDetaiils['mailToAttachment']);
    }
}
