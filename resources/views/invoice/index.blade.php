<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Invoice #: {{ substr($shipment->UPSTrackingNo, 10) }}</title>
    <style>
        body{
            font-size: 11px;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            /* box-shadow: 0 0 10px rgba(0, 0, 0, 0.15); */
            /* font-size: 16px; */
            /* line-height: 24px; */
            font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
            color: #555;
        }

        .invoice-box table {
            width: 100%;
            /* line-height: inherit; */
            text-align: left;
        }

        .invoice-box table td {
            /* padding: 5px; */
            /* vertical-align: top; */
        }

        /* .invoice-box table tr td:nth-child(2) {
            text-align: right;
        } */

        .invoice-box table tr.top table td {
            /* padding-bottom: 20px; */
        }

        .invoice-box table tr.top table td.title {
            /* font-size: 14px; */
            /* line-height: 45px; */
            /* color: #333; */
        }

        .invoice-box table tr.information table td {
            /* padding-bottom: 40px; */
        }

        .invoice-box table tr.heading td {
            background: #eee;
            border-bottom: 1px solid #ddd;
            font-weight: bold;
        }

        .invoice-box table tr.details td {
            /* padding-bottom: 20px; */
        }

        .invoice-box table tr.item td {
            border-bottom: 1px solid #eee;
        }

        .invoice-box table tr.item.last td {
            border-bottom: none;
        }

        .invoice-box table tr.total td:nth-child(3) {
            border-top: 2px solid #eee;
            font-weight: bold;
            text-align: right;
        }

        /* @media only screen and (max-width: 600px) {
            .invoice-box table tr.top table td {
                width: 100%;
                display: block;
                text-align: center;
            }

            .invoice-box table tr.information table td {
                width: 100%;
                display: block;
                text-align: center;
            }
        } */

        /** RTL
        .invoice-box.rtl {
            direction: rtl;
            font-family: Tahoma, 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
        }

        .invoice-box.rtl table {
            text-align: right;
        }

        .invoice-box.rtl table tr td:nth-child(2) {
            text-align: left;
        }**/
        @media print {
            .noPrint {
                display: none;
            }
        }

        a {
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="invoice-box" style="margin-top: 10px; ">
        {{-- <a href="/shipment" class="noPrint"><button>Home</button> &nbsp; </a>
        <button onclick="window.print();" class="noPrint"> Print </button>--}}
        <table>
            <tr>
                <td class="title">
                    {{-- <img src="/images/freight-in-time-logo-Edit.png" style="
                        margin-left: auto;
                        margin-right: auto;
                        width: 100%; max-width: 200px" /> --}}
                </td>
                <td style="">
                    Freight In Time<br />
                    FIT Building<br />
                    JKIA, Second Freight Lane<br />
                    Nairobi, Kenya<br />
                    fitsales@freight-in-time.com
                </td>
                <td style="text-center">
                    <?php
                        // $generator = new Picqer\Barcode\BarcodeGeneratorPNG();
                        // echo '<img style="" src="data:image/png;base64,' . base64_encode($generator->getBarcode(substr($shipment->UPSTrackingNo, 10), $generator::TYPE_CODE_128)) . '">';
                    ?> <br>
                   <p><b>Invoice #:</b> {{ substr($shipment->UPSTrackingNo, 10) }}</p>
                       <p>
                       <b>Created: </b>{{ date('M d, Y') }}
                       </p>
                </td>
            </tr>
        </table>
        <table>
            <tr>
                <td>
                    <table>
                        <tr class="heading">
                            <td>Shipment Details</td>
                            <td></td>
                        </tr>
                        <tr class="details">
                            <td>Shipment No</td>
                            <td>{{ $shipment->UPSShipmentNo }}</td>
                        </tr>
                        <tr class="details">
                            <td>No of Packages</td>
                            <td>{{ $shipment->TotalPackages }}</td>
                        </tr>
                        <tr class="details">
                            <td>Weight</td>
                            <td>{{ $shipment->TotalChgWeight }} {{ $product->UOMWeight }}</td>
                        </tr>
                        <tr class="details">
                            <td>Dimension</td>
                            <td>{{ $product->Length }}L <i>&#215;</i> {{ $product->Width }}W <i>&#215;</i> {{
                                $product->Height }}H ({{ $product->UOMDimensions }})</td>
                        </tr>
                        <tr class="details">
                            <td>Destination Country</td>
                            <td>{{ $shipTo[0] }}</td>
                        </tr>
                        <tr class="details">
                            <td>Shipment / Billing Type</td>
                            <td>
                                @if($shipment->DocumentType == "ExpSaverL") Letter @endif
                                @if($shipment->DocumentType == "ExpSaverD") Document @endif
                                @if($shipment->DocumentType == "ExpSaver") Non - Document @endif
                                @if($shipment->DocumentType == "ExpSaverLo") Local @endif
                            </td>
                        </tr>
                    </table>
                </td>
                <td>
                    <table>
                        <tr class="heading">
                            <td>Payment Details</td>
                            <td>Currency</td>
                            <td style="text-align: right">Value</td>
                        </tr>
                        <tr class="item">
                            <td>Freight</td>
                            <td>{{ $payment->BillingCurrencyCode }}</td>
                            <td style="text-align: right">{{ $payment->BillingCurrencyCode == 'USD' ?
                                number_format($payment->FRTAmt,2) : $payment->FRTBaseAmt }}</td>
                        </tr>
                        <tr class="item">
                            <td>FSC</td>
                            <td>{{ $payment->BillingCurrencyCode }}</td>
                            <td style="text-align: right">{{ $payment->BillingCurrencyCode == 'USD' ?
                                number_format($payment->FSCAmt,2) : $payment->FSCBaseAmt }}</td>

                        </tr>
                        <tr class="item">
                            <td>Insurance</td>
                            <td>{{ $payment->BillingCurrencyCode }}</td>
                            <td style="text-align: right">{{ $payment->BillingCurrencyCode == 'USD' ?
                                number_format($payment->INSAmt,2) : $payment->INSBaseAmt }}</td>
                        </tr>
                        {{-- <tr class="item">
                            <td>Other</td>
                            <td>{{ $payment->BillingCurrencyCode }}</td>
                            <td></td>
                        </tr> --}}
                        <tr class="item">
                            <th>Sub Total</th>
                            <td>{{ $payment->BillingCurrencyCode }}</td>
                            <th style="text-align: right">{{ number_format(($payment->AmtPaid - $payment->VAT),2) }}
                            </th>
                        </tr>
                        <tr class="item last">
                            <td>VAT</td>
                            <td>{{ $payment->BillingCurrencyCode }}</td>
                            <td style="text-align: right">{{ number_format($payment->VAT,2) }}</td>
                        </tr>
                        <tr class="total">
                            <th>Amt. Payable</th>
                            <td>{{ $payment->BillingCurrencyCode }}</td>
                            <td>{{ number_format($payment->AmtPaid,2) }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        <div id="disclaimer" style="text-align: center">
            <p>Amount Received from <b>{{ $shipFrom[0] }} </b> of <b>{{ date('F d, Y') }}</b> In words <b>
                    <?php
                 $split = explode('.',$payment->AmtPaid);
                 $whole = $payment->convertNumber($split[0].".0");
                 $cents = $payment->convertNumber($split[1].".0");
                 echo $whole." "; echo ($payment->BillingCurrencyCode == 'USD') ? ' USD' : ' KSH'; echo " and ".$cents." cents"; ?>
                </b>, for shipment Details
                Mentioned Above. <br>
                Payment Mode : <b>{{ $payment->PaymentMode }}</b> Transaction Number : <b>{{ $payment->RefNo }}</b></p>
        </div>
        <div style="text-align: center; font-style: italic; font-weight: bold; padding-top: 0px;">
            This is computer generated receipt and does not require any authorized Signature
        </div>
    </div>
    <div class="" style="max-width: 800px; margin: auto;">
        <hr style="margin-top:10px; border-top: 3px dashed grey; ">
    </div>
    <div class="invoice-box">
        {{-- <a href="/shipment" class="noPrint"><button>Home</button> &nbsp; </a>
        <button onclick="window.print();" class="noPrint"> Print </button>--}}
        <table>
            <tr>
                <td class="title">
                    {{-- <img src="/images/freight-in-time-logo-Edit.png" style="
                        margin-left: auto;
                        margin-right: auto;
                        width: 100%; max-width: 200px" /> --}}
                </td>
                <td style="">
                    Freight In Time<br />
                    FIT Building<br />
                    JKIA, Second Freight Lane<br />
                    Nairobi, Kenya<br />
                    fitsales@freight-in-time.com
                </td>
                <td>
                    <?php
                        // $generator = new Picqer\Barcode\BarcodeGeneratorPNG();
                        // echo '<img style="" src="data:image/png;base64,' . base64_encode($generator->getBarcode(substr($shipment->UPSTrackingNo, 10), $generator::TYPE_CODE_128)) . '">';
                    ?> <br>
                   <p><b>Invoice #:</b> {{ substr($shipment->UPSTrackingNo, 10) }}</p>
                       <p>
                       <b>Created: </b>{{ date('M d, Y') }}
                       </p>
                </td>
            </tr>
        </table>
        <table>
            <tr>
                <td>
                    <table>
                        <tr class="heading">
                            <td>Shipment Details</td>
                            <td></td>
                        </tr>
                        <tr class="details">
                            <td>Shipment No</td>
                            <td>{{ $shipment->UPSShipmentNo }}</td>
                        </tr>
                        <tr class="details">
                            <td>No of Packages</td>
                            <td>{{ $shipment->TotalPackages }}</td>
                        </tr>
                        <tr class="details">
                            <td>Weight</td>
                            <td>{{ $shipment->TotalChgWeight }} {{ $product->UOMWeight }}</td>
                        </tr>
                        <tr class="details">
                            <td>Dimension</td>
                            <td>{{ $product->Length }}L <i>&#215;</i> {{ $product->Width }}W <i>&#215;</i> {{
                                $product->Height }}H ({{ $product->UOMDimensions }})</td>
                        </tr>
                        <tr class="details">
                            <td>Destination Country</td>
                            <td>{{ $shipTo[0] }}</td>
                        </tr>
                        <tr class="details">
                            <td>Shipment / Billing Type</td>
                            <td>
                                @if($shipment->DocumentType == "ExpSaverL") Letter @endif
                                @if($shipment->DocumentType == "ExpSaverD") Document @endif
                                @if($shipment->DocumentType == "ExpSaver") Non - Document @endif
                                @if($shipment->DocumentType == "ExpSaverLo") Local @endif
                            </td>
                        </tr>
                    </table>
                </td>
                <td>
                    <table>
                        <tr class="heading">
                            <td>Payment Details</td>
                            <td>Currency</td>
                            <td style="text-align: right">Value</td>
                        </tr>
                        <tr class="item">
                            <td>Freight</td>
                            <td>{{ $payment->BillingCurrencyCode }}</td>
                            <td style="text-align: right">{{ $payment->BillingCurrencyCode == 'USD' ?
                                number_format($payment->FRTAmt,2) : $payment->FRTBaseAmt }}</td>
                        </tr>
                        <tr class="item">
                            <td>FSC</td>
                            <td>{{ $payment->BillingCurrencyCode }}</td>
                            <td style="text-align: right">{{ $payment->BillingCurrencyCode == 'USD' ?
                                number_format($payment->FSCAmt,2) : $payment->FSCBaseAmt }}</td>

                        </tr>
                        <tr class="item">
                            <td>Insurance</td>
                            <td>{{ $payment->BillingCurrencyCode }}</td>
                            <td style="text-align: right">{{ $payment->BillingCurrencyCode == 'USD' ?
                                number_format($payment->INSAmt,2) : $payment->INSBaseAmt }}</td>
                        </tr>
                        {{-- <tr class="item">
                            <td>Other</td>
                            <td>{{ $payment->BillingCurrencyCode }}</td>
                            <td></td>
                        </tr> --}}
                        <tr class="item">
                            <th>Sub Total</th>
                            <td>{{ $payment->BillingCurrencyCode }}</td>
                            <th style="text-align: right">{{ number_format(($payment->AmtPaid - $payment->VAT),2) }}
                            </th>
                        </tr>
                        <tr class="item last">
                            <td>VAT</td>
                            <td>{{ $payment->BillingCurrencyCode }}</td>
                            <td style="text-align: right">{{ number_format($payment->VAT,2) }}</td>
                        </tr>
                        <tr class="total">
                            <th>Amt. Payable</th>
                            <td>{{ $payment->BillingCurrencyCode }}</td>
                            <td>{{ number_format($payment->AmtPaid,2) }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        <div id="disclaimer" style="text-align: center">
            <p>Amount Received from <b>{{ $shipFrom[0] }} </b> of <b>{{ date('F d, Y') }}</b> In words <b>
                    <?php
                 $split = explode('.',$payment->AmtPaid);
                 $whole = $payment->convertNumber($split[0].".0");
                 $cents = $payment->convertNumber($split[1].".0");
                 echo $whole." "; echo ($payment->BillingCurrencyCode == 'USD') ? ' USD' : ' KSH'; echo " and ".$cents." cents"; ?>
                </b>, for shipment Details
                Mentioned Above. <br>
                Payment Mode : <b>{{ $payment->PaymentMode }}</b> Transaction Number : <b>{{ $payment->RefNo }}</b></p>
        </div>
        <div style="text-align: center; font-style: italic; font-weight: bold; padding-top: 0px; font-size:9px;">
            <br>
            This is computer generated receipt and does not require any authorized Signature
        </div>
    </div>
</body>

</html>
