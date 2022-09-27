@component('mail::message')
# Dear Customer,

Thanks for considering Freight In Time - UPS as your logistics partner. <br>
Kindy find the Quotation for your shipment as below:

<table border="1" style="border-collapse: collapse; width:80%">
        <tr>
            <td><b>Shipment Service</b></td>
            <td>{{ $data['ServiceType'] }}</td>
        </tr>
        <tr>
            <td><b>Weight</b></td>
            <td>{{ $data['WeightinKG'] }} KGS</td>
        </tr>
        <tr>
            <td><b>Origin</b></td>
            <td>{{ $data['orgCountry'] }}</td>
        </tr>
        <tr>
            <td><b>Destination</b></td>
            <td>{{  $data['dstCountry'] }}</td>
        </tr>
        <tr>
            <td><b>Amount</b></td>
            <td>{{ $data['DeclaredValueCurr'] }} {{ $data["totCharge"] }}/-</td>
        </tr>
</table>
<br>
Do not hesitate to <a href="mailto:fitsales@freight-in-time.com">contact us</a> , should you have any other questions.

Thanks,<br>
{{ config('app.name') }}
@endcomponent
