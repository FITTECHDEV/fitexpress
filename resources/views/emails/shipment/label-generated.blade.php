@component('mail::message')


Dear {{ $attentionName ?? 'Hi ' }},


This is to confirm that you package been booked with Freight In Time Ltd. - UPS as per the details mentioned below

<table style="width: 95%; margin: auto;">
    <tr>
        <thead>
            <th colspan="2">Shipment Details</th>
        </thead>
    </tr>
    <tbody>
        <tr>
            <td>Tracking No<span style="float: right;">:</span></td>
            <td>{{$shipmentInfo['shipmentNo']}}</td>
        </tr>
        <tr>
            <td>Destination Country<span style="float: right;">:</span></td>
            <td>{{$shipmentInfo['destCountry']}}</td>
        </tr>
        <tr>
            <td>No of Package<span style="float: right;">:</span></td>
            <td>{{$shipmentInfo['totalPackages']}}</td>
        </tr>
        <tr>
            <td>Total Weight<span style="float: right;">:</span></td>
            <td>{{number_format($shipmentInfo['chgWeight'], 2)}}</td>
        </tr>
    </tbody>
</table>
<br>
<table style="width: 95%; margin: auto;">
    <tr>
        <thead>
            <th colspan="2">Payment Details</th>
        </thead>
        <tbody>
            <tr>
                <td>Payment Mode<span style="float: right;">:</span></td>
                <td>{{$paymentDetails['paymentMode'] }}</td>
            </tr>
            <tr>
                <td>Transaction ID<span style="float: right;">:</span></td>
                <td>{{$paymentDetails['transactionNo'] }}</td>
            </tr>
            <tr>
                <td>Receipt No<span style="float: right;">:</span></td>
                <td>{{$paymentDetails['receiptNo'] }}</td>
            </tr>
            <tr>
                <td>Amount Paid<span style="float: right;">:</span></td>
                <td>{{number_format($paymentDetails['amountPaid'],2) }}</td>
            </tr>
        </tbody>
    </tr>
</table>
<br>
Kindly use the  Tracking no in the subject for further communication with us.

For any enquiry or clarification kindly send an email to <a
    href="mailto:customercare.ups@freight-in-time.com">customercare.ups@freight-in-time.com</a> or call 0709 348 000

<i><b>Note:</b> We have attached the AWB and Receipt for your reference.</i>

Regards,<br>
FIT Customer Care <br>
Tel No: 0709 348 000
@endcomponent
