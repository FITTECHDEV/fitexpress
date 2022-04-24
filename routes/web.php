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
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use PhpParser\Node\Expr\PostDec;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;
use Ups\Entity\Address;
use Ups\Entity\Dimensions;
use Ups\Entity\Package;
use Ups\Entity\PaymentInformation;
use Ups\Entity\ReferenceNumber;
use Ups\Entity\Service;
use Ups\Entity\ShipFrom;
use Ups\Entity\ShipmentTotalWeight;
use Ups\Entity\ShipTo;
use Ups\Entity\UnitOfMeasurement;
use Ups\Shipping;

Auth::routes(['register' => false]);

Route::get('/', [App\Http\Controllers\ShipmentController::class, 'index'])->name('home');
Route::get('/home', [App\Http\Controllers\ShipmentController::class, 'index']);
Route::get('/profile', [App\Http\Controllers\UserController::class, 'profile'])->name('profile');
Route::get('getShipper', [App\Http\Controllers\ShipmentController::class, 'getShipper'])->name('getShipper');
Route::post('shipment/processShipment', [App\Http\Controllers\ShipmentController::class, 'processShipment'])->name('processShipment');
Route::resource('shipment', App\Http\Controllers\ShipmentController::class);

Route::get('/get-province-state', [App\Http\Controllers\ShipmentController::class, 'getProvinceState'])->name('shipment.getProvinceState');
Route::get('get-ups-contracts', [App\Http\Controllers\ShipmentController::class, 'getUpsContracts'])->name('shipment.getUpsContracts');
Route::get('/tracking/{tracking_number}', [ShipmentController::class, 'track'])->middleware('auth');

// send mail
Route::get('/shipment/send-shipper-mail/{id}', [ShipmentController::class, 'sendShipperMail']);

Route::get('/scmIntergration/{id?}', [SCMController::class, 'generateAndPushXML'])->middleware(['auth']);
Route::get('/admin-dashboard', [SCMController::class, 'index'])->name('admin_dashboard')->middleware(['auth', 'signed']);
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

Route::get('/submission_errors/{criteria}/{submissionId}', function ($criteria, $submissionId) {
	$response = DB::table('FIT_ExpressSubmissionDetails')->where('Id', $submissionId)->pluck($criteria);
	return $response;
})->middleware(['auth']);

Route::get('/push-documents/{documentID}', function ($documentID) {
	if ($documentID == null) {
		return false;
	}
	// push  charges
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

Route::get('/download-xml/{xmlID}', function ($xmlID) {
	$xml_db_string = DB::table('FIT_ExpressSubmissionDetails')
        ->where('Id', $xmlID)
        ->select('FileRespondSend', 'ReferenceNo');
	if ($xml_db_string->exists()){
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
    }else{
	    Alert::info('Resource Not Found');
	    return redirect()->back();
    }


})->name('download-xml')->middleware(['auth', 'signed']);

Route::get('/test/{id}', function ($id) {
	abort(404);
	$shipment = FIT_ExpressShipmentInfo::where('Id', $id)->first();
	$product = FIT_ExpressProductDetail::where('ExpressShipmentInfoID', $id)->first();

	$payment = FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', $id)->first();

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
	$payment = FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', $id)->first();

	$shipTo = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $id)
		->where('PartyType', 'shipTo')->pluck('Country');

	$shipFrom = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $id)
		->where('PartyType', 'shipFrom')->select('ShipFromAttentionName', 'CompanyName')->first();

	$shipmentAccNo = Auth::user()->userProfile->ShippingAccount;

	// append the logo
	$path = public_path() . '/images/freight-in-time-logo-Edit.png';
	$type = pathinfo($path, PATHINFO_EXTENSION);
	$data = file_get_contents($path);
	$logo = 'data:image/' . $type . ';base64,' . base64_encode($data);

	// pdf
	$content = view('invoice', [
		'logo' => $logo, 'shipment' => $shipment, 'shipmentNo' => $shipmentAccNo, 'product' => $product,
		'payment' => $payment, 'shipTo' => $shipTo, 'shipFrom' => $shipFrom
	])->render();
	$html2pdf = new \Spipu\Html2Pdf\Html2Pdf('L', 'A5', 'en');
	$html2pdf->setDefaultFont('arial');
	// $html2pdf->setModeDebug();
	$html2pdf->writeHTML($content);
	// save to invoice folder i
	return $html2pdf->Output();
});

Route::get('/scm', function () {

	abort(404);

	// Get data from the DB.
	$booking_data = DB::select(
		'SET NOCOUNT ON;
                    Declare @ShipmentID as Uniqueidentifier
                        Exec [dbo].[sp_SCMBookingIntegration]
                    @ShipmentID = ?',
		['44A46A49-FF4B-44B3-AAA0-0890F27AF065']
	);
	//    dd($booking_data);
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
					</CommercialInvoices>
					<Products>
						<Product>
							<Action>' . $booking_data[0]->ProductAction . '</Action>
							<ProductCode>' . $booking_data[0]->ProductCode . '</ProductCode>
							<ProductDescription>' . $booking_data[0]->ProductDescription . '</ProductDescription>
							<Quantity>
								<Value>' . $booking_data[0]->Package . '</Value>
								<Uom>' . $booking_data[0]->PackageUOM . '</Uom>
							</Quantity>
							<UnitDimension>
								<Length>' . $booking_data[0]->Length . '</Length>
								<Width>' . $booking_data[0]->Width . '</Width>
								<Height>' . $booking_data[0]->Height . '</Height>
								<Uom>' . $booking_data[0]->DimensionUOM . '</Uom>
							</UnitDimension>
							<UnitVolume/>
							<UnitWeight>
								<NetWeight>' . $booking_data[0]->ProductNetWeight . '</NetWeight>
								<GrossWeight>' . $booking_data[0]->ProductGrossWeight . '</GrossWeight>
								<Uom>' . $booking_data[0]->WeightUOM . '</Uom>
							</UnitWeight>
							<UnitRate>
								<Value>' . $booking_data[0]->ProductUnitRate . '</Value>
								<Currency>' . $booking_data[0]->ProductUnitRateCurr . '</Currency>
							</UnitRate>
							<OrderDetails>
								<ExpiryDate/>
								<CountryOfManufacturing/>
								<SKULineNo>' . $booking_data[0]->SKULineNo . '</SKULineNo>
								<BatchNo/>
							</OrderDetails>
						</Product>
					</Products>
					<Services>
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

	// dd($booking_xml);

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

	file_put_contents('push_prod_02.xml', $booking_xml);

	return dd($booking_data, $booking_xml);

	// loop through the data
	// create the XMl
	// push to scm
	// store response
});

Route::group(['middleware' => 'auth'], function () {
	Route::get('/calculator', function () {
		$countries = DB::select('SET NOCOUNT ON; Declare  @Filter as Varchar(50)
            Exec sp_CountryList @Filter = ?', ['']);
		return view('shipment.calculator', compact('countries'));
	})->name('calculator');

	Route::get('/country/list', function () {
		return DB::select('SET NOCOUNT ON; Declare  @Filter as Varchar(50) Exec sp_CountryList @Filter = ?', ['']);
	});

	Route::resource('settings', SettingsController::class);

	// Route::get('log-viewer', [\Rap2hpoutre\LaravelLogViewer\LogViewerController::class, 'index']);
});

Route::get('/azure/{subDir}/{fileName}', function ($subDir, $fileName) {

	$remoteFilePath = 'KE-UPS/' . $subDir . '/' . $fileName;
	$disk = Storage::disk('azure');

	if (!$disk->exists($remoteFilePath)) {
		abort(404);
	}

	$remoteUrl = $disk->url($remoteFilePath);

	if ($subDir != 'Others') {
		return Response::make(file_get_contents($remoteUrl), 200, [
			'Content-Type' => ($subDir == 'AWB') ? 'blob' : 'application/pdf',
			'Content-Disposition' => 'inline; filename="' . $fileName . '"'
		]);
	}

	return $disk->download($remoteFilePath, $fileName, ['Content-Type' => 'blob']);
})->middleware('auth');

Route::post('/cancel/shipment', function (Request $request) {
	// todo: check authorization
	if (!Auth::user()->canCancelShipment() && !empty($request->shipmentID)) {
		abort(302);
	}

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


	try {
		if ($cancel_status[0]->Status != 'Failed') {
			// update shipment status to cancelled
			DB::table('FIT_ExpressShipmentInfo')->where('Id', $request->shipmentID)
				->update([
					'ShipmentStatus' => 'Cancelled',
					'IsDeleted' => 1,
					'IsActive' => 0,
				]);

			return response()->json(['Status' => true]);
		} else {
			Log::info($cancel_status[0]->Remark);

			Alert::info($cancel_status[0]->Remark);
			return response()->json(['Status' => false]);
		}
	} catch (Exception $th) {
		// Alert::info('Something Went wrong please try again.');
		Log::warning($th);
		return response()->json(['Status' => false]);
	}
})->middleware(['auth']);

Route::get('/token/gen', function () {
    $shipments = FIT_ExpressShipmentInfo::join('FIT_ExpressPartyDetails AS SF', function ($shipFromJoin) {
        $shipFromJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'SF.ExpressShipmentInfoID');
        $shipFromJoin->where('SF.PartyType', '=', 'shipFrom');
    })
        ->join('FIT_ExpressPartyDetails AS ST', function ($shipToJoin) {
            $shipToJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'ST.ExpressShipmentInfoID');
            $shipToJoin->where('ST.PartyType', '=', 'shipTo');
        })
        ->join('FIT_ExpressPaymentDetails AS PD', function ($paymentDetailsJoin) {
            $paymentDetailsJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'PD.ExpressShipmentInfoID');
        })
        ->join('FIT_ExpressProductDetails AS PRD', function ($productDetailsJoin) {
            $productDetailsJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'PRD.ExpressShipmentInfoID');
        })
        ->where('FIT_ExpressShipmentInfo.Id', '31bcbb24-3690-473c-bbf0-deb554d33474')
        ->whereNull('FIT_ExpressShipmentInfo.DeletedOn')
        ->where('FIT_ExpressShipmentInfo.IsDeleted', 0)
        ->where('FIT_ExpressShipmentInfo.IsActive', 1)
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
            'SF.ContactPhoneNo        AS ShipFromContactPhoneNo ',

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
            'ST.ContactPhoneNo        AS ShipToContactPhoneNo ',
        ])->first();

    $shipmentPackages = FIT_ExpressProductDetail::where('ExpressShipmentInfoID', '31bcbb24-3690-473c-bbf0-deb554d33474')
        ->select('Id','Length AS Length',
            'Width AS Width',
            'Height AS Height',
            'ChgWeight AS ChgWeight',
            'Packages AS Packages',
            'PackageType AS PackageType',
            'Description AS PackageDescription',
        'AWBFileName')
        ->get();
//dd($shipments, $shipmentPackages);
    // Start shipment
    $shipment = new \Ups\Entity\Shipment;
    // Set shipper
    $shipper = $shipment->getShipper();
    $shipper->setShipperNumber('9W376F');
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
    $shipper->setPhoneNumber($shipments->ShipFromContactPhoneNoCode . '' . $shipments->ContactPhoneNo);
    $shipment->setShipper($shipper);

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
    $service = new Service;
    $service->setCode('65'); //'UPS Worldwide Saver'
    $service->setDescription($service->getName());
    $shipment->setService($service);

    // Set shipment description
    $shipment->setDescription($shipments->GoodsDescription);

    foreach($shipmentPackages as $shipmentPakcage){
        // Add shipment Package
        $package = new Package();
        $package->getPackagingType()->setCode($shipments->PackageType ?? '02'); // 02 my package 01 letter/envelope
        $package->getPackageWeight()->setWeight($shipmentPakcage->ChgWeight);
        $weightUnit = new UnitOfMeasurement;
        $weightUnit->setCode(UnitOfMeasurement::UOM_KGS); //KGS
        $weightUnit->setDescription('KILOGRAMS');
        $package->getPackageWeight()->setUnitOfMeasurement($weightUnit);

        // Set dimensions
        $dimensions = new Dimensions();
        $dimensions->setHeight($shipmentPakcage->Height);
        $dimensions->setWidth($shipmentPakcage->Width);
        $dimensions->setLength($shipmentPakcage->Length);
        $unit = new UnitOfMeasurement;
        $unit->setCode(UnitOfMeasurement::UOM_CM); //CM
        $unit->setDescription('CENTIMETERS');
        $dimensions->setUnitOfMeasurement($unit);
        $package->setDimensions($dimensions);
        //TODO: set Product reference number
        $referenceNumber = new ReferenceNumber;
        $referenceNumber->setCode(ReferenceNumber::CODE_TRANSACTION_REFERENCE_NUMBER);
        $referenceNumber->setValue($shipmentPakcage->PackageReferenceNo1);
        $referenceNumber->setBarCodeIndicator($shipmentPakcage->PackageBarcodeIndicator);
        $package->setReferenceNumber($referenceNumber);

        $referenceNumber2 = new ReferenceNumber;
        $referenceNumber2->setCode(ReferenceNumber::CODE_TRANSACTION_REFERENCE_NUMBER);
        $referenceNumber2->setValue($shipmentPakcage->PackageReferenceNo2);
//        $referenceNumber2->setBarCodeIndicator($shipmentPakcage->PackageBarcodeIndicator);
        $package->setReferenceNumber2($referenceNumber2);

        // Add descriptions because it is a package
        $package->setDescription($shipments->PackageDescription);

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
    $shipmentTotalWeight = new ShipmentTotalWeight;
    $shipmentTotalWeight->setWeight($shipments->TotalChgWeight);
    $shipmentTotalWeight->setUnitOfMeasurement($weightUnit);
    $shipment->setShipmentTotalWeight($shipmentTotalWeight);

    //shipment number of packages
    $shipment->setNumOfPiecesInShipment($shipments->TotalPackages);

//             dd($shipment);
//             exit();
    try {
        // Set payment information env('SHIPPER_ACCOUNT_NUMBER') '9W376F' $account->UPSPassCode,$account->ShippingAccount,$account->UPSAPIID
        $shipment->setPaymentInformation(new PaymentInformation('prepaid', (object)array("AccountNumber" => '9W376F')));

        // decrypt logins
        $upsLoginPassword = Crypt::decryptString(auth()->User()->userProfile->UPSPassCode);
        $upsLoginId = Crypt::decryptString(auth()->User()->userProfile->UPSLoginID);
        $upsApiId = Crypt::decryptString(auth()->User()->userProfile->UPSAPIID);

        // env('UPS_ACCESS_KEY')env('UPS_USER_ID')env('UPS_PASSWORD') env('UPS_SANDBOX')
        $api = new Shipping($upsApiId, $upsLoginId, $upsLoginPassword, env('UPS_SANDBOX', true));

        // $label_specs = new ShipmentRequestLabelSpecification('');

        $confirm = $api->confirm(Shipping::REQ_VALIDATE, $shipment);
        $track = '';
        if ($confirm) {
            $accept = $api->accept($confirm->ShipmentDigest);
            dd($shipment, $confirm, $accept);
            if(is_array($accept->PackageResults)){
                $track = $accept->ShipmentIdentificationNumber;

                foreach($accept->PackageResults as $key => $packageResult){
                    // generate label
                    $label_file = $packageResult->TrackingNumber . "-AWB.gif"; //label name pdf, png, gif, zpl, star, epl2 and spl.
                    $base64_string = $packageResult->LabelImage->GraphicImage; //label string
                    $ifp = fopen($label_file, 'wb'); //file
                    fwrite($ifp, base64_decode($base64_string)); //create file
                    // AWB Azure Blob Path
                    $awbPath = 'KE-UPS/AWB/' . $label_file;
                    // store the file in the labels folder
                    File::move($label_file, 'labels/' . $label_file);
                    $localPath = asset('labels/' . $label_file);
                    // upload the files to azure blob
                    //TODO: QUEUE UPLOAD DOCS
                    Storage::disk('azure')->put($awbPath, file_get_contents($localPath));
                    fclose($ifp); //close the file
                    // unlink local file
                    File::delete($localPath);
                    //TODO: update the package AWBFileName
                   $pkgId = $shipmentPackages[$key]->Id;
//    dd($shipmentPackages, $pkgId);
                    $data = [
                        'shipmentID' => '31bcbb24-3690-473c-bbf0-deb554d33474',
                        //TODO: fix package id
                        'pkgId' => $pkgId,
                        'description' => 'AWB',
                        'documentName' => $label_file,
                        'documentPath' => $awbPath,
                        'user' => 'Emmanuel ',
                    ];
                    $expressDocument = new FIT_ExpressDocument();
                    $expressDocument->Id = Str::uuid();
                    $expressDocument->ExpressShipmentInfoID = $data['shipmentID'];//TODO: add package id
                    $expressDocument->ExpressProductDetailsId = $data['pkgId'];//TODO: add package id
                    $expressDocument->DocumentType = $data['description'];
                    $expressDocument->Name = $data['documentName'];
                    $expressDocument->FilePath = $data['documentPath'];
                    $expressDocument->CreatedBy = $data['user'];
                    $expressDocument->LastModifiedBy = $data['user'];
                    $expressDocument->CreatedOn = Carbon::now();
                    $expressDocument->LastModifiedOn = Carbon::now();
                    $expressDocument->save();

//                    $this->processDocument($data);
//
//                    if (\request()->ajax()) {
//                        return response()->json(['success' => true, 'data' => $confirm], 200);
//                    } else {
//                        return [true, 'Entity Created On SCM', $track];
//                    }
                }
            }else{
                $track = $accept->PackageResults->TrackingNumber;
                // generate label
                $label_file = $accept->PackageResults->TrackingNumber . "-AWB.gif"; //label name pdf, png, gif, zpl, star, epl2 and spl.
                $base64_string = $accept->PackageResults->LabelImage->GraphicImage; //label string
                $ifp = fopen($label_file, 'wb'); //file
                fwrite($ifp, base64_decode($base64_string)); //create file
                // AWB Azure Blob Path
                $awbPath = 'KE-UPS/AWB/' . $label_file;
                // store the file in the labels folder
                File::move($label_file, 'labels/' . $label_file);
                $localPath = asset('labels/' . $label_file);
                // upload the files to azure blob
                //TODO: QUEUE UPLOAD DOCS
                Storage::disk('azure')->put($awbPath, file_get_contents($localPath));
                fclose($ifp); //close the file
                // unlink local file
                File::delete($localPath);
                //Todo: return the values
                $data = [
                    'shipmentID' => '31bcbb24-3690-473c-bbf0-deb554d33474',
                    'description' => 'AWB',
                    'pkgId' => $shipmentPackages[0]->Id,
                    'documentName' => $label_file,
                    'documentPath' => $awbPath,
                    'user' => 'Emmanuel',
                ];
//                dd($pkgId);

                $expressDocument = new FIT_ExpressDocument();
                $expressDocument->Id = Str::uuid();
                $expressDocument->ExpressShipmentInfoID = $data['shipmentID'];//TODO: add package id
                $expressDocument->ExpressProductDetailsId = $data['pkgId'];//TODO: add package id
                $expressDocument->DocumentType = $data['description'];
                $expressDocument->Name = $data['documentName'];
                $expressDocument->FilePath = $data['documentPath'];
                $expressDocument->CreatedBy = $data['user'];
                $expressDocument->LastModifiedBy = $data['user'];
                $expressDocument->CreatedOn = Carbon::now();
                $expressDocument->LastModifiedOn = Carbon::now();
                $expressDocument->save();
                FIT_ExpressProductDetail::where('Id', '31bcbb24-3690-473c-bbf0-deb554d33474')->update([
                    'AWBFileName' =>  $label_file,
                ]);
//                $this->processDocument($data);

//                if (\request()->ajax()) {
//                    return response()->json(['success' => true, 'data' => $confirm], 200);
//                } else {
//                    return [true, 'Entity Created On SCM', $track];
//                }
            }
            // shipment tracking number is the shipment identification number
            // TODO: update package tracking number
            FIT_ExpressShipmentInfo::where('Id', '31bcbb24-3690-473c-bbf0-deb554d33474')->update([
                'UPSTrackingNo' =>  $track,
                'UPSShipmentNo' =>  $track,
                'ShipmentStatus' => 'Submitted',
                'UPSSubmitDate' => \Carbon\Carbon::now()
            ]);
            // update payment details
            FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', '31bcbb24-3690-473c-bbf0-deb554d33474')->update([
                'UPSTransportChg' => $accept->ShipmentCharges->TransportationCharges->MonetaryValue,
                'UPSServiceChg' => $accept->ShipmentCharges->ServiceOptionsCharges->MonetaryValue,
                'UPSTotalChg' => $accept->ShipmentCharges->TotalCharges->MonetaryValue,
                'UPSBillingWeight' => $accept->BillingWeight->Weight
            ]);
        }
        dd('31bcbb24-3690-473c-bbf0-deb554d33474');
    }catch(Exception $e){
        dd($e);
    }
});

Route::post('/whatsapp', function(Request $request){
    // TODO: validate request signature
    if (!$request->hasValidSignature()){
        abort(401);
    }
    if(empty($request)){
        Alert::info('Be Adviced. !!', 'Request Is empty.');
        return response()->json(['status'=> true, 'title'=> 'Empty !!', 'icon'=> 'info', 'message' => 'Request Is Empty']);
    }
    try{
        \request()->user()->notify(new \App\Notifications\ShipmentProcessed($request, $request->tel));
        Alert::success('Success');
		Log::notice('Whatsapp message sent to '.$request->tel);
        return response()->json(['status'=> true, 'title'=> 'Message Sent !!', 'icon'=> 'success', 'message' => 'Message sent']);
    }catch(Exception $e){
        Log::error($e);
        return response()->json(['status'=> false, 'title'=> 'Error !!', 'icon'=> 'error', 'message' => 'Something went wrong.']);
    }
    return redirect()->route('home')->with('status', 'Order Placed!');
})->name('whatsapp')->middleware(['auth', 'signed']);

Route::get('/shipment/awb/get-resource-markup/{trackingNo}', function($trackingNo){
    if (! \request()->hasValidSignature()) {
        abort(401);
    }
    $fileName = $trackingNo.'-AWB.gif';
    $remoteFilePath = 'KE-UPS/AWB/' . $fileName;
    $disk = Storage::disk('azure');
    if (!$disk->exists($remoteFilePath)) {
        abort(404);
    }
    $remoteUrl = $disk->url($remoteFilePath);
    return Response::make(file_get_contents($remoteUrl), 200, [
        'Content-Type' => (true) ? 'blob' : 'application/pdf',
        'Content-Disposition' => 'inline; filename="' . $fileName . '"'
    ]);
})->name('awbAccess')->middleware(['signed']);
