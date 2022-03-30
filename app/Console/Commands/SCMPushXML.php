<?php

namespace App\Console\Commands;

use App\Models\FIT_ExpressSubmissionDetail;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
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
		$booking_info_id = $this->argument('booking_info') ?? null;
		$this->info($booking_info_id);

		// Get data from the DB.
		/** userd id
		 * DF0EE930-DA68-4DC8-8028-12CC6FC1E52B
		 * 4E98FB43-48BB-48B6-8C82-B8F0D9929D3C
		 * E5589725-F2BC-4D37-B094-7EE2011500F5
		 */
		$booking_datas = DB::select(
			'SET NOCOUNT ON; 
						Declare @ShipmentID as Uniqueidentifier 
							Exec [dbo].[sp_SCMBookingIntegration] 
						@ShipmentID = ?',
			[$booking_info_id]
		);
		
		if (count($booking_datas) == null || !isset($booking_datas[0]->ShipmentID)) {
			Log::notice('No Data');
			return false;
		}else{
			foreach ($booking_datas as $key => $booking_data) {
				$this->generateAndPushXML($booking_data);
			}

		}
	}

	private function generateToken()
	{
		$curl = curl_init();
		// UNDONE : move username and password to env
		curl_setopt_array($curl, array(
			CURLOPT_URL => 'http://fitnewuat.hht.freightintime.com/token',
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

	private function generateAndPushXML($booking_data = null)
	{
		// return Log::notice('hit');

			// get scm xml access token
			$scmXmlAccessToken = $this->generateToken();


			$message_date = \Carbon\Carbon::now()->format('Ymdhms');
		 	$submission_exists = FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_data->ShipmentID)->exists();

			$booking_xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
			<Message xmlns:ns2="urn:ean.ucc:deliver:2" xmlns:ns1="urn:ean.ucc:2" xmlns:ns0="http://www.unece.org/cefact/namespaces/SBDH">
				<Header>
					<MessageType>BOOKING</MessageType>
					<MessageVersion>1</MessageVersion>
					<MessageIdentifier>' . $booking_data->ShipmentID . '</MessageIdentifier>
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
							<BookingNo>' . $booking_data->BookingNo . '</BookingNo>
							<BookingDate>' . $booking_data->BookingDate . '</BookingDate>
							<ServiceClass>
								<Code>' . $booking_data->ServiceClass . '</Code>
							</ServiceClass>
							<Client>
								<Code>' . $booking_data->Client . '</Code>
							</Client>
							<Shipper>
								<Code>' . $booking_data->Shipper . '</Code>
							</Shipper>
							<Consignee>
								<Code>' . $booking_data->Consignee . '</Code>
							</Consignee>
							<ConsigneeReferenceNo>' . $booking_data->BookingNo . '</ConsigneeReferenceNo>
							<AccountManagement>
								<SalesPIC/>
								<CustomerServicePIC/>
							</AccountManagement>
							<Movement>
								<PlaceOfReceipt>
									<Code>' . $booking_data->PlaceOfReceipt . '</Code>
								</PlaceOfReceipt>
								<PlaceOfDelivery>
									<Code>' . $booking_data->PlaceOfDelivery . '</Code>
								</PlaceOfDelivery>
								<TransportationMode>' . $booking_data->TransportationMode . '</TransportationMode>
								<ShipmentType>' . $booking_data->ShipmentType . '</ShipmentType>
							</Movement>
							<PackageSummary>
								<TotalPackages/>
								<Weight/>
								<NatureOfGoods>' . $booking_data->NatureOfGoods . '</NatureOfGoods>
							</PackageSummary>
							<SystemInformation>
								<BookingOffice>
									<Code>' . $booking_data->BookingOffice . '</Code>
									<Name/>
								</BookingOffice>
								<Source>' . $booking_data->Source . '</Source>
							</SystemInformation>
							<ServiceTemplateName>' . $booking_data->ServiceTemplateName . '</ServiceTemplateName>
						</BasicDetails>
						<Parties>
							<Party>
								<PartyName>
									<Code>' . $booking_data->NotiFyCode . '</Code>
								</PartyName>
								<PartyType>' . $booking_data->NotiFyPartyType . '</PartyType>
								<AddressInformation/>
							</Party>
							<Party>
								<PartyName>
									<Code>' . $booking_data->ForwarderCode . '</Code>
								</PartyName>
								<PartyType>' . $booking_data->ForwarderpartyType . '</PartyType>
								<AddressInformation/>
							</Party>
							<Party>
								<PartyName>
									<Code>' . $booking_data->DebtorCode . '</Code>
								</PartyName>
								<PartyType>' . $booking_data->DebtoPartyType . '</PartyType>
								<AddressInformation/>
							</Party>
							<Party>
								<PartyName>
									<Code>' . $booking_data->VendorCode . '</Code>
								</PartyName>
								<PartyType>' . $booking_data->VendorPartyType . '</PartyType>
								<AddressInformation/>
							</Party>
							<Party>
								<PartyName>
									<Code>' . $booking_data->ShipToCode . '</Code>
									<Name>' . $booking_data->ShipToName . '</Name>
								</PartyName>
								<PartyType>' . $booking_data->ShipToPartyType . '</PartyType>
								<AddressInformation>
									<AddressLine1>' . $booking_data->ShipToAddressLine1 . '</AddressLine1>
									<AddressLine2>' . $booking_data->ShipToAddressLine2 . '</AddressLine2>
									<City>' . $booking_data->ShipToCity . '</City>
									<StateProvince>' . $booking_data->ShipToCountryCode . '</StateProvince>
									<ZipCode>' . $booking_data->ShipToZipCode . '</ZipCode>
									<Country>
										<Code>' . $booking_data->ShipToCountryCode . '</Code>
										<Name>' . $booking_data->ShipToCountry . '</Name>
									</Country>
								</AddressInformation>
							</Party>
							<Party>
								<PartyName>
									<Code>' . $booking_data->ShipFromCode . '</Code>
									<Name>' . $booking_data->ShipFromName . '</Name>
								</PartyName>
								<PartyType>Shipper</PartyType>
								<AddressInformation>
									<AddressLine1>' . $booking_data->ShipFromAddressLine1 . '</AddressLine1>
									<AddressLine2>' . $booking_data->ShipFromAddressLine2 . '</AddressLine2>
									<City>' . $booking_data->ShipFromCity . '</City>
									<ZipCode>' . $booking_data->ShipFomZipCode . '</ZipCode>
									<Country>
										<Code>' . $booking_data->ShipFromCountryCode . '</Code>
										<Name>' . $booking_data->ShipFromCountry . '</Name>
									</Country>
								</AddressInformation>
							</Party>
						</Parties>
						<CommercialInvoices>
							<CommercialInvoice>
								<InvoiceNo>' . $booking_data->InvoiceNo . '</InvoiceNo>
								<InvoiceDate>' . $booking_data->InvoiceDate . '</InvoiceDate>
								<Amount>
									<Value>' . $booking_data->InvoiceValue . '</Value>
									<Currency>' . $booking_data->InvoiceCurr . '</Currency>
								</Amount>
							</CommercialInvoice>
						</CommercialInvoices>
						<Products>
							<Product>
								<Action>' . $booking_data->ProductAction . '</Action>
								<ProductCode>' . $booking_data->ProductCode . '</ProductCode>
								<ProductDescription>' . $booking_data->ProductDescription . '</ProductDescription>
								<Quantity>
									<Value>' . $booking_data->Package . '</Value>
									<Uom>' . $booking_data->PackageUOM . '</Uom>
								</Quantity>
								<UnitDimension>
									<Length>' . $booking_data->Length . '</Length>
									<Width>' . $booking_data->Width . '</Width>
									<Height>' . $booking_data->Height . '</Height>
									<Uom>' . $booking_data->DimensionUOM . '</Uom>
								</UnitDimension>
								<UnitVolume/>
								<UnitWeight>
									<NetWeight>' . $booking_data->ProductNetWeight . '</NetWeight>
									<GrossWeight>' . $booking_data->ProductGrossWeight . '</GrossWeight>
									<Uom>' . $booking_data->WeightUOM . '</Uom>
								</UnitWeight>
								<UnitRate>	
									<Value>' . $booking_data->ProductUnitRate . '</Value>
									<Currency>' . $booking_data->ProductUnitRateCurr . '</Currency>
								</UnitRate>
								<OrderDetails>
									<ExpiryDate/>
									<CountryOfManufacturing/>
									<SKULineNo>' . $booking_data->SKULineNo . '</SKULineNo>
									<BatchNo/>
								</OrderDetails>
							</Product>
						</Products>
						<Services>
							<Service>
								<ServiceType>' . $booking_data->ServiceType . '</ServiceType>
								<ProcessType>' . $booking_data->ProcessType . '</ProcessType>
								<ServiceSequenceNo>' . $booking_data->ServiceSequenceNo . '</ServiceSequenceNo>
								<PlaceOfReceipt>
									<Code>' . $booking_data->PlaceOfReceipt . '</Code>
								</PlaceOfReceipt>
								<PlaceOfDelivery>
									<Code>' . $booking_data->PlaceOfDelivery . '</Code>
								</PlaceOfDelivery>
								<PortOfLoading>
									<Code>' . $booking_data->PortOfLoading . '</Code>
								</PortOfLoading>
								<PortOfDischarge>
									<Code>' . $booking_data->PortOfDischarge . '</Code>
								</PortOfDischarge>
								<ETD>
									<Date>' . $booking_data->ETDDate . '</Date>
									<Time>' . $booking_data->ETDTime . '</Time>
									<TimeZone>' . $booking_data->ETDTimeZone . '</TimeZone>
								</ETD>
								<ETA>
									<Date>' . $booking_data->ETADate . '</Date>
									<Time>' . $booking_data->ETATime . '</Time>
									<TimeZone>' . $booking_data->ETATimeZone . '</TimeZone>
								</ETA>
								<ServiceClass/>
								<ManagedBy>' . $booking_data->ManagedBy . '</ManagedBy>
								<OwnerOfficeorSite>
									<Code>' . $booking_data->OwnerOfficeorSite . '</Code>
								</OwnerOfficeorSite>
								<ExecutingOfficeorSite>
									<Code>' . $booking_data->ExecutingOfficeorSite . '</Code>
								</ExecutingOfficeorSite>
								<PrimaryService>' . $booking_data->PrimaryService . '</PrimaryService>
								<HouseWayBillNo>' . $booking_data->HouseWayBillNo . '</HouseWayBillNo>
								<HouseWayBillDate>' . $booking_data->HouseWayBillDate . '</HouseWayBillDate>
								<Sea>
									<VoyageDate/>
								</Sea>
								<Air>
									<FlightDate/>
									<Freight>' . $booking_data->Freight . '</Freight>
									<OtherCharges>' . $booking_data->OtherCharges . '</OtherCharges>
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
									<Code>' . $booking_data->CountryOfOrigin . '</Code>
								</CountryOfOrigin>
								<CountryOfDestination>
									<Code>' . $booking_data->CountryOfDestination . '</Code>
								</CountryOfDestination>
								<AccountingInformation>' . $booking_data->AccountingInformation . '</AccountingInformation>														
							</Service>
						</Services>
					</Booking>
				</Bookings>
			</Message>';

			libxml_use_internal_errors(true);
			$doc = simplexml_load_string($booking_xml);
			$xml = explode("\n", $booking_xml);
			if (!$doc) {
				// FIXME: error in the file be logged in the submission detail ?
				$errors = libxml_get_errors();
				if ($submission_exists) {
					FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_data->ShipmentID)
						->update([
							"ReferenceNo" => $booking_data->BookingNo,
							"FileRespondSend" => $booking_xml,
							"FileRespondReceived" => 'XML Error',
							"AddChargeRespond" =>  'XML Error', 
							"DocumentRespond" => 'XML Error',                    
							"CreatedBy" =>'System',
							"LastModifiedBy" =>'System',
							"CreatedOn" => Carbon::now(),
							"LastModifiedOn" => Carbon::now(),
						]);
				} else {
					FIT_ExpressSubmissionDetail::create([
						"Id" => Str::uuid(),
						"ExpressShipmentInfoID" => $booking_data->ShipmentID,
						"ReferenceNo" => $booking_data->BookingNo,
						"FileRespondSend" => $booking_xml,
						"FileRespondReceived" => 'XML Error',
						"AddChargeRespond" =>  'XML Error', 
						"DocumentRespond" => 'XML Error',                    
						"CreatedBy" =>'System',
						"LastModifiedBy" =>'System',
						"CreatedOn" => Carbon::now(),
						"LastModifiedOn" => Carbon::now(),
					]);
				}
				libxml_clear_errors();
				return false;
			}

			// if token is generated then execute
			if ($scmXmlAccessToken['status']) {
				$curl = curl_init();
				curl_setopt_array($curl, array(
					CURLOPT_URL => 'http://fitnewuat.hht.freightintime.com/api/v1/Booking/ProcessBooking',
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
						'Host: fitnewuat.hht.freightintime.com',
						"Content-Length: " . strlen($booking_xml),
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
					Log::error('Curl Error');
					return false;
				}

				$xml = simplexml_load_string($response, null, LIBXML_NOCDATA);
				$json = json_encode($xml);
				$xml_array_response = json_decode($json, TRUE);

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
					$error_string = json_encode($error_response['Errors']);
					Log::warning("XML Push Errors For " . $xml_array_response['Transaction']['ID'] . " " . $error_string);
					if ($submission_exists) {
						FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_data->ShipmentID)
							->update([
							    "ReferenceNo" => $booking_data->BookingNo,
								"FileRespondSend" => $booking_xml,
								"FileRespondReceived" => $error_string,
								"CreatedBy" =>'System',
								"LastModifiedBy" =>'System',
								"CreatedOn" => Carbon::now(),
								"LastModifiedOn" => Carbon::now(),
							]);
					} else {
						FIT_ExpressSubmissionDetail::create([
							"Id" => Str::uuid(),
							"ExpressShipmentInfoID" => $booking_data->ShipmentID,
							"ReferenceNo" => $booking_data->BookingNo,
							"FileRespondSend" => $booking_xml,
							"FileRespondReceived" => $error_string,
							"CreatedBy" =>'System',
							"LastModifiedBy" =>'System',
							"CreatedOn" => Carbon::now(),
							"LastModifiedOn" => Carbon::now(),
						]);
					}
					return false;
				} else {
					// save response from scm push into the db 
					// UNDONE : Save the xml string to db
					Log::notice('Shipment batch ' . date('Y-m-d H:i:s') . ' pushed Successful');

					// update the shipmentinfo table  
					DB::table('FIT_ExpressShipmentInfo')->where('Id', $booking_data->ShipmentID)->update([
						'SCMBookingNO' => $xml_array_response['Transaction']['ID'],
						'SCMBookingID' => $xml_array_response['Transaction']['TransactionId'],
						// 'SCMJobNo' => $xml_array_response['Transaction']['CutomerRefNo'],
						// 'SCMJobID' => $xml_array_response['Transaction']['TransactionId'],
					]);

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
						[$booking_data->ShipmentID]
					);

					if ($charge_results[0]->Status != 'Failed') {
						Log::notice($booking_data->ShipmentID . " Charges Pushed " . $charge_results[0]->Remark);
					} else {
						Log::error($booking_data->ShipmentID . " Charges Not Pushed " . $charge_results[0]->Remark);
					}

					// TODO: push the document 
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
						[$booking_data->ShipmentID]
					);

					if ($doc_results[0]->Status != 'Failed') {
						Log::notice($booking_data->ShipmentID . " Charges Pushed " . $doc_results[0]->Remark);
					} else {
						Log::error($booking_data->ShipmentID . " Charges Not Pushed " . $doc_results[0]->Remark);
					}

					if ($submission_exists) {
						FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_data->ShipmentID)
							->update([
								"ReferenceNo" => $booking_data->BookingNo,
								"FileRespondSend" => $booking_xml,
								"FileRespondReceived" => $xml_array_response['Transaction']['Status'],
								"AddChargeRespond" =>  $doc_results[0]->Remark,
								"DocumentRespond" => $doc_results[0]->Remark,
								"CreatedBy" =>'System',
								"LastModifiedBy" =>'System',
								"CreatedOn" => Carbon::now(),
								"LastModifiedOn" => Carbon::now(),
							]);
					} else {
						FIT_ExpressSubmissionDetail::create([
							"Id" => Str::uuid(),
							"ExpressShipmentInfoID" => $booking_data->ShipmentID,
							"ReferenceNo" => $booking_data->BookingNo,
							"FileRespondSend" => $booking_xml,
							"FileRespondReceived" => $xml_array_response['Transaction']['Status'],
							"AddChargeRespond" =>  $doc_results[0]->Remark,
							"DocumentRespond" => $doc_results[0]->Remark,
							"CreatedBy" =>'System',
							"LastModifiedBy" =>'System',
							"CreatedOn" => Carbon::now(),
							"LastModifiedOn" => Carbon::now(),
						]);
					}
				}
			} else {
				// inform of the failed token generation error
				Log::error('Token Generation Error.');
			}

		}

		
}
