<p style="text-align: center">PACKING LIST</p>
<p>DATE: {{ \Carbon\Carbon::parse($data['ShpDate'])->format('d M Y') }}</p>
<table border="0.5" align="left" cellpadding="2" cellspacing="0" style="
    border-collapse: collapse;
    border: 1px solid black;
    width: 100%;
    overflow: auto;
  ">
    <tbody>
        <tr>
            <td style="text-align: left">
                <strong>SHIPPER</strong>
            </td>
            <td style="text-align: left">
                <strong>CONSIGNEE</strong>
            </td>
        </tr>
        <tr>
            <td>
                <strong>TAX ID/VAT:</strong>  {{ $data['Shp.VATNumber'] }}<br>
                <strong>Contact Name:</strong>{{ $data['Shp.ContractName'] }}<br>
                {{ $data['Shp.CompanyName'] }}<br>
                {{ $data['Shp.AddressLine1'] }}<br>
                {{ $data['Shp.AddressLine2'] }}<br>
                {{ $data['Shp.City'] }}<br>
                {{ $data['Shp.Province'] }}<br>
                {{ $data['Shp.Country'] }}<br>
                {{ $data['Shp.PinCode'] }}<br>
                <strong>Email:&nbsp;</strong> {{ $data["Shp.ContractEmailID"] }}<br>

                <strong>Phone.:&nbsp;</strong>{{ $data['Shp.ContactPhoneNo'] }}<br>
            </td>
            <td style="text-align: left">
                <strong>TAX ID/VAT:</strong>  {{ $data['Con.VATNumber'] }}<br>
                <strong>Contact Name:</strong>{{ $data['Con.ContractName'] }}<br>
                {{ $data['Con.CompanyName'] }}<br>
                {{ $data['Con.AddressLine1'] }}<br>
                {{ $data['Con.AddressLine2'] }}<br>
                {{ $data['Con.City'] }}<br>
                {{ $data['Con.Province'] }}<br>
                {{ $data['Con.Country'] }}<br>
                {{ $data['Con.PinCode'] }}<br>
                <strong>Email:&nbsp;</strong> {{ $data["Con.ContractEmailID"] }}<br>
                <strong>Phone.:&nbsp;</strong>{{ $data['Con.ContactPhoneNo'] }}<br>
            </td>
        </tr>
    </tbody>
</table>
<br>
<br>
<table align="left" border="0.5" cellpadding="2" cellspacing="0"
    style="border-collapse: collapse; border: 1px solid black; width: 100%">
    <tbody>
        <tr>
            <td style="">
                <strong>SHIPMENT INFORMATION</strong>
            </td>
            <td style="vertical-align: top;">
                <strong>PACKAGE INFORMATION</strong>
            </td>
        </tr>
        <tr>
            <td>
                <strong>SHIPMENT NUMBER:</strong>&nbsp; {{ $data['ShipmentID'] }}<br>
                <strong>INVOICE NUMBER:</strong>&nbsp; {{ $data['InvoiceNo'] }}<br>
                <strong>PO NUMBER:</strong>&nbsp; {{ $data['PONo'] }}<br>
                <strong>TOTAL # OF PACKAGES:</strong>&nbsp; {{ $data['TotalPackages'] }}<br>
                <strong>TOTAL SHIPMENT WEIGHT:</strong>&nbsp; {{ $data['TotalChgWeight'] }}&nbsp;KGS
            </td>
            <td>
                PACKAGE: {{ $data['TotalPackages'] }}<br>
                TRACKING NUMBER: <br>
                PACKAGE WEIGHT: {{ $data['TotalChgWeight'] }}&nbsp; KGS
            </td>
        </tr>
    </tbody>
</table>
<br>
<br>
<table align="" border="0.5" cellpadding="2" cellspacing="0"
    style="border-collapse: collapse; border: 1px solid black; width: 100%">
    <tbody>
        <tr>
            <td style="padding-left:2px;"><strong> DESCRIPTION OF GOODS</strong></td>
            <td style=""><strong>SPECIAL MARKS &amp; NUMBERS</strong></td>
            <td style=""><strong>NO.OF UNITS</strong></td>
            <td style=""><strong>WEIGHT/UOM</strong></td>
        </tr>
        @foreach ($details as $detail)
        <tr >
            <td style="">{{ $detail->Description }}</td>
            <td style=""></td>
            <td style="">1</td>
            <td style="">{{ number_format($detail->ChgWeight, 2) }}&nbsp; KG</td>
        </tr>
        @endforeach
    </tbody>
</table>
<br>
<br>
<table cellpadding="2" cellspacing="1" style="border-collapse: collapse; border: 1px solid black; width: 100%">
    <tbody>
        <tr>
            <td style="height: 50px;">
               <strong>SHIPPER MEMO:</strong><br>
            </td>
        </tr>
    </tbody>
</table>
