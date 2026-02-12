<?php

namespace App\Console\Commands;

use App\Models\FIT_ExpressSubmissionDetail;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SCMPushXML extends Command
{
     protected $signature = 'SCM:PushXML {booking_info?}';
    protected $description = 'Push XML Requests To SCM (Create Booking), Push Charges, and Documents';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $this->info('SCM Push XML Started');

        $retryWindow = Carbon::now()->subHour(1); // 1-hour retry window

        // Fetch pending shipments with error filtering
        $pending_booking_shipments = DB::select('
            SELECT FI.Id AS ShipmentID, FI.UPSShipmentNo, SD.FileRespondSend, SD.FileRespondReceived, SD.LastModifiedOn
            FROM FIT_ExpressShipmentInfo FI WITH (NOLOCK)
            LEFT JOIN FIT_ExpressSubmissionDetails SD WITH (NOLOCK) ON SD.ExpressShipmentInfoID = FI.Id
            WHERE FI.IsActive = 1
            AND FI.IsDeleted = 0
            AND FI.ShipmentStatus IN (\'Delivered\', \'Submitted\')
            AND FI.ProcessingStatus = \'Processed\'
            AND FI.SCMBookingID IS NULL
            AND CAST(FI.CreatedOn AS DATE) > \'2024-08-10\'
            AND (SD.Id IS NULL
                OR (SD.FileRespondReceived IS NULL
                    OR (SD.FileRespondReceived NOT LIKE \'%not mapped%\'
                        AND SD.FileRespondReceived NOT LIKE \'%already exists%\'
                        AND SD.FileRespondReceived NOT LIKE \'%Forwarder / Agent is not present%\'
                        AND SD.FileRespondReceived NOT LIKE \'%Booking Office and Client not mapped%\')
                    OR SD.LastModifiedOn < ?))
        ', [$retryWindow]);

        $this->info(count($pending_booking_shipments) . ' pending shipment(s) found.');
        if (count($pending_booking_shipments) > 0) {
            foreach ($pending_booking_shipments as $booking_shipment) {
                Log::channel('scm')->info("Processing shipment", [
                    'shipment_id' => $booking_shipment->ShipmentID,
                    'UPSShipmentNo' => $booking_shipment->UPSShipmentNo,
                    'FileRespondReceived' => $booking_shipment->FileRespondReceived,
                    'LastModifiedOn' => $booking_shipment->LastModifiedOn
                ]);
                $this->generateAndPushXML($booking_shipment);
            }
        } else {
            Log::channel('scm')->notice('No Data for pushing to SCM');
            return false;
        }
        Log::channel('scm')->info('SCM Push XML Ended123.');
        return true;
    }

    // private function generateToken()
    // {
    //     $scm_url = (App::environment() == 'PRODUCTION') ? 'https://hhtapi.freightintime.com/token' : 'https://hhtuat.freightintime.com/token';
    //     $username = env('SCM_USERNAME', 'fitexpress');
    //     $password = env('SCM_PASSWORD', 'Forwarder@8082UAT');

    //     $curl = curl_init();
    //     curl_setopt_array($curl, array(
    //         CURLOPT_URL => $scm_url,
    //         CURLOPT_RETURNTRANSFER => true,
    //         CURLOPT_ENCODING => '',
    //         CURLOPT_MAXREDIRS => 10,
    //         CURLOPT_TIMEOUT => 0,
    //         CURLOPT_FOLLOWLOCATION => true,
    //         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    //         CURLOPT_CUSTOMREQUEST => 'POST',
    //         CURLOPT_POSTFIELDS => "grant_type=password&username=$username&password=$password",
    //         CURLOPT_HTTPHEADER => array('Content-Type: application/x-www-form-urlencoded'),
    //     ));

    //     $response = curl_exec($curl);
    //     $error_msg = curl_error($curl);
    //     curl_close($curl);

    //     if ($error_msg) {
    //         Log::channel('scm')->error('SCM Token Fetch Failed', ['curl_error' => $error_msg]);
    //         return ['status' => false, 'data' => $error_msg];
    //     }

    //     $responseObj = json_decode($response);
    //     if (json_last_error() !== JSON_ERROR_NONE || !isset($responseObj->access_token)) {
    //         Log::channel('scm')->error('SCM Token Fetch Failed', [
    //             'curl_response' => $response,
    //             'json_error' => json_last_error_msg()
    //         ]);
    //         return ['status' => false, 'data' => 'Failed to retrieve access_token'];
    //     }

    //     return ['status' => true, 'data' => $responseObj->access_token];
    // }

    private function generateAndPushXML($booking_shipment)
    {
        $submission = FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->ShipmentID)->first();
        $submission_exists = !is_null($submission);

        $scmXmlAccessToken = $this->generateToken();
        $booking_data = DB::select(
            'SET NOCOUNT ON;
            Declare @ShipmentID as Uniqueidentifier
            Exec [dbo].[sp_SCMBookingIntegration]
            @ShipmentID = ?',
            [$booking_shipment->ShipmentID]
        );

        if (count($booking_data) < 1) {
            Log::channel('scm')->warning("No booking data found for shipment {$booking_shipment->ShipmentID}", ['UPSShipmentNo' => $booking_shipment->UPSShipmentNo]);
            return false;
        }

        // Validate booking data for known invalid codes
        $invalid_codes = ['3WW869/AFRICA NESIA INTERNATIONAL', '3WW869/BELIDA SETH', '3WX161/Cipla Kenya Ltd', 'UPS/'];
        if (in_array($booking_data[0]->Client, $invalid_codes) ||
            in_array($booking_data[0]->DebtorCode, $invalid_codes) ||
            in_array($booking_data[0]->BookingOffice, $invalid_codes)) {
            Log::channel('scm')->warning("Invalid Client/Debtor/BookingOffice for shipment {$booking_shipment->ShipmentID}: Client={$booking_data[0]->Client}, Debtor={$booking_data[0]->DebtorCode}, BookingOffice={$booking_data[0]->BookingOffice}", ['UPSShipmentNo' => $booking_shipment->UPSShipmentNo]);
            $this->updateOrCreateSubmission($submission_exists, $booking_shipment, $booking_data, null, "Invalid Client/Debtor/BookingOffice: Client={$booking_data[0]->Client}, Debtor={$booking_data[0]->DebtorCode}, BookingOffice={$booking_data[0]->BookingOffice}", 'XML Error', 'XML Error');
            return false;
        }

        // Check for missing Forwarder
        if (empty($booking_data[0]->ForwarderCode)) {
            Log::channel('scm')->warning("Missing ForwarderCode for shipment {$booking_shipment->ShipmentID}", ['UPSShipmentNo' => $booking_shipment->UPSShipmentNo]);
            $this->updateOrCreateSubmission($submission_exists, $booking_shipment, $booking_data, null, 'Missing ForwarderCode in booking data', 'XML Error', 'XML Error');
            return false;
        }

        $message_date = Carbon::now()->format('Ymdhms');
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

        if (isset($booking_data[0]->NotiFyCode) && !empty($booking_data[0]->NotiFyCode)) {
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
                <StateProvince>' . $booking_data[0]->ShipFromProvince . '</StateProvince>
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
        <Products>';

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
                    <SKULineNo>' . $data->SKULineNo . ($key > 0 ? '-0' . ($key + 1) : '') . '</SKULineNo>
                    <BatchNo/>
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
        $booking_xml = preg_replace('/&(?!#?[a-z0-9]+;)/', '&', $row_xml);

        // Validate XML
        libxml_use_internal_errors(true);
        $doc = simplexml_load_string($booking_xml);
        if (!$doc) {
            $errors = libxml_get_errors();
            Log::channel('scm')->error("XML validation failed for shipment {$booking_shipment->ShipmentID}: " . json_encode($errors), ['UPSShipmentNo' => $booking_shipment->UPSShipmentNo]);
            $this->updateOrCreateSubmission($submission_exists, $booking_shipment, $booking_data, $booking_xml, 'XML File Not Properly Created: ' . json_encode($errors), 'XML Error', 'XML Error');
            libxml_clear_errors();
            return false;
        }

        // Validate critical fields
        $xml_obj = simplexml_load_string($booking_xml);
        if (!$xml_obj->xpath('//Client/Code') || !$xml_obj->xpath('//BookingOffice/Code') || !$xml_obj->xpath('//Party[PartyType="Forwarder"]/PartyName/Code')) {
            Log::channel('scm')->warning("Invalid XML for shipment {$booking_shipment->ShipmentID}: Missing Client, BookingOffice, or Forwarder.", ['UPSShipmentNo' => $booking_shipment->UPSShipmentNo]);
            $this->updateOrCreateSubmission($submission_exists, $booking_shipment, $booking_data, $booking_xml, 'Missing Client/BookingOffice/Forwarder in XML', 'XML Error', 'XML Error');
            return false;
        }

        if ($scmXmlAccessToken['status']) {
            $scm_push_url = (App::environment() == 'PRODUCTION') ? 'https://hhtapi.freightintime.com/api/v1/Booking/ProcessBooking' : 'https://hhtuat.freightintime.com/api/v1/Booking/ProcessBooking';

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
                    'Content-Type: application/xml; charset=utf-8',
                    'Authorization: Bearer ' . $scmXmlAccessToken['data'],
                    'Content-Length: ' . strlen($booking_xml),
                    'Connection: keep-alive',
                    'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8'
                ),
            ));

            $response = curl_exec($curl);
            $error_msg = curl_error($curl);
            curl_close($curl);

            if ($error_msg) {
                Log::channel('scm')->error("Curl Error for shipment {$booking_shipment->ShipmentID}: $error_msg", ['UPSShipmentNo' => $booking_shipment->UPSShipmentNo]);
                $this->updateOrCreateSubmission($submission_exists, $booking_shipment, $booking_data, $booking_xml, 'Curl Error: ' . $error_msg, 'Curl Error', 'Curl Error');
                return false;
            }

            $xml = simplexml_load_string($response, null, LIBXML_NOCDATA);
            if ($xml === false) {
                Log::channel('scm')->error("Invalid SCM response XML for shipment {$booking_shipment->ShipmentID}: $response", ['UPSShipmentNo' => $booking_shipment->UPSShipmentNo]);
                $this->updateOrCreateSubmission($submission_exists, $booking_shipment, $booking_data, $booking_xml, 'Invalid SCM Response XML', 'SCM Error', 'SCM Error');
                return false;
            }

            $json = json_encode($xml);
            $xml_array_response = json_decode($json, TRUE);

            Log::channel('scm')->info("SCM Response for shipment {$booking_shipment->ShipmentID}: " . json_encode($xml_array_response), ['UPSShipmentNo' => $booking_shipment->UPSShipmentNo]);

            if (count($xml_array_response) == 1 && in_array('Message', array_keys($xml_array_response))) {
                Log::channel('scm')->warning("SCM Error for shipment {$booking_shipment->ShipmentID}: " . json_encode($xml_array_response['Message']), ['UPSShipmentNo' => $booking_shipment->UPSShipmentNo]);
                $this->updateOrCreateSubmission($submission_exists, $booking_shipment, $booking_data, $booking_xml, 'SCM Error: ' . json_encode($xml_array_response['Message']), 'SCM Error', 'SCM Error');
                return false;
            }

            if ($xml_array_response['Transaction']['Status'] == 'Fail') {
                $erro = array();
                $errors = isset($xml_array_response['Transaction']['Errors']['Error'][0]) ? $xml_array_response['Transaction']['Errors']['Error'] : [$xml_array_response['Transaction']['Errors']['Error']];
                foreach ($errors as $error) {
                    array_push($erro, $error['Description']);
                }
                $error_response = [
                    'TransactionID' => ($xml_array_response['Transaction']['ID'] ?? $xml_array_response['Transaction']['TransactionId']),
                    'Errors' => $erro
                ];
                $error_string = json_encode($error_response['Errors']);
                Log::channel('scm')->warning("XML Push Errors For {$error_response['TransactionID']}: $error_string", ['transaction_id' => $error_response['TransactionID'], 'UPSShipmentNo' => $booking_shipment->UPSShipmentNo]);

                $fileRespondReceived = implode('; ', $erro);
                if (in_array('Booking already exists', $erro)) {
                    $fileRespondReceived = 'Successfully Pushed';
                    DB::table('FIT_ExpressShipmentInfo')
                        ->where('Id', $booking_shipment->ShipmentID)
                        ->update([
                            'SCMBookingNO' => $xml_array_response['Transaction']['ID'],
                            'SCMBookingID' => $xml_array_response['Transaction']['TransactionId'],
                            'LastModifiedBy' => 'System',
                            'LastModifiedOn' => Carbon::now(),
                        ]);
                }

                $this->updateOrCreateSubmission($submission_exists, $booking_shipment, $booking_data, $booking_xml, $fileRespondReceived, $error_string, $error_string);
                return false;
            } else {
                Log::channel('scm')->notice("Shipment {$booking_shipment->ShipmentID} pushed successfully at " . date('Y-m-d H:i:s'), ['UPSShipmentNo' => $booking_shipment->UPSShipmentNo]);
                Log::channel('scm')->notice(json_encode($xml_array_response), ['UPSShipmentNo' => $booking_shipment->UPSShipmentNo]);
                DB::table('FIT_ExpressShipmentInfo')
                    ->where('Id', $booking_shipment->ShipmentID)
                    ->update([
                        'SCMBookingNO' => $xml_array_response['Transaction']['ID'],
                        'SCMBookingID' => $xml_array_response['Transaction']['TransactionId'],
                        'LastModifiedBy' => 'System',
                        'LastModifiedOn' => Carbon::now(),
                    ]);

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

                Log::channel('scm')->info($process_update->Remark);
                if ($process_update->Status != 'Failed') {
                    $charge_results = DB::select(
                        'SET NOCOUNT ON;
                        Declare @ShipmentInfoID as Uniqueidentifier,
                        @Status as Varchar(30),
                        @Remark as Varchar(1000)
                        Exec [dbo].[sp_FITExpress_AddCharges]
                        @ShipmentInfoID = ?,
                        @status=@status OUTPUT,
                        @Remark =@Remark OUTPUT
                        Select @Status as Status, @Remark as Remark',
                        [$booking_shipment->ShipmentID]
                    );

                    if ($charge_results[0]->Status != 'Failed') {
                        Log::channel('scm')->notice($booking_shipment->ShipmentID . " Charges Pushed " . $charge_results[0]->Remark);
                    } else {
                        Log::channel('scm')->error($booking_shipment->ShipmentID . " Charges Not Pushed " . $charge_results[0]->Remark);
                    }

                    $doc_results = DB::select(
                        'SET NOCOUNT ON;
                        Declare @ShipmentInfoID as Uniqueidentifier,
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
                        Log::channel('scm')->notice($booking_shipment->ShipmentID . " Documents Pushed " . $doc_results[0]->Remark);
                    } else {
                        Log::channel('scm')->error($booking_shipment->ShipmentID . " Documents Not Pushed " . $doc_results[0]->Remark);
                    }

                    $this->updateOrCreateSubmission($submission_exists, $booking_shipment, $booking_data, $booking_xml, $xml_array_response['Transaction']['Status'], $charge_results[0]->Remark, $doc_results[0]->Remark);
                }
            }
        } else {
            Log::channel('scm')->error("Token Generation Error for shipment {$booking_shipment->ShipmentID}", ['UPSShipmentNo' => $booking_shipment->UPSShipmentNo]);
            $this->updateOrCreateSubmission($submission_exists, $booking_shipment, $booking_data, $booking_xml, 'Token Generation Error', 'Token Error', 'Token Error');
            return false;
        }

        return true;
    }

    private function updateOrCreateSubmission($submission_exists, $booking_shipment, $booking_data, $booking_xml, $fileRespondReceived, $addChargeRespond, $documentRespond)
    {
        if ($submission_exists) {
            FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->ShipmentID)
                ->update([
                    'ReferenceNo' => $booking_data[0]->BookingNo,
                    'FileRespondSend' => $booking_xml,
                    'FileRespondReceived' => $fileRespondReceived,
                    'AddChargeRespond' => $addChargeRespond,
                    'DocumentRespond' => $documentRespond,
                    'CreatedBy' => 'System',
                    'LastModifiedBy' => 'System',
                    'CreatedOn' => Carbon::now(),
                    'LastModifiedOn' => Carbon::now(),
                ]);
        } else {
            FIT_ExpressSubmissionDetail::create([
                'Id' => Str::uuid(),
                'ExpressShipmentInfoID' => $booking_shipment->ShipmentID,
                'ReferenceNo' => $booking_data[0]->BookingNo,
                'FileRespondSend' => $booking_xml,
                'FileRespondReceived' => $fileRespondReceived,
                'AddChargeRespond' => $addChargeRespond,
                'DocumentRespond' => $documentRespond,
                'CreatedBy' => 'System',
                'LastModifiedBy' => 'System',
                'CreatedOn' => Carbon::now(),
                'LastModifiedOn' => Carbon::now(),
            ]);
        }
    }
}
