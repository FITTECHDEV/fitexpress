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
use Rawilk\Printing\Facades\Printing;
use TCPDF;

class SCMAPIController extends Controller
{
    public function ConfirmShipment(Request $request)
    {
        // confirm shipment sp
        $shipmentID = $request->ShipmentID;
        $results = DB::select(
            "
        SET NOCOUNT ON;
        Declare
        @ShipmentID as uniqueidentifier,
        @Remark as Varchar(1000),
        @Status as Varchar(100)
        EXEC dbo.sp_ShipmentInfo
        @ShipmentNo = ?,
        @ShipmentID = @ShipmentID OUTPUT,
        @Status = @Status OUTPUT,
        @Remark = @Remark OUTPUT
        Select @ShipmentID as ShipmentID, @Status as Status , @Remark as Remark",
            [
                $shipmentID
            ]
        );

        //KE-AE-22-00808
        // KE-AE-22-00808 - success - present
        // KE-OI-22-00056 - failed-  closed
        $response = array();
        $response["ShipmentID"] = $results[0]->ShipmentID;
        $response["Status"] = $results[0]->Status;
        $response["Remark"] = $results[0]->Remark;


        return json_encode($response);
    }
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
            "Weight" => "",
            "height" => "",
            "tearWeight" => "",
            "chargeableWeight" => ""
        ]);
        // get user
        $user = User::where('LoginID', $validated['LoginID'])->first();
        // generate weight note number
        $weighNoteNo = DB::select("Select  right( '000000' + cast(Isnull(Max(Cast(Right(SW.WeightNoteNo,6) as numeric(18,0))),0)+1  as varchar(5)),6) as WeightNoteNumber
        from FIT_ShipmentWeight SW With (Nolock)
        Where Left(SW.WeightNoteNo, 4) = 'KE22'");

        $NewWeighNoteNo = 'KE' . date('y') . $weighNoteNo[0]->WeightNoteNumber;

        // insert values to db get id
        DB::table('FIT_ShipmentWeight')->insertGetId([
            'ID' => Str::uuid(),
            'WeightNoteNo' => $NewWeighNoteNo, // ag
            // 'ShipmentNo' => $validated['ProcessNumber'],
            'ShipmentNo' => $validated['ProcessNumber'],
            'ShipmentID' => $validated['SHIPMENTID'],

            'MachineWeight' => $validated['scannedWeight'],
            'TareWeight' => $validated['tearWeight'], // tear weight
            'GrossWeight' => $validated['actualWeight'], // actual weight
            'VolumeWeight' => $validated['volumetricWeight'],
            'ChargeableWeight' => $validated['chargeableWeight'],
            'Volume' => (float)$validated['length'] * (float)$validated['width'] * (float)$validated['height'],

            'Length' => $validated['length'],
            'Width' => $validated['width'],
            'Height' => $validated['height'],

            // added columns
            'DocumentType' => 'WeightNote',
            // 'Name' => '0.7-error_production.png'
            // 'FilePath' => 'KE-UPS/Others/0.7-error_production.png'


            'CreatedBy' => $user->full_name,
            'CreatedOn' => Carbon::now(),
            'LastModifiedBy' => $user->full_name,
            'LastModifiedOn' => Carbon::now(),
        ]);
        // pass the shipment id to the sps for update

        $results = DB::select(
            "
            SET NOCOUNT ON;
            Declare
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
        $shipment = SCMAPI::where('WeightNoteNo', $NewWeighNoteNo)
            ->orderBy('CreatedOn', 'desc')
            ->first();

        // save pdf to storage folder
        if (!empty($shipment)) {
            $path =  $this->generateWeightNote($shipment);

            // send pdf to email this user
            try {
                // Mail::to('weights@freight-in-time.com')
                //     ->send(new ShipmentWeighed($shipment, $path[1]));
                // Mail::to($user->Email)
                //     ->send(new ShipmentWeighed($shipment, $path));
                Log::notice('Weight Note pdf sent to email.');
            } catch (Exception $e) {
                Log::warning($e->getMessage());
                $response["Remark"] = "Email was not sent";
            }
        }
        return response()->json($response);
    }

    public function generateWeightNote($shipment): array
    {
        $pdf = new TCPDF('L', PDF_UNIT, 'A5', true, 'UTF-8', false);

        // set document information
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('Freight In Time');
        $pdf->SetTitle('WEIGHT NOTE');
        $pdf->SetSubject('WEIGHT NOTE');
        $pdf->SetKeywords('weight, note');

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

        $html = '<table style="border: 2px solid black; margin: 5px;">
                    <table style="font-size:15px;padding-top: 3px;padding-left: 5px;">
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

        $html .= '<table style="font-size: 14px; padding: 5px; margin-bottom: 5px;">
                    <tr><td><b><u>SHIPMENT DETAILS</u></b></td></tr>
                    </table> <table style="padding-left: 10px">
                            <tr>
                                <td><b>Shipment No.</b></td>
                                <td>' . $shipment->ShipmentNo . '</td>
                                <td><b>Date</b></td>
                                <td>' . date('d/m/Y', strtotime($shipment->CreatedOn)) . '</td>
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
                                <td>' . $shipment->EquipmentNumber . '</td>
                                <td><b>Device Name</b></td>
                                <td>' . $shipment->DeviceName . '</td>
                            </tr>
                            <tr>
                                <td colspan="4">
                                    <hr style="height:1px; margin:10px">
                                </td>
                            </tr>
                        </table>';
        $html .= '<table style="font-size: 14px; padding: 5px; margin-bottom: 5px;">
                    <tr>
                        <td><b>
                            <u>WEIGHT DETAILS</u>
                        </b></td>
                    </tr>
                    </table>
                    <table style="padding-left: 10px">
                        <tr>
                            <td><b>Shipment Weight.</b></td>
                            <td>' . number_format($shipment->ShipmentWeight, 2) . ' kg</td>
                            <td><b>Dimension</b></td>
                            <td>' . number_format($shipment->Length, 2) . ' X ' . number_format($shipment->Width, 2) . ' X ' . number_format($shipment->Height, 2) . ' cm</td>
                        </tr>
                        <tr>
                            <td><b>Gross Weight</b></td>
                            <td>' . $shipment->MachineWeight . ' kg</td>
                            <td><b>Volume</b></td>
                            <td>' . number_format($shipment->Volume, 3) . ' cm<sup>3</sup></td>
                        </tr>
                        <tr>
                            <td><b>Tare Weight</b></td>
                            <td>' . number_format($shipment->TareWeight, 2). ' kg</td>
                            <td><b>Volume Weight</b></td>
                            <td>' . number_format($shipment->VolumeWeight, 3). ' kg</td>
                        </tr>
                        <tr>
                            <td><b>Net Weight</b></td>
                            <td>' . number_format($shipment->GrossWeight, 2) . ' kg</td>
                            <td><b>Chargeble Weight</b></td>
                            <td>' . number_format($shipment->ChargeableWeight, 2) . ' kg</td>
                        </tr>
                        <tr>
                            <td colspan="4">
                                <hr style="height:1px; margin:10px">
                            </td>
                        </tr>
                    </table>
                    <table style="padding-left: 10px;">
                    <tr><td colspan="4"><b><u>OFFICE USE</u></b></td></tr>
                        <tr>
                            <td><b>Weighing Done By.</b></td>
                            <td>' . $shipment->CreatedBy . '</td>
                            <td><b>Weighing Done On</b></td>
                            <td>' . date('d/m/Y H:m:i', strtotime($shipment->CreatedOn)) . '</td>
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

        // output the HTML content
        $pdf->writeHTML($html, true, true, false, false, '');

        $name =  $shipment->WeightNoteNo . '-WeightNote.pdf';
        $path = storage_path() . '/app/WeightNotes/' .$name;

        $storage_path = 'Kenya/WeightNotes/' . $name;

        // $azure_path =

        // Close and output PDF document
        $pdf->Output($path, 'F');

        Storage::disk('azure')->put($storage_path, file_get_contents($path));

        File::delete($path);

        // update file name and path
        $shipment->Name = $name;
        $shipment->FilePath = $storage_path;
        $shipment->save();

        Log::notice(json_encode($shipment));

        //print the pdf
        // $printJob = Printing::newPrintTask()
        //             ->printer(71481926)
        //             ->file($path)
        //             ->send();
        // get the print job id
        // $printJob->id();

        Log::notice('WeightNote ' . substr($shipment->WeightNoteNo, 4) . ' pdf Generated. ' . date('Y-m-d H:m:i'));
        return [$name, $path];
    }
}
