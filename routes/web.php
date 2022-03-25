<?php

use App\Http\Controllers\SCMController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ShipmentController;
use App\Models\FIT_ExpressDocument;
use App\Models\FIT_ExpressPartyDetail;
use App\Models\FIT_ExpressPaymentDetail;
use App\Models\FIT_ExpressProductDetail;
use App\Models\FIT_ExpressShipmentInfo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use PhpParser\Node\Expr\PostDec;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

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
// Route::get('/scmIntergration/{id?}', [SCMController::class, 'generateAndPushXML']);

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
    return  $html2pdf->Output();
});

Route::get('/scm', function () {
    abort(404);
    // Get data from the DB.
    $booking_data = DB::select(
        'SET NOCOUNT ON; 
                    Declare @ShipmentID as Uniqueidentifier 
                        Exec [dbo].[sp_SCMBookingIntegration] 
                    @ShipmentID = ?',
        ['E5589725-F2BC-4D37-B094-7EE2011500F5']
    );

    $message_date = \Carbon\Carbon::now()->format('Ymdhms');

    $booking_xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
		<Message xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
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
								<Code>' . $booking_data[0]->Client . '</Code>
								<Name>' . $booking_data[0]->ShipToName . '</Name>
							</PartyName>
							<PartyType>Consignee</PartyType>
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
								<NetWeight>' . $booking_data[0]->NetWeight . '</NetWeight>
								<GrossWeight>' . $booking_data[0]->GrossWeight . '</GrossWeight>
								<Uom>' . $booking_data[0]->GrossWeightUOM . '</Uom>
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
								<Code>'. $booking_data[0]->PortOfDischarge . '</Code>
							</PortOfDischarge>
							<ETD>
								<Date>'. $booking_data[0]->ETDDate . '</Date>
								<Time>'. $booking_data[0]->ETDTime . '</Time>
								<TimeZone>'. $booking_data[0]->ETDTimeZone . '</TimeZone>
							</ETD>
							<ETA>
								<Date>'. $booking_data[0]->ETADate . '</Date>
								<Time>'. $booking_data[0]->ETATime . '</Time>
								<TimeZone>'. $booking_data[0]->ETATimeZone . '</TimeZone>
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
							<Sea>
								<VoyageDate/>
							</Sea>
							<Air>
								<FlightDate/>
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
						</Service>
					</Services>
				</Booking>
			</Bookings>
		</Message>';

    file_put_contents('push_03.xml', $booking_xml);

    return dd($booking_data,$booking_xml);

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

// Route::get('test',  [App\Http\Controllers\FITExpressDocumentController::class, 'uploadLocalFilesAzure']);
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
