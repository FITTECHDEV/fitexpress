<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Mail\ShipmentWeighed;
use App\Models\SCMAPI;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use JsonException;
use Rawilk\Printing\Facades\Printing;
use TCPDF;

class SCMAPIController extends Controller
{

    /**
     * ConfirmShipment
     *
     * @param  mixed $request
     * @return void
     */
    public function ConfirmShipment(Request $request)
    {
        Log::info($request, ['SCM CONFIRM SHIPMENT NO REQUEST']);

        $shipmentID = $request->ShipmentID;
        $productID = $request->ProductID;

        $results = DB::select(
            "SET NOCOUNT ON;
            Declare
            @ProductID as uniqueidentifier,
            @ShipmentID as uniqueidentifier,
            @Remark as Varchar(1000),
            @Status as Varchar(100)
                EXEC dbo.sp_ShipmentInfo
            @ShipmentNo = ?,
            @ProductID = ?",
            [
                $shipmentID, $productID
            ]
        );

        Log::info($results, ['SHIPMENT INFO RESPONSE']);

        $count = intval(count($results));

        Log::info(gettype(($count) > 0));

        $status = (($count) > 0) ? ((intval(count((array)$results[0])) >= 1) ? true : false) : false;

        Log::info($status);

        Log::info("CONFIRM STATUS: " . boolval($status) . " PRODUCT COUNT: " . count($results));

        if ($count > 0) {
            if (str_contains(array_values((array)$results[0])[0], 'Failed')) {
                $status = false;
            }
        }

        $finals = [];
        foreach ($results as $key => $result) {
            $finals[$key] = (array) $result;
        }

        return json_encode(['status' => $status, 'data' => json_encode($finals)]);
    }

    /**
     * SCMWeightDetailsUpdate
     *
     * @param  mixed $request
     * @return void
     */
    public function SCMWeightDetailsUpdate(Request $request)
    {
        $validated = $request->validate([
            "scannedWeight" => "",
            "volumetricWeight" => "",
            "actualWeight" => "",
            "LoginID" => "",
            "ProcessNumber" => "",
            "length" => "",
            "width" => "",
            "SHIPMENTID" => "",
            "EquipmentType" => "",
            "Weight" => "",
            "height" => "",
            "tearWeight" => "",
            "chargeableWeight" => "",
            "EquipmentNo" => ""
        ]);

        // get user
        $user = User::where('LoginID', $validated['LoginID'])->first();
        // TODO: validate user

        // generate weight note number
        $weighNoteNo = DB::select("Select  right( '000000' + cast(Isnull(Max(Cast(Right(SW.WeightNoteNo,6) as numeric(18,0))),0)+1  as varchar(5)),6) as WeightNoteNumber
        from FIT_ShipmentWeight SW With (Nolock)
        Where Left(SW.WeightNoteNo, 4) = 'KE23'");

        // Weight note number
        $NewWeighNoteNo = 'KE' . date('y') . $weighNoteNo[0]->WeightNoteNumber;

        $id = Str::uuid();
        // Create wheightnote details
        DB::table('FIT_ShipmentWeight')->insert([
            'ID' => $id,
            'WeightNoteNo' => $NewWeighNoteNo, // ag
            // 'ShipmentNo' => $validated['ProcessNumber'],
            'ShipmentNo' => strtoupper($validated['ProcessNumber']),
            'ShipmentID' => $validated['SHIPMENTID'],
            'EquipmentType' => $validated['EquipmentType'],
            'EquipmentNumber' => strtoupper($validated['EquipmentNo']),
            'MachineWeight' => $validated['scannedWeight'],
            'TareWeight' => $validated['tearWeight'], // tear weight
            'GrossWeight' => $validated['actualWeight'], // actual weight
            'VolumeWeight' => $validated['volumetricWeight'],
            'ChargeableWeight' => $validated['chargeableWeight'],
            'Volume' => (float)$validated['length'] * (float)$validated['width'] * (float)$validated['height'],
            'Length' => $validated['length'],
            'Width' => $validated['width'],
            'Height' => $validated['height'],
            'DocumentType' => 'WeightNote',
            'CreatedBy' => $user->full_name,
            'CreatedOn' => Carbon::now(),
            'LastModifiedBy' => $user->full_name,
            'LastModifiedOn' => Carbon::now(),
        ]);

        // Decode JSON data to PHP associative array
        $arr = json_decode($request->prods, true);

        // Loop through the associative array key are ids value are quantity
        foreach ($arr as $key => $value) {
            if ((int)$value > 0) {
                DB::table('FIT_ShipmentWeightLineItems')->insert([
                    'ID' => Str::uuid(),
                    'ShipmentWeightID' => $id,
                    'ProductID' =>  str_replace('-use', '', $key),
                    'Quantity' => $value,
                    'CreatedOn' => Carbon::now(),
                ]);
            }
        }

        // pass the shipment id to the sps for update
        $results = DB::select(
            "SET NOCOUNT ON; Declare
            @Remark as Varchar(1000),
            @Status as Varchar(100)
                EXEC dbo.sp_ShipmentInfoUpdate
            @ShipmentID = ?,
            @Status = @Status OUTPUT,
            @Remark = @Remark OUTPUT
            Select @Status as Status , @Remark as Remark",
            [
                $validated['SHIPMENTID']
            ]
        );


        $response = array();
        $response["WeightNoteNo"] = $NewWeighNoteNo;
        $response["Status"] = $results[0]->Status;
        $response["Remark"] = $results[0]->Remark;

        // generate pdf for the shipment
        $shipment = DB::table('FIT_ShipmentWeight')->where('WeightNoteNo', $NewWeighNoteNo)->first();
        // ->orderBy('CreatedOn', 'desc')

        // save pdf to storage folder
        if (!empty($shipment)) {
            // send pdf to email this user
            try {
                /** generate wheight note */
                $wn =  $this->generateWeightNote($shipment);
                /**update file name and path */
                DB::table('FIT_ShipmentWeight')
                    ->where('WeightNoteNo', $NewWeighNoteNo)
                    ->update([
                        'Name' => $wn[0], //name index
                        'FilePath' => $wn[1], //path index
                    ]);

                /** add equipment to scm */
                $results = DB::select(
                    "SET NOCOUNT ON; Declare
                        @ShipmentWeightNoteID as  Varchar(1000),
                        @Remark as Varchar(1000),
                        @Status as Varchar(100)
                            EXEC dbo.sp_AddEquipment
                        @ShipmentWeightNoteID = ?,
                        @Status = @Status OUTPUT,
                        @Remark = @Remark OUTPUT
                        Select @Status as Status , @Remark as Remark",
                    [
                        $id
                    ]
                );

                Mail::to(['weights@freight-in-time.com', 'it3@freight-in-time.com', 'export1@freight-in-time.com'])
                    ->send(new ShipmentWeighed($shipment, $wn[1]));

                Log::notice('Weight Note pdf sent to email.');
            } catch (Exception $e) {
                Log::warning($e->getMessage());
                $response["Remark"] = "Email was not sent";
            }
        }
        return response()->json($response);
    }

    /**
     * generateWeightNote
     *
     * @param  mixed $shipment
     * @return array
     */
    public function generateWeightNote($shipment): array
    {

        $qty = DB::table('FIT_ShipmentWeightLineItems')
            ->where('ShipmentWeightID', $shipment->ID)
            ->sum('Quantity');

        $pdf = new TCPDF('L', PDF_UNIT, 'A5', true, 'UTF-8', false);

        // set document information
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('Freight In Time');
        $pdf->SetTitle('WEIGHT NOTE');
        $pdf->SetSubject('WEIGHT NOTE');
        $pdf->SetKeywords('weight note, shipmentweight');

        // remove default header/footer
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->setFontSubsetting(false);
        // set default monospaced font
        // $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        $pdf->SetMargins(3, 2, 2, false);

        // set image scale factor
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        // set a barcode on the page footer
        $pdf->setBarcode(date('Y-m-d H:i:s'));
        // set font
        $pdf->SetFont('helvetica', '', 10);
        $pdf->SetAutoPageBreak(False, 0);
        // add a page
        $pdf->AddPage();

        $style = array(
            'position' => 'R',
            'align' => '',
            'stretch' => true,
            'fitwidth' => true,
            'cellfitalign' => '',
            'border' => false,
            'hpadding' => 'auto',
            'vpadding' => 'auto',
            'fgcolor' => array(0, 0, 0),
            'bgcolor' => array(255, 255, 255),
            'text' => true,
            'font' => 'times',
            'fontsize' => 12,
            'stretchtext' => 4
        );

        $params = $pdf->serializeTCPDFtagParameters([$shipment->WeightNoteNo, "C128", '3', '3', 50, 25, 0.4, $style, "N"]);

        $html = '<table style="border: 2px solid black; margin: 5px;"><table style="font-size:15px;padding-top: 3px;padding-left: 5px;">
            <tr>
                <td>
                    <img src="/images/logo2.png" alt="" style="padding-top: 10px">
                </td>
                <td >
                    Freight In Time <br>
                    FIT Building <br>
                    JKIA, Second Freight Lane <br>
                    Nairobi, Kenya <br>
                    fitsales@freight-in-time.com <br>
                </td>
                <td style="text-align:center">
                    <tcpdf method="write1DBarcode" params="' . $params . '" />
                </td>
            </tr>
            </table>';

        $html .= '<div style="text-align: center; font-size: 18px"><b>WEIGHT NOTE</b></div>';
        $html .= '<table style="font-size: 14px; padding-left: 10px; margin-bottom: 5px;">
                <tr><td><b><u>SHIPMENT DETAILS</u></b></td></tr>
                </table>
                <table style="padding-left: 10px; width:100%;">
                        <tr>
                            <td style="width:20%;"><b>Shipment No.</b></td>
                            <td style="width:200px;">' . $shipment->ShipmentNo . '</td>
                            <td style="width:18%;"><b>Date</b></td>
                            <td style="width:200px;">' . date('d/m/Y', strtotime($shipment->CreatedOn)) . '</td>
                        </tr>
                        <tr>
                            <td><b>Shipper</b></td>
                            <td>' . $shipment->Shipper . '</td>
                            <td><b>Consignee</b></td>
                            <td>' . $shipment->Consignee . '</td>
                        </tr>
                        <tr>
                            <td><b>Agent</b></td>
                            <td>' . $shipment->Agent . '</td>
                            <td><b>Booking No.</b></td>
                            <td>' . $shipment->BookingNumber . '</td>
                        </tr>
                        <tr>
                            <td><b>Master No.</b></td>
                            <td>' . $shipment->MasterNumber . '</td>
                            <td><b>House No.</b></td>
                            <td>' . $shipment->HouseNumber . '</td>
                        </tr>
                        <tr>
                            <td><b>Equipment No.</b></td>
                            <td>' . $shipment->EquipmentNumber . ' (' . $shipment->EquipmentType . ')</td>
                            <td><b>Device Name</b></td>
                            <td>' . $shipment->DeviceName . '</td>
                        </tr>
                        <tr>
                            <td colspan="4">
                                <hr style="height:1px; margin:10px">
                            </td>
                        </tr>
                    </table>';
        $html .= '<table style="font-size: 14px; padding: 2px; margin-bottom: 5px;">
                    <tr>
                        <td><b>
                            <u>WEIGHT DETAILS</u>
                        </b></td>
                    </tr>
                    </table>
                    <table style="padding-left: 10px; width:100%;">
                        <tr>
                            <td style="width:20%;"><b>Shipment QTY.</b></td>
                            <td style="width:200px">' . $qty . ' PKG(s)</td>
                            <td style="width:18%;"><b>Volume</b></td>
                            <td style="width:200px">' . number_format($shipment->Volume, 3) . ' cm<sup>3</sup></td>
                        </tr>
                        <tr>
                            <td><b>Gross Weight</b></td>
                            <td>' . $shipment->MachineWeight . ' kg</td>
                            <td><b>Volume Weight</b></td>
                            <td>' . number_format($shipment->VolumeWeight, 3) . ' kg</td>
                        </tr>
                        <tr>
                            <td><b>Tare Weight</b></td>
                            <td>' . number_format($shipment->TareWeight, 2) . ' kg</td>
                            <td><b>Chargeble Weight</b></td>
                            <td>' . number_format($shipment->ChargeableWeight, 2) . ' kg</td>
                        </tr>
                        <tr>
                            <td><b>Net Weight</b></td>
                            <td>' . number_format($shipment->GrossWeight, 2) . ' kg</td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="4">
                                <hr style="height:1px; margin:10px">
                            </td>
                        </tr>
                    </table>
                    <table style="padding-left: 10px; width: 100%;">
                    <tr><td colspan="4"><b><u>OFFICE USE</u></b></td></tr>
                        <tr>
                            <td style="width:20%;"><b>Weighing Done By.</b></td>
                            <td style="width:200px;">' . $shipment->CreatedBy . '</td>
                            <td style="width:20%;"><b>Weighing Done On</b></td>
                            <td style="width:200px;">' . date('d/m/Y H:m:i', strtotime($shipment->CreatedOn)) . '</td>
                        </tr>
                        <tr>
                            <td colspan="4" style="text-align: center; padding-top: 8px">
                                <p>
                                    <i>This is a system generated Weight Note.
                                    Which does not require any authorization signature.</i>
                                </p>
                            </td>
                        </tr>
                    </table>
                </table>';
        $pdf->writeHTML($html, true, true, false, false, '');

        $name =  $shipment->WeightNoteNo . '-WeightNote.pdf';
        $path = storage_path() . '/app/WeightNotes/' . $name;

        $storage_path = 'Kenya/WeightNotes/' . $name;

        // Close and output PDF document
        $pdf->Output($path, 'F');

        Storage::disk('azure')->put($storage_path, file_get_contents($path));

        $url = Storage::disk('azure')->url($storage_path);

        // Delete local file path
        // File::delete($path);

        Log::notice('WeightNote ' . substr($shipment->WeightNoteNo, 4) . ' pdf Generated. ' . date('Y-m-d H:m:i'));

        return [$name, $url];
    }

    public function AddOrUpdateProduct(Request $request)
    {
        $code = $request->Code;
        $ShipmentID = $request->ShipmentID;
        $ProductID = $request->ProductID;
        $ProductCode = $request->ProductCode;
        $Descrption = $request->Descrption;
        $Qty = $request->Qty;
        $QtyUOM = $request->QtyUOM;
        $Length = $request->Length;
        $Width = $request->Width;
        $Height = $request->Height;
        $DIMUOM = $request->DIMUOM;
        $GrossWt = $request->TotalGrossWeight;
        $WHTUOM = $request->WHTUOM;

        Log::info(json_encode([
            $ShipmentID,
            $ProductID,
            $ProductCode,
            $Descrption,
            $Qty,
            $QtyUOM,
            $Length,
            $Width,
            $Height,
            $DIMUOM,
            $GrossWt,
            $WHTUOM,
        ]));

        $results = DB::select(
            "SET NOCOUNT ON;
                Declare
                @ShipmentID as Uniqueidentifier,
                @ProductID as Uniqueidentifier,
                @ProductCode as Varchar(10),
                @Descrption as Varchar(100),
                @Qty as decimal(8,0),
                @QtyUOM as Char(3),
                @Length as decimal(8,2),
                @Width as decimal(8,2),
                @Height as decimal(8,2),
                @DIMUOM as Char(3),
                @GrossWt as decimal(8,2),
                @WHTUOM as Char(3),
                @Status as Varchar(20),
	            @Remark as Varchar(1000)
                 EXEC dbo.sp_ProductAddorUpdate
                @ShipmentID = ?,
                @ProductID = ?,
                @ProductCode = ?,
                @Descrption = ?,
                @Qty = ?,
                @QtyUOM = ?,
                @Length = ?,
                @Width = ?,
                @Height = ?,
                @DIMUOM = ?,
                @GrossWt = ?,
                @WHTUOM = ? ,
                @Status = @Status Output ,
                @Remark = @Remark Output
                Select @Status as Status , @Remark as Remark",
            [
                $ShipmentID,
                $ProductID,
                $ProductCode,
                $Descrption,
                $Qty,
                $QtyUOM,
                $Length,
                $Width,
                $Height,
                'CMS',
                $GrossWt,
                $WHTUOM,
            ]
        );

        $products = $this->GetProducts($code, null);

        $data = [];
        foreach ($results as $key => $result) {
            $data[$key] = (array) $result;
        }

        $status = (count((array)$results[0]) > 1) ? true : false;

        // return  status and products
        return json_encode(['status' => $status, 'data' => $products['data']]);
    }

    public function GetProducts($shipmentID = null, $productID = null)
    {
        $results = DB::select(
            "
        SET NOCOUNT ON;
        Declare
        @ProductID as uniqueidentifier,
        @ShipmentID as uniqueidentifier,
        @Remark as Varchar(1000),
        @Status as Varchar(100)
        EXEC dbo.sp_ShipmentInfo
        @ShipmentNo = ?,
        @ProductID = ? ",
            [
                $shipmentID, $productID
            ]
        );

        $status = (count((array)$results[0]) > 1) ? true : false;

        $finals = [];
        foreach ($results as $key => $result) {
            $finals[$key] = (array) $result;
        }

        return (['status' => $status, 'data' => json_encode($finals)]);
    }
}
