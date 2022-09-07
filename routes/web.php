<?php

use App\Http\Controllers\SCMController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ShipmentController;
use App\Models\FIT_ExpressDocument;
use App\Models\FIT_ExpressPartyDetail;
use App\Models\FIT_ExpressPaymentDetail;
use App\Models\FIT_ExpressProductDetail;
use App\Models\FIT_ExpressShipmentInfo;
use App\Models\FIT_ExpressSubmissionDetail;
use App\Models\SCMAPI;
use App\Models\Surcharge;
use App\Models\ZipCode;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;
use Codedge\Fpdf\Fpdf\Fpdf;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Rawilk\Printing\Facades\Printing;
use Ups\Entity\Address;
use Ups\Entity\Dimensions;
use Ups\Entity\Package;
use Ups\Entity\PaymentInformation;
use Ups\Entity\ReferenceNumber;
use Ups\Entity\Service;
use Ups\Entity\ShipFrom;
use Ups\Entity\ShipmentRequestLabelSpecification;
use Ups\Entity\ShipmentTotalWeight;
use Ups\Entity\ShipTo;
use Ups\Entity\UnitOfMeasurement;
use Ups\Shipping;

Auth::routes(['register' => false]);

Route::get('/', [App\Http\Controllers\ShipmentController::class, 'index'])->name('home');
Route::get('/home', [App\Http\Controllers\ShipmentController::class, 'index'])->middleware('IsActive');
Route::get('getShipper', [App\Http\Controllers\ShipmentController::class, 'getShipper'])->name('getShipper');
Route::post('shipment/processShipment', [App\Http\Controllers\ShipmentController::class, 'processShipment'])->name('processShipment');

Route::resource('shipment', App\Http\Controllers\ShipmentController::class)->except(['create']);
Route::get('/shipment/create/{shipmentType}', [App\Http\Controllers\ShipmentController::class, 'create'])
    ->name('shipment.create')->middleware(['auth', 'signed']);

Route::post('/package/delete', [App\Http\Controllers\ShipmentController::class, 'deletePackage'])->name('deletePackage');
Route::get('/get-province-state', [App\Http\Controllers\ShipmentController::class, 'getProvinceState'])->name('shipment.getProvinceState');
Route::get('get-ups-contracts', [App\Http\Controllers\ShipmentController::class, 'getUpsContracts'])->name('shipment.getUpsContracts');
Route::get('/tracking/{tracking_number}', [ShipmentController::class, 'track'])->middleware('auth');
// send mail
Route::get('/shipment/send-shipper-mail/{id}', [ShipmentController::class, 'sendShipperMail']);

Route::get('/profile', [App\Http\Controllers\UserController::class, 'profile'])->name('profile');

Route::get('/scmIntergration/{id?}', [SCMController::class, 'generateAndPushXML'])->middleware(['auth']);
Route::get('/admin-dashboard', [SCMController::class, 'index'])->name('admin_dashboard')->middleware(['auth', 'signed']);
/**
 * Get SCM Submission Errors
 */
Route::get('/submission_errors/{criteria}/{submissionId}', function ($criteria, $submissionId) {
    $response = DB::table('FIT_ExpressSubmissionDetails')->where('Id', $submissionId)->pluck($criteria);
    return $response;
})->middleware(['auth']);
/**
 * Manually push charges to SCM
 */
Route::get('/push-charges/{chargeID}', function ($chargeID) {
    if ($chargeID == null) {
        return false;
    }
    // push  charges
    $charge_results = DB::select(
        'SET NOCOUNT ON;
	Declare
	@ShipmentInfoID as Uniqueidentifier,
	@Status as Varchar(30),
	@Remark as Varchar(1000)
		Exec [dbo].[Sp_AddUPSCharges]
	@ShipmentInfoID = ?,
	@status=@status OUTPUT,
	@Remark =@Remark OUTPUT
	Select @Status as Status, @Remark as Remark',
        [$chargeID]
    );
    if ($charge_results[0]->Status != 'Failed') {
        Log::notice($chargeID . " Charges Pushed " . $charge_results[0]->Remark);
        Alert::success('Add Charges', $charge_results[0]->Remark)->persistent(true, false);
    } else {
        Log::warning($chargeID . " Charges Not Pushed " . $charge_results[0]->Remark);
        Alert::warning('Add Charges', $charge_results[0]->Remark)->persistent(true, false);
    }
    FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $chargeID)
        ->update([
            "AddChargeRespond" => $charge_results[0]->Remark,
            "CreatedBy" => Auth::user()->full_name,
            "LastModifiedBy" => Auth::user()->full_name,
            "LastModifiedOn" => Carbon::now(),
        ]);
    return redirect()->back();
})->name('push-charges')->middleware(['auth', 'signed']);
/**
 * Manually push documents to SCM
 */
Route::get('/push-documents/{documentID}', function ($documentID) {
    if ($documentID == null) {
        return false;
    }
    // push  document sp
    $doc_results = DB::select(
        'SET NOCOUNT ON;
	Declare
	@ShipmentInfoID as Uniqueidentifier,
	@Status as Varchar(30),
	@Remark as Varchar(1000)
		Exec [dbo].[Sp_AddDocumentRecord]
	@ShipmentInfoID = ?,
	@status=@status OUTPUT,
	@Remark =@Remark OUTPUT
	Select @Status as Status, @Remark as Remark',
        [$documentID]
    );
    if ($doc_results[0]->Status != 'Failed') {
        Log::notice($documentID . " Charges Pushed " . $doc_results[0]->Remark);
        Alert::success('Add Document', $doc_results[0]->Remark)->persistent(true, false);
    } else {
        Log::error($documentID . " Charges Not Pushed " . $doc_results[0]->Remark);
        Alert::warning('Add Document', $doc_results[0]->Remark)->persistent(true, false);
    }
    // update DB Table
    FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $documentID)
        ->update([
            "DocumentRespond" => $doc_results[0]->Remark,
            "CreatedBy" => Auth::user()->full_name,
            "LastModifiedBy" => Auth::user()->full_name,
            "LastModifiedOn" => Carbon::now(),
        ]);
    return redirect()->back();
})->name('push-documents')->middleware(['auth', 'signed']);
/**
 * Download XML File
 */
Route::get('/download-xml/{xmlID}', function ($xmlID) {
    $xml_db_string = DB::table('FIT_ExpressSubmissionDetails')
        ->where('Id', $xmlID)
        ->select('FileRespondSend', 'ReferenceNo');
    if ($xml_db_string->exists()) {
        $xml_db_string = $xml_db_string->first();
        $xml_string = $xml_db_string->FileRespondSend;
        libxml_use_internal_errors(true);
        $doc = simplexml_load_string($xml_string);
        // $xml = explode("\n", $xml_string);
        if (!$doc) {
            // $errors = libxml_get_errors();
            Alert::warning('The XML File is not properly formarted.')->persistent(true, false);
            libxml_clear_errors();
        }
        return response()->streamDownload(function () use ($xml_string) {
            echo $xml_string;
        }, $xml_db_string->ReferenceNo . '-uploaded.xml');
    } else {
        Alert::info('Resource Not Found');
        return redirect()->back();
    }
})->name('download-xml')->middleware(['auth', 'signed']);

Route::group(['middleware' => 'auth'], function () {
    Route::get('/calculator', function () {

        $countries = Cache::rememberForever('countryList', function () {
            return DB::select('SET NOCOUNT ON; Declare  @Filter as Varchar(50)
            Exec sp_CountryList @Filter = ?', ['']);
        });

        $locations = Cache::rememberForever('locationsList', function () {
            return DB::select('SET NOCOUNT ON;
            Declare  @Filter as Varchar(50)
            Exec sp_LocalLocationList @Filter = ?', ['']);
        });

        return view('shipment.calculator', compact('countries', 'locations'));
    })->name('calculator');

    Route::get('calculate-shipment-data', [ShipmentController::class, 'calculateShipmentData']);

    Route::get('/country/list', function () {
        return DB::select('SET NOCOUNT ON; Declare  @Filter as Varchar(50) Exec sp_CountryList @Filter = ?', ['']);
    });

    Route::resource('settings', SettingsController::class);

    // Route::get('log-viewer', [\Rap2hpoutre\LaravelLogViewer\LogViewerController::class, 'index']);

    Route::get('/azure/{subDir}/{fileName}', function ($subDir, $fileName) {
        $disk = Storage::disk('azure');
        if (\request()->has('multiple') &&   \request()->multiple) {
            $awb_label_name = $fileName . '-AWB-label(s).pdf';
            $awb_label_url = 'KE-UPS/AWB/' . $awb_label_name;
            $awb_label_remote_url = $disk->url($awb_label_url);
            if (!$disk->exists($awb_label_url)) {
                // dd('here');
                // get file names form packagedetails
                // get the shipment info id get its packages with awbfile name
                $db_filenames = DB::table('FIT_ExpressShipmentInfo')
                    ->join('FIT_ExpressProductDetails', 'FIT_ExpressProductDetails.ExpressShipmentInfoID', '=', 'FIT_ExpressShipmentInfo.Id')
                    ->where('UPSTrackingNo', $fileName)
                    ->where('FIT_ExpressProductDetails.IsActive', 1)
                    ->where('FIT_ExpressProductDetails.IsDeleted', 0)
                    ->whereNull('FIT_ExpressProductDetails.DeletedOn')
                    ->pluck('AWBFileName');
                // $db_filenames = (DB::table('FIT_ExpressProductDetails')
                //     ->where('ExpressShipmentInfoID', $fileName)
                //     ->pluck('AWBFileName')->toArray());

                if ($subDir == 'AWB') {
                    // abort(404);
                    try {
                        $pdf = new FPDF('L', 'mm', array(148, 210));
                        foreach ($db_filenames as $key => $db_filename) {
                            $url = 'KE-UPS/AWB/' . $db_filename;
                            $remoteUrl = $disk->url($url);

                            $pdf->AddPage();
                            $pdf->Image($remoteUrl, 2, 2, 206, 144);
                        }
                        //                        dd($db_filenames);
                        $file_name = explode('.', $db_filenames[0])[0];
                        $pdf->Output('I', $file_name . '-label(s).pdf');
                        exit;
                    } catch (Exception $e) {
                        Log::warning($e->getMessage());
                        Alert::warning($e->getMessage());
                        return redirect()->back();
                    }

                    return false;
                }
            } else {
                return Response::make(file_get_contents($awb_label_remote_url), 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="' . $fileName . '"'
                ]);
            }
            return false;
        }
        // dd('out ');
        $remoteFilePath = 'KE-UPS/' . $subDir . '/' . $fileName;
        if (in_array('pdf', explode('.', $fileName))) {

            if ($disk->exists($remoteFilePath)) {
                return Response::make(file_get_contents($disk->url($remoteFilePath)), 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="' . $fileName . '"'
                ]);
            } else {
                // if it is receipt
                if ($subDir == 'Receipt') {
                    Alert::info("Kindly Contact Support. !!");
                    return redirect()->back();
                }
                // upload file
                Storage::disk('azure')->put($remoteFilePath, file_get_contents($fileName));

                return Response::make(file_get_contents($fileName), 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="' . $fileName . '"'
                ]);
            }
        }

        if (!$disk->exists($remoteFilePath)) {
            // abort(404);
            Alert::info('File Not Found !');
            return redirect()->back();
        }

        $remoteUrl = $disk->url($remoteFilePath);
        //TODO: convert AWB to PDF
        if ($subDir == 'AWB') {
            // array(148 , 210)
            $pdf = new FPDF('L', 'mm', array(148, 210));
            $pdf->AddPage();
            $img = file_get_contents($remoteUrl);
            //793.92 px by  1122.24px
            // $pdf->Image($remoteUrl, 3, 3,200, 120);
            $pdf->Image($remoteUrl, 2, 2, 206, 144);
            $file_name = explode('.', $fileName)[0];
            $pdf->Output('I', $file_name . '-label(s).pdf');
            exit;
            return false;
        }

        if ($subDir != 'Others') {
            return Response::make(file_get_contents($remoteUrl), 200, [
                'Content-Type' => ($subDir == 'AWB') ? 'blob' : 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $fileName . '"'
            ]);
        }

        return $disk->download($remoteFilePath, $fileName, ['Content-Type' => 'blob']);
    });

    Route::post('/cancel/shipment', function (Request $request) {
        // dd('here');
        // todo: check authorization
        if (!Auth::user()->canCancelShipment() && !empty($request->shipmentID)) {
            Alert::warning('You are unauthorised to cancel shipmets. !!')->persistent(true, false);
            return redirect()->back();
        }
        try {
            $remarks = [];
            //cancel shipment on ups
            $ship = new \App\Models\Shipment();
            $cancel_url = env('CANCEL_SHIPMENT_SANDBOX', 'FALSE') ? 'https://wwwcie.ups.com/ups.app/xml/Void' : 'https://onlinetools.ups.com/ups.app/xml/Void';
            // dd($cancel_url);
            $availability = ($ship->isSiteAvailible($cancel_url));
            if (!$availability) {
                return response()->json([ 
                    "TransactionReference" => [],
                    "ResponseStatusCode" => "0",
                    "ResponseStatusDescription" => "Failure",
                    "Error" => [
                        "ErrorSeverity" => "Hard",
                        "ErrorCode" => "404",
                        "ErrorDescription" => "Server Not Found."
                    ]
                ]);
            }
            // dd($request->shipmentIdentificationNumber);
            // decrypt logins
            $upsLoginPassword = Crypt::decryptString(auth()->User()->userProfile->UPSPassCode);
            $upsLoginId = Crypt::decryptString(auth()->User()->userProfile->UPSLoginID);
            $upsApiId = Crypt::decryptString(auth()->User()->userProfile->UPSAPIID);
            $shipmentIdentificationNumber = ($request->shipmentIdentificationNumber);

            // dd($shipmentIdentificationNumber);

            $xml_row = '<?xml version="1.0" encoding="UTF-8"?>
                         <AccessRequest xml:lang="en-US">
                            <AccessLicenseNumber>' . $upsApiId . '</AccessLicenseNumber>
                            <UserId>' . $upsLoginId . '</UserId>
                            <Password>' . $upsLoginPassword . '</Password>
                         </AccessRequest>
                      <?xml version="1.0" encoding="UTF-8"?>
                      <VoidShipmentRequest>
                        <Request>
                           <RequestAction>1</RequestAction>
                        </Request>
                           <ShipmentIdentificationNumber>' . $shipmentIdentificationNumber . '</ShipmentIdentificationNumber>
                      </VoidShipmentRequest>';
            $clean_xml =  preg_replace('/&(?!#?[a-z0-9]+;)/', '&amp;', $xml_row);
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $cancel_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => $xml_row,
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/xml, application/x-www-form-urlencoded, charset=utf-8',
                    "Content-Length: " . strlen($xml_row),
                    "Connection: keep-alive",
                    "Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8"
                ),
            ));

            $response = curl_exec($curl);

            // check for curl errors
            if (curl_errno($curl)) {
                $error_msg = curl_error($curl);
            }
            curl_close($curl);
            if (isset($error_msg)) {
                Log::warning($error_msg);
            }

            $xml = simplexml_load_string($response, null, LIBXML_NOCDATA);
            $json = json_encode($xml);
            Log::info($json);
            $xml_array_response = json_decode($json, TRUE);
            Log::info(json_encode($xml_array_response));
            if ($xml_array_response['Response']['ResponseStatusCode'] == 1) {
                Log::notice('Shipment was voided on UPS.');
                //cancell the shipment on scm
                $cancel_status = DB::select(
                    'SET NOCOUNT ON;
                    Declare
                    @ShipmentInfoID as Uniqueidentifier,
                    @Status as Varchar(20),
                    @Remark as Varchar(100)
                        Exec [dbo].[sp_SCMBookingCancellation]
                    @ShipmentInfoID = ?,
                    @status=@status OUTPUT,
                    @Remark =@Remark OUTPUT
                    Select @Status as Status, @Remark as Remark',
                    [$request->shipmentID]
                );
                Log::info($cancel_status[0]->Remark);
                // update shipment status to cancelled
                DB::table('FIT_ExpressShipmentInfo')->where('Id', $request->shipmentID)
                    ->update([
                        'ShipmentStatus' => 'Cancelled',
                        'IsDeleted' => 0,
                        'IsActive' => 1,
                        'CancelledOn' => Carbon::now()->toDateTimeString(),
                        'CancelledBy' => Auth::user()->full_name,
                        'CancelReason' => $request->cancelReason,
                    ]);
            }
        } catch (Exception $th) {
            Log::warning($th);
            return response()->json([
                "TransactionReference" => [],
                "ResponseStatusCode" => "0",
                "ResponseStatusDescription" => "Failure",
                "Error" => [
                    "ErrorSeverity" => "Hard",
                    "ErrorCode" => "500",
                    "ErrorDescription" => $th->getMessage()
                ]
            ]);
        }

        Log::info(json_encode($xml_array_response['Response']));

        return response()->json($xml_array_response['Response']);
    });

    Route::post('/whatsapp', function (Request $request) {

        return response()->json(['status' => true, 'title' => 'Empty !!', 'icon' => 'info', 'message' => 'We are working on this feature.']);

        // TODO: validate request signature
        if (!$request->hasValidSignature()) {
            abort(401);
        }
        if (empty($request)) {
            Alert::info('Be Adviced. !!', 'Request Is empty.');
            return response()->json(['status' => true, 'title' => 'Empty !!', 'icon' => 'info', 'message' => 'Request Is Empty']);
        }
        try {
            \request()->user()->notify(new \App\Notifications\ShipmentProcessed($request, $request->tel));
            Alert::success('Success');
            Log::notice('Whatsapp message sent to ' . $request->tel);
            return response()->json(['status' => true, 'title' => 'Message Sent !!', 'icon' => 'success', 'message' => 'Message sent']);
        } catch (Exception $e) {
            Log::error($e);
            return response()->json(['status' => false, 'title' => 'Error !!', 'icon' => 'error', 'message' => 'Something went wrong.']);
        }
        return redirect()->route('home')->with('status', 'Order Placed!');
    })->name('whatsapp')->middleware(['signed']);

    Route::get('/shipment/awb/get-resource-markup/{trackingNo}', function ($trackingNo) {
        if (!\request()->hasValidSignature()) {
            abort(401);
        }
        $fileName = $trackingNo . '-AWB.gif';
        $remoteFilePath = 'KE-UPS/AWB/' . $fileName;
        $disk = Storage::disk('azure');
        if (!$disk->exists($remoteFilePath)) {
            abort(404);
        }
        $remoteUrl = $disk->url($remoteFilePath);
        //Anchor: convert file to pdf for awb

        return Response::make(file_get_contents($remoteUrl), 200, [
            'Content-Type' => (true) ? 'blob' : 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $fileName . '"'
        ]);
    })->name('awbAccess')->middleware(['signed']);
});

/* Get Company data*/
Route::post('getCompanyData', function () {
    $UPSShipFromCode = \request()['UPSShipFromCode'];
    $query = \request()['query'];
    $ServiceType = \request()['ServiceType'];
    $results = DB::select(
        "SET NOCOUNT ON;
                        DECLARE @UPSShipFromCode as Varchar(60),
                                @ServiceType as Varchar(10),
                                @Filter as varchar(20)
                        EXEC [dbo].[sp_ShiptoList]
                        @UPSShipFromCode = ?,
                        @Filter = ?,
                        @ServiceType = ?",
        [$UPSShipFromCode, $query, $ServiceType]
    );
    return $results;
});


Route::get('/zipcode/validation', function () {
    $countryCode = \request()->countryCode;
    if (empty($countryCode)) {
        return ['maxLength' => '', 'minLength' => ''];
    }
    $zipCode = new ZipCode();
    $results = $zipCode->validation($countryCode);

    return $results;
});
/** Surcharge check */
Route::get('/surcharge/check', function () {
    $countrycode = \request()->countryCode;
    $zipcode = \request()->zipCode;
    $criteria = \request()->criteria;
    if (empty($countrycode) || empty($zipcode)) {
        return [
            'surcharge' => '',
            'type' => '',
            'remark' => '',
        ];
    }

    $surcharge = new Surcharge();
    $results = $surcharge->surchargeCheck($countrycode, $zipcode, $criteria);

    return $results;
});
/**
 * TEST ROUTES
 */
Route::get('/test/{id}', function ($id) {

    abort(404);

    // $id = 'C88C87F9-15D0-4F97-B9C6-3AD3CEA44A3F';

    $shipment = FIT_ExpressShipmentInfo::where('Id', $id)->first();
    $product = FIT_ExpressProductDetail::where('ExpressShipmentInfoID', $id)->first();
    $shipTo = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $id)
        ->where('PartyType', 'shipTo')->first();
    $payment = FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', $id)->first();
    $shipFrom = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $id)
        ->where('PartyType', 'shipFrom')->select('ShipFromAttentionName', 'CompanyName')->first();
    //dd($product);
    $invoiceShipmentData = [
        'shipmentID' => $id,
        'ServiceType' => 'Export',
        'UPSTrackingNo' => $shipment->UPSTrackingNo,
        'TotalPackages' => $shipment->TotalPackages,
        'TotalChgWeight' => (float)$shipment->TotalChgWeight,
        'UOMWeight' => $product->UOMWeight,
        'UOMDimensions' => $product->UOMDimensions,
        'ShipToCountry' => $shipTo->Country,
        'ShipToProvince' => $shipTo->Province,
        'ShipFromAttentionName' => $shipFrom->ShipFromAttentionName,
        'CompanyName' => $shipTo->CompanyName,
        'DocumentType' => $shipment->DocumentType,
        'PaymentMode' => $payment->PaymentMode,
        'RefNo' => $payment->RefNo,
        'NetPayable' => (float)$payment->NetPayable,
        'Length' => (float)$product->PackageLength,
        'Width' => (float)$product->PackageWidth,
        'Height' => (float)$product->PackageHeight,
    ];

    $rcpt = '';
    // update the receipt no columnt
    if ($payment->ReceiptNo == '') {
        $pay = new FIT_ExpressPaymentDetail();
        $rcpt = $pay->generateReceiptNo();
        // generate invoice / receipt no
        FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', $id)->update([
            'ReceiptNo' => $rcpt
        ]);
    } else {
        $rcpt = $payment->ReceiptNo;
    }


    $shipmentAccNo = Auth::user()->userProfile->ShippingAccount;


    $invoiceShipmentData['ReceiptNo'] = $rcpt;

    //    dd($invoiceShipmentData);
    $style = array(
        'position' => 'C',
        'align' => '',
        'stretch' => true,
        'fitwidth' => true,
        'cellfitalign' => '',
        'border' => false,
        'hpadding' => 'auto',
        'vpadding' => 'auto',
        'fgcolor' => array(0, 0, 0),
        'bgcolor' => array(247, 249, 250),
        'text' => true,
        'font' => 'helvetica',
        'fontsize' => 8,
        'stretchtext' => 4
     );
    // pdf
    $html2pdf = new TCPDF('L', PDF_UNIT, 'A5', true, 'UTF-8', false);
    $html2pdf->SetAutoPageBreak(TRUE, 0);
    $params = $html2pdf->serializeTCPDFtagParameters([$invoiceShipmentData['ReceiptNo'], "C93", 65, 1, "", "", "", $style, "N"]);

    $content = view('invoice', [
        'shipment' => $shipment, 'shipmentNo' => $shipmentAccNo, 'product' => $product,
        'payment' => $payment, 'shipTo' => $shipTo, 'shipFrom' => $shipFrom,
        'data' => $invoiceShipmentData,
        'barcode' => $params
    ])->render();
    // $html2pdf = new TCPDF('L', 'A5', 'en');

    // set document information
    $html2pdf->SetCreator(PDF_CREATOR);
    $html2pdf->SetAuthor('Freight In Time');
    $html2pdf->SetTitle('Air Waybill Receipt');
    $html2pdf->SetSubject('Air Waybill');
    $html2pdf->SetKeywords('Freight, Shipment, Shipping, Receipt, Airwaybill');

    // remove default header/footer
    $html2pdf->setPrintHeader(false);
    $html2pdf->setPrintFooter(false);

    // set default monospaced font
    // $html2pdf->SetDefaultMonospacedFont(html2pdf_FONT_MONOSPACED);

    // set margins
    $html2pdf->SetMargins(3, 5, 2, false);

    // set image scale factor
    $html2pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

    // set font
    $html2pdf->SetFont('times', '', 10);

    // add a page
    $html2pdf->AddPage();
    // $html2pdf->setModeDebug();
    $html2pdf->writeHTML($content);

    $receiptFileName = $rcpt . '-Receipt.pdf';

    $html2pdf->Output('invoices/' . $receiptFileName, 'F');
    // remote path

    $invoice_local_path = public_path('invoices/' . $receiptFileName);

    // check if file exists on azure
    $file_in_azure = Storage::disk('azure')->exists('KE-UPS/Receipt/' . $receiptFileName);
    if (!$file_in_azure) {
        // push the file to azure
        Storage::disk('azure')->put('KE-UPS/Receipt/' . $receiptFileName, file_get_contents($invoice_local_path));
    }

    Alert::success('Receipt Generated and uploaded. !!');
    return redirect()->back();

});

Route::get('/scm', function () {

    // Mail::raw('Hi, welcome user!', function ($message) {
    //     $message->to('it3@freight-in-time.com')
    //       ->subject('Confirmation Email');
    //   });

    // $results = DB::select(
    // "SET NOCOUNT ON;
    // Declare
    // @ProductID as uniqueidentifier,
    // @ShipmentID as uniqueidentifier,
    // @Remark as Varchar(1000),
    // @Status as Varchar(100)
    // EXEC dbo.sp_ShipmentInfo
    // @ShipmentNo = ?,
    // @ProductID = ?",
    //     [
    //         'KE-AE-22-00810', 'B6FAF662-DB9D-414F-AAFF-AEC4011EB683'
    //     ]
    // );
    // dd($results);
    // $printJob = Printing::newPrintTask()
    // ->printer('')
    // ->file(public_path().'/invoices/2206200010-Receipt.pdf')
    // ->send();

    // dd($printJob->id());

    // dd((bool)\request()->user()->userProfile()->pluck('LocalAWB')->first());
    abort(404);
    $booking_shipments = DB::select('SET NOCOUNT ON; Exec [dbo].[sp_SCMBookingPendingList]');
    dd($booking_shipments);
    if (count($booking_shipments) > 0) {
        // get shipment booking data from peding list
        foreach ($booking_shipments as $key => $booking_shipment) {
            $booking_data = DB::select(
                'SET NOCOUNT ON;
                            Declare @ShipmentID as Uniqueidentifier
                                Exec [dbo].[sp_SCMBookingIntegration]
                            @ShipmentID = ?',
                [$booking_shipment->ShipmentID]
            );

            $message_date = \Carbon\Carbon::now()->format('Ymdhms');

            $row_xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
                    <Message xmlns:ns2="urn:ean.ucc:deliver:2" xmlns:ns1="urn:ean.ucc:2" xmlns:ns0="http://www.unece.org/cefact/namespaces/SBDH">
                        <Header>
                            <MessageType>BOOKING</MessageType>
                            <MessageVersion>1</MessageVersion>
                            <MessageIdentifier>' . $booking_data[0]->ShipmentID . '</MessageIdentifier>
                            <MessageDateTime>' . $message_date . '</MessageDateTime>
                            <Partners>
                                <PartnerInformation>
                                    <PartnerIdentifier>SCMProFit</PartnerIdentifier>
                                    <PartnerName>SCMProFit</PartnerName>
                                    <ContactInformation>
                                        <ContactName>Administrator</ContactName>
                                        <ContactNumber>1234569872</ContactNumber>
                                        <ContactEmail>admin@aurionpro.com</ContactEmail>
                                    </ContactInformation>
                                </PartnerInformation>
                            </Partners>
                        </Header>
                        <Bookings>
                            <Booking>
                                <Action>Add</Action>
                                <BasicDetails>
                                    <BookingType>Normal</BookingType>
                                    <BookingNo>' . $booking_data[0]->BookingNo . '</BookingNo>
                                    <BookingDate>' . $booking_data[0]->BookingDate . '</BookingDate>
                                    <ServiceClass>
                                        <Code>' . $booking_data[0]->ServiceClass . '</Code>
                                    </ServiceClass>
                                    <Client>
                                        <Code>' . $booking_data[0]->Client . '</Code>
                                    </Client>
                                    <Shipper>
                                        <Code>' . $booking_data[0]->Shipper . '</Code>
                                    </Shipper>
                                    <Consignee>
                                        <Code>' . $booking_data[0]->Consignee . '</Code>
                                    </Consignee>
                                    <ConsigneeReferenceNo>' . $booking_data[0]->BookingNo . '</ConsigneeReferenceNo>
                                    <AccountManagement>
                                        <SalesPIC/>
                                        <CustomerServicePIC/>
                                    </AccountManagement>
                                    <Movement>
                                        <PlaceOfReceipt>
                                            <Code>' . $booking_data[0]->PlaceOfReceipt . '</Code>
                                        </PlaceOfReceipt>
                                        <PlaceOfDelivery>
                                            <Code>' . $booking_data[0]->PlaceOfDelivery . '</Code>
                                        </PlaceOfDelivery>
                                        <TransportationMode>' . $booking_data[0]->TransportationMode . '</TransportationMode>
                                        <ShipmentType>' . $booking_data[0]->ShipmentType . '</ShipmentType>
                                    </Movement>
                                    <PackageSummary>
                                        <TotalPackages/>
                                        <Weight/>
                                        <NatureOfGoods>' . $booking_data[0]->NatureOfGoods . '</NatureOfGoods>
                                    </PackageSummary>
                                    <SystemInformation>
                                        <BookingOffice>
                                            <Code>' . $booking_data[0]->BookingOffice . '</Code>
                                            <Name/>
                                        </BookingOffice>
                                        <Source>' . $booking_data[0]->Source . '</Source>
                                    </SystemInformation>
                                    <ServiceTemplateName>' . $booking_data[0]->ServiceTemplateName . '</ServiceTemplateName>
                                </BasicDetails>
                                <Parties>
                                    <Party>
                                        <PartyName>
                                            <Code>' . $booking_data[0]->NotiFyCode . '</Code>
                                        </PartyName>
                                        <PartyType>' . $booking_data[0]->NotiFyPartyType . '</PartyType>
                                        <AddressInformation/>
                                    </Party>
                                    <Party>
                                        <PartyName>
                                            <Code>' . $booking_data[0]->ForwarderCode . '</Code>
                                        </PartyName>
                                        <PartyType>' . $booking_data[0]->ForwarderpartyType . '</PartyType>
                                        <AddressInformation/>
                                    </Party>
                                    <Party>
                                        <PartyName>
                                            <Code>' . $booking_data[0]->DebtorCode . '</Code>
                                        </PartyName>
                                        <PartyType>' . $booking_data[0]->DebtoPartyType . '</PartyType>
                                        <AddressInformation/>
                                    </Party>
                                    <Party>
                                        <PartyName>
                                            <Code>' . $booking_data[0]->VendorCode . '</Code>
                                        </PartyName>
                                        <PartyType>' . $booking_data[0]->VendorPartyType . '</PartyType>
                                        <AddressInformation/>
                                    </Party>
                                    <Party>
                                        <PartyName>
                                            <Code>' . $booking_data[0]->ShipToCode . '</Code>
                                            <Name>' . $booking_data[0]->ShipToName . '</Name>
                                        </PartyName>
                                        <PartyType>' . $booking_data[0]->ShipToPartyType . '</PartyType>
                                        <AddressInformation>
                                            <AddressLine1>' . $booking_data[0]->ShipToAddressLine1 . '</AddressLine1>
                                            <AddressLine2>' . $booking_data[0]->ShipToAddressLine2 . '</AddressLine2>
                                            <City>' . $booking_data[0]->ShipToCity . '</City>
                                            <StateProvince>' . $booking_data[0]->ShipToCountryCode . '</StateProvince>
                                            <ZipCode>' . $booking_data[0]->ShipToZipCode . '</ZipCode>
                                            <Country>
                                                <Code>' . $booking_data[0]->ShipToCountryCode . '</Code>
                                                <Name>' . $booking_data[0]->ShipToCountry . '</Name>
                                            </Country>
                                        </AddressInformation>
                                    </Party>
                                    <Party>
                                        <PartyName>
                                            <Code>' . $booking_data[0]->ShipFromCode . '</Code>
                                            <Name>' . $booking_data[0]->ShipFromName . '</Name>
                                        </PartyName>
                                        <PartyType>Shipper</PartyType>
                                        <AddressInformation>
                                            <AddressLine1>' . $booking_data[0]->ShipFromAddressLine1 . '</AddressLine1>
                                            <AddressLine2>' . $booking_data[0]->ShipFromAddressLine2 . '</AddressLine2>
                                            <City>' . $booking_data[0]->ShipFromCity . '</City>
                                            <ZipCode>' . $booking_data[0]->ShipFomZipCode . '</ZipCode>
                                            <Country>
                                                <Code>' . $booking_data[0]->ShipFromCountryCode . '</Code>
                                                <Name>' . $booking_data[0]->ShipFromCountry . '</Name>
                                            </Country>
                                        </AddressInformation>
                                    </Party>
                                </Parties>
                                <CommercialInvoices>
                                    <CommercialInvoice>
                                        <InvoiceNo>' . $booking_data[0]->InvoiceNo . '</InvoiceNo>
                                        <InvoiceDate>' . $booking_data[0]->InvoiceDate . '</InvoiceDate>
                                        <Amount>
                                            <Value>' . $booking_data[0]->InvoiceValue . '</Value>
                                            <Currency>' . $booking_data[0]->InvoiceCurr . '</Currency>
                                        </Amount>
                                    </CommercialInvoice>
                                </CommercialInvoices><Products>';
            foreach ($booking_data as $key => $data) {
                $row_xml .= '<Product>
                                        <Action>' . $data->ProductAction . '</Action>
                                        <ProductCode>' . $data->ProductCode . '</ProductCode>
                                        <ProductDescription>' . $data->ProductDescription . '</ProductDescription>
                                        <Quantity>
                                            <Value>' . $data->Package . '</Value>
                                            <Uom>' . $data->PackageUOM . '</Uom>
                                        </Quantity>
                                        <UnitDimension>
                                            <Length>' . $data->Length . '</Length>
                                            <Width>' . $data->Width . '</Width>
                                            <Height>' . $data->Height . '</Height>
                                            <Uom>' . $data->DimensionUOM . '</Uom>
                                        </UnitDimension>
                                        <UnitVolume/>
                                        <UnitWeight>
                                            <NetWeight>' . $data->ProductNetWeight . '</NetWeight>
                                            <GrossWeight>' . $data->ProductGrossWeight . '</GrossWeight>
                                            <Uom>' . $data->WeightUOM . '</Uom>
                                        </UnitWeight>
                                        <UnitRate>
                                            <Value>' . $data->ProductUnitRate . '</Value>
                                            <Currency>' . $data->ProductUnitRateCurr . '</Currency>
                                        </UnitRate>
                                        <OrderDetails>
                                            <ExpiryDate/>
                                            <CountryOfManufacturing/>
                                            <SKULineNo>' . $data->SKULineNo . '</SKULineNo>
                                            <BatchNo/>
                                        </OrderDetails>
                                    </Product>';
            }
            $row_xml .= '</Products><Services>
                                    <Service>
                                        <ServiceType>' . $booking_data[0]->ServiceType . '</ServiceType>
                                        <ProcessType>' . $booking_data[0]->ProcessType . '</ProcessType>
                                        <ServiceSequenceNo>' . $booking_data[0]->ServiceSequenceNo . '</ServiceSequenceNo>
                                        <PlaceOfReceipt>
                                            <Code>' . $booking_data[0]->PlaceOfReceipt . '</Code>
                                        </PlaceOfReceipt>
                                        <PlaceOfDelivery>
                                            <Code>' . $booking_data[0]->PlaceOfDelivery . '</Code>
                                        </PlaceOfDelivery>
                                        <PortOfLoading>
                                            <Code>' . $booking_data[0]->PortOfLoading . '</Code>
                                        </PortOfLoading>
                                        <PortOfDischarge>
                                            <Code>' . $booking_data[0]->PortOfDischarge . '</Code>
                                        </PortOfDischarge>
                                        <ETD>
                                            <Date>' . $booking_data[0]->ETDDate . '</Date>
                                            <Time>' . $booking_data[0]->ETDTime . '</Time>
                                            <TimeZone>' . $booking_data[0]->ETDTimeZone . '</TimeZone>
                                        </ETD>
                                        <ETA>
                                            <Date>' . $booking_data[0]->ETADate . '</Date>
                                            <Time>' . $booking_data[0]->ETATime . '</Time>
                                            <TimeZone>' . $booking_data[0]->ETATimeZone . '</TimeZone>
                                        </ETA>
                                        <ServiceClass/>
                                        <ManagedBy>' . $booking_data[0]->ManagedBy . '</ManagedBy>
                                        <OwnerOfficeorSite>
                                            <Code>' . $booking_data[0]->OwnerOfficeorSite . '</Code>
                                        </OwnerOfficeorSite>
                                        <ExecutingOfficeorSite>
                                            <Code>' . $booking_data[0]->ExecutingOfficeorSite . '</Code>
                                        </ExecutingOfficeorSite>
                                        <PrimaryService>' . $booking_data[0]->PrimaryService . '</PrimaryService>
                                        <HouseWayBillNo>' . $booking_data[0]->HouseWayBillNo . '</HouseWayBillNo>
                                        <HouseWayBillDate>' . $booking_data[0]->HouseWayBillDate . '</HouseWayBillDate>
                                        <Sea>
                                            <VoyageDate/>
                                        </Sea>
                                        <Air>
                                            <FlightDate/>
                                            <Freight>' . $booking_data[0]->Freight . '</Freight>
                                            <OtherCharges>' . $booking_data[0]->OtherCharges . '</OtherCharges>
                                        </Air>
                                        <Road>
                                            <PickupWindowFromDate/>
                                            <PickupWindowToDate/>
                                            <DeliveryWindowFromDate/>
                                            <DeliveryWindowToDate/>
                                        </Road>
                                        <Warehouse/>
                                        <Carrier/>
                                        <Action>Execute</Action>
                                        <CountryOfOrigin>
                                            <Code>' . $booking_data[0]->CountryOfOrigin . '</Code>
                                        </CountryOfOrigin>
                                        <CountryOfDestination>
                                            <Code>' . $booking_data[0]->CountryOfDestination . '</Code>
                                        </CountryOfDestination>
                                        <AccountingInformation>' . $booking_data[0]->AccountingInformation . '</AccountingInformation>
                                    </Service>
                                </Services>
                            </Booking>
                        </Bookings>
                    </Message>';
            $booking_xml =  preg_replace('/&(?!#?[a-z0-9]+;)/', '&amp;', $row_xml);
        }
    }

    dd($booking_xml);

    libxml_use_internal_errors(true);
    $doc = simplexml_load_string($booking_xml);
    $xml = explode("\n", $booking_xml);
    if (!$doc) {
        $errors = libxml_get_errors();
        dd($errors);
        // foreach ($errors as $error) {
        // 	echo ($this->display_xml_error($error, $xml));
        // }
        // exit();
        libxml_clear_errors();
    }

    file_put_contents('push_single_prod_01.xml', $booking_xml);

    return dd($booking_data, $booking_xml);

    // loop through the data
    // create the XMl
    // push to scm
    // store response
});

Route::get('shipment_test', function () {
    abort(404);
    $account = Auth::user();
    $validated['shipmentID'] = '24C33FC5-BF18-4DFF-BF26-49FCE851A7FA';

    $shipments = FIT_ExpressShipmentInfo::join('FIT_ExpressPartyDetails AS SF', function ($shipFromJoin) {
        $shipFromJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'SF.ExpressShipmentInfoID');
        $shipFromJoin->where('SF.PartyType', '=', 'shipFrom');
    })->join('FIT_ExpressPartyDetails AS ST', function ($shipToJoin) {
        $shipToJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'ST.ExpressShipmentInfoID');
        $shipToJoin->where('ST.PartyType', '=', 'shipTo');
    })->join('FIT_ExpressPaymentDetails AS PD', function ($paymentDetailsJoin) {
        $paymentDetailsJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'PD.ExpressShipmentInfoID');
    })->join('FIT_ExpressProductDetails AS PRD', function ($productDetailsJoin) {
        $productDetailsJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'PRD.ExpressShipmentInfoID');
    })
        ->where('FIT_ExpressShipmentInfo.Id', $validated['shipmentID'])
        ->whereNull('FIT_ExpressShipmentInfo.DeletedOn')
        ->where('FIT_ExpressShipmentInfo.IsDeleted', 0)
        ->where('FIT_ExpressShipmentInfo.IsActive', 1)
        ->whereNull('PRD.DeletedOn')
        ->where('PRD.IsDeleted', 0)
        ->where('PRD.IsActive', 1)
        ->select([
            'FIT_ExpressShipmentInfo.ShipmentReferenceNo1 as ShipmentReferenceNo1',
            'FIT_ExpressShipmentInfo.ShipmentReferenceNo2 as ShipmentReferenceNo2',
            'FIT_ExpressShipmentInfo.GoodDescription as GoodsDescription',
            'FIT_ExpressShipmentInfo.TotalPackages as TotalPackages',
            'FIT_ExpressShipmentInfo.TotalChgWeight as TotalChgWeight',
            'SF.CompanyName           AS ShipFromCompanyName',
            'SF.CompanyName           AS ShipFromCompanyName',
            'SF.ShipFromAttentionName AS ShipFromAttentionName',
            'SF.AddressLine1          AS ShipFromAddressLine1',
            'SF.AddressLine2          AS ShipFromAddressLine2',
            'SF.PinCode               AS ShipFromPinCode',
            'SF.City                  AS ShipFromCity',
            'SF.ProvinceCode          AS ShipFromProvinceCode',
            'SF.CountryCode           AS ShipFromCountryCode',
            'SF.ContractEmailID       AS ShipFromContractEmailID',
            'SF.ContactPhoneNoCode    AS ShipFromContactPhoneNoCode',
            'SF.ContactPhoneNo        AS ShipFromContactPhoneNo',

            'ST.CompanyName           AS ShipToCompanyName',
            'ST.CompanyName           AS ShipToCompanyName',
            'ST.ShipFromAttentionName AS ShipToAttentionName',
            'ST.AddressLine1          AS ShipToAddressLine1',
            'ST.AddressLine2          AS ShipToAddressLine2',
            'ST.PinCode               AS ShipToPinCode',
            'ST.City                  AS ShipToCity',
            'ST.ProvinceCode          AS ShipToProvinceCode',
            'ST.CountryCode           AS ShipToCountryCode',
            'ST.ContractEmailID       AS ShipToContractEmailID',
            'ST.ContactPhoneNoCode    AS ShipToContactPhoneNoCode',
            'ST.ContactPhoneNo        AS ShipToContactPhoneNo',
        ])->first();

    $shipmentPackages = FIT_ExpressProductDetail::where('ExpressShipmentInfoID', $validated['shipmentID'])
        ->select(
            'Id',
            'Length AS Length',
            'Width AS Width',
            'Height AS Height',
            'ChgWeight AS ChgWeight',
            'Packages AS Packages',
            'PackageType AS PackageType',
            'Description AS PackageDescription',
            'ProductReferenceNo1',
            'ProductReferenceNo2',
            'ProductBarcodeIndicator',
            'ProductInsuranceRequired'
        )
        ->get();

    // dd($shipments, $shipmentPackages);

    if (empty($shipments)) {
        dd('No Shipment Found. ID: ' . $validated['shipmentID']);
    }
    // Start shipment
    $shipment = new \Ups\Entity\Shipment;
    // Set shipper
    $shipper = $shipment->getShipper();
    $shipper->setShipperNumber($account->userProfile->ShippingAccount);
    $shipper->setName(htmlentities($shipments->ShipFromCompanyName));
    $shipper->setCompanyName(htmlentities($shipments->ShipFromCompanyName));
    $shipper->setAttentionName(htmlentities($shipments->ShipFromAttentionName));
    $shipperAddress = $shipper->getAddress();
    $shipperAddress->setAddressLine1(htmlentities($shipments->ShipFromAddressLine1));
    $shipperAddress->setAddressLine2(htmlentities($shipments->ShipFromAddressLine2));
    $shipperAddress->setPostalCode($shipments->ShipFromPinCode);
    $shipperAddress->setCity($shipments->ShipFromCity);
    $shipperAddress->setStateProvinceCode($shipments->ShipFromProvinceCode); // required in US
    $shipperAddress->setCountryCode($shipments->ShipFromCountryCode);
    $shipper->setAddress($shipperAddress);
    $shipper->setEmailAddress($shipments->ShipFromContractEmailID);
    $shipper->setPhoneNumber($shipments->ShipFromContactPhoneNoCode . '' . $shipments->ShipFromContactPhoneNo);
    $shipment->setShipper($shipper);
    // dd($shipments->ShipFromAddressLine1);
    // ship To
    $shipTo = new ShipTo();
    $shipToAddress = new Address();
    $shipToAddress->setAddressLine1(htmlentities($shipments->ShipToAddressLine1));
    $shipToAddress->setAddressLine2(htmlentities($shipments->ShipToAddressLine2));
    $shipToAddress->setPostalCode($shipments->ShipToPinCode);
    $shipToAddress->setCity($shipments->ShipToCity);
    $shipToAddress->setStateProvinceCode($shipments->ShipToProvinceCode);  // Required in US
    $shipToAddress->setCountryCode($shipments->ShipToCountryCode);
    $shipTo->setAddress($shipToAddress);
    $shipTo->setCompanyName(htmlentities($shipments->ShipToCompanyName));
    $shipTo->setAttentionName(htmlentities($shipments->ShipToAttentionName));
    $shipTo->setEmailAddress($shipments->ShipToContractEmailID);
    $shipTo->setPhoneNumber($shipments->ShipToContactPhoneNoCode . '' . $shipments->ShipToContactPhoneNo);
    $shipment->setShipTo($shipTo);

    // From address
    $shipFrom = new ShipFrom();
    $shipFromAddress = new Address();
    $shipFromAddress->setAddressLine1($shipments->ShipFromAddressLine1);
    $shipFromAddress->setAddressLine2($shipments->ShipFromAddressLine2);
    $shipFromAddress->setPostalCode($shipments->ShipFromPinCode);
    $shipFromAddress->setCity($shipments->ShipFromCity);
    $shipFromAddress->setStateProvinceCode($shipments->ShipFromProvinceCode);
    $shipFromAddress->setCountryCode($shipments->ShipFromCountryCode);
    $shipFrom->setAddress($shipFromAddress);
    $shipFrom->setName($shipments->ShipFromCompanyName);
    // $shipFrom->getName()
    $shipFrom->setAttentionName($shipments->ShipFromAttentionName);
    $shipFrom->setCompanyName($shipments->ShipFromCompanyName);
    $shipFrom->setEmailAddress($shipments->ShipFromContractEmailID);
    $shipFrom->setPhoneNumber($shipments->ShipFromContactPhoneNoCode . '' . $shipments->ShipFromContactPhoneNo);
    $shipment->setShipFrom($shipFrom);

    // Set shipment service
    $service = new Service();
    $service->setCode('65'); //'UPS Worldwide Saver'
    $service->setDescription($service->getName());
    $shipment->setService($service);

    // Set shipment description
    $shipment->setDescription(htmlspecialchars($shipments->GoodsDescription));

    foreach ($shipmentPackages as $shipmentPakcage) {
        // Add shipment Package
        $package = new Package();
        $package->getPackagingType()->setCode($shipments->PackageType ?? '02'); // 02 my package 01 letter/envelope
        $package->getPackageWeight()->setWeight($shipmentPakcage->ChgWeight);
        $weightUnit = new UnitOfMeasurement;
        $weightUnit->setCode(UnitOfMeasurement::UOM_KGS); //KGS
        $weightUnit->setDescription('Kilograms');
        $package->getPackageWeight()->setUnitOfMeasurement($weightUnit);

        // Set dimensions
        $dimensions = new Dimensions();
        $dimensions->setHeight($shipmentPakcage->Height);
        $dimensions->setWidth($shipmentPakcage->Width);
        $dimensions->setLength($shipmentPakcage->Length);
        $unit = new UnitOfMeasurement();
        $unit->setCode(UnitOfMeasurement::UOM_CM); //CM
        $unit->setDescription('Centimeters');
        $dimensions->setUnitOfMeasurement($unit);
        $package->setDimensions($dimensions);

        //TODO: set Product reference number one
        $referenceNumber = new ReferenceNumber;
        $referenceNumber->setCode(ReferenceNumber::CODE_TRANSACTION_REFERENCE_NUMBER);
        $referenceNumber->setValue($shipmentPakcage->ProductReferenceNo1);
        $referenceNumber->setBarCodeIndicator($shipmentPakcage->ProductBarcodeIndicator);
        $package->setReferenceNumber($referenceNumber);

        //TODO: set Product reference number two
        $referenceNumber2 = new ReferenceNumber;
        $referenceNumber2->setCode(ReferenceNumber::CODE_TRANSACTION_REFERENCE_NUMBER);
        $referenceNumber2->setValue($shipmentPakcage->ProductReferenceNo2);
        // $referenceNumber2->setBarCodeIndicator($shipmentPakcage->ProductBarcodeIndicator);
        $package->setReferenceNumber2($referenceNumber2);

        // Add descriptions because it is a package
        $package->setDescription(htmlspecialchars($shipments->PackageDescription));

        // Add this package
        $shipment->addPackage($package);
    }

    // Set Reference Number
    $referenceNumber = new ReferenceNumber;
    $referenceNumber->setCode(ReferenceNumber::CODE_TRANSACTION_REFERENCE_NUMBER);
    $referenceNumber->setValue($shipments->ShipmentReferenceNo1);
    // $referenceNumber->setBarCodeIndicator(1);
    $shipment->setReferenceNumber($referenceNumber);

    $referenceNumber2 = new ReferenceNumber;
    $referenceNumber2->setCode(ReferenceNumber::CODE_TRANSACTION_REFERENCE_NUMBER);
    $referenceNumber2->setValue($shipments->ShipmentReferenceNo2);
    $shipment->setReferenceNumber2($referenceNumber2);

    // Shipment total weight
    $shipmentTotalWeight = new ShipmentTotalWeight();
    $shipmentTotalWeight->setWeight($shipments->TotalChgWeight);
    $shipmentTotalWeight->setUnitOfMeasurement($weightUnit);
    $shipment->setShipmentTotalWeight($shipmentTotalWeight);

    //shipment number of packages
    $shipment->setNumOfPiecesInShipment($shipments->TotalPackages);

    // dd($shipment);
    // exit();
    // Get shipment info
    try {
        // Set payment information env('SHIPPER_ACCOUNT_NUMBER') '' $account->UPSPassCode,$account->ShippingAccount,$account->UPSAPIID
        $shipment->setPaymentInformation(new PaymentInformation('prepaid', (object)array("AccountNumber" => $account->userProfile->ShippingAccount)));

        // decrypt logins
        $upsLoginPassword = Crypt::decryptString(auth()->User()->userProfile->UPSPassCode);
        $upsLoginId = Crypt::decryptString(auth()->User()->userProfile->UPSLoginID);
        $upsApiId = Crypt::decryptString(auth()->User()->userProfile->UPSAPIID);
        // dd($upsLoginPassword,$upsLoginId,$upsApiId,$account->userProfile->ShippingAccount);
        // env('UPS_ACCESS_KEY')env('UPS_USER_ID')env('UPS_PASSWORD') env('UPS_SANDBOX')
        $api = new Shipping($upsApiId, $upsLoginId, $upsLoginPassword, env('UPS_SANDBOX', true));

        $label_specs = new ShipmentRequestLabelSpecification('ZPL');
        $label_specs->setStockSizeHeight(4);
        $label_specs->setStockSizeWidth(6);

        $confirm = $api->confirm(Shipping::REQ_VALIDATE, $shipment, $label_specs);
        // Confirm holds the digest you need to accept the result
        $track = '';
        if ($confirm) {

            $accept = $api->accept($confirm->ShipmentDigest);
            // dd($accept);
            $track = $accept->ShipmentIdentificationNumber;

            $label_file = $track . '-AWB-label(s).pdf';
            $awbPath = 'KE-UPS/AWB/' . $label_file;

            $gi = '';
            $isgi = '';

            if (is_array($accept->PackageResults)) {
                $isgi =  base64_decode($accept->PackageResults[0]->LabelImage->InternationalSignatureGraphicImage);

                foreach ($accept->PackageResults as $key => $packageResult) {
                    $gi .=  base64_decode($packageResult->LabelImage->GraphicImage) . '^FT';

                    $pkgId = $shipmentPackages[$key]->Id;
                    //update document  AWBFileName
                    DB::table('FIT_ExpressProductDetails')->where('Id', $pkgId)->update([
                        'AWBFilePath' => $awbPath,
                        'PackageTrackingNo' => $packageResult->TrackingNumber,
                        'AWBFileName' => $label_file,
                    ]);

                    $data = [
                        'shipmentID' => $validated['shipmentID'],
                        'pkgId' => $pkgId,
                        'description' => 'AWB',
                        'documentName' => $label_file,
                        'documentPath' => $awbPath,
                        'user' => $account->full_name,
                    ];
                    $expressDocument = new FIT_ExpressDocument();
                    $expressDocument->Id = Str::uuid();
                    $expressDocument->ExpressShipmentInfoID = $data['shipmentID']; //TODO: add package id
                    $expressDocument->ExpressProductDetailsId = $data['pkgId']; //TODO: add package id
                    $expressDocument->DocumentType = $data['description'];
                    $expressDocument->Name = $data['documentName'];
                    $expressDocument->FilePath = $data['documentPath'];
                    $expressDocument->CreatedBy = $data['user'];
                    $expressDocument->LastModifiedBy = $data['user'];
                    $expressDocument->CreatedOn = Carbon::now();
                    $expressDocument->LastModifiedOn = Carbon::now();
                    $expressDocument->save();
                }
            } else {
                $isgi =  base64_decode($accept->PackageResults->LabelImage->InternationalSignatureGraphicImage);
                $gi .=  base64_decode($accept->PackageResults->LabelImage->GraphicImage);

                DB::table('FIT_ExpressProductDetails')->where('Id', $shipmentPackages[0]->Id)->update([
                    'AWBFilePath' => $awbPath,
                    'PackageTrackingNo' => $accept->PackageResults->TrackingNumber,
                    'AWBFileName' => $label_file,
                ]);
                $data = [
                    'shipmentID' => $validated['shipmentID'],
                    'pkgId' => $shipmentPackages[0]->Id,
                    'description' => 'AWB',
                    'documentName' => $label_file,
                    'documentPath' => $awbPath,
                    'user' => $account->full_name,
                ];
                $expressDocument = new FIT_ExpressDocument();
                $expressDocument->Id = Str::uuid();
                $expressDocument->ExpressShipmentInfoID = $data['shipmentID']; //TODO: add package id
                $expressDocument->ExpressProductDetailsId = $data['pkgId']; //TODO: add package id
                $expressDocument->DocumentType = $data['description'];
                $expressDocument->Name = $data['documentName'];
                $expressDocument->FilePath = $data['documentPath'];
                $expressDocument->CreatedBy = $data['user'];
                $expressDocument->LastModifiedBy = $data['user'];
                $expressDocument->CreatedOn = Carbon::now();
                $expressDocument->LastModifiedOn = Carbon::now();
                $expressDocument->save();
            }


            // extract the shipment no
            $compStr = trim($isgi);
            $shipmentno = str_replace(' ', '', substr(explode('^F', $compStr)[2], 6));

            // save the shipment response and no
            FIT_ExpressShipmentInfo::where('id', $validated['shipmentID'])->update([
                'UPSTrackingNo' =>  $track,
                'UPSShipmentNo' =>   $shipmentno,
                'ShipmentStatus' => 'Submitted',
                'UPSSubmitDate' => \Carbon\Carbon::now(),
                'ZPLFileString' => $gi,
            ]);
            // generate the label
            $curl = curl_init();
            $headers =  array(
                "Accept: application/pdf",
                'X-Page-Size: A4',
                'X-Page-Orientation: Portrait',
                'X-Rotation: 90',
                'X-Page-Vertical-Align: Top',
                // 'X-Page-Layout: 1x2',//<column>x<row>
                'X-Page-Align: ',
                'X-Page-Vertical-Align: '
            );
            // adjust print density (8dpmm), label width (4 inches), label height (6 inches), and label index (0) as necessary
            curl_setopt($curl, CURLOPT_URL, 'http://api.labelary.com/v1/printers/8dpmm/labels/5x8/');
            curl_setopt($curl, CURLOPT_POST, TRUE);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $gi);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
            $result = curl_exec($curl);

            $filename = $track . '-AWB-label(s).pdf';
            if (curl_getinfo($curl, CURLINFO_HTTP_CODE) == 200) {
                $file = fopen($filename, 'w');
                fwrite($file, $result);
                // upload file
                Storage::disk('azure')->put($awbPath, file_get_contents($filename));
                fclose($file);
                //delete local path
                // File::delete($filename);
                Log::notice('ZPL File Created.');
            } else {
                Log::warning('Error:' . $result);
            }
            curl_close($curl);

            //update the AWBFileName
            DB::table('FIT_ExpressProductDetails')->where('Id', $pkgId)->update([
                'AWBFilePath' => $awbPath,
                'PackageTrackingNo' => $packageResult->TrackingNumber,
                'AWBFileName' => $label_file,
            ]);

            // update payment details
            FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', $validated['shipmentID'])->update([
                'UPSTransportChg' => $accept->ShipmentCharges->TransportationCharges->MonetaryValue,
                'UPSServiceChg' => $accept->ShipmentCharges->ServiceOptionsCharges->MonetaryValue,
                'UPSTotalChg' => $accept->ShipmentCharges->TotalCharges->MonetaryValue,
                'UPSBillingWeight' => $accept->BillingWeight->Weight
            ]);
        }
    } catch (Exception $e) {
        dd($e->getMessage());
    }
});

Route::get('/localreceipt', function () {
    abort(404);
    $shipmentID = '39bf3a51-d9db-4b50-acee-f295e2538fbd';

    $shipment = FIT_ExpressShipmentInfo::join('FIT_ExpressPartyDetails AS SF', function ($shipFromJoin) {
        $shipFromJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'SF.ExpressShipmentInfoID');
        $shipFromJoin->where('SF.PartyType', '=', 'shipFrom');
    })->join('FIT_ExpressPartyDetails AS ST', function ($shipToJoin) {
        $shipToJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'ST.ExpressShipmentInfoID');
        $shipToJoin->where('ST.PartyType', '=', 'shipTo');
    })->join('FIT_ExpressPaymentDetails AS PD', function ($paymentDetailsJoin) {
        $paymentDetailsJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'PD.ExpressShipmentInfoID');
    })->join('FIT_ExpressProductDetails AS PRD', function ($productDetailsJoin) {
        $productDetailsJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'PRD.ExpressShipmentInfoID');
    })
        ->where('FIT_ExpressShipmentInfo.Id', $shipmentID)
        ->whereNull('FIT_ExpressShipmentInfo.DeletedOn')
        ->where('FIT_ExpressShipmentInfo.IsDeleted', 0)
        ->where('FIT_ExpressShipmentInfo.IsActive', 1)
        ->whereNull('PRD.DeletedOn')
        ->where('PRD.IsDeleted', 0)
        ->where('PRD.IsActive', 1)
        ->select([
            'FIT_ExpressShipmentInfo.ShipmentReferenceNo1 as ShipmentReferenceNo1',
            'FIT_ExpressShipmentInfo.ShipmentReferenceNo2 as ShipmentReferenceNo2',
            'FIT_ExpressShipmentInfo.GoodDescription as GoodsDescription',
            'FIT_ExpressShipmentInfo.TotalPackages as TotalPackages',
            'FIT_ExpressShipmentInfo.TotalChgWeight as TotalChgWeight',
            'FIT_ExpressShipmentInfo.BillToPartyCode as BillParty',
            'FIT_ExpressShipmentInfo.TotalDeclaredValue as DeclaredValue',
            'FIT_ExpressShipmentInfo.IsInsured as IsInsured',
            'SF.CompanyName           AS ShipFromCompanyName',
            // 'SF.CompanyName           AS ShipFromCompanyName',
            'SF.ShipFromAttentionName AS ShipFromAttentionName',
            'SF.AddressLine1          AS ShipFromAddressLine1',
            'SF.AddressLine2          AS ShipFromAddressLine2',
            'SF.PinCode               AS ShipFromPinCode',
            'SF.City                  AS ShipFromCity',
            'SF.Province          AS ShipFromProvince',
            'SF.ProvinceCode          AS ShipFromProvinceCode',
            'SF.CountryCode           AS ShipFromCountryCode',
            'SF.Country           AS ShipFromCountry',
            'SF.ContractEmailID       AS ShipFromContractEmailID',
            'SF.ContactPhoneNoCode    AS ShipFromContactPhoneNoCode',
            'SF.ContactPhoneNo        AS ShipFromContactPhoneNo',
            'ST.CompanyName           AS ShipToCompanyName',
            // 'ST.CompanyName           AS ShipToCompanyName',
            'ST.ShipFromAttentionName AS ShipToAttentionName',
            'ST.AddressLine1          AS ShipToAddressLine1',
            'ST.AddressLine2          AS ShipToAddressLine2',
            'ST.PinCode               AS ShipToPinCode',
            'ST.City                  AS ShipToCity',
            'ST.Province          AS ShipToProvince',
            'ST.ProvinceCode          AS ShipToProvinceCode',
            'ST.Country           AS ShipToCountry',
            'ST.CountryCode           AS ShipToCountryCode',
            'ST.ContractEmailID       AS ShipToContractEmailID',
            'ST.ContactPhoneNoCode    AS ShipToContactPhoneNoCode',
            'ST.ContactPhoneNo        AS ShipToContactPhoneNo',
        ])->first();

    // create new PDF document
    $pdf = new TCPDF('L', PDF_UNIT, 'A5', true, 'UTF-8', false);

    // set document information
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetAuthor('Freight In Time');
    $pdf->SetTitle('Local Shipment AWB');
    $pdf->SetSubject('Air Waybill');
    $pdf->SetKeywords('Freight, Shipment, Shipping, AWB, Airwaybill');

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

    // set font
    $pdf->SetFont('times', '', 10);
    $pdf->SetAutoPageBreak(False, 0);
    // add a page
    $pdf->AddPage();

    $style = array(
        'position' => 'C',
        'align' => '',
        'stretch' => true,
        'fitwidth' => true,
        'cellfitalign' => '',
        'border' => false,
        'hpadding' => 'auto',
        'vpadding' => 'auto',
        'fgcolor' => array(0, 0, 0),
        'bgcolor' => array(247, 249, 250),
        'text' => true,
        'font' => 'helvetica',
        'fontsize' => 8,
        'stretchtext' => 4
    );

    $track_receipt_no = $shipment->localTrackingNo();
    // dd($shipment);
    $params = $pdf->serializeTCPDFtagParameters([$track_receipt_no, "C93", 65, 1, "", "", "", $style, "N"]);
    $html = '
    <table>
    <tr>
    <td><img src="/images/logo.png" alt="" style="margin-top: 5px"></td>
    <td><tcpdf method="write1DBarcode" params="' . $params . '" /></td>
    <td style="text-align:center"><img src="/images/ups/LOGO_S.gif" alt=""></td>
    </tr>
    </table>
        <table border="1" cellspacing="0" cellpadding="2" >
            <tr bgcolor="#cccccc">
                <td colspan="2" align="center"> FROM (SHIPPER)</td>
                <td colspan="2" align="center"> To (RECEIVER)</td>
            </tr>
            <tr>
                <td><b>Account No:.</b> ' . $shipment->BillParty . '</td>
                <td><b>Ref:.</b> ' . $shipment->ShipmentReferenceNo1 . ' </td>
                <td><b>Account No:.</b> </td>
                <td><b>Ref:.</b> ' . $track_receipt_no . '</td>
            </tr>
            <tr>
                <td><b>Name: </b>' . $shipment->ShipFromAttentionName . '</td>
                <td><b>Phone: </b>' . $shipment->ShipFromContactPhoneNo . '</td>
                <td><b>Name: </b>' . $shipment->ShipToAttentionName . '</td>
                <td><b>Phone: </b>' . $shipment->ShipToContactPhoneNo . '</td>
            </tr>
            <tr>
                <td colspan="2"><span style="font-size: 12px;"><b>Company Name And Address: </b><br>
                ' . $shipment->ShipFromCompanyName . '<br>
                ' . $shipment->ShipFromAddressLine1 . '<br>  ' . $shipment->ShipFromAddressLine2 . ' ' . $shipment->ShipFromCity . '
                <br> </span>
                Zip Code: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                Province: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                Country: <br>
                <span style="font-size: 18px;">' . $shipment->ShipFromPinCode . '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                </span><span style="font-size: 18px;">  ' .  ucwords(strtolower($shipment->ShipFromProvince)) . ' &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                </span><span style="font-size: 18px;"> ' . $shipment->ShipFromCountry . '</span>

                </td>
                <td colspan="2"> <span style="font-size: 12px;"><b>Company Name And Address:</b><br>
                ' . $shipment->ShipToCompanyName . '<br>
                ' . $shipment->ShipToAddressLine1 . '<br>  ' . $shipment->ShipToAddressLine2 . ' ' . $shipment->ShipToCity . '<br>  </span>
                Zip Code:  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                Province:  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                Country: <br>
                <span style="font-size: 18px;"> ' . $shipment->ShipToPinCode . '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                </span><span style="font-size: 18px;"> ' .  ucwords(strtolower($shipment->ShipToProvince)) . ' &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                </span><span style="font-size: 18px;"> ' . $shipment->ShipToCountry . '</span>
                </td>
            </tr>
        <tr>
            <td colspan="2"><b>Goods Description: </b> ' . $shipment->GoodsDescription . '</td>
            <td width="">
                <table>
                    <tr border="1">
                        <td style="border-right: 1px solid black;" >Packages: ' . $shipment->TotalPackages . '</td>
                        <td style="" >Weight(KGS): ' . number_format($shipment->TotalChgWeight, 2) . '</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2"><b>Declared Value: </b>
            ' . ((number_format((float)$shipment->DeclaredValue, 2) <= 0) ? 'N/A ' : 'KES ' . number_format($shipment->DeclaredValue, 2) . '/-') .
        '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Is Insured (yes/no):</b>
            ' . ($shipment->IsInsured ? "Yes" : "No") . '<input type="checkbox" name="box" value="1" checked="' . ($shipment->IsInsured ? "checked" : "") . '" readonly="true" /> </td>
            <td width=""></td>
        </tr>
        <tr>
            <th colspan="2" bgcolor="#cccccc" align="center"> Sender\'s Authorization and Signature</th>
            <th colspan="" bgcolor="#cccccc" align="center"> Terms & Conditions</th>
        </tr>
        <tr>
            <td colspan="2">
                <table cellspacing="0" cellpadding="2" >
                    <tr>
                        <td colspan="2" align="center">
                        By Signing I agree to Freight In Time\'s Standard Terms and Conditions
                        that apply to this shipment.
                        </td>
                    </tr>
                    <tr>
                        <td>
                         <br>
                            <br>
                            <br>
                            <hr><br>Signature</td>
                        <td>
                         <br>
                            <br>
                            <br>
                            <hr><br>Shipment Date</td>
                    </tr>
                </table>
            </td>
            <td>
                1. PIN NO: P051124154Q <br>
                2. Payments are due on demand <br>
                3. Without prejudice all overdue accounts will attract an interest of<br>    2% P.M. from the date of default until the account is fully settled. <br>
                4. All transactions accepted without obligation and are subject to our<br>     standard trading conditions (Available on request). <br>
                5. Invoice / Receipt disputes must be communicated, in writing,<br>  within (14) days of receipt. <br>
                6. E. & O. E.
            </td>
        </tr>
            </table>';


    // output the HTML content
    $pdf->writeHTML($html, true, false, true, false, '');

    $local_awb_file_name = $track_receipt_no . '-AWB-label(s).pdf';
    $local_file_path = public_path('invoices/' . $local_awb_file_name);
    // Close and output PDF document
    $pdf->Output($local_file_path, 'I');
});

Route::get('weightNote', function () {
    abort(404);
    $shipment = DB::table('FIT_ShipmentWeight')->where('id', '37786CA8-6D8A-4D93-AFAC-1B1008FF9B50')->first();
    // dd($shipment);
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
                            <td>' . number_format($shipment->TareWeight, 2) . ' kg</td>
                            <td><b>Volume Weight</b></td>
                            <td>' . number_format($shipment->VolumeWeight, 3) . ' kg</td>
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
    $path = storage_path() . '/app/WeightNotes/' . $shipment->WeightNoteNo . '-WeightNote.pdf';
    // Close and output PDF document
    $pdf->Output($path, 'I');

    //print the pdf
    // $printJob = Printing::newPrintTask()
    //             ->printer(71481926)
    //             ->file($path)
    //             ->send();
    // get the print job id
    // $printJob->id();

});

Route::get('/upload/weights', function(){
    abort(404);
    // get the files within the weightnote folder
    $files = File::allFiles(storage_path('app\WeightNotes'));
    // loop through the files
    foreach ($files as $key => $file) {
       $file_name = $file->getFilename();
       $local_path = $file->getPathname();


       $remote_path = 'Kenya/WeightNotes/' . $file_name;
        //    check if the file exists on azure
        $exists = Storage::disk('azure')->exists($remote_path);
       if(!$exists){
            // upload the file to azure
            Storage::disk('azure')->put($remote_path, file_get_contents($local_path));
           // update the db
           $NewWeighNoteNo =  explode("-",$file_name)[0];
           SCMAPI::where('WeightNoteNo', $NewWeighNoteNo)
                ->update([
                    'DocumentType' => 'WeightNote',
                    'Name' => $file_name,
                    'FilePath' => $remote_path,
                ]);

        // dd($NewWeighNoteNo);

       }else{
        //    delete the file
        File::delete($local_path);

       }

    }
    dd('done');
});
