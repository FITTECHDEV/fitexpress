<h1 style="text-align: center">Invoice</h1>
<table>
    <tr>
        <td>
            <table border="0.5" cellpadding="2" cellspacing="0"
                style="border-collapse: collapse; border: 1px solid black; overflow: auto; width: 100%;">
                <thead>
                    <tr>
                        <th scope="col" style="text-align: left">FROM</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="height: 177px">
                            <strong>Tax ID/EIN/VAT No.:</strong> {{ $data["Shp.VATNumber"] }}<br>

                            <strong>Contact Name:</strong> {{ $data["Shp.ContractName"] }}<br>

                            {{ $data["Shp.CompanyName"] }}<br>

                            {{ $data["Shp.AddressLine1"] }}<br>

                            {{ $data["Shp.AddressLine2"] }}<br>

                            {{ $data["Shp.City"] }}<br>

                            {{ $data["Shp.Province"] }}<br>

                            {{ $data["Shp.Country"] }}<br>

                            {{ $data["Shp.PinCode"] }}<br>
                            <strong>Email:&nbsp;</strong> {{ $data["Shp.ContractEmailID"] }}<br>

                            <strong>Phone:</strong> {{ $data["Shp.ContactPhoneNo"] }}<br>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>SHIP TO</strong></td>
                    </tr>
                    <tr>
                        <td>
                            <strong>Tax ID/VAT No.:</strong> {{ $data['Con.VATNumber'] }}<br>

                            <strong>Conctact Name:</strong> {{ $data["Con.ContractName"] }}<br>
                            {{ $data["Con.CompanyName"] }}<br>
                            {{ $data["Con.AddressLine1"] }}<br>
                            {{ $data["Con.AddressLine2"] }}<br>
                            {{ $data["Con.City"] }}<br>
                            {{ $data["Con.Province"] }}<br>
                            {{ $data["Con.Country"] }}<br>
                            {{ $data["Con.PinCode"] }}<br>
                           <strong>Email:&nbsp;</strong> {{ $data["Con.ContractEmailID"] }}<br>

                            <strong>Phone:</strong> {{ $data["Con.ContactPhoneNo"] }}<br>
                        </td>
                    </tr>
                </tbody>
            </table>
        </td>
        <td>
            <table border="0.5" cellpadding="2" cellspacing="0"
                style="border-collapse: collapse; border: 1px solid black; overflow: auto; width: 100%;">
                <thead>
                    <tr>
                        <th scope="col" style="text-align: left"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="height: 191px">
                            <strong>Waybill Number:</strong> {{ $data["WaybillNumber"] }}<br>

                            <strong>Shipment ID:</strong> {{ $data["ShipmentID"] }}
                            <br>
                            <table>
                                <tr>
                                    <td>
                                        <img src="{{ $image }}" style="width: 200px; height: 45px">
                                    </td>
                                </tr>
                            </table>
                            <br>

                            <strong>Date:</strong> {{ \Carbon\Carbon::parse($data["ShpDate"])->format("d M Y") }}<br>

                            <strong>Invoice No:</strong>&nbsp;{{ $data["InvoiceNo"] }}<br>

                            <strong>PO No:</strong>&nbsp; {{ $data["PONo"] }}<br>

                            <strong>Terms of Sale (Incoterms):</strong> {{ $data["TermOfSale"] }}<br>

                            <strong>Reason For Export:</strong> OTHER<br>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>SOLD TO INFFORMAITION</strong></td>
                    </tr>
                    <tr>
                        <td style="">
                            <strong>Tax ID/VAT No.:</strong> {{ $data['Con.VATNumber'] }}<br>
                            <strong>Conctact Name:</strong> {{ $data["Con.ContractName"] }}<br>
                            {{ $data["Con.CompanyName"] }}<br>
                            {{ $data["Con.AddressLine1"] }}<br>
                            {{ $data["Con.AddressLine2"] }}<br>
                            {{ $data["Con.City"] }}<br>
                            {{ $data["Con.Province"] }}<br>
                            {{ $data["Con.Country"] }}<br>
                            {{ $data["Con.PinCode"] }}<br>
                            <strong>Email:&nbsp;</strong> {{ $data["Con.ContractEmailID"] }}<br>
                            <strong>Phone:</strong> {{ $data["Con.ContactPhoneNo"] }}<br>
                        </td>
                    </tr>
                </tbody>
            </table>
        </td>
    </tr>
</table>
<br>
<br>
<table>
    <tr>
        <td style="height:300px;">
            <table border="0.5" cellpadding="2" cellspacing="0"
                style="border-collapse: collapse; border: 1px solid black; overflow: auto; width: 100%;">
                <thead>
                    <tr>
                        <th scope="col" style="text-align: left"><strong>Units</strong></th>
                        <th scope="col"><strong>WEIGHT/UOM</strong></th>
                        <th scope="col"><strong>Description Of Goods/Part No.</strong></th>
                        <th scope="col"><strong>Harm. Code</strong></th>
                        <th scope="col"><strong>C/T/O</strong></th>
                        <th scope="col"><strong>Unit Value</strong></th>
                        <th scope="col"><strong>Total Value</strong></th>
                    </tr>
                </thead>
                <tbody style="height: 900px">
                    @foreach ($details as $detail)
                    <tr>
                        <td>1</td>
                        <td>{{ $detail->ChgWeight }}&nbsp; KG</td>
                        <td>{{ $detail->Description }}</td>
                        <td></td>
                        <td></td>
                        <td>{{ number_format($detail->UnitValue,2) }}</td>
                        <td>{{ number_format($detail->TotalValue,2) }}</td>
                    </tr>
                    @endforeach

                </tbody>
            </table>
        </td>
    </tr>
</table>

<br />

<table style=" width: 100%;">
    <tr>
        <td>
            <hr />
            <strong>Additional Comments:</strong>

        </td>
    </tr>

</table>
<br>
<br>
<table>
    <tr>
        <td>
            <table align="left" cellpadding="2" cellspacing="0"
                style=" border-collapse: collapse; border: 1px solid black; overflow: auto; width: 100%;">
                <tbody>
                    <tr>
                        <td style="height:159px">
                            <strong>Declaration Statement:</strong>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <table>
                                <tr>
                                    <td><strong>Shipper:</strong> </td>
                                    <td><strong>Date:</strong> </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </tbody>
            </table>
        </td>
        <td>
            <table align="right" cellpadding="2" cellspacing="0" border="0.5"
                style=" border-collapse: collapse; border: 1px solid black; overflow: auto; width: 100%;">
                <tbody>
                    <tr>
                        <td style="text-align: right">
                            Invoice Line Total:<br>

                            Discount/Rebate:<br>

                            Invoice Sub-Total:<br>

                            Freight:<br>

                            Insurance:<br>

                            Other:<br>

                            Total Invoice Amount:<br>
                        </td>
                        <td style="text-align: right;">
                            {{ number_format($data['TotalDeclaredValue'], 2)  }}<br>

                            0.00<br>

                            {{ number_format($data['TotalDeclaredValue'], 2)  }}<br>

                            0.00<br>

                            0.00<br>

                            0.00<br>

                            {{ $data['Currency'] }}&nbsp;{{ number_format($data['TotalDeclaredValue'], 2)  }}<br>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: right;">
                            Total Number of Packages:<br>

                            Total Weight:<br>
                        </td>
                        <td style="align: left;">
                            {{ $data['TotalPackages'] }}<br>

                            {{ $data['TotalChgWeight'] }} &nbsp;KGS<br>
                        </td>
                    </tr>
                </tbody>
            </table>
        </td>
    </tr>
</table>
