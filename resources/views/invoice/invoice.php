<!DOCTYPE html>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Invoice #: {{ substr($shipment->UPSTrackingNo, 10) }}</title>
</head>
<body>
    <div class="invoice-box">
      <table >
            <tr >
                <table>
                    <tr>
                        <td >
                            <!-- <img src="/images/freight-in-time-logo-Edit.png"
                                style="display: block;
                                margin-left: auto;
                                margin-right: auto;
                                width: 100%; max-width: 200px" /> -->
                        </td>
                        <td style=" text-align: center;">
                            Freight In Time<br />
                            FIT Building<br />
                            JKIA, Second Freight Lane<br />
                            Nairobi, Kenya<br />
                            fitsales@freight-in-time.com
                        </td>
                        <td>
                            {{-- barcode --}}
                            <?php
                                $generator = new Picqer\Barcode\BarcodeGeneratorPNG();
                                echo '<img style="float: right" src="data:image/png;base64,' . base64_encode($generator->getBarcode(substr($shipment->UPSTrackingNo, 10), $generator::TYPE_CODE_128)) . '">';
                            ?> <br>
                            <span style="float: right"> <b>Invoice #:</b> {{ substr($shipment->UPSTrackingNo, 10)
                                }}</span> <br>
                            <span style="float: right"> <b>Created: </b>{{ date('M d, Y') }}</span>
                        </td>
                    </tr>
                </table>
            </tr>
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
                            <td>{{ $product->Length }}L <i>&#215;</i> {{ $product->Width }}W <i>&#215;</i> {{ $product->Height }}H  {{ $product->UOMDimensions }}</td>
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
                        <td style="text-align: right">{{ $payment->BillingCurrencyCode == 'USD' ? number_format($payment->FRTAmt,2) : $payment->FRTBaseAmt }}</td>
                    </tr>
                    <tr class="item">
                        <td>FSC</td>
                        <td>{{ $payment->BillingCurrencyCode }}</td>
                        <td style="text-align: right">{{ $payment->BillingCurrencyCode == 'USD' ? number_format($payment->FSCAmt,2) : $payment->FSCBaseAmt }}</td>

                    </tr>
                    <tr class="item">
                        <td>Insurance</td>
                        <td>{{ $payment->BillingCurrencyCode }}</td>
                        <td style="text-align: right">{{ $payment->BillingCurrencyCode == 'USD' ? number_format($payment->INSAmt,2) : $payment->INSBaseAmt }}</td>
                    </tr>
                    {{-- <tr class="item">
                        <td>Other</td>
                        <td>{{ $payment->BillingCurrencyCode }}</td>
                        <td></td>
                    </tr> --}}
                    <tr class="item">
                        <th>Sub Total</th>
                        <td>{{ $payment->BillingCurrencyCode }}</td>
                        <th style="text-align: right">{{  number_format(($payment->AmtPaid - $payment->VAT),2) }}</th>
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
        <section id="disclaimer" style="text-align: center">
            <p>Amount Received from <b>{{ $shipFrom[0] }} </b> of <b>{{ date('F d, Y') }}</b> In words <b><?php
                 $split = explode('.',$payment->AmtPaid);
                 $whole = $payment->convertNumber($split[0].".0");
                 $cents = $payment->convertNumber($split[1].".0");
                 echo $whole." "; echo ($payment->BillingCurrencyCode == 'USD') ? ' USD' : ' KSH'; echo " and ".$cents." cents"; ?></b>, for shipment Details
                Mentioned Above. <br>
                Payment Mode : <b>{{ $payment->PaymentMode }}</b> Transaction Number : <b>{{ $payment->RefNo }}</b></p>


        </section>
        <footer style="text-align: center; font-style: italic; font-weight: bold">
            This is computer generated receipt and does not require any authorized Signature
        </footer>
    </div>
</body>

</html>
