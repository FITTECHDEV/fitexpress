<?php

namespace App\Console\Commands;

use App\Models\FIT_ExpressSubmissionDetail;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SCMPushXML extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'SCM:PushXML {booking_info?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Push XML Requests To SCM (Create Booking), Push Charges, and Documents';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // FIXME :booking id cannot be blank
        /**
         * TODO : 1. get pending list shipment
         *          # generateAndPushXML method
         *        2. generate the xml if != null or < 0
         *        3. push to scm
         *        4. handle the response
         *        5. continue
         */
        # 1. get pending shipment list
        $this->info('SCM Push XML Started');

        $pending_booking_shipments = DB::select('SET NOCOUNT ON; Exec [dbo].[sp_SCMBookingPendingList]');

       // dd($pending_booking_shipments);

        if (count($pending_booking_shipments) > 0) {
            foreach ($pending_booking_shipments as $key => $booking_shipment) {
                // dd($booking_shipment);
                $this->info($booking_shipment->ShipmentID);
                $this->generateAndPushXML($booking_shipment);
                // exit();
                // return false;
            }
        } else {
            Log::notice('No Data for pushing to SCM');
            return false;
        }
        Log::info('SCM Push XML Ended.');
    }

    private function generateToken()
    {
        // $scm_url = (App::environment() == 'PRODUCTION') ? 'http://fit.hht.freightintime.com/token' :  'http://fitnewuat.hht.freightintime.com/token';
        $scm_url = (App::environment() == 'PRODUCTION') ? 'https://hhtapi.freightintime.com/token' :  'https://hhtuat.freightintime.com/token';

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
            CURLOPT_POSTFIELDS => 'grant_type=password&username=fitexpress&password=Forwarder@8082#fitbooking',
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

    private function generateAndPushXML($booking_shipment)
    {
        // dd($booking_shipment->ShipmentID);
        // get scm xml access token
        $scmXmlAccessToken = $this->generateToken();
        // ShipmentID
        // UPSShipmentNo
        // UPSTrackingNo
        // $this->info($scmXmlAccessToken['data']);
        // dd($booking_shipment);

        // exit();
        // return false;

        //* check if shipment exists in the submission details
        $submission_exists = FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->ShipmentID)->exists();

        // get booking shipment data
        $booking_data = DB::select(
            'SET NOCOUNT ON;
                        Declare @ShipmentID as Uniqueidentifier
                            Exec [dbo].[sp_SCMBookingIntegration]
                        @ShipmentID = ?',
            [$booking_shipment->ShipmentID]
        );

        // dd($booking_data);Sp_AddFITExpressCharges

        if (count($booking_data) < 1) {
            return;
        }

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
                                        <StateProvince>' . $booking_data[0]->ShipToProvince . '</StateProvince>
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
                                        <StateProvince>' . $booking_data[0]->ShipFromProvince .'</StateProvince>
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
                                    <ProductCode>' . $data->ProductCode .'</ProductCode>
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
                                    <CountryOfManufacturing/>';
                                    $row_xml .= (count($booking_data) > 1 ) ? '<SKULineNo>' . $data->SKULineNo . '-0'.++$key.'</SKULineNo>' : '<SKULineNo>' . $data->SKULineNo . '</SKULineNo>';
                                    $row_xml .= ' <BatchNo/>
                                    </OrderDetails>
                                </Product>';
        }
        $row_xml .= '</Products>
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
        //* check for xml errors
        libxml_use_internal_errors(true);
        $doc = simplexml_load_string($booking_xml);
        $xml = explode("\n", $booking_xml);
        // dd(!$doc);
        if (!$doc) {
            $errors = libxml_get_errors();
            Log::error($errors);
            //* log xml error in the submission details for the shipment
            if ($submission_exists) {
                FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->ShipmentID)
                    ->update([
                        "ReferenceNo" => $booking_data[0]->BookingNo,
                        "FileRespondSend" => $booking_xml,
                        "FileRespondReceived" => 'XML File Not Properly created',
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
                    "FileRespondReceived" => 'XML File Not Properly created',
                    "AddChargeRespond" =>  'XML Error',
                    "DocumentRespond" => 'XML Error',
                    "CreatedBy" => 'System',
                    "LastModifiedBy" => 'System',
                    "CreatedOn" => Carbon::now(),
                    "LastModifiedOn" => Carbon::now(),
                ]);
            }
            libxml_clear_errors();
            return false;
        }

        // dd($scmXmlAccessToken['data']);

        //* if token is generated then execute
        if ($scmXmlAccessToken['status']) {

            // $scm_push_url = (App::environment() == 'PRODUCTION') ? 'http://fit.hht.freightintime.com/api/v1/Booking/ProcessBooking' : 'http://fitnewuat.hht.freightintime.com/api/v1/Booking/ProcessBooking';
            $scm_push_url = (App::environment() == 'PRODUCTION') ? 'https://hhtapi.freightintime.com/api/v1/Booking/ProcessBooking' : 'https://hhtuat.freightintime.com/api/v1/Booking/ProcessBooking';

            // dd($scm_push_url);
            $curl = curl_init();
            //* push to SCM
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
                    'Authorization: Bearer ' . $scmXmlAccessToken['data'],
                    // 'Host: fituat.hht.freightintime.com',
                    "Content-Length: " . strlen($booking_xml),
                    "Connection: keep-alive",
                    "Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8"
                ),
            ));

            $response = curl_exec($curl);
            // dd($response);
            //* check for curl errors and log
            if (curl_errno($curl)) {
                $error_msg = curl_error($curl);
            }
            curl_close($curl);

            if (isset($error_msg)) {
                Log::error('Curl Error');
                return false;
            }

            $xml = simplexml_load_string($response, null, LIBXML_NOCDATA);
            $json = json_encode($xml);
            $xml_array_response = json_decode($json, TRUE);

            Log::info(json_encode($xml_array_response));

            if (count($xml_array_response) == 1 && in_array('Message', array_keys($xml_array_response))) {
                $this->info(json_encode($xml_array_response));
                Log::warning(json_encode($xml_array_response['Message']));
                return false;
            }

            if ($xml_array_response['Transaction']['Status'] == 'Fail') {
                $erro = array();
                foreach ($xml_array_response['Transaction']['Errors']['Error'] as $key => $value) {
                    if (is_numeric($key)) {
                        array_push($erro, $value['Description']);
                    } else {
                        array_push($erro, $xml_array_response['Transaction']['Errors']['Error']['Description']);
                        break;
                    }
                }
                $error_response = [
                    'TransactionID' => ($xml_array_response['Transaction']['ID'] ??  $xml_array_response['Transaction']['TransactionId']),
                    'Errors' => $erro
                ];
                $error_string = json_encode($error_response['Errors']);
                Log::warning("XML Push Errors For " .( $xml_array_response['Transaction']['ID'] ??  $xml_array_response['Transaction']['TransactionId']) . " " . $error_string);
                foreach ($erro as $item) {
                    if (strpos($item, "already exists") !== false) {
                        $error_string = "Successfully Pushed";
                    } else {
                        $error_string = $error_string;
                    }
                }
                if ($submission_exists) {
                    FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_data[0]->ShipmentID)
                        ->update([
                            "ReferenceNo" => $booking_data[0]->BookingNo,
                            "FileRespondSend" => $booking_xml,
                            "FileRespondReceived" => $error_string,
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
                        "FileRespondReceived" => $error_string,
                        "CreatedBy" => 'System',
                        "LastModifiedBy" => 'System',
                        "CreatedOn" => Carbon::now(),
                        "LastModifiedOn" => Carbon::now(),
                    ]);
                }
                return false;
            } else {
                //? save response from scm push into the db
                Log::notice('Shipment batch ' . date('Y-m-d H:i:s') . ' pushed Successful');
                Log::notice(json_encode($xml_array_response));
                //? update the shipmentinfo table
                DB::table('FIT_ExpressShipmentInfo')
                    ->where('Id', $booking_shipment->ShipmentID)->update([
                        "SCMBookingNO" => $xml_array_response['Transaction']['ID'],
                        "SCMBookingID" => $xml_array_response['Transaction']['TransactionId'],
                        "LastModifiedBy" => 'System',
                        "LastModifiedOn" => Carbon::now(),
                    ]);

                // process updates
                $process_update = DB::select(
                    "SET NOCOUNT ON;
                                    Declare @ShipmentInfoID as Uniqueidentifier,
                                    @Status as Varchar(30),
                                    @Remark as Varchar(1000)
                                        Exec [dbo].[Sp_SCMBookingUpdate]
                                    @ShipmentInfoID = ?,
                                    @Status = @Status Output,
                                    @Remark = @Remark Output
                                Select @Status as Status,
                                       @Remark as Remark",
                    [$booking_shipment->ShipmentID]
                )[0];

                Log::info($process_update->Remark);
                if ($process_update->Status != 'Failed') {
                    //? push  charges
                    $charge_results = DB::select(
                        'SET NOCOUNT ON;
							Declare
							@ShipmentInfoID as Uniqueidentifier,
							@Status as Varchar(30),
							@Remark as Varchar(1000)
								Exec [dbo].[Sp_AddFITExpressCharges]
							@ShipmentInfoID = ?,
							@status=@status OUTPUT,
							@Remark =@Remark OUTPUT
							Select @Status as Status, @Remark as Remark',
                        [$booking_shipment->ShipmentID]
                    );

                    if ($charge_results[0]->Status != 'Failed') {
                        Log::notice($booking_shipment->ShipmentID . " Charges Pushed " . $charge_results[0]->Remark);
                    } else {
                        Log::error($booking_shipment->ShipmentID . " Charges Not Pushed " . $charge_results[0]->Remark);
                    }

                    //? push the document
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
                        [$booking_shipment->ShipmentID]
                    );

                    if ($doc_results[0]->Status != 'Failed') {
                        Log::notice($booking_shipment->ShipmentID . " Documents Pushed " . $doc_results[0]->Remark);
                    } else {
                        Log::error($booking_shipment->ShipmentID . " Documents Not Pushed " . $doc_results[0]->Remark);
                    }

                    if ($submission_exists) {
                        FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->ShipmentID)
                            ->update([
                                "ReferenceNo" => $booking_data[0]->BookingNo,
                                "FileRespondSend" => $booking_xml,
                                "FileRespondReceived" => $xml_array_response['Transaction']['Status'],
                                "AddChargeRespond" =>  $doc_results[0]->Remark,
                                "DocumentRespond" => $doc_results[0]->Remark,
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
                            "AddChargeRespond" =>  $doc_results[0]->Remark,
                            "DocumentRespond" => $doc_results[0]->Remark,
                            "CreatedBy" => 'System',
                            "LastModifiedBy" => 'System',
                            "CreatedOn" => Carbon::now(),
                            "LastModifiedOn" => Carbon::now(),
                        ]);
                    }
                }
            }
        } else {
            // inform of the failed token generation error
            Log::error('Token Generation Error.');
        }
    }
}
