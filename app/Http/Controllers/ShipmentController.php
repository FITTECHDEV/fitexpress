<?php

namespace App\Http\Controllers;

use App\Models\FIT_ExpressPartyDetail;
use App\Models\FIT_ExpressPaymentDetail;
use App\Models\FIT_ExpressProductDetail;
use App\Models\FIT_ExpressShipmentInfo;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use phpDocumentor\Reflection\Types\Array_;
use Ramsey\Uuid\Guid\Guid;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Ups\Entity\PaymentInformation;

class ShipmentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (isset(\request()->filter)) {
            if (\request()->filter === 'pending'){
                $shipments = FIT_ExpressShipmentInfo::with(['fit_express_product_details', 'fit_express_party_detail'])
                    ->where('CreatedBy', Auth::user()->full_name)
                    ->whereNull('UPSTrackingNo')
                    ->select('Id', 'UPSTrackingNo', 'Filename', 'FIT_ExpressShipmentInfo.CreatedOn AS CreatedOn', 'LastModifiedOn')
                    ->orderBy('FIT_ExpressShipmentInfo.CreatedOn', 'desc')
                    ->simplePaginate(50);
            }else{
                $shipments = FIT_ExpressShipmentInfo::with(['fit_express_product_details', 'fit_express_party_detail'])
                    ->where('CreatedBy', Auth::user()->full_name)
                    ->whereNotNull('UPSTrackingNo')
                    ->select('Id', 'UPSTrackingNo', 'Filename', 'FIT_ExpressShipmentInfo.CreatedOn AS CreatedOn', 'LastModifiedOn')
                    ->orderBy('FIT_ExpressShipmentInfo.CreatedOn', 'desc')
                    ->simplePaginate(50);
            }

        } else {
            $shipments = FIT_ExpressShipmentInfo::with(['fit_express_product_details', 'fit_express_party_detail'])
                ->where('CreatedBy', Auth::user()->full_name)
                ->select('Id', 'UPSTrackingNo', 'Filename', 'FIT_ExpressShipmentInfo.CreatedOn AS CreatedOn', 'LastModifiedOn')
                ->orderBy('FIT_ExpressShipmentInfo.CreatedOn', 'desc')
                ->simplePaginate(50);
        }


//         dd($shipments);

        return view('shipment.index', ['shipments' => $shipments]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        $countries = DB::select(
            'SET NOCOUNT ON;
            Declare  @Filter as Varchar(50)
            Exec sp_CountryList @Filter = ?',
            ['']
        );

        $account = Auth::user()->userProfile->AccountType === 'Agent';

        return view('shipment.create-shipment', compact('countries', 'account'));
    }

    public function getProvinceState()
    {
        if (\request()->ajax()) {
            $request = \request()->all();
            // exec countryList database procedure
            $response = DB::select(
                'SET NOCOUNT ON;
                Declare  @Country as char(2),
                @Filter as Varchar(50)
                Exec sp_StateList
                @country = ?, @Filter = ?',
                [$request['country_code'], $request['query']]
            );
            $cities = [];
            if (count($response) > 0) {
                foreach ($response as $resp) {
                    if (isset($resp->CountryID)) {
                        $cities[] = array(
                            "value" => $resp->CountryID,
                            "label" => $resp->CountryName,
                            "code" => $resp->CountCode,
                        );
                    }
                }
            }

            return $cities;
        }
    }

    public function getUpsContracts($data = [])
    {
//        dd($data);
        if (\request()->ajax()) {
            $ClientCode = \request()->ClientCode;
            $OriginCountry = \request()->OriginCountry;
            $DestCountryCode = \request()->DestCountryCode;
            $ServiceClass = \request()->ServiceClass;
            $ServiceType = \request()->ServiceType;
            $WeightinKG = \request()->WeightinKG;
            $DeclaredValue = \request()->DeclaredValue;
            $DeclaredValueCurr = \request()->DeclaredValueCurr;
            $ChargeType = \request()->ChargeType;
            $FreightType = \request()->FreightType;
        } else {
            $ClientCode = $data['ClientCode'];
            $OriginCountry = $data['OriginCountry'];
            $DestCountryCode = $data['DestCountryCode'];
            $ServiceClass = $data['ServiceClass'];
            $ServiceType = $data['ServiceType'];
            $WeightinKG = $data['WeightinKG'];
            $DeclaredValue = $data['DeclaredValue'];
            $DeclaredValueCurr = $data['DeclaredValueCurr'];
            $ChargeType = $data['ChargeType'];
            $FreightType = $data['FreightType'];
        }
//        dd($ClientCode,$OriginCountry,$DestCountryCode,$ServiceClass,$ServiceType,$WeightinKG,$DeclaredValue,$DeclaredValueCurr,$ChargeType,$FreightType);
//        return ['am hit'];
//        FIXME: ENSURE REQUEST IS AJAX
        $response = DB::select("SET NOCOUNT ON;
        Declare @Status as Varchar(30),
        @Remark as Varchar(100),
        @FRT as decimal(18,2),
        @FRTRate as decimal(18,4),
        @FrtQty as decimal(18,2),
        @FRTBase as decimal(18,2),
        @FSC as decimal(18,2),
        @FSCRate as decimal(18,4),
        @FSCQty as decimal(18,2),
        @FSCBase as decimal(18,2),
        @INS as decimal(18,2),
        @INSRate as Decimal(18,2),
        @INSQty as decimal(18,2),
        @INSBase as decimal(18,2),
        @Comm as decimal(18,2),
        @CommRate as decimal(18,4),
        @CommQty as decimal(18,2),
        @CommBase as decimal(18,2),
        @VAT as decimal(18,2),
        @VATRate as decimal(18,4),
        @VATQty as decimal(18,2),
        @VATBase as decimal(18,2),
        @Delivery as decimal(18,2),
        @DeliveryRate as decimal(18,4),
        @DeliveryQty as decimal(18,2),
        @DeliveryBase as decimal(18,2),
        @ExRate as Decimal(18,8),
        @ChargCurr as char(3),
        @Zone1 as varchar(20)

        EXEC [Get_UPSContractRate]

        @ClientCode = ?,
        @OriginCountry = ?,
        @DestCountryCode = ?,
        @ServiceClass = ?,
        @ServiceType = ?,
        @WeightinKG = ?,
        @DeclaredValue = ?,
        @DeclaredValueCurr = ?,
        @ChargeType = ?,
        @FreightType = ?,

        @Status = @Status Output ,
        @Remark = @Remark Output,
        @FRT = @FRT Output,
        @FRTRate = @FRTRate Output,
        @FrtQty = @FrtQty Output,
        @FRTBase = @FRTBase Output,
        @FSC = @FSC Output,
        @FSCRate = @FSCRate Output,
        @FSCQty = @FSCQty Output,
        @FSCBase = @FSCBase Output,
        @INS = @INS Output,
        @INSRate = @INSRate Output,
        @INSQty = @INSQty Output,
        @INSBase = @INSBase Output,
        @Comm = @Comm Output,
        @CommRate = @CommRate  Output,
        @CommQty = @CommQty Output,
        @CommBase = @CommBase Output,
        @VAT =@VAT Output,
        @VATRate = @VATRate Output,
        @VATQty = @VATQty Output,
        @VATBase = @VATBase Output,
        @Delivery =@Delivery Output,
        @DeliveryRate = @DeliveryRate Output,
        @DeliveryQty = @DeliveryQty Output,
        @DeliveryBase = @DeliveryBase Output,
        @ExRate = @ExRate Output,
        @ChargCurr = @ChargCurr Output,
        @Zone1 = @Zone1 Output
        Select @Status as 'Status',
        @Remark as 'Status_Remark' ,
        @FRT  as 'Freight',
        @FRTRate  as 'Freight_Rate',
        @FrtQty  as 'Freight_Qty',
        @FRTBase  as 'Freight_In_Base',
        @FSC  as 'FSC_Amt',
        @FSCRate  as 'FSC_rate',
        @FSCQty  as 'FSC_Qty',
        @FSCBase  as 'FSC_In_Base',
        @INS  as 'InS_Amt',
        @INSRate  as 'INS_Rate',
        @INSQty  as 'INS_Qty',
        @INSBase  as 'INS_Base_Amt',
        @Comm  as 'Comm_Amt',
        @CommRate  as 'Comm_Rate',
        @CommQty  as 'Comm_Qty',
        @CommBase  as 'Comm_Base_Amt',
        @VAT  as 'VAT_Amt',
        @VATRate  as 'VAT_Rate',
        @VATQty  as 'VAT_Qty',
        @VATBase  as 'VAT_Base_Amt',
        @Delivery  as 'Del_Amt',
        @DeliveryRate  as 'Del_Rate',
        @DeliveryQty  as 'Del_Qty',
        @DeliveryBase  as 'Del_Base_Amt',
        @ExRate  as 'Ex_Rate',
        @ChargCurr  as 'Chg_Curr',
        @Zone1  as 'Zone'", [
            $ClientCode,
            $OriginCountry,
            $DestCountryCode,
            $ServiceClass,
            $ServiceType,
            $WeightinKG,
            $DeclaredValue,
            $DeclaredValueCurr,
            $ChargeType,
            $FreightType,
        ]);

        return $response;
    }
    /**
     * get province and state
     * @param CountryID request
     */
    // public function getProvinceState(Request $request)
    // {
    //     $response = DB::table('Cust_State')
    //         ->select('Id as StateID', 'Code as StateCode', 'Name as StateName')
    //         ->where('CountryID', $request->CountryID)->get();

    //     return response()->json($response, 200);
    // }

    /**
     * process shipment
     */
    public function processShipment(Request $request)
    {
        // get the shipment id from the request
        $validated = $request->validate([
            'shipmentID' => 'required'
        ]);

        $shipment_package = FIT_ExpressShipmentInfo::findOrFail($validated['shipmentID'])
            ->with(['fit_express_product_details', 'fit_express_party_detail'])->first();

//         dd($shipment_package);

        // Start shipment
        $shipment = new \Ups\Entity\Shipment;
        // // Set shipper
        $shipper = $shipment->getShipper();
        $shipper->setShipperNumber($shipment_package->UPSShipmentNo);
        $shipper->setName($shipment_package->fit_express_party_detail[0]->CompanyName);
        $shipper->setCompanyName($shipment_package->fit_express_party_detail[0]->CompanyName);
        $shipper->setAttentionName($shipment_package->fit_express_party_detail[0]->ShipFromAttentionName);
        $shipperAddress = $shipper->getAddress();
        $shipperAddress->setAddressLine1($shipment_package->fit_express_party_detail[0]->AddressLine1);
        $shipperAddress->setAddressLine2($shipment_package->fit_express_party_detail[0]->AddressLine2);
        $shipperAddress->setPostalCode($shipment_package->fit_express_party_detail[0]->PinCode);
        $shipperAddress->setCity($shipment_package->fit_express_party_detail[0]->City);
        $shipperAddress->setStateProvinceCode($shipment_package->fit_express_party_detail[0]->ProvinceCode); // required in US
        $shipperAddress->setCountryCode($shipment_package->fit_express_party_detail[0]->CountryCode);
        $shipper->setAddress($shipperAddress);
        $shipper->setEmailAddress($shipment_package->fit_express_party_detail[0]->ContractEmailID);
        $shipper->setPhoneNumber($shipment_package->fit_express_party_detail[0]->ContactPhoneNo);
        $shipment->setShipper($shipper);

        // To address
        $address = new \Ups\Entity\Address();
        $address->setAddressLine1($shipment_package->fit_express_party_detail[1]->AddressLine1);
        $address->setPostalCode($shipment_package->fit_express_party_detail[1]->PinCode);
        $address->setCity($shipment_package->fit_express_party_detail[1]->City);
        $address->setStateProvinceCode($shipment_package->fit_express_party_detail[1]->ProvinceCode);  // Required in US
        $address->setCountryCode($shipment_package->fit_express_party_detail[1]->CountryCode);
        $shipTo = new \Ups\Entity\ShipTo();
        $shipTo->setAddress($address);
        $shipTo->setCompanyName($shipment_package->fit_express_party_detail[1]->CompanyName);
        $shipTo->setAttentionName($shipment_package->fit_express_party_detail[1]->ShipFromAttentionName);
        $shipTo->setEmailAddress($shipment_package->fit_express_party_detail[1]->ContractEmailID);
        $shipTo->setPhoneNumber($shipment_package->fit_express_party_detail[1]->ContactPhoneNo);
        $shipment->setShipTo($shipTo);

        // From address
        $address = new \Ups\Entity\Address();
        $address->setAddressLine1($shipment_package->fit_express_party_detail[0]->AddressLine1);
        $address->setPostalCode($shipment_package->fit_express_party_detail[0]->PinCode);
        $address->setCity($shipment_package->fit_express_party_detail[0]->City);
        $address->setStateProvinceCode($shipment_package->fit_express_party_detail[0]->ProvinceCode);
        $address->setCountryCode($shipment_package->fit_express_party_detail[0]->CountryCode);
        $shipFrom = new \Ups\Entity\ShipFrom();
        $shipFrom->setAddress($address);
        $shipFrom->setName($shipment_package->fit_express_party_detail[0]->CompanyName);
        $shipFrom->setAttentionName($shipFrom->getName());
        $shipFrom->setCompanyName($shipFrom->getName());
        $shipFrom->setEmailAddress($shipment_package->fit_express_party_detail[0]->ContractEmailID);
        $shipFrom->setPhoneNumber($shipment_package->fit_express_party_detail[0]->ContactPhoneNo);
        $shipment->setShipFrom($shipFrom);

        // // Sold to
        // // $address = new \Ups\Entity\Address();
        // // $address->setAddressLine1('XX');
        // // $address->setPostalCode('XX');
        // // $address->setCity('XX');
        // // $address->setCountryCode('XX');
        // // $address->setStateProvinceCode('XX');
        // // $soldTo = new \Ups\Entity\SoldTo;
        // // $soldTo->setAddress($address);
        // // $soldTo->setAttentionName('XX');
        // // $soldTo->setCompanyName($soldTo->getAttentionName());
        // // $soldTo->setEmailAddress('XX');
        // // $soldTo->setPhoneNumber('XX');
        // // $shipment->setSoldTo($soldTo);

        // // Set service
        $service = new \Ups\Entity\Service;
        $service->setCode('65'); //'UPS Worldwide Saver'
        // $service->setDescription($service->getName());
        $service->setDescription('Small Package');
        $shipment->setService($service);

        // // // Mark as a return (if return)
        // // if ($return) {
        // //     $returnService = new \Ups\Entity\ReturnService;
        // //     $returnService->setCode(\Ups\Entity\ReturnService::PRINT_RETURN_LABEL_PRL);
        // //     $shipment->setReturnService($returnService);
        // // }

        // // Set description
        $shipment->setDescription('Small Package');

        // // Add Package
        $package = new \Ups\Entity\Package();
        $package->getPackagingType()->setCode(\Ups\Entity\PackagingType::PT_PACKAGE);
        $package->getPackageWeight()->setWeight($shipment_package->fit_express_product_details->GrossWeight);
        $unit = new \Ups\Entity\UnitOfMeasurement;
        $unit->setCode(\Ups\Entity\UnitOfMeasurement::UOM_KGS);
        $package->getPackageWeight()->setUnitOfMeasurement($unit);

        // // Set Package Service Options
        // // $packageServiceOptions = new \Ups\Entity\PackageServiceOptions();
        // // $packageServiceOptions->setShipperReleaseIndicator(true);
        // // $package->setPackageServiceOptions($packageServiceOptions);

        // // Set dimensions
        $dimensions = new \Ups\Entity\Dimensions();
        $dimensions->setHeight($shipment_package->fit_express_product_details->Height);
        $dimensions->setWidth($shipment_package->fit_express_product_details->Width);
        $dimensions->setLength($shipment_package->fit_express_product_details->Length);
        $unit = new \Ups\Entity\UnitOfMeasurement;
        $unit->setCode(\Ups\Entity\UnitOfMeasurement::UOM_CM);
        $dimensions->setUnitOfMeasurement($unit);
        $package->setDimensions($dimensions);

        // Add descriptions because it is a package
        // $package->setDescription($shipment_package->fit_express_product_details->Description);
        $package->setDescription('Small Package');


        // Add this package
        $shipment->addPackage($package);

        // // Set Reference Number
        // // $referenceNumber = new \Ups\Entity\ReferenceNumber;
        // // if ($return) {
        // //     $referenceNumber->setCode(\Ups\Entity\ReferenceNumber::CODE_RETURN_AUTHORIZATION_NUMBER);
        // //     $referenceNumber->setValue($return_id);
        // // } else {
        // //     $referenceNumber->setCode(\Ups\Entity\ReferenceNumber::CODE_INVOICE_NUMBER);
        // //     $referenceNumber->setValue($order_id);
        // // }
        // // $shipment->setReferenceNumber($referenceNumber);
        // dd($shipment);
        // // Set payment information
        $shipment->setPaymentInformation(new \Ups\Entity\PaymentInformation('prepaid', (object)array("AccountNumber" => env('SHIPPER_ACCOUNT_NUMBER'))));

        // // Ask for negotiated rates (optional)
        // // $rateInformation = new \Ups\Entity\RateInformation;
        // // $rateInformation->setNegotiatedRatesIndicator(1);
        // // $shipment->setRateInformation($rateInformation);

        // // Get shipment info
        try {
            // env('UPS_ACCESS_KEY')env('UPS_USER_ID')env('UPS_PASSWORD')env('UPS_SANDBOX')
            $api = new \Ups\Shipping("CDA76E412E375CD1", "Shop2shopapi", "Fit@2021", true);

            $confirm = $api->confirm(\Ups\Shipping::REQ_VALIDATE, $shipment);
            // Confirm holds the digest you need to accept the result

            if ($confirm) {
                $accept = $api->accept($confirm->ShipmentDigest);
                // var_dump($accept); // Accept holds the label and additional information
                // generate label
                $label_file = $accept->PackageResults->TrackingNumber . ".gif"; //label name
                $base64_string = $accept->PackageResults->LabelImage->GraphicImage; //label string
                $ifp = fopen($label_file, 'wb'); //file
                fwrite($ifp, base64_decode($base64_string)); //create fiel
                // store the file in the labels folder
                File::move($label_file, 'labels/' . $label_file);
                fclose($ifp); //close the file


                // save shipment number and tracking number
                FIT_ExpressShipmentInfo::where('Id', $validated['shipmentID'])->update([
                    // 'UPSShipmentNo' => $accept->ShipmentIdentificationNumber,
                    'UPSTrackingNo' => $accept->PackageResults->TrackingNumber,
                    'Filename' => 'labels/' . $label_file,
                    'UPSSubmitDate' => \Carbon\Carbon::now()
                ]);
            }

            // return response()->json(['success' => true, 'message' => $confirm->Response->ResponseStatusDescription]);

        } catch (\Exception $e) {
            dd($e);
            // session()->put('error',$e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 200);
            // return redirect('/shipment/create')->withError($e->getMessage())->withInput();
        }

        return response()->json(['success' => true, 'data' => $confirm], 200);
    }

    public function getShipper($accountNo = null)
    {
        $query = "";
        if (\request()->ajax()) {
            $query = \request()['query'];
        } else {
            $query = $accountNo;
        }
        $results = DB::select("EXEC [dbo].[sp_UPSClientList] @Filter = ?", [$query]);
        $response = [];
        if (count($results) > 0) {
            foreach ($results as $res) {
                if (isset($res->Code)) {
                    $response[] = array(
                        "label" => $res->Code,
                        "value" => $res->Code,
                        "Address_City" => $res->Address_City,
                        "Address_CountryId" => $res->Address_CountryId,
                        "Address_Line1" => $res->Address_Line1,
                        "Address_Line2" => $res->Address_Line2,
                        "Address_Pin" => $res->Address_Pin,
                        "Address_State" => $res->Address_State,
                        "Code" => $res->Code,
                        "Country_Code" => $res->Country_Code,
                        "Country_Name" => $res->Country_Name,
                        "Email" => $res->Email,
                        "FirstName" => $res->FirstName,
                        "Id" => $res->Id,
                        "LastName" => $res->LastName,
                        "Name" => $res->Name,
                        "PhoneNo" => $res->PhoneNo,
                        "State_Code" => $res->State_Code,
                        "State_Name" => $res->State_Name,
                    );
                }
            }
        }
        // $results = get_object_vars($results);
        return $response;
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = $request->validate([
            // step one
            "shippersAccountNumber" => "required",
            "shippersVATNo" => "",
            "shipFromName" => "required|min:1|max:35|string",
            "shipFromAttentionName" => "nullable|max:35|string",
            "shipFromAddressLineOne" => "required|min:1|max:30",
            "shipFromEmail" => "",
            "shipFromAddressLineTwo" => "nullable|max:30",
            "shipFromPhoneNumber" => "required",
            "shipFromCountryOrTerritory" => "required|string",
            "shipFromCountryCode" => "required",
            "shipFromCountryId" => "required",
            "shipFromProvinceState" => "",
            "shipFromProvinceStateID" => "",
            "shipFromProvinceStateCode" => "",
            "shipFromCity" => "required|min:1|max:30",
            "shipFromPostalZipCode" => "min:1|max:9|nullable",
            // step two
            "receiversAccountNumber" => "",
            "receiversVATNo" => "",
            "shipToName" => "required|max:35|string",
            "shipToAttentionName" => "max:35|nullable",
            "shipToAddressLineOne" => "required|min:1|max:30",
            "shipToEmail" => "",
            "shipToAddressLineTwo" => "nullable|max:30",
            "shipToPhoneNumber" => "required",
            "shipToCountryOrTerritory" => "required|string",
            "shipToCountryID" => "required",
            "shipToCountryCode" => "required",
            "shipToProvinceState" => "",
            "shipToProvinceStateID" => "",
            "shipToProvinceStateCode" => "",
            "shipToCity" => "",
            "shipToPostalZipCode" => "",
            // step three
            "descriptonOfGoods" => "required|string|max:60",
            "declaredValueForCarriage" => "required",
            "declaredValueForCarriageCurr" => "required",
            "packageType" => "required",
            "packageQuantity" => "",
            "insuranceCheckBox" => "",
            "packageLength" => "nullable",
            "packageWidth" => "nullable",
            "packageHeight" => "nullable",
            "uomDimension" => "",
            "documentType" => "",
            "paymentTerms" => "",
            "packageWeight" => "",
            "uomWeight" => "",
            "referenceOne" => "",
            "volumetricWeight" => "",
            "chargeableWeight" => "",
            "referenceTwo" => "",
            "vat" => "",
            // step four
            "paymentMethod" => "required",
            "transactionID" => ""
        ]);

        // $shipToCountryOrTerritory = json_decode($request->shipToCountryOrTerritory);
        // $shipFromCountryOrTerritory = json_decode($request->shipFromCountryOrTerritory);
        // $shipToProvince = explode(',',$request->shipToProvince);
        // $shipToState = explode(',',$request->shipToState);


        // manual validation state and province
        $validator = Validator::make($request->input(), [
            'shipToProvinceState' => Rule::requiredIf(function () use ($request) {
                return ($request->shipToCountryCode == 'CA') || ($request->shipToCountryCode == 'IN') || ($request->shipToCountryCode == 'US');
            }),
            'shipFromProvinceState' => Rule::requiredIf(function () use ($request) {
                return ($request->shipFromCountryCode == 'CA') || ($request->shipFromCountryCode == 'IN') || ($request->shipFromCountryCode == 'US');
            }),
            'shipToPostalZipCode' => Rule::requiredIf(function () use ($request) {
                return ($request->shipFromCountryCode == 'CA') || ($request->shipFromCountryCode == 'IN') || ($request->shipFromCountryCode == 'US');
            }),
            'shipToPostalZipCode' => Rule::requiredIf(function () use ($request) {
                return ($request->shipFromCountryCode == 'CA') || ($request->shipFromCountryCode == 'IN') || ($request->shipFromCountryCode == 'US');
            }),
        ]);


        if ($validator->fails()) {
            return redirect()->route('shipment.create')
                ->withErrors($validator)
                ->withInput();
        }

        // if ($validator->fails()) {

        //     if($request->ajax())
        //     {
        //         return response()->json(array(
        //             'success' => false,
        //             'message' => 'The given data was invalid.!',
        //             'errors' => $validator->getMessageBag()->toArray()
        //         ), 422);
        //     }
        //     $this->throwValidationException($request, $validator);
        // }

        // dd((float)$request->packageWeight); exit();
//         dd($request);

        try {
            $full_name = Auth::user()->FirstName . " " . Auth::user()->LastName;
            DB::beginTransaction();

            //* create shipment
            $fitExpressShipmentInfor = new FIT_ExpressShipmentInfo();
            $fitExpressShipmentInfor->Id = Str::uuid();
            $fitExpressShipmentInfor->OfficeCode = Auth::user()->OfficeCode;
            $fitExpressShipmentInfor->OfficeID = Auth::user()->OfficeID ?? null;
            $fitExpressShipmentInfor->UPSShipmentNo = $request->shippersAccountNumber;
            $fitExpressShipmentInfor->UPSTrackingNo = null;// ! Required on db ?? should be optional
            $fitExpressShipmentInfor->ServiceLevel = $request->packageType;
            $fitExpressShipmentInfor->GoodDescription = $request->descriptonOfGoods;
            $fitExpressShipmentInfor->TotalPackages = 1;
            $fitExpressShipmentInfor->PaymentTerms = $request->paymentTerms;
            $fitExpressShipmentInfor->ProductType = $request->documentType;
            $fitExpressShipmentInfor->TotalGrossWeight = (float)$request->packageWeight;
            $fitExpressShipmentInfor->TotalVolumeWeight = (float)$request->volumetricWeight;
            $fitExpressShipmentInfor->TotalVolume = (float)$request->packageVolume;
            $fitExpressShipmentInfor->TotalChgWeight = (float)$request->chargeableWeight;
            $fitExpressShipmentInfor->TotalDeclaredValue = (float)$request->declaredValueForCarriage;
            $fitExpressShipmentInfor->TotalDeclaredValueCurr = $request->declaredValueForCarriageCurr;
            $fitExpressShipmentInfor->ShipmentReferenceNo1 = $request->referenceOne;
            $fitExpressShipmentInfor->ShipmentReferenceNo2 = $request->referenceTwo;
            $fitExpressShipmentInfor->CreatedBy = $full_name;
            $fitExpressShipmentInfor->LastModifiedBy = $full_name;
            $fitExpressShipmentInfor->save();

            //* express product details
            $fitExpressProductDetails = new FIT_ExpressProductDetail();
            $fitExpressProductDetails->Id = Str::uuid();
            $fitExpressProductDetails->ExpressShipmentInfoID = $fitExpressShipmentInfor->Id;
            // $fitExpressProductDetails->CountryCode = $request->shipFromCountryCode;//! Required on the db
            $fitExpressProductDetails->ProductCode = Str::uuid();
            $fitExpressProductDetails->Description = $request->descriptonOfGoods;
            $fitExpressProductDetails->PackageType = $request->packageType;
            $fitExpressProductDetails->Packages = $request->packageQuantity;

            $fitExpressProductDetails->UOMDimensions = $request->uomDimension;
            $fitExpressProductDetails->UOMWeight = $request->uomWeight;

            $fitExpressProductDetails->GrossWeight = (float)str_replace(',', '', $request->packageWeight);
            $fitExpressProductDetails->Length = (float)str_replace(',', '', $request->packageLength);
            $fitExpressProductDetails->Width = (float)str_replace(',', '', $request->packageWidth);
            $fitExpressProductDetails->Height = (float)str_replace(',', '', $request->packageHeight);
            $fitExpressProductDetails->Volume = (float)$request->packageLength * (float)$request->packageWidth * (float)$request->packageHeight;
            $fitExpressProductDetails->VolumeWeight = (float)$request->volumetricWeight;
            $fitExpressProductDetails->ChgWeight = (float)str_replace(',', '', $request->chargeableWeight);
            $fitExpressProductDetails->DeclaredValue = (float)str_replace(',', '', $request->declaredValueForCarriage);
            $fitExpressProductDetails->DeclaredValueCurr = $request->declaredValueForCarriageCurr;
            $fitExpressProductDetails->IsUpsExpressEnvelope = 0;
            $fitExpressProductDetails->IsAllPackageofSameSize = 0;
            $fitExpressProductDetails->IsOnlyDocuments = 0;
            $fitExpressProductDetails->CreatedBy = $full_name;
            $fitExpressProductDetails->LastModifiedBy = $full_name;
            $fitExpressProductDetails->save();

            //* create party FROM
            $fitExpressPartyFromDetails = new FIT_ExpressPartyDetail();
            $fitExpressPartyFromDetails->Id = Str::uuid();
            $fitExpressPartyFromDetails->ExpressShipmentInfoID = $fitExpressShipmentInfor->Id;
            $fitExpressPartyFromDetails->PartyType = 'shipFrom';
            $fitExpressPartyFromDetails->UPSCode = $request->shippersAccountNumber;
            $fitExpressPartyFromDetails->UPSAccountNumber = $request->shippersAccountNumber;
            $fitExpressPartyFromDetails->UPSID = str::uuid();//TODO: get the right id
            $fitExpressPartyFromDetails->CompanyName = $request->shipFromName;
            $fitExpressPartyFromDetails->VATNumber = $request->shippersVATNo;
            $fitExpressPartyFromDetails->ShipFromAttentionName = $request->shipFromAttentionName;
            $fitExpressPartyFromDetails->AddressLine1 = $request->shipFromAddressLineOne;
            $fitExpressPartyFromDetails->AddressLine2 = $request->shipFromAddressLineTwo;
            $fitExpressPartyFromDetails->City = $request->shipFromCity ?? '';
            $fitExpressPartyFromDetails->Province = $request->shipFromProvinceState ?? '';
            $fitExpressPartyFromDetails->ProvinceCode = $request->shipFromProvinceStateCode ?? '';
            $fitExpressPartyFromDetails->ProvinceID = $request->shipFromProvinceStateID ?? null;
            $fitExpressPartyFromDetails->PinCode = $request->shipFromPostalZipCode;
            $fitExpressPartyFromDetails->Country = $request->shipFromCountryOrTerritory;
            $fitExpressPartyFromDetails->CountryCode = $request->shipFromCountryCode; //! Reads nulls from request
            $fitExpressPartyFromDetails->CountryID = $request->shipFromCountryId;
            $fitExpressPartyFromDetails->ContactPerson = $request->shipFromAttentionName;
            $fitExpressPartyFromDetails->ContactPhoneNo = $request->shipFromPhoneNumber;
            $fitExpressPartyFromDetails->ContractEmailID = $request->shipToEmail;
            $fitExpressPartyFromDetails->ReferenceNo = $request->shipFromPhoneNumber;
            $fitExpressPartyFromDetails->CreatedBy = $full_name;
            $fitExpressPartyFromDetails->LastModifiedBy = $full_name;
            $fitExpressPartyFromDetails->save();

            //* create party TO
            $fitExpressPartyToDetails = new FIT_ExpressPartyDetail();
            $fitExpressPartyToDetails->Id = Str::uuid();
            $fitExpressPartyToDetails->ExpressShipmentInfoID = $fitExpressShipmentInfor->Id;
            $fitExpressPartyToDetails->PartyType = 'shipTo';
            $fitExpressPartyToDetails->UPSCode = $request->receiversAccountNumber;
            $fitExpressPartyToDetails->UPSAccountNumber = $request->receiversAccountNumber;
            $fitExpressPartyToDetails->UPSID = str::uuid(); //TODO: get the right id
            $fitExpressPartyToDetails->CompanyName = $request->shipToName;
            $fitExpressPartyToDetails->VATNumber = $request->receiversVATNo;
            $fitExpressPartyToDetails->ShipFromAttentionName = $request->shipFromAttentionName;
            $fitExpressPartyToDetails->AddressLine1 = $request->shipToAddressLineOne;
            $fitExpressPartyToDetails->AddressLine2 = $request->shipToAddressLineTwo;
            $fitExpressPartyToDetails->City = $request->shipToCity;
            $fitExpressPartyToDetails->Province = $request->shipToProvinceState ?? null;//! Need to be passed via request
            $fitExpressPartyToDetails->ProvinceCode = $request->shipToProvinceStateCode ?? null;//! Need to be passed via request
            $fitExpressPartyToDetails->ProvinceID = $request->shipToProvinceStateID ?? null;//! Need to be passed via request
            $fitExpressPartyToDetails->PinCode = $request->shipToPostalZipCode ?? null;
            $fitExpressPartyToDetails->Country = $request->shipToCountryOrTerritory;
            $fitExpressPartyToDetails->CountryCode = $request->shipToCountryCode;
            $fitExpressPartyToDetails->CountryID = $request->shipToCountryID;
            $fitExpressPartyToDetails->ContactPerson = $request->shipToAttentionName;
            $fitExpressPartyToDetails->ContactPhoneNo = $request->shipToPhoneNumber;
            $fitExpressPartyToDetails->ContractEmailID = $request->shipToEmail;
            $fitExpressPartyToDetails->ReferenceNo = $request->shipToPhoneNumber;
            $fitExpressPartyToDetails->CreatedBy = $full_name;
            $fitExpressPartyToDetails->LastModifiedBy = $full_name;
            $fitExpressPartyToDetails->save();

            $data = [];
            $data['ClientCode'] = $request->shippersAccountNumber;
            $data['OriginCountry'] = $request->shipFromCountryCode;
            $data['DestCountryCode'] = $request->shipToCountryCode;
            $data['ServiceClass'] = $request->documentType;
            $data['ServiceType'] = 'Export';
            $data['WeightinKG'] = (float)$request->chargeableWeight;
            $data['DeclaredValue'] = (float)str_replace(',', '', $request->declaredValueForCarriage);
            $data['DeclaredValueCurr'] = $request->declaredValueForCarriageCurr;
            $data['ChargeType'] = 'Revenue';
            $data['FreightType'] = 'Prepaid';
//            dd($data);

            $payment_details = $this->getUpsContracts($data);
//           Revenue
            $new_payment_details = new FIT_ExpressPaymentDetail();
            $new_payment_details->Id = Str::uuid();
            $new_payment_details->ExpressShipmentInfoID = $fitExpressShipmentInfor->Id;
            $new_payment_details->Zone = $payment_details[0]->Zone;
            $new_payment_details->FRTQty = (float)$payment_details[0]->Freight_Qty;
            $new_payment_details->FRTRate = (float)$payment_details[0]->Freight_Rate;
            $new_payment_details->FRTAmt = (float)$payment_details[0]->Freight;
            $new_payment_details->FRTDiscountPercentage = null;
            $new_payment_details->FRTDisAmount = null;
            $new_payment_details->FRTBaseExRate = (float)$payment_details[0]->Ex_Rate;
            $new_payment_details->FRTBaseAmt = (float)$payment_details[0]->Freight_In_Base;
            $new_payment_details->FSCQty = (float)$payment_details[0]->FSC_Qty;
            $new_payment_details->FSCRate = (float)$payment_details[0]->FSC_rate;
            $new_payment_details->FSCAmt = (float)$payment_details[0]->FSC_Amt;
            $new_payment_details->FSCBaseExRate = (float)$payment_details[0]->Ex_Rate;
            $new_payment_details->FSCBaseAmt = (float)$payment_details[0]->FSC_In_Base;
            $new_payment_details->INSQty = (float)$payment_details[0]->INS_Qty;
            $new_payment_details->INSRate = (float)$payment_details[0]->INS_Rate;
            $new_payment_details->INSAmt = (float)$payment_details[0]->InS_Amt;
            $new_payment_details->INSBaseExRate = (float)$payment_details[0]->Ex_Rate;
            $new_payment_details->INSBaseAmt = (float)$payment_details[0]->INS_Base_Amt;
            $new_payment_details->BillingCurrencyID = str::uuid(); //TODO: get the right uuid
            $new_payment_details->BillingCurrencyCode = $request->declaredValueForCarriageCurr;
            $new_payment_details->ReceiptNo = $request->transactionID;
            $new_payment_details->PaymentMode = $request->paymentMethod;
            $new_payment_details->VAT = (float)str_replace(',', '', $request->vat);
            $new_payment_details->AmtPaid = (float)str_replace(',', '', $request->totalPayable);
            $new_payment_details->PaymentTerms = $request->paymentTerms;
            $new_payment_details->RefNo = $request->transactionID;
            $new_payment_details->PaidOn = \Carbon\Carbon::now();
            $new_payment_details->CreatedBy = $full_name;
            $new_payment_details->save();
//            cost
            $data['ChargeType'] = 'Cost';
            $payment_details = $this->getUpsContracts($data);

            FIT_ExpressPaymentDetail::where('Id', $new_payment_details->Id)->update([
                "FRTAPQty" => (float)$payment_details[0]->Freight_Qty,
                "FRTAPRate" => (float)$payment_details[0]->Freight_Rate,
                "FRTAPAmt" => (float)$payment_details[0]->Freight,
                "FRTAPDiscountPercentage" => null,
                "FRTAPDisAmount" => null,
                "FRTAPBaseExRate" => (float)$payment_details[0]->Ex_Rate,
                "FRTAPBaseAmt" => (float)$payment_details[0]->Freight_In_Base,
                "FSCAPQty" => (float)$payment_details[0]->FSC_Qty,
                "FSCAPRate" => (float)$payment_details[0]->Ex_Rate,
                "FSCAPAmt" => (float)$payment_details[0]->InS_Amt,
                "FSCAPBaseExRate" => (float)$payment_details[0]->Ex_Rate,
                "FSCAPBaseAmt" => (float)$payment_details[0]->Freight_In_Base,
                "INSAPQty" => (float)$payment_details[0]->INS_Qty,
                "INSAPRate" => (float)$payment_details[0]->Ex_Rate,
                "INSAPAmt" => (float)$payment_details[0]->InS_Amt,
                "INSAPBaseExRate" => (float)$payment_details[0]->Ex_Rate,
                "INSAPBaseAmt" => (float)$payment_details[0]->INS_Base_Amt,
                "LastModifiedBy" => $full_name,
            ]);
//            dd($new_payment_details);


//            $payment_details[0]->Comm_Amt;
//            $payment_details[0]->Comm_ate;
//            $payment_details[0]->Comm_Qty;
//            $payment_details[0]->Comm_Base_Amt;
//
//            $payment_details[0]->VAT_Amt;
//            $payment_details[0]->VAT_Rate;
//            $payment_details[0]->VAT_Qty;
//            $payment_details[0]->VAT_Base_Amt;
//
//            $payment_details[0]->Del_Amt;
//            $payment_details[0]->Del_Rate;
//            $payment_details[0]->Del_Qty;
//            $payment_details[0]->Del_Base_Amt;
//            $payment_details[0]->Chg_Curr;
            DB::commit();
        } catch (\Exception $e) {
            var_dump($e);
            exit(0);
            DB::rollBack();
            // var_dump($e->getMessage());
            // return response()->json([
            //     'success' => false,
            //     'error' => 'Shipment Not created !!',
            // ], 422);
            // return response()->json(['success' => false, 'error' => $e->getMessage()], 200);
        }
//        Alert::success('Success', 'Shipment Created');
        return redirect()->route('shipment.index');
        // return response()->json(['success' => true, 'success' => 'Shipment Created !!'], 200);

    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Shipment $shipment
     * @return \Illuminate\Http\Response
     */
    public function show($shipment)
    {
        $shipment_package = FIT_ExpressShipmentInfo::findOrFail($shipment)
            ->with(['fit_express_party_detail'])->first();

//       $party_details = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $shipment)->get();
        $product_details = FIT_ExpressProductDetail::where('ExpressShipmentInfoID', $shipment)->first();
        $payment_details = FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', $shipment)->first();

//         dd($product_details);
        return view('shipment.view-shipment', compact('shipment_package', 'payment_details', 'product_details'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Models\Shipment $shipment
     * @return \Illuminate\Http\Response
     */
    public function edit(Shipment $shipment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Shipment $shipment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Shipment $shipment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\Shipment $shipment
     * @return \Illuminate\Http\Response
     */
    public function destroy(Shipment $shipment)
    {
        //
    }
}
