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
    </style>
</head>

<body>
    <div style="border: 1 solid black; margin-top: 20px;">
        <table class="">
            <tr >
                <td>
                    <img src=" {{asset('/images/freight-in-time-logo-Edit.png')}}" style="width:160" />
                </td>
                <td>
                    <div style="width:390">
                        Freight In Time<br />
                        FIT Building<br />
                        JKIA, Second Freight Lane<br />
                        Nairobi, Kenya<br />
                        fitsales@freight-in-time.com
                    </div>

                </td>
                <td>
                    <barcode dimension="1D" type="C128" value="{{$payment->ReceiptNo}}" label="label"
                        style="width:50mm; height:6mm; color: black; font-size: 4mm"></barcode>
                    <p><b>Receipt No. #:</b> {{ $payment->ReceiptNo }}<br>
                        <b>Date: </b>{{ date('M d, Y') }}
                    </p>
                </td>
            </tr>
            <tr>
                <th colspan="3" style="text-align: center">
                    <h4>RECEIPT</h4>
                </th>
            </tr>

        </table>

        <table>
            <tr>
                <td>
                    <div style="height:160; margin-right: 20px; margin-left: 10px ">
                        <table class="">
                            <tr style="width: 380;">
                                <th colspan="2">
                                    <div style="text-align: center;">SHIPMENT DETAILS</div>
                                </th>
                            </tr>
                            <tr class="details" style="">
                                <td>
                                    <div style="width: 150">Shipment / TrackingNo</div>
                                </td>
                                <td>
                                    {{ $shipmentNo }}/{{ $shipment->UPSTrackingNo }}
                                </td>
                            </tr>
                            <tr class="details">
                                <td>No of Packages</td>
                                <td>{{ $shipment->TotalPackages }}</td>
                            </tr>
                            <tr class="details">
                                <td>Weight</td>
                                <td>{{ number_format($shipment->TotalChgWeight, 2) }} {{ $product->UOMWeight }}</td>
                            </tr>
                            <tr class="details">
                                <td>Dimension</td>
                                <td>{{ $product->Length }}L <i>&#215;</i> {{ $product->Width }}W <i>&#215;</i>
                                    {{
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
                    </div>
                </td>
                <td>
                    <div style="height:150; margin-right: 5px">
                        <table class="">
                            <tr class="" style="">
                                <th>
                                    <div style="width: 150">PAYMENT DETAILS</div>
                                </th>
                                <th style="text-align: right; width:170">AMOUNT IN KES</th>
                            </tr>
                            <tr class="">
                                <td>Freight</td>
                                <td style="text-align: right">{{  number_format($payment->FRTBaseAmt, 2) }}</td>
                            </tr>
                            <tr class="">
                                <td>FSC</td>
                                <td style="text-align: right">{{ number_format($payment->FSCBaseAmt, 2) }}</td>
                            </tr>
                            <tr class="">
                                <td>Insurance</td>
                                <td style="text-align: right">{{  number_format($payment->INSBaseAmt, 2) }}</td>
                            </tr>
                            <tr class="" style="border-top: solid red">
                                <th>
                                    <hr>
                                    Sub Total
                                </th>

                                <th style="text-align: right">
                                    <hr>
                                    {{ number_format(($payment->AmtPaid - $payment->VAT),2) }}
                                </th>
                            </tr>
                            <tr class="">
                                <td>VAT</td>

                                <td style="text-align: right">{{ number_format($payment->VAT, 2) }}</td>
                            </tr>
                            <tr class="amnt">
                                <th>
                                    <hr>
                                    Amt. Payable
                                </th>

                                <th style="text-align: right">
                                    <hr>
                                    {{ number_format($payment->AmtPaid,2) }}
                                </th>
                            </tr>
                        </table>
                    </div>

                </td>
            </tr>

        </table>

        <div style="text-align: center; width: 700; margin:auto;">
            <p>
                Amount Received from <b>{{ $shipFrom['ShipFromAttentionName'] }} </b> For {{ $shipFrom['CompanyName'] }}
                of
                <b>KES {{ number_format($payment->AmtPaid,2) }}/= </b>
                (<b> In Words
                    <?php
            $split = explode('.',$payment->AmtPaid);
            $whole = $payment->convertNumber($split[0].".0");
            $cents = $payment->convertNumber($split[1].".0");
            echo $whole." "; echo ($payment->BillingCurrencyCode == 'USD') ? ' USD' : ' KSH'; echo " and ".$cents." cents"; ?>
                </b>), for shipment Details Mentioned Above. </p><p>
                Payment Mode : <b>{{ $payment->PaymentMode }}</b> Transaction Number : <b>{{ $payment->RefNo }}</b>
            </p>
        </div>
        <br>
        <div style="text-align: center; font-style: italic; font-weight: bold; font-size: 9px; margin-top: 0px;">
            This is computer generated receipt and does not require any authorized Signature.
        </div>
    </div>

    {{-- @isset($print)  <hr style="border: 1 dashed black; width:800; margin-top: 20px;">

    <div style="border: 1 solid black; margin-top: 20px;">
            <table class="">
                <tr >
                    <td>
                        <img src=" {{asset('/images/freight-in-time-logo-Edit.png')}}" style="width:160" />
                    </td>
                    <td>
                        <div style="width:390">
                            Freight In Time<br />
                            FIT Building<br />
                            JKIA, Second Freight Lane<br />
                            Nairobi, Kenya<br />
                            fitsales@freight-in-time.com
                        </div>

                    </td>
                    <td>
                        <barcode dimension="1D" type="C128" value="{{ $payment->ReceiptNo }}" label="label"
                            style="width:50mm; height:6mm; color: #6b5faf; font-size: 4mm"></barcode>
                        <p><b>Receipt No. #:</b> {{ $payment->ReceiptNo }}<br>
                            <b>Date: </b>{{ date('M d, Y') }}
                        </p>
                    </td>
                </tr>
                <tr>
                    <th colspan="3" style="text-align: center">
                        <h4>RECEIPT</h4>
                    </th>
                </tr>

            </table>

            <table>
                <tr>
                    <td>
                        <div style="height:160; margin-right: 20px; margin-left: 10px ">
                            <table class="">
                                <tr style="width: 380;">
                                    <th colspan="2">
                                        <div style="text-align: center;">SHIPMENT DETAILS</div>
                                    </th>
                                </tr>
                                <tr class="details" style="">
                                    <td>
                                        <div style="width: 150">Shipment No</div>
                                    </td>
                                    <td>
                                        {{ $shipment->UPSShipmentNo }}
                                    </td>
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
                                    <td>{{ $product->Length }}L <i>&#215;</i> {{ $product->Width }}W <i>&#215;</i>
                                        {{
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
                        </div>
                    </td>
                    <td>
                        <div style="height:150; margin-right: 5px">
                            <table class="">
                                <tr class="" style="">
                                    <th>
                                        <div style="width: 150">PAYMENT DETAILS</div>
                                    </th>
                                    <th style="text-align: right; width:170">AMOUNT IN {{ $payment->BillingCurrencyCode
                                        }}</th>
                                </tr>
                                <tr class="">
                                    <td>Freight</td>
                                    <td style="text-align: right">{{ $payment->BillingCurrencyCode == 'USD' ?
                                        number_format($payment->FRTAmt,2) : $payment->FRTBaseAmt }}</td>
                                </tr>
                                <tr class="">
                                    <td>FSC</td>

                                    <td style="text-align: right">{{ $payment->BillingCurrencyCode == 'USD' ?
                                        number_format($payment->FSCAmt,2) : $payment->FSCBaseAmt }}</td>
                                </tr>
                                <tr class="">
                                    <td>Insurance</td>

                                    <td style="text-align: right">{{ $payment->BillingCurrencyCode == 'USD' ?
                                        number_format($payment->INSAmt,2) : $payment->INSBaseAmt }}</td>
                                </tr>
                                <tr class="" style="border-top: solid red">
                                    <th>
                                        <hr>
                                        Sub Total
                                    </th>

                                    <th style="text-align: right">
                                        <hr>
                                        {{ number_format(($payment->AmtPaid - $payment->VAT),2) }}
                                    </th>
                                </tr>
                                <tr class="">
                                    <td>VAT</td>

                                    <td style="text-align: right">{{ number_format($payment->VAT,2) }}</td>
                                </tr>
                                <tr class="amnt">
                                    <th>
                                        <hr>
                                        Amt. Payable
                                    </th>

                                    <th style="text-align: right">
                                        <hr>
                                        {{ number_format($payment->AmtPaid,2) }}
                                    </th>
                                </tr>
                            </table>
                        </div>

                    </td>
                </tr>

            </table>

            <div style="text-align: center; width: 700; margin:auto;">
                <p>
                    Amount Received from <b>{{ $shipFrom['ShipFromAttentionName'] }} </b> For {{ $shipFrom['CompanyName'] }}
                    of
                    <b>KES {{ number_format($payment->AmtPaid,2) }}/= </b>
                    (<b> In Words
                        <?php
                $split = explode('.',$payment->AmtPaid);
                $whole = $payment->convertNumber($split[0].".0");
                $cents = $payment->convertNumber($split[1].".0");
                echo $whole." "; echo ($payment->BillingCurrencyCode == 'USD') ? ' USD' : ' KSH'; echo " and ".$cents." cents"; ?>
                    </b>), for shipment Details Mentioned Above. </p><p>
                    Payment Mode : <b>{{ $payment->PaymentMode }}</b> Transaction Number : <b>{{ $payment->RefNo }}</b>
                </p>
            </div>
            <br>
            <div style="text-align: center; font-style: italic; font-weight: bold; font-size: 9px; margin-top: 0px;">
                This is computer generated receipt and does not require any authorized Signature.
            </div>
        </div>
    @endisset --}}

</body>

</html>
