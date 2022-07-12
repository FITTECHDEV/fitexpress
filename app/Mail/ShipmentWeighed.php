<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ShipmentWeighed extends Mailable
{
    use Queueable, SerializesModels;

    protected $shipment;
    protected $path;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($shipment, $path)
    {
        $this->shipment = $shipment;
        $this->path = $path;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('emails.api.shipment-weighed')
                ->with([
                    'shipment' => $this->shipment,
                ])->attach($this->path);
    }
}
