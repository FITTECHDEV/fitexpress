<div style="border: 1px solid black;">
    <table>
        <tr style="line-height: 80%;">
            <td> </td>
            <td> </td>
        </tr>
    </table>
    <table border="" cellpadding="" id="" style="">
        <tr style="">
            <td style="">
                <img src="/images/logo2.jpg" height="74" alt="" style="" />
            </td>
            <td>
                Freight In Time <br>
                FIT Building <br>
                JKIA, Second Freight Lane <br>
                Nairobi, Kenya <br>
                fitsales@freight-in-time.com <br>
            </td>
            <td style="">
                <tcpdf method="write1DBarcode" params="{{ $barcode }}" />
                {{-- <b>&nbsp;&nbsp;Cash Sale No. #:</b> {{ $data['ReceiptNo'] }}<br> --}}
                <b>Date: </b>{{ date('M d, Y') }} <b>No. #:</b> {{ $data['ReceiptNo'] }}
            </td>
        </tr>
    </table>
    <h4 style="text-align: center;">CASH SALE</h4>
    <table style="" cellpadding="3">
        <tr>
            <td>
                <table border="1" cellpadding="3" style="">
                    <tr>
                        <th colspan="2" style="text-align:center">
                            SHIPMENT DETAILS
                        </th>
                    </tr>
                    <tr>
                        <th>TrackingNo</th>
                        <td>{{ $data['UPSTrackingNo'] }}</td>
                    </tr>
                    @if ($data['DocumentType'] != 'ExpSaverL')
                    <tr>
                        <th>No of Packages</th>
                        <td>{{ $data['TotalPackages'] }}</td>
                    </tr>
                    <tr>
                        <th>Weight</th>
                        <td>{{ number_format($data['TotalChgWeight'], 2) }} {{ $data['UOMWeight'] }}</td>
                    </tr>
                    @endif
                    <tr>
                        <th>Destination</th>
                        <td>{{ ( $data['ServiceType'] == 'Local') ? $data['ShipToProvince'] : $data['ShipToCountry'] }}
                        </td>
                    </tr>
                </table>
            </td>
            <td>
                <table border="1" cellpadding="3" style="">
                    <tr>
                        <th colspan="2" style="text-align:center">
                            PAYMENT DETAILS
                        </th>
                    </tr>
                    <tr class="">
                        <th>Shipment Service</th>
                        <td style="text-align: left">{{ $data['ServiceType'] }} | {{ $data['ServiceClass'] }}</td>
                    </tr>
                    <tr class="">
                        <th>Payment Mode</th>
                        <td style="text-align: left">{{ $data['PaymentMode'] }}</td>
                    </tr>
                    <tr class="">
                        <th>Transaction No</th>
                        <td style="text-align: left">{{ $data['RefNo'] }}</td>
                    </tr>
                    <tr class="">
                        <th>Amount Received</th>
                        <td style="text-align: left">KSH. {{ number_format($data['NetPayable'], 2) }}/-</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table> <br>
    <div style="text-align: center;">
        Amount Received from <b>{{ $data['ShipFromAttentionName'] }} </b> For <b>{{ $data['CompanyName'] }}</b>
        of
        <b>KES {{ number_format($data['NetPayable'], 2) }}/= </b> <br>
        (<b> In Words
            <?php
            $split = explode('.', $data['NetPayable']);
            $whole = $payment->convertNumber($split[0] . '.0');
            $cents = $payment->convertNumber($split[1] ?? 00 . '.0');
            echo ucwords($whole . ' ');
            echo ' KSH';
            echo ucwords(' and ' . $cents . ' cents'); ?>
        </b>), for shipment Details Mentioned Above.
    </div>
    <div style="text-align: center; font-style: italic; font-weight: bold; font-size: 9px; margin-top: 0px;">
        This is computer generated cash sale and does not require any authorized Signature. <br>
    </div>
    <div style="text-align: left; font-size: 8px; margin: 1px 10px;">
        Terms & Conditions <br>
        1. PIN NO: P051124154Q <br>
        2. Payments are due on demand<br>
        3. Without prejudice all overdue accounts will attract an interest of 2% P.M. from the date of default until
        the account is fully settled.<br>
        4. All transactions accepted without obligation and are subject to our standard trading conditions
        (Available on request).<br>
        5. Invoice / Receipt disputes must be communicated, in writing, within (14) days of receipt<br>
        6. E. & O. E.
    </div>
</div>
