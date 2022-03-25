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
//        ini_set('max_execution_time', 300); // 5 min
        $clientCode = Auth::user()->userProfile;
//        $scmOfficeCode = DB::select(DB::raw('Select CO.SCMOfficeCode from Cust_Office CO with (Nolock)
//Inner Join Cust_User CU with (Nolock) on CU.OfficeID = CO.ID
//where CO.IsActive = 1 and CO.IsDeleted = 0 and CU.LoginID ='.Auth::user()->LoginID));
//
//dd($scmOfficeCode);
        $uuid = Str::uuid();
        $messageDate = \Carbon\Carbon::now()->format('yyyymmddhhmmss');
        $otherDate = \Carbon\Carbon::now()->format('yyyymmdd');
        $shipmentData = $this->requiredSCMEntities();
        $docType = $shipmentData[0]->DocumentType == 'ExpSaverL' ? 'UPS - Export ' :
            ($shipmentData[0]->DocumentType == 'ExpSaverD' ? 'UPS - Export - Document' :
                ($shipmentData[0]->DocumentType == 'ExpSaver' ? 'UPS - Export - Non Document' : ''));

        if (count($shipmentData) < 1) {
            Log::notice('No Shipments for posting.');
            return false;
        }

        // generate token
        $token = $this->generateToken();

        $body = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
		<Message xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
			<Header>
				<MessageType>BOOKING</MessageType>
				<MessageVersion>1</MessageVersion>
				<MessageIdentifier>507B6749-7AD9-4445-BDA1-22EFA4268817</MessageIdentifier>
				<MessageDateTime>20220311122750</MessageDateTime>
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
						<BookingNo>1Z9W376F0438787101</BookingNo>
						<BookingDate>20201030</BookingDate>
						<ServiceClass>
							<Code>ExpSaverL</Code>
						</ServiceClass>
						<Client>
							<Code>3WW866</Code>
						</Client>
						<Shipper>
							<Code>3WW866</Code>
						</Shipper>
						<Consignee>
							<Code>General</Code>
						</Consignee>
						<ConsigneeReferenceNo>1Z9W376F0438787099</ConsigneeReferenceNo>
						<AccountManagement>
							<SalesPIC/>
							<CustomerServicePIC/>
						</AccountManagement>
						<Movement>
							<PlaceOfReceipt>
								<Code>NBO</Code>
							</PlaceOfReceipt>
							<PlaceOfDelivery>
								<Code>NBO</Code>
							</PlaceOfDelivery>
							<TransportationMode>Air</TransportationMode>
						</Movement>
						<PackageSummary>
							<TotalPackages/>
							<Weight/>
						</PackageSummary>
						<SystemInformation>
							<BookingOffice>
								<Code>UPS</Code>
							</BookingOffice>
							<Source>Entry</Source>
						</SystemInformation>
					</BasicDetails>
					<Parties>
						<Party>
							<PartyName>
								<Code>General</Code>
								<Name>XYA</Name>
							</PartyName>
							<PartyType>Consignee</PartyType>
							<AddressInformation>
								<AddressLine1>Wilson Business Park</AddressLine1>
								<AddressLine2>Caves Road</AddressLine2>
								<City>Mumbai</City>
								<StateProvince>MH</StateProvince>
								<ZipCode>400010</ZipCode>
								<Country>
									<Code>IN</Code>
									<Name>India</Name>
								</Country>
							</AddressInformation>
						</Party>
						<Party>
							<PartyName>
								<Code>3WW866</Code>
								<Name>ABC</Name>
							</PartyName>
							<PartyType>Shipper</PartyType>
							<AddressInformation>
								<AddressLine1>Eldama Park</AddressLine1>
								<AddressLine2>Eldama Ravine Road</AddressLine2>
								<City>Nairobi</City>
								<ZipCode>100</ZipCode>
								<Country>
									<Code>KE</Code>
									<Name>Kenya</Name>
								</Country>
							</AddressInformation>
						</Party>
					</Parties>
					<Products>
						<Product>
							<Action>Add</Action>
							<ProductCode>general</ProductCode>
							<Quantity>
								<Value>1</Value>
								<Uom>PKG</Uom>
							</Quantity>
							<UnitDimension>
								<Length>0</Length>
								<Width>0</Width>
								<Height>0</Height>
								<Uom>CMS</Uom>
							</UnitDimension>
							<UnitVolume/>
							<UnitWeight>
								<NetWeight>0</NetWeight>
								<GrossWeight>0</GrossWeight>
								<Uom>KGS</Uom>
							</UnitWeight>
							<UnitRate/>
							<OrderDetails>
								<SKULineNo>1</SKULineNo>
							</OrderDetails>
						</Product>
					</Products>
					<Services>
						<Service>
							<ServiceType>Air</ServiceType>
							<ProcessType>Export</ProcessType>
							<ServiceSequenceNo>1</ServiceSequenceNo>
							<PlaceOfReceipt>
								<Code>NBO</Code>
							</PlaceOfReceipt>
							<PlaceOfDelivery>
								<Code>NBO</Code>
							</PlaceOfDelivery>
							<PortOfLoading>
								<Code>NBO</Code>
							</PortOfLoading>
							<PortOfDischarge>
								<Code>NBO</Code>
							</PortOfDischarge>
							<ManagedBy>Self</ManagedBy>
							<OwnerOfficeorSite>
								<Code>UPS</Code>
							</OwnerOfficeorSite>
							<ExecutingOfficeorSite>
								<Code>UPS</Code>
							</ExecutingOfficeorSite>
							<PrimaryService>1</PrimaryService>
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
        $doc = simplexml_load_string($body);
        $xml = explode("\n", $body);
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
                CURLOPT_POSTFIELDS => $body,
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/xml; charset=utf-8',
                    'Authorization: Bearer ' . $token['data'],
                    'Host: fitnewuat.hht.freightintime.com',
                    "Content-Length: " . strlen($body),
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
//            return $response;
            $xml = simplexml_load_string($response); // load xml response into a variable
            $status = (string)$xml->Transaction->Status;
            $errors = (array)$xml->Transaction->Errors;
            if ($status == 'Fail') {
//                Log::error($errors);
                dd($xml);
                return false;
            } else {
                Log::notice('Shipment batch ' . date('Y-m-d H:i:s') . ' pushed Successful');
                return $xml;
            }
        } else {
            // inform of the failed token generation error
            Log::error($token['data']);
            return false;
        }

        Log::notice('Shipment batch ' . date('Y-m-d H:i:s') . ' pushed Successful');

        return true;
    }

    public function requiredSCMEntities()
    {
        /**
         * FIT_ExpressShipmentInfo
         */


//        $shipmentData = FIT_ExpressShipmentInfo::whereNull('DeletedOn')->where('ShipmentStatus', 'Submitted')
//            ->select('UPSTrackingNo', 'DocumentType', 'ShipmentReferenceNo1', 'TotalPackages', 'LastModifiedOn', 'TotalDeclaredValue', 'TotalDeclaredValueCurr', 'GoodDescription as GoodsDescription')
//            ->get();

//        $productDetails = FIT_ExpressProductDetail::whereNull('DeletedOn')
//            ->select('GrossWeight', 'Description as ProductDescription', 'Volume', 'VolumeWeight', 'ChgWeight',
//                'DeclaredValue', 'DeclaredValueCurr')
//            ->get();

//        $partyFromDetails = FIT_ExpressPartyDetail::whereNull('DeletedOn')
//            ->where('PartyType', 'shipFrom')
//            ->select('UPSCode', 'CompanyName', 'AddressLine1', 'AddressLine2', 'City', 'Province', 'PinCode', 'CountryCode', 'Country')
//            ->get();

//        $partyToDetails = FIT_ExpressPartyDetail::whereNull('DeletedOn')
//            ->where('PartyType', 'shipTo')
//            ->select('UPSCode', 'CompanyName', 'AddressLine1', 'AddressLine2', 'City', 'Province', 'PinCode', 'CountryCode', 'Country')
//            ->get();

        $shipmentDataFrom = FIT_ExpressShipmentInfo::join('FIT_ExpressProductDetails', 'FIT_ExpressProductDetails.ExpressShipmentInfoID', '=', 'FIT_ExpressShipmentInfo.Id')
            ->join('FIT_ExpressPartyDetails', 'FIT_ExpressPartyDetails.ExpressShipmentInfoID', '=', 'FIT_ExpressShipmentInfo.Id')
            ->where('FIT_ExpressShipmentInfo.ShipmentStatus', 'Submitted')
            ->where('FIT_ExpressPartyDetails.PartyType', 'shipFrom')
            ->whereNull('FIT_ExpressShipmentInfo.DeletedOn')
            ->select('FIT_ExpressShipmentInfo.Id', 'UPSTrackingNo', 'DocumentType', 'ShipmentReferenceNo1', 'TotalPackages', 'FIT_ExpressShipmentInfo.LastModifiedOn as LastModified',
                'TotalDeclaredValue', 'TotalDeclaredValueCurr', 'GoodDescription as GoodsDescription',
                'GrossWeight', 'Description as ProductDescription', 'Volume', 'VolumeWeight', 'ChgWeight',
                'DeclaredValue', 'DeclaredValueCurr', 'UPSCode', 'CompanyName', 'AddressLine1', 'AddressLine2',
                'City', 'Province', 'PinCode', 'CountryCode', 'Country')
            ->orderBy('FIT_ExpressShipmentInfo.CreatedOn')
            ->first();

        $shipmentDataTo = FIT_ExpressShipmentInfo::whereNull('FIT_ExpressShipmentInfo.DeletedOn')
            ->join('FIT_ExpressPartyDetails', 'FIT_ExpressPartyDetails.ExpressShipmentInfoID', '=', 'FIT_ExpressShipmentInfo.Id')
            ->where('FIT_ExpressShipmentInfo.ShipmentStatus', 'Submitted')
            ->where('FIT_ExpressPartyDetails.PartyType', 'shipTo')
            ->select('FIT_ExpressShipmentInfo.Id', 'UPSCode as ToUPSCode', 'CompanyName as ToCompanyName', 'AddressLine1 as ToAddressLine1',
                'AddressLine2 as ToAddressLine2', 'City as ToCity', 'Province as ToProvince', 'PinCode as ToPinCode', 'CountryCode as ToCountryCode',
                'Country as ToCountry')
            ->orderBy('FIT_ExpressShipmentInfo.CreatedOn')
            ->first();


        return [$shipmentDataFrom, $shipmentDataTo];
    }


}
