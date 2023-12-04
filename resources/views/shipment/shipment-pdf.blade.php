<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    

    <title>AWB DOC</title>
  </head>
  <body>


    <div class="row px-3 py-1 gx-1">
        <div class="col-md-4"><img src="/images/logo2.jpg" height="74" alt="" style="margin-top: 5px"></div>
        <div class="col-md-4">
            <div class="row gx-2">
                <div class="col-md-6" style="text-align: right;">
                    <div><b><font size="4">Air Way Bill</font></b></div>
                    <div><font size="2">Track Your shipment online on</font></div>
                    <div><font size="2">www.freightintime.com</font></div>
                </div>
                <div class="col-md-2">
                    <div style="background-color:#7992cc">
                        <div style="color: #ffffff">
                            <font size="2">
                                &nbsp
                                <small>ORG. STN</small>
                            </font>
                        </div>
                    </div>
                    <div style="border:1px solid black;" class="p-1">
                        <font size="5">
                        &nbsp
                        </font>
                    </div>
                </div>
                <div class="col-md-2">
                    <div style="background-color:#7992cc">
                        <div style="color: #ffffff">
                            <font size="2">
                                &nbsp
                                <small>DEST. STN</small>
                            </font>
                        </div>
                    </div>
                    <div style="border:1px solid black;" class="p-1">
                        <font size="5">
                        &nbsp
                        </font>
                    </div>
                </div>
                <div class="col-md-2">
                <a href="{{ route('downloadpdf') }}"><small>Download</small></a>
                </div>
            </div>
        </div>
        <div class="col-md-1"></div>
        <div class="col-md-3 center">
            <img src="/images/barcode.png" height="50"  width = "300" alt="" style="margin-top: 5px">
            <div><b>KED2300000</b></div>
        </div>
    </div>
    
    <div class="row px-2 gx-1">
        <div class="col-md-6 p-2">
            <!-- FROM(SENDER) -->
            <div style="background-color:#7992cc">
                <div style="color: #ffffff">
                    <font size="1">&nbsp &nbsp 1. &nbsp FROM(SENDER)</font>
                </div>
            </div>
            <div class=" mb-1" style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black;">
                <font size="1">
                    <div>
                    &nbsp
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div>&nbsp Sender's Account Number: &nbsp <span style="color:#ff0000;">{{attentionName}}</span></div>
                        </div>
                        <div class="col-md-6">
                            <div>Sender's Ref: &nbsp <span style="color:#ff0000;"></span></div>
                        </div>
                    </div>
                    <hr style="margin-bottom: 0.3em; margin-top: 0.3em; border: 2px #000;">
                    <div class="row">
                        <div class="col-md-6">
                            <div>&nbsp Contact Person: &nbsp <span style="color:#ff0000;"></span></div>
                        </div>
                        <div class="col-md-6">
                            <div>Phone: &nbsp <span style="color:#ff0000;"></span></div>
                        </div>
                    </div>
                    <hr style="margin-bottom: 0.3em; margin-top: 0.3em; border: 2px #000;">
                    <div class="row">
                        <div class="col-md-10">
                            <div>&nbsp Id/Passport No. : &nbsp <span style="color:#ff0000;"></span></div>
                        </div>
                    </div>
                    <hr style="margin-bottom: 0.3em; margin-top: 0.3em; border: 2px #000;">
                    <div class="row">
                        <div class="col-md-10">
                            <div>&nbsp Company: &nbsp <span style="color:#ff0000;"></span></div>
                        </div>
                    </div>
                    <hr style="margin-bottom: 0.3em; margin-top: 0.3em; border: 2px #000;">
                    <div class="row">
                        <div class="col-md-10">
                            <div>&nbsp Street Address: &nbsp <span style="color:#c8c8c8;">Cannot Deliver to a P.O. Box number</span></div>
                        </div>
                    </div>
                    <hr style="margin-bottom: 0.3em; margin-top: 0.3em; border: 2px #000;">
                    <div class="row">
                        <div class="col-md-10">
                            <div>&nbsp  &nbsp <span style="color:#ff0000;"></span></div>
                        </div>
                    </div>
                    <hr style="margin-bottom: 0.3em; margin-top: 0.3em; border: 2px #000;">
                    <div class="row">
                        <div class="col-md-10">
                            <div>&nbsp Sender's Account Number: &nbsp <span style="color:#ff0000;"></span></div>
                        </div>
                    </div>
                    <hr style="margin-bottom: 0.3em; margin-top: 0.3em; border: 2px #000;">
                    <div class="row">
                        <div class="col-md-6">
                            <div>&nbsp City: &nbsp <span style="color:#ff0000;"></span></div>
                        </div>
                        <div class="col-md-6">
                            <div>Province/State: &nbsp <span style="color:#ff0000;"></span></div>
                        </div>
                    </div>
                    <hr style="margin-bottom: 0.3em; margin-top: 0.3em; border: 2px #000;">
                </font>
            </div>

            <!-- TO(RECEIVER) -->
            <div style="background-color:#7992cc">
                <div style="color: #ffffff">
                    <font size="1">&nbsp &nbsp 2.  &nbsp TO(RECEIVER)</font>
                </div>
            </div>
            <div class=" mb-1" style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black;">
                <font size="1">
                    <div>&nbsp</div>
                    <div class="row">
                        <div class="col-md-6">
                            <div>&nbsp Receiver's Account Number: &nbsp <span style="color:#ff0000;"></span></div>
                        </div>
                        <div class="col-md-6">
                            <div>Receiver's Ref: &nbsp <span style="color:#ff0000;"></span></div>
                        </div>
                    </div>
                    <hr style="margin-bottom: 0.3em; margin-top: 0.3em; border: 2px #000;">
                    <div class="row">
                        <div class="col-md-6">
                            <div>&nbsp Consignee: &nbsp <span style="color:#ff0000;"></span></div>
                        </div>
                        <div class="col-md-6">
                            <div>Phone: &nbsp <span style="color:#ff0000;"></span></div>
                        </div>
                    </div>
                    <hr style="margin-bottom: 0.3em; margin-top: 0.3em; border: 2px #000;">
                    <div class="row">
                        <div class="col-md-10">
                            <div>&nbsp Company: &nbsp <span style="color:#ff0000;"></span></div>
                        </div>
                    </div>
                    <hr style="margin-bottom: 0.3em; margin-top: 0.3em; border: 2px #000;">
                    <div class="row">
                        <div class="col-md-10">
                            <div>&nbsp Tax ID: &nbsp <span style="color:#ff0000;"></span></div>
                        </div>
                    </div>
                    <hr style="margin-bottom: 0.3em; margin-top: 0.3em; border: 2px #000;">
                    <div class="row">
                        <div class="col-md-10">
                            <div>&nbsp Street Address: &nbsp <span style="color:#c8c8c8;">Cannot Deliver to a P.O. Box number</span></div>
                        </div>
                    </div>
                    <hr style="margin-bottom: 0.3em; margin-top: 0.3em; border: 2px #000;">
                    <div class="row">
                        <div class="col-md-10">
                            <div>&nbsp  &nbsp <span style="color:#ff0000;"></span></div>
                        </div>
                    </div>
                    <hr style="margin-bottom: 0.3em; margin-top: 0.3em; border: 2px #000;">
                    <div class="row">
                        <div class="col-md-6">
                            <div>&nbsp City: &nbsp <span style="color:#ff0000;"></span></div>
                        </div>
                        <div class="col-md-6">
                            <div>Province/State: &nbsp <span style="color:#ff0000;"></span></div>
                        </div>
                    </div>
                    <hr style="margin-bottom: 0.3em; margin-top: 0.3em; border: 2px #000;">
                    <div class="row">
                        <div class="col-md-6">
                            <div>&nbsp Country: &nbsp <span style="color:#ff0000;"></span></div>
                        </div>
                        <div class="col-md-6">
                            <div>ZIP/Postal Code: &nbsp <span style="color:#ff0000;"></span></div>
                        </div>
                    </div>
                    <hr style="margin-bottom: 0.3em; margin-top: 0.3em; border: 2px #000;">
                </font>
            </div>

            <!-- SENDER'S SIGNATURE & AUTHORIZATION -->
            <div style="background-color:#7992cc">
                <div style="color: #ffffff">
                    <font size="1">&nbsp &nbsp 3. &nbsp SENDER'S SIGNATURE & AUTHORIZATION</font>
                </div>
            </div>
            <div class=" mb-1 p-1" style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black;">
                <font size="1">
                    <div class="row mb-2">
                        <div class="col-md-11">
                            <div>/We agree that FiT Express’ standard Conditions of Carriage apply to this shipment and limit FiT Express’ liability. The Warsaw convention may also apply (see reverse)</div>
                            <div>/We understand that FiT Express does not transport cash or dangerous goods (see reverse).</div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <div>
                                        Sender's Signature Required.
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div>
                                        .
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            Date:
                        </div>
                        <div class="col-md-2">
                            Time:
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-5">
                                    Recieved By Fit Express
                                </div>
                                <div class="col-md-4">
                                    <div class="row">
                                        <div class="col">____________________</div>
                                        <div class="col">&nbsp name</div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="row">
                                        <div class="col">________</div>
                                        <div class="col">&nbsp Sign</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            Date:
                        </div>
                        <div class="col-md-2">
                            Time:
                        </div>
                    </div>
                </font>
            </div>
            <div>
                <font size = "1">
                    &nbsp For any queries, kindly contact us: <span style = "color: blue">info@fitexpress.africa</span>
                </font>
            </div>
        </div>
        <div class="col-md-6 p-2">
            <!-- SHIPMENT INFORMATION -->
            <div style="background-color:#7992cc">
                <div style="color: #ffffff">
                    <font size="1">&nbsp &nbsp 4. &nbsp SHIPMENT INFORMATION</font>
                </div>
            </div>
            <div class=" mb-1" style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black;">
                <font size="1">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div>&nbsp Total Packages: &nbsp <span style="color:#ff0000;"></span></div>
                            <hr style="margin-bottom: 0.3em; margin-top: 0.3em; border: 2px #000;">
                        </div>
                        <div class="col-md-6">
                            <div>Dimensions: &nbsp <span style="color:#ff0000;"></span></div>
                            <hr style="margin-bottom: 0.3em; margin-top: 0.3em; border: 2px #000;">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div>&nbsp Total Weight: &nbsp <span style="color:#ff0000;"></span></div>
                            <hr style="margin-bottom: 0.3em; margin-top: 0.3em; border: 2px #000;">
                        </div>
                        <div class="col-md-6">
                            <div>Chargeable Weight: &nbsp <span style="color:#ff0000;"></span></div>
                            <hr style="margin-bottom: 0.3em; margin-top: 0.3em; border: 2px #000;">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-10">
                            <div>&nbsp Description: &nbsp <span style="color:#ff0000;"></span></div>
                        </div>
                    </div>
                    <hr style="margin-bottom: 0.3em; margin-top: 0.3em; border: 2px #000;">

                    <div class="row">
                        <div class="col-md-6">
                            <div>&nbsp Ref 1: &nbsp <span style="color:#ff0000;"></span></div>
                            <hr style="margin-bottom: 0.3em; margin-top: 0.3em; border: 2px #000;">
                        </div>
                        <div class="col-md-6">
                            <div>Ref 2: &nbsp <span style="color:#ff0000;"></span></div>
                            <hr style="margin-bottom: 0.3em; margin-top: 0.3em; border: 2px #000;">
                        </div>
                    </div>
                </font> 
            </div>

            <!-- No. 5 & 6 -->
            <div class="row  mb-1 gx-2">
                <div class="col-md-6">
                    <div style="background-color:#7992cc">
                        <div style="color: #ffffff">
                            <font size="1">&nbsp &nbsp 5. &nbsp PACKAGING</font>
                        </div>
                    </div>
                    <div style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black;" class="p-1">
                        <font size="1">
                            <div>Tick the appropriate box.</div>
                            <div class="row mb-1">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div style="border:1px solid black;" class="mb-1">
                                            &nbsp
                                            </div>
                                        </div>
                                        <div class="col-md-8">Letter</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div style="border:1px solid black;">
                                            &nbsp
                                            </div>
                                        </div>
                                        <div class="col-md-8">Document</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div style="border:1px solid black;" class="mt1">
                                            &nbsp
                                            </div>
                                        </div>
                                        <div class="col-md-8 mb-1">Non-Document</div>
                                    </div>
                                </div>
                            </div>
                        </font>
                    </div>
                </div>
                <div class="col-md-6">
                    <div style="background-color:#7992cc">
                        <div style="color: #ffffff">
                            <font size="1">&nbsp &nbsp 6. &nbsp  SERVICES</font>
                        </div>
                    </div>
                    <div style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black;" class="p-1">
                        <font size="1">
                            <div>Tick the appropriate box.</div>
                            <div class="mt-1"></div>
                            <div class="row">
                                <div class="col-md-2">
                                    <div style="border:1px solid black;">
                                    &nbsp
                                    </div>
                                </div>
                                <div class="col-md-3">Priority</div>
                                <div class="col-md-7"></div>
                            </div>
                            <div class="mt-1"></div>
                            <div class="row">
                                <div class="col-md-2">
                                    <div style="border:1px solid black;">
                                    &nbsp
                                    </div>
                                </div>
                                <div class="col-md-3">Economy</div>
                                <div class="col-md-7"></div>
                            </div>
                        </font>
                    </div>
                </div>
            </div>

            <!-- No. 7 And 8  -->
            <div class="row  mb-1 gx-2">
                <div class="col-md-6">
                    <div style="background-color:#7992cc">
                        <div style="color: #ffffff">
                            <font size="1">&nbsp &nbsp 7. &nbsp  TRANSPORTATION CHARGES</font>
                        </div>
                    </div>
                    <div style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black;"  class="p-1">
                        <font size="1">
                            <div>
                                Default to sender if not noted.
                            </div>
                            <div>
                                Bill Transport charges to:
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4 mb-1">
                                            <div style="border:1px solid black;">
                                            &nbsp
                                            </div>
                                        </div>
                                        <div class="col-md-6">Sender</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-6"></div>
                                        <div class="col-md-6"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4 mt-1">
                                            <div style="border:1px solid black;">
                                            &nbsp
                                            </div>
                                        </div>
                                        <div class="col-md-6">Receiver</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-6"></div>
                                        <div class="col-md-6"></div>
                                    </div>
                                </div>
                            </div>
                        </font>
                    </div>
                </div>
                <div class="col-md-6">
                    <div style="background-color:#7992cc">
                        <div style="color: #ffffff">
                            <font size="1">&nbsp &nbsp 8. &nbsp  DUTIES AND TAXES</font>
                        </div>
                    </div>
                    <div style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black;"  class="p-1">
                        <font size="1">
                            <div>
                                Default to sender if not noted.
                            </div>
                            <div>
                                Bill Duty and Tax charges to:
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4 mb-1">
                                            <div style="border:1px solid black;">
                                            &nbsp
                                            </div>
                                        </div>
                                        <div class="col-md-6">Sender</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-6"></div>
                                        <div class="col-md-6"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4 mt-1">
                                            <div style="border:1px solid black;">
                                            &nbsp
                                            </div>
                                        </div>
                                        <div class="col-md-6">Receiver</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-6"></div>
                                        <div class="col-md-6"></div>
                                    </div>
                                </div>
                            </div>
                        </font>
                    </div>
                </div>
            </div>

            <!-- PAYMENT AND INSURANCE -->
            <div style="background-color:#7992cc">
                <div style="color: #ffffff">
                    <font size="1">&nbsp &nbsp 9. &nbsp  PAYMENT AND INSURANCE</font>
                </div>
            </div>
            <div class=" mb-1 p-1" style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black;" >
                <font size="1">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-2"><b>Mode of Payment.</b></div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4 mb-1">
                                            <div style="border:1px solid black;">
                                            &nbsp
                                            </div>
                                        </div>
                                        <div class="col-md-6">Cash</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4 mb-1">
                                            <div style="border:1px solid black;">
                                            &nbsp
                                            </div>
                                        </div>
                                        <div class="col-md-6">Card</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4 mt-1">
                                            <div style="border:1px solid black;">
                                            &nbsp
                                            </div>
                                        </div>
                                        <div class="col-md-8">Mobile Money</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4 mt-1">
                                            <div style="border:1px solid black;">
                                            &nbsp
                                            </div>
                                        </div>
                                        <div class="col-md-6">Cheque</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-10 mt-2">
                                    <div>&nbsp Amount Paid: &nbsp <span style="color:#ff0000;"></span></div>
                                </div>
                            </div>
                            <hr style="margin-bottom: 0.5em; margin-top: 0.3em; border: 2px #000;">

                            <div class="row">
                                <div class="col-md-10">
                                    <div>&nbsp Transaction ID: &nbsp <span style="color:#c8c8c8;">(If Applicable)</span></div>
                                </div>
                            </div>
                            <hr style="margin-bottom: 0.5em; margin-top: 0.3em; border: 2px #000;">
                        </div>
                        <div class="col-md-6">
                            <div class="mb-2">
                                <b>Insurance</b>
                            </div>
                            <div>Coverage is available upon sender’s written request and payment therefore.</div>
                            <div class="mb-1">Do you want Insurance Coverage?</div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div style="border:1px solid black;">
                                            &nbsp
                                            </div>
                                        </div>
                                        <div class="col-md-4">Yes</div>
                                        <div class="col-md-4"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div style="border:1px solid black;">
                                            &nbsp
                                            </div>
                                        </div>
                                        <div class="col-md-4">No</div>
                                        <div class="col-md-4"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <div>Declared Value in USD &nbsp <span style="color:#ff0000;"></span></div>
                                </div>
                            </div>
                            <hr style="margin-bottom: 0.5em; margin-top: 0.3em; border: 2px #000;">
                        </div>
                    </div>
                </font>
            </div>

            <!-- RECEIVER'S SIGNATURE -->
            <div style="background-color:#7992cc">
                <div style="color: #ffffff">
                    <font size="1">&nbsp &nbsp 10. &nbsp  RECEIVER'S SIGNATURE</font>
                </div>
            </div>
            <div class=" mb-1 p-1" style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black;">
                <font size="1">
                    <div>
                        Received shipment in good order and condition.
                    </div>
                    <div class="mb-3"></div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    Receiver's Signature Required.X
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            Date:
                        </div>
                        <div class="col-md-2">
                            Time:
                        </div>
                    </div>
                    <div class="mb-2"></div>
                    <div class="row mt-2">
                        <div class="col-md-12">
                            <div>Name: &nbsp <span style="color:#ff0000;"></span></div>
                        </div>
                    </div>
                    <hr style="margin-bottom: 0.3em; margin-top: 0.3em; border: 2px #000;">
                </font>
            </div>
        </div>
    
    </div>

    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->
  </body>
</html>
