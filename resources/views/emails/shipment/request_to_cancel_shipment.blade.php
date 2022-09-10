@component('mail::message')
<h1>Hi,</h1>

<p>Kindly Cancel Shipment of Tracking Number <b>{{ $trackingNo }}</b> of Shipment Number <b>{{ $shipmentNo  }}</b>.
<br>Requested By <b>{{ $username }}</b>.</p>

Thanks,<br>
{{ config('app.name') }}
@endcomponent
