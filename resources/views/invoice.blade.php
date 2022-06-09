<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice</title>
    <style type="text/css">
        body {
            font-size: 12px;
        }

        table {
            margin: 1px;
            /* border: 1px dashed black; */
        }

        /* table{
            width: 500px;
        } */
    </style>
</head>
<body>
<div style="border: 1 solid black; margin-top: 15px; margin-left: 30px;">
    <table id="header">
        <tr>
            <td>
                <div style="text-align: left">
                    <img src="{{$logo}}" style="width:130;"/>
                </div>

            </td>
            <td>
                <div style="width:330; ">
                    Freight In Time<br/>
                    FIT Building<br/>
                    JKIA, Second Freight Lane<br/>
                    Nairobi, Kenya<br/>
                    fitsales@freight-in-time.com
                </div>

            </td>
            <td>
                <barcode dimension="1D" type="C128" value="{{$data['ReceiptNo']}}" label="label"
                         style="width:50mm; height:6mm; color: black; font-size: 4mm"></barcode>
                <p><b>Cash Sale No. #:</b> {{ $data['ReceiptNo'] }}<br>
                    <b>Date: </b>{{ date('M d, Y') }}
                </p>
            </td>
        </tr>
        <tr>
            <th colspan="3" style="text-align: center">
                <h4>Cash Sale</h4>
            </th>
        </tr>
    </table>

    <table id="body">
        <tr>
            <td>
                <div style="height:100; margin-right: 10px; margin-left: 5px; ">
                    <table class="">
                        <tr style="width: 380;">
                            <th colspan="2">
                                <div style="text-align: center;">SHIPMENT DETAILS</div>
                            </th>
                        </tr>
                        <tr class="details">
                            <td>
                                <div style="width: 150">TrackingNo</div>
                            </td>
                            <td>
                                {{ $data['UPSTrackingNo'] }}
                            </td>
                        </tr>
                        @if ($data['DocumentType'] != 'ExpSaverL')
                            <tr class="details">
                                <td>No of Packages</td>
                                <td>{{ $data['TotalPackages'] }}</td>
                            </tr>
                            <tr class="details">
                                <td>Weight</td>
                                <td>{{ number_format($data['TotalChgWeight'], 2) }} {{ $data['UOMWeight'] }}</td>
                            </tr>
                            {{-- <tr class="details">
                                <td>Dimension</td>
                                <td>{{ $data['Length'] }}L <i>&#215;</i> {{ $data['Width'] }}W <i>&#215;</i>
                                    {{ $data['Height'] }}H ({{ $data['UOMDimensions'] }})
                                </td>
                            </tr> --}}
                        @endif
                        <tr class="details">
                            <td>Destination Country</td>
                            <td>{{ $data['ShipToCountry'] }}</td>
                        </tr>
                        {{-- <tr class="details">
                            <td>Shipment / Billing Type</td>
                            <td>
                                {{ $data['DocumentType'] }}
                            </td>
                        </tr> --}}
                    </table>
                </div>
            </td>
            <td>
                <div style="height:100; margin-right: 5px; ">
                    <table class="">
                        <tr>
                            <th>
                                <div style="width: 150; ">PAYMENT DETAILS</div>
                            </th>
                            <th style="text-align: right; width:90; "></th>
                        </tr>
                        <tr class="">
                            <td>Payment Mode</td>
                            <td style="text-align: left">{{ $data['PaymentMode'] }}</td>
                        </tr>
                        <tr class="">
                            <td>Transaction No</td>
                            <td style="text-align: left">{{ $data['RefNo'] }}</td>
                        </tr>
                        <tr class="">
                            <td>Amount Received</td>
                            <td style="text-align: left">KSH. {{ number_format($data['NetPayable'],2) }}/-</td>
                        </tr>
                    </table>
                </div>

            </td>
        </tr>
    </table>

    <div style="text-align: center; width: 700; margin-left: 5px;">
        <p>
            Amount Received from <b>{{ $data['ShipFromAttentionName'] }} </b> For {{ $data['CompanyName'] }}
            of
            <b>KES {{ number_format($data['NetPayable'],2) }}/= </b>
            (<b> In Words
                <?php
                $split = explode('.', $data['NetPayable']);
                $whole = $payment->convertNumber($split[0] . ".0");
                $cents = $payment->convertNumber($split[1] ?? 00 . ".0");
                echo ucwords($whole . " "); echo ' KSH'; echo ucwords(" and " . $cents . " cents"); ?>
            </b>), for shipment Details Mentioned Above. </p>
    </div>
    <br>
    <br>
    <div style="text-align: center; font-style: italic; font-weight: bold; font-size: 9px; margin-top: 0px;">
        This is computer generated cash sale and does not require any authorized Signature. <br>
    </div>
    <div style="text-align: left;font-size: 8px; margin: 2px 10px;">
            Terms & Conditions <br>
            1.	PIN NO: P051124154Q <br>
            2.	Payments are due on demand<br>
            3.	Without prejudice all overdue accounts will attract an interest of 2% P.M. from the date of default until the account is fully settled.<br>
            4.	All transactions accepted without obligation and are subject to our standard trading conditions (Available on request).<br>
            5.	Invoice / Receipt disputes must be communicated, in writing, within (14) days of receipt<br>
            6.	E. & O. E.<br>
        </div>
</div>
</body>
</html>
