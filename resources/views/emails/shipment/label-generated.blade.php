@component('mail::message')
{{ $attentionName ?? 'Hi ' }},

Kindly find attached label for your shipment.


Thanks,<br>
{{ config('app.name') }}
@endcomponent
