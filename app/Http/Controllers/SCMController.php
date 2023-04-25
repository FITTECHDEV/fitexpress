<?php

namespace App\Http\Controllers;

use App\Models\FIT_ExpressPartyDetail;
use App\Models\FIT_ExpressProductDetail;
use App\Models\FIT_ExpressShipmentInfo;
use App\Models\FIT_ExpressSubmissionDetail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class SCMController extends Controller
{
    function __construct()
    {
        // $this->middleware(['auth']);

    }

    public function index()
    {
        if (!\request()->hasValidSignature()) {
            abort(401);
        }


        $subDetails = FIT_ExpressSubmissionDetail::whereBetween('CreatedOn', [now()->subMonths(3), now()])
        ->orderBy('LastModifiedOn', 'desc')->get();

        return view('scm.dashboard', compact('subDetails'));
    }

    public function generateToken(): array
    {
        // $scm_url = (App::environment() == 'Production') ? 'http://fit.hht.freightintime.com/token' :  'http://fitnewuat.hht.freightintime.com/token';
        $scm_url = (App::environment() == 'PRODUCTION') ? 'https://hhtapi.freightintime.com/token' :  'http://fitnewuat.hht.freightintime.com/token';

        $curl = curl_init();
        // FIXME : move username and password to env
        curl_setopt_array($curl, array(
            CURLOPT_URL =>  $scm_url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => 'grant_type=password&username=fitexpress&password=FitExpress@2021',
            CURLOPT_HTTPHEADER => array('Content-Type: application/x-www-form-urlencoded'),
        ));

        $response = curl_exec($curl);
        if (curl_errno($curl)) {
            $error_msg = curl_error($curl);
        }
        curl_close($curl);
        if (isset($error_msg)) {
            return ['status' => false, 'data' => $error_msg];
        }
        return ['status' => true, 'data' => json_decode($response)->access_token];
    }


    public function generateAndPushXML($data = null)
    {
        // generate token
        $token = $this->generateToken();
        // Get data from the DB.
                $booking_data = DB::select('SET NOCOUNT ON;
                            Declare @ShipmentID as Uniqueidentifier
								Exec [dbo].[sp_SCMBookingIntegration]
							@ShipmentID = ?',
                            [$data]);

        if (count($booking_data) == null || !isset($data)) {
            Alert::warning('Warning', 'No Shipment data')->persistent(true, false);
            return redirect()->back();
        }

        $message_date = \Carbon\Carbon::now()->format('Ymdhms');
        $submission_exists = FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $data)->exists();

        // dd($submission_exists);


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
                         <Parties>';
                        if(isset($booking_data[0]->NotiFyCode) && !empty($booking_data[0]->NotiFyCode)){
                        $row_xml .= '<Party>
                                        <PartyName>
                                            <Code>' . $booking_data[0]->NotiFyCode . '</Code>
                                        </PartyName>
                                        <PartyType>' . $booking_data[0]->NotiFyPartyType . '</PartyType>

                                        <AddressInformation/>
                                    </Party>';
                            }

                            if ($booking_data[0]->ForwarderCode) {
                                $row_xml .= '<Party>
                                                <PartyName>
                                                    <Code>' . $booking_data[0]->ForwarderCode . '</Code>
                                                </PartyName>
                                                <PartyType>' . $booking_data[0]->ForwarderpartyType . '</PartyType>
                                                <AddressInformation/>
                                                </Party>';
                            }

                            $row_xml .= '<Party>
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

        // dd($booking_xml);
        libxml_use_internal_errors(true);
        $doc = simplexml_load_string($booking_xml);
        $xml = explode("\n", $booking_xml);
        // dd($doc);
        if (!$doc) {
            // FIXME: error in the file be logged in the submission detail ?
            $errors = libxml_get_errors();
            Log::error($errors);
            if ($submission_exists) {
                FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_data[0]->ShipmentID)
                    ->update([
                        "ReferenceNo" => $booking_data[0]->BookingNo,
                        "FileRespondSend" => $booking_xml,
                        "FileRespondReceived" => json_encode($errors),
                        "AddChargeRespond" =>  'XML Error',
                        "DocumentRespond" => 'XML Error',
                        "CreatedBy" => 'System',
                        "LastModifiedBy" => 'System',
                        "CreatedOn" => Carbon::now(),
                        "LastModifiedOn" => Carbon::now(),
                    ]);
            } else {
                FIT_ExpressSubmissionDetail::create([
                    "Id" => Str::uuid(),
                    "ExpressShipmentInfoID" => $booking_data[0]->ShipmentID,
                    "ReferenceNo" => $booking_data[0]->BookingNo,
                    "FileRespondSend" => $booking_xml,
                    "FileRespondReceived" => json_encode($errors),
                    "AddChargeRespond" =>  'XML Error',
                    "DocumentRespond" => 'XML Error',
                    "CreatedBy" => 'System',
                    "LastModifiedBy" => 'System',
                    "CreatedOn" => Carbon::now(),
                    "LastModifiedOn" => Carbon::now(),
                ]);
            }
            libxml_clear_errors();
            Alert::error('XML Format Errors');
            return redirect()->back();
        }

        // dd($token['data']);
        // if token is generated then execute
        if ($token['status']) {

            // $scm_push_url = (App::environment() == 'PRODUCTION') ? 'http://fit.hht.freightintime.com/token' :  'http://fitnewuat.hht.freightintime.com/token';
            $scm_push_url = (App::environment() == 'PRODUCTION') ? 'https://hhtapi.freightintime.com/api/v1/Booking/ProcessBooking' : 'http://fitnewuat.hht.freightintime.com/api/v1/Booking/ProcessBooking';

            //    dd($scm_url);
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $scm_push_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => $booking_xml,
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/xml; php=utf-8',
                    'Authorization: Bearer '.$token['data'],
                    // 'Host: fitnewuat.hht.freightintime.com',
                    "Content-Length: " . strlen($booking_xml),
                    "Connection: keep-alive",
                    "Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8"
                ),
            ));

            $response = curl_exec($curl);
            // dd($response);
            Log::notice(json_encode($response));
            // check for curl errors
            if (curl_errno($curl)) {
                $error_msg = curl_error($curl);
            }
            curl_close($curl);
            if (isset($error_msg)) {
                Log::error($error_msg);
                Alert::error('Curl Error')->persistent(true, false);
                return redirect()->back();
            }

            $xml = simplexml_load_string($response, null, LIBXML_NOCDATA);
            $json = json_encode($xml);
            $xml_array_response = json_decode($json, TRUE);

            // dd($xml);
            if (count($xml_array_response) == 1 && in_array('Message', array_keys($xml_array_response))) {
                $this->info(json_encode($xml_array_response));
                Log::warning(json_encode($xml_array_response['Message']));
                return false;
            }
            // todo: get the type of response variable
            if ($xml_array_response['Transaction']['Status'] == 'Fail') {
                // UNDONE: update db log on the fail response
                $erro = array();
                foreach ($xml_array_response['Transaction']['Errors']['Error'] as $key => $value) {
                    if (is_numeric($key)) {
                        array_push($erro, $value['Description']);
                    } else {
                        array_push($erro, $xml_array_response['Transaction']['Errors']['Error']['Description']);
                        break;
                    }
                }
                $error_response = ['TransactionID' => $xml_array_response['Transaction']['ID'], 'Errors' => $erro];
                $error_string = json_encode($error_response);
                Log::error("XML Push Errors For: " . $xml_array_response['Transaction']['ID'] . " " . $error_string);
                // $error = '';

                foreach ($erro as $item) {
                    if (strpos($item, "already exists") !== false) {
                        $error = "Successfully Pushed";
                    } else {
                        $error = $erro;
                    }
                }
                if ($submission_exists) {
                    // if error contains exists then success
                    FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_data[0]->ShipmentID)
                        ->update([
                            "FileRespondSend" => $booking_xml,
                            "FileRespondReceived" => json_encode($error),
                            "CreatedBy" => 'System',
                            "LastModifiedBy" => 'System',
                            "CreatedOn" => Carbon::now(),
                            "LastModifiedOn" => Carbon::now(),
                        ]);
                } else {

                    FIT_ExpressSubmissionDetail::create([
                        "Id" => Str::uuid(),
                        "ExpressShipmentInfoID" => $booking_data[0]->ShipmentID,
                        "ReferenceNo" => $booking_data[0]->BookingNo,
                        "FileRespondSend" => $booking_xml,
                        "FileRespondReceived" => $error,
                        "CreatedBy" => 'System',
                        "LastModifiedBy" => 'System',
                        "CreatedOn" => Carbon::now(),
                        "LastModifiedOn" => Carbon::now(),
                    ]);
                }
            } else {
                // save response from scm push into the db
                // UNDONE : Save the xml string to db
                Log::notice('Shipment batch ' . date('Y-m-d H:i:s') . ' pushed Successful');

                // TODO: update the shipmentinfo table
                DB::table('FIT_ExpressShipmentInfo')->where('Id', $booking_data[0]->ShipmentID)->update([
                    'SCMBookingNO' => $xml_array_response['Transaction']['ID'],
                    'SCMBookingID' => $xml_array_response['Transaction']['TransactionId'],
                    // 'SCMJobNo' => $xml_array_response['Transaction']['CutomerRefNo'],
                    // 'SCMJobID' => $xml_array_response['Transaction']['TransactionId'],
                ]);

                // TODO: push  charges
                // $charge_results = DB::select(
                // 	'SET NOCOUNT ON;
                // Declare
                // @ShipmentInfoID as Uniqueidentifier,
                // @Status as Varchar(30),
                // @Remark as Varchar(1000)
                // 	Exec [dbo].[Sp_AddUPSCharges]
                // @ShipmentInfoID = ?,
                // @status=@status OUTPUT,
                // @Remark =@Remark OUTPUT
                // Select @Status as Status, @Remark as Remark',
                // 	[$booking_data[0]->ShipmentID]
                // );

                // if ($charge_results[0]->Status != 'Failed') {
                // 	Log::notice($booking_data[0]->ShipmentID . " Charges Pushed " . $charge_results[0]->Remark);
                // } else {
                // 	Log::error($booking_data[0]->ShipmentID . " Charges Not Pushed " . $charge_results[0]->Remark);
                // }

                // TODO: push the document
                // $doc_results = DB::select(
                // 	'SET NOCOUNT ON;
                // Declare
                // @ShipmentInfoID as Uniqueidentifier,
                // @Status as Varchar(30),
                // @Remark as Varchar(1000)
                // 	Exec [dbo].[Sp_AddDocumentRecord]
                // @ShipmentInfoID = ?,
                // @status=@status OUTPUT,
                // @Remark =@Remark OUTPUT
                // Select @Status as Status, @Remark as Remark',
                // 	[$booking_data[0]->ShipmentID]
                // );

                // if ($doc_results[0]->Status != 'Failed') {
                // 	Log::notice($booking_data[0]->ShipmentID . " Charges Pushed " . $doc_results[0]->Remark);
                // } else {
                // 	Log::error($booking_data[0]->ShipmentID . " Charges Not Pushed " . $doc_results[0]->Remark);
                // }
                // dd($xml_array_response);
                if ($submission_exists) {
                    FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_data[0]->ShipmentID)
                        ->update([
                            "ReferenceNo" => $booking_data[0]->BookingNo,
                            "FileRespondSend" => $booking_xml,
                            "FileRespondReceived" => $xml_array_response['Transaction']['Status'],
                            // "AddChargeRespond" =>  $doc_results[0]->Remark,
                            // "DocumentRespond" => $doc_results[0]->Remark,
                            "CreatedBy" => 'System',
                            "LastModifiedBy" => 'System',
                            "CreatedOn" => Carbon::now(),
                            "LastModifiedOn" => Carbon::now(),
                        ]);
                } else {
                    FIT_ExpressSubmissionDetail::create([
                        "Id" => Str::uuid(),
                        "ExpressShipmentInfoID" => $booking_data[0]->ShipmentID,
                        "ReferenceNo" => $booking_data[0]->BookingNo,
                        "FileRespondSend" => $booking_xml,
                        "FileRespondReceived" => $xml_array_response['Transaction']['Status'],
                        // "AddChargeRespond" =>  $doc_results[0]->Remark,
                        // "DocumentRespond" => $doc_results[0]->Remark,
                        "CreatedBy" => 'System',
                        "LastModifiedBy" => 'System',
                        "CreatedOn" => Carbon::now(),
                        "LastModifiedOn" => Carbon::now(),
                    ]);
                }
            }
            Alert::success('Success', 'XML Push Completed !!')->persistent(true, false);
            return redirect()->back();
        } else {
            // inform of the failed token generation error
            Log::error($token['data']);
            return redirect()->back();
        }

        return redirect()->back();
    }

    public function reTrigger()
    {
        Artisan::call('SCM:PushXML');
        Alert::warning('Success', 'Retriggering process started')->persistent(true, false);
        return redirect()->back();
    }
}
