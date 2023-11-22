@component('mail::message')


Dear {{ $attentionName ?? 'Hi ' }},


<p style="font-size: 16px;">
    This is to confirm that you package been booked with Freight In Time Ltd. - UPS as per the details mentioned below
</p>

<table class="table">
    <tr>
        <thead>
            <th colspan="3" style="text-align: left;">Shipment Details</th>
        </thead>
    </tr>
    <tbody>
        <tr>
            <td>Tracking No </td>
            <td style="padding-right:10px;">:</td>
            <td>{{$shipmentInfo['shipmentNo']}}</td>
        </tr>
        <tr>
            <td>Destination Country </td>
            <td style="padding-right:10px;">:</td>
            <td>{{$shipmentInfo['destCountry']}}</td>
        </tr>
        <tr>
            <td>No of Package </td>
            <td style="padding-right:10px;">:</td>
            <td>{{$shipmentInfo['totalPackages']}}</td>
        </tr>
        <tr>
            <td>Total Weight </td>
            <td style="padding-right:10px;">:</td>
            <td>{{number_format($shipmentInfo['chgWeight'], 2)}}</td>
        </tr>
        <tr>
            <td>Service </td>
            <td style="padding-right:10px;">:</td>
            <td>{{ $ServiceType ?? ''}} | {{ $ServiceClass ?? ''}}</td>
        </tr>
        <tr>
            <th colspan="3" style="text-align: left;">Payment Details</th>
        </tr>
            <tr>
                <td>Payment Mode</td>
                <td style="padding-right:10px;">:</td>
                <td>{{$paymentDetails['paymentMode'] }}</td>
            </tr>
            <tr>
                <td>Transaction ID </td>
                <td style="padding-right:10px;">:</td>
                <td>{{$paymentDetails['transactionNo'] }}</td>
            </tr>
            <tr>
                <td>Receipt No </td>
                <td style="padding-right:10px;">:</td>
                <td>{{$paymentDetails['receiptNo'] }}</td>
            </tr>
            <tr>
                <td>Amount Paid </td>
                <td style="padding-right:10px;">:</td>
                <td>{{number_format($paymentDetails['amountPaid'],2) }}</td>
            </tr>
</table>
<br>
<p style="font-size: 16px;">
Kindly use the  Tracking no in the subject for further communication with us.
</p>
<p style="font-size: 12px;">
    For any enquiry or clarification kindly send an email to <a href="mailto:customercare.ups@freight-in-time.com">customercare.ups@freight-in-time.com</a> or call 0709 348 000
</p>
<p style="font-size: 12px;">
    <i><b>Note:</b> We have attached the AWB and Receipt for your reference.</i>
</p>

Regards,<br>
FIT Customer Care <br>
Tel No: 0709 348 000
@endcomponent
