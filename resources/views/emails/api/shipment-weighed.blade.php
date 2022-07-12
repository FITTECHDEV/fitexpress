@component('mail::message')

Hi {{$shipment->CreatedBy}},

Kindly find attached weight note.

Thanks,<br>
    {{ config('app.name') }}
@endcomponent
