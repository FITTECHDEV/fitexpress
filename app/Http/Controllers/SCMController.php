<?php

namespace App\Http\Controllers;

use App\Models\FIT_ExpressPartyDetail;
use App\Models\FIT_ExpressProductDetail;
use App\Models\FIT_ExpressShipmentInfo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SCMController extends Controller
{
	private $access_token;

	function generateToken(): array
	{
		$curl = curl_init();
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
			CURLOPT_HTTPHEADER => array(
				'Content-Type: application/x-www-form-urlencoded'
			),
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
	function display_xml_error($error, $xml)
	{
		$return  = $xml[$error->line - 1] . "\n";
		$return .= str_repeat('-', $error->column) . "^\n";

		switch ($error->level) {
			case LIBXML_ERR_WARNING:
				$return .= "Warning $error->code: ";
				break;
			case LIBXML_ERR_ERROR:
				$return .= "Error $error->code: ";
				break;
			case LIBXML_ERR_FATAL:
				$return .= "Fatal Error $error->code: ";
				break;
		}

		$return .= trim($error->message) .
			"\n  Line: $error->line" .
			"\n  Column: $error->column";

		if ($error->file) {
			$return .= "\n  File: $error->file";
		}

		return "$return\n\n--------------------------------------------\n\n";
	}
	function generateAndPushXML(array $data = null)
	{

		// generate token
		$token = $this->generateToken();

		// Get data from the DB.
		/** userd id
		 * DF0EE930-DA68-4DC8-8028-12CC6FC1E52B
		 * 4E98FB43-48BB-48B6-8C82-B8F0D9929D3C
		 * 
		 */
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


		libxml_use_internal_errors(true);
		$doc = simplexml_load_string($booking_xml);
		$xml = explode("\n", $booking_xml);
		if (!$doc) {
			$errors = libxml_get_errors();
			foreach ($errors as $error) {
				echo ($this->display_xml_error($error, $xml));
			}
			libxml_clear_errors();
		}

		// if token is generated then execute
		if ($token['status']) {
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
					'Authorization: Bearer ' . $token['data'],
					'Host: fitnewuat.hht.freightintime.com',
					"Content-Length: " . strlen($booking_xml),
					"Connection: keep-alive",
					"Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8"
				),
			));

			$response = curl_exec($curl);
			//            check for curl errors
			if (curl_errno($curl)) {
				$error_msg = curl_error($curl);
			}
			curl_close($curl);
			if (isset($error_msg)) {
				Log::error($error_msg);
				return false;
			}

			$xml = simplexml_load_string($response); // load xml response into a variable
			$status = (string)$xml->Transaction->Status;
			$errors = (array)$xml->Transaction->Errors;
			if ($status == 'Fail') {
				Log::error($errors);
				return false;
			} else {
				// save response from scm push into the db 

				Log::notice('Shipment batch ' . date('Y-m-d H:i:s') . ' pushed Successful');

				// TODO: update the database 
				// TODO: push  charges 
				// TODO: push the document 
				dd($xml);
			}
		} else {
			// inform of the failed token generation error
			Log::error($token['data']);
			return false;
		}
		return true;
	}
}
