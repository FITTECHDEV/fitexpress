<?php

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
use Illuminate\Support\Facades\Request;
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

// send mail
Route::get('/shipment/send-shipper-mail/{id}', [ShipmentController::class, 'sendShipperMail']);

Route::get('/tracking/{tracking_number}',[ShipmentController::class, 'track'] )->middleware('auth');


Route::get('/test/xml', [\App\Http\Controllers\SCMController::class, 'generateAndPushXML'])->middleware('auth');

Route::get('/xml', function(){
    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => 'http://fitnewuat.scm.freightintime.com/api/v1/Booking/ProcessBooking',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'<?xml version="1.0" encoding="UTF-8"?>
<Message xmlns:ns2="urn:ean.ucc:deliver:2" xmlns:ns1="urn:ean.ucc:2" xmlns:ns0="http://www.unece.org/cefact/namespaces/SBDH">
    <Header>
        <MessageType>Normal</MessageType>
        <MessageVersion>1</MessageVersion>
        <MessageIdentifier>7da71745-11f3-484e-8f0b-56127f2db8c5</MessageIdentifier>
        <MessageDateTime>20220310205404</MessageDateTime>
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
                <BookingNo></BookingNo>
                <ServiceClass>
                    <Code>Routine</Code>
                </ServiceClass>
                <BookingDate>20200313</BookingDate>
                <Client>
                    <Code>EPSA</Code>
                </Client>
                <Shipper>
                    <Code>TSTSHP01</Code>
                </Shipper>
                <ShipperClient>false</ShipperClient>
                <ShipperReferenceNo>
				</ShipperReferenceNo>
                <Consignee>
                    <Code>AWAPO2000033</Code>
                </Consignee>
                <ConsigneeClient>false</ConsigneeClient>
                <ConsigneeReferenceNo>
				</ConsigneeReferenceNo>
                <INCOTerms>
				</INCOTerms>
                <PaymentTerms>
				</PaymentTerms>
                <PONo></PONo>
                <PODate></PODate>
                <AccountManagement>
                    <SalesPIC>
                        <Code></Code>
                    </SalesPIC>
                    <CustomerServicePIC>
                        <Code></Code>
                    </CustomerServicePIC>
                </AccountManagement>
                <Movement>
                    <MovementType></MovementType>
                    <ShipmentMode>
					</ShipmentMode>
                    <PlaceOfReceipt>
                        <Code> </Code>
                    </PlaceOfReceipt>
                    <PlaceOfDelivery>
                        <Code> </Code>
                    </PlaceOfDelivery>
                    <RequestedShipmentDate>
                        <Date>20190320</Date>
                        <Time>0000</Time>
                        <TimeZone>(UTC+03:00) Kuwait, Riyadh</TimeZone>
                    </RequestedShipmentDate>
                    <RequestedArrivalDate>
                        <Date>20190320</Date>
                        <Time>0000</Time>
                        <TimeZone>(UTC+03:00) Kuwait, Riyadh</TimeZone>
                    </RequestedArrivalDate>
                    <TransportationMode>
					</TransportationMode>
                    <ShipmentType></ShipmentType>
                </Movement>
                <PackageSummary>
                    <TotalPackages>
                        <Value></Value>
                        <Uom></Uom>
                    </TotalPackages>
                    <Volume>
                        <Value>10</Value>
                        <Uom></Uom>
                    </Volume>
                    <Weight>
                        <NetWeight></NetWeight>
                        <GrossWeight></GrossWeight>
                        <Uom>KG</Uom>
                    </Weight>
                    <Remarks> </Remarks>
                    <ShippingInstruction> </ShippingInstruction>
                    <HandlingInfo> </HandlingInfo>
                    <NatureOfGoods> </NatureOfGoods>
                </PackageSummary>
                <SystemInformation>
                    <BookingOffice>
                        <Code>TST</Code>
                    </BookingOffice>
                    <Source>Entry</Source>
                </SystemInformation>
                <ServiceTemplateName>
				</ServiceTemplateName>
            </BasicDetails>
            <Products>
                <Product>
                    <Action>Add</Action>
                    <ProductCode>TSTPD01</ProductCode>
					<ProductDescription>AirCommodityCode
					Remarks</ProductDescription>
                    <Quantity>
                        <Value>200</Value>
                        <Uom>PCS</Uom>
                    </Quantity>
                    <UnitVolume>
                        <Value>1</Value>
                        <Uom>CBM</Uom>
                    </UnitVolume>
                    <UnitWeight>
                        <NetWeight>1</NetWeight>
                        <GrossWeight>1.1</GrossWeight>
                        <VolumeWeight></VolumeWeight>
                        <ChargeableWeight></ChargeableWeight>
                        <Uom>CBM</Uom>
                    </UnitWeight>
                    <UnitRate>
                        <Value></Value>
                        <Currency></Currency>
                    </UnitRate>
                    <OrderDetails>
                        <ManufacturingDate>
						</ManufacturingDate>
                        <ExpiryDate>
						</ExpiryDate>
                        <PONo>
						</PONo>
                        <InvoiceNo>
						</InvoiceNo>
                        <CountryOfManufacturing>
                            <Code></Code>
                        </CountryOfManufacturing>
                        <SKULineNo>000010</SKULineNo>
                        <UPCNo>
						</UPCNo>
                        <BatchNo>
						</BatchNo>
                        <LotNo>
						</LotNo>
                        <SerialNo>
						</SerialNo>
                        <MarksAndNumbers>
						</MarksAndNumbers>
                        <PackageUom>
						</PackageUom>
                        <KittingDeKittingPreference>
						</KittingDeKittingPreference>
                        <Grade>
						</Grade>
                        <InventoryMark>
						</InventoryMark>
                        <InventoryCategory>
						</InventoryCategory>
                    </OrderDetails>
                    <IntegrationDetails>
                        <ItemTypeCode>
						</ItemTypeCode>
                        <HSCode>
						</HSCode>
                    </IntegrationDetails>
                    <Customs>
                        <ImportCustomsEntryNo>
						</ImportCustomsEntryNo>
                        <ExportCustomsEntryNo>
						</ExportCustomsEntryNo>
                    </Customs>
                </Product>
            </Products>
            <Services>
                <Service>
                    <ServiceType>Warehouse</ServiceType>
                    <ProcessType>Inbound</ProcessType>
                    <PlaceOfReceipt>
                        <Code> </Code>
                    </PlaceOfReceipt>
                    <PlaceOfDelivery>
                        <Code> </Code>
                    </PlaceOfDelivery>
                    <PortOfLoading>
                        <Code> </Code>
                    </PortOfLoading>
                    <PortOfDischarge>
                        <Code> </Code>
                    </PortOfDischarge>
                    <ETD>
                        <Date>20190320</Date>
                        <Time>0000</Time>
                        <TimeZone>(UTC+03:00) Kuwait, Riyadh</TimeZone>
                    </ETD>
                    <ETA>
                        <Date>20190320</Date>
                        <Time>0000</Time>
                        <TimeZone>(UTC+03:00) Kuwait, Riyadh</TimeZone>
                    </ETA>
                    <ServiceClass>
                        <Code>CLS</Code>
                    </ServiceClass>
                    <ManagedBy>
					</ManagedBy>
                    <OwnerOfficeorSite>
                        <Code>TST</Code>
                    </OwnerOfficeorSite>
                    <ExecutingOfficeorSite>
                        <Code>TST</Code>
                    </ExecutingOfficeorSite>
                    <PrimaryService>true</PrimaryService>
                    <Action>Execute</Action>
                </Service>
            </Services>
        </Booking>
    </Bookings>
</Message>',
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/xml; charset=utf-8',
            'Authorization: Bearer EatEpPYsCJacnffQ43bhvMSucBKZCZrG4sxrGn2aRkb4jDpPoRDahHCu74wReaAwRaBjvy1PWZV0Wt1wuSr_h0LKeYERUV6dWcarcJ1h92Hs-Qgo6w4_xpP9S2DkGa3Jqpz-S47o4Jq92WJlsPNfLDYXaPo99ocMxGSbC73caTQx0YaHVR6-mPHWbLdsQV4arQ0XZM-ieOpeCMTMoO3HWymMs_BysJhWcrtbB2JHBJMiA3S7ugpuD2l3R15W3XeWIakacPiZva_rumsj__rlgVdg6ucCNBKHqOrtQHJFNHqTc054ZQH41BVPpwah47695rCww9hithqzEu1aiRQV3XHDMavUmUHYRWpMVOI5pQC9INwt_rmIbcv_Abn-ZXhMGNzfntpLUpeqKjl-6l5IXMal4G5StVbDZ8bPtO1vGo9618zjN4jopCh20SEoHHgChxB0ocg5nr7UmMX3a6IgoqvENIkz10WMd2c0KRgNyBpzPtjp0BnC3VVwCSVTm5QTEOxaez-CPZpP2pKt7-1w_aFlMf58VV0zHrQK8e_CBlhfRohsxtceUcEz0TVJPSoJsOpyHc6YAcagkadSc_cKUP4bUevPSGG-N8cO2jRoV5NnWTLeR5dKhrBa5lswvNdIHBd2AKqb7B00rfte6ELhmy7hs_REsHDZjgde3io76Bf56t-nD2UFikHP3j33ODviuC-nayHKccLzpRCqAv4idtoadxfgArRrRkEWc46ETa4y0kjdt9IJhV8DKnM0q-rj4chjC_2ToBGRz6GoZhWnJWz0kurjUBtl1TKatQ0AI3wyMsWxPzGT6EWiatf9iArpG0h8tiwkByNgEhYRq4gSJ5f6lxGQ6vhYe6RhI7t3soo',
            'Host: fitnewuat.hht.freightintime.com'
        ),
    ));

    $response = curl_exec($curl);
    curl_close($curl);

    $xml = simplexml_load_string($response); // assume XML in $x

    $status = (string)$xml->Transaction->Status;
//    print_r($xml->Transaction->Errors);
    if($status == 'Fail'){
        echo $status;
    // Log the errors
        Log::info($status);
    }

});

// send whatsapp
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
