<?php

namespace App\Http\Controllers;

use App\Models\FIT_ExpressPartyDetail;
use App\Models\FIT_ExpressProductDetail;
use App\Models\FIT_ExpressShipmentInfo;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Ramsey\Uuid\Guid\Guid;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpKernel\Event\RequestEvent;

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
        // get shipmentinfor
        $shipments = FIT_ExpressShipmentInfo::with(['fit_express_product_details', 'fit_express_party_detail'])
            ->where('CreatedBy', Auth::user()->full_name)
            ->select('Id', 'UPSTrackingNo', 'Filename')
            ->latest('CreatedOn')
            ->simplePaginate(20);

            // dd($shipments);

        return view('shipment.index', ['shipments' => $shipments]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        dd('here');
        //Cache::forget('countries');
        // countries
//        $countries = Cache::rememberForever('countries', function () {
            $countries = DB::table('Cust_Country')
                ->select('Id as CountryID', 'Code as CountryCode', 'Name as CountryName')
                ->orderBy('Name', 'ASC')
                ->get();
//        });

dd( $countries);

        return view('shipment.create-shipment', compact('countries'));
    }

    /**
     * get province and state
     * @param CountryID request
     */
    public function getProvinceState(Request $request)
    {
        $response = DB::table('Cust_State')
            ->select('Id as StateID', 'Code as StateCode', 'Name as StateName')
            ->where('CountryID', $request->CountryID)->get();

        return response()->json($response, 200);
    }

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

        // dd($shipment_package);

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
        $service->setCode('65');
        $service->setDescription($service->getName());
        $shipment->setService($service);

        // // // Mark as a return (if return)
        // // if ($return) {
        // //     $returnService = new \Ups\Entity\ReturnService;
        // //     $returnService->setCode(\Ups\Entity\ReturnService::PRINT_RETURN_LABEL_PRL);
        // //     $shipment->setReturnService($returnService);
        // // }

        // // Set description
        // $shipment->setDescription('Small Package');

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
        $package->setDescription($shipment_package->fit_express_product_details->Description);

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

        // // Set payment information
        $shipment->setPaymentInformation(new \Ups\Entity\PaymentInformation('prepaid', (object)array('AccountNumber' => env('SHIPPER_ACCOUNT_NUMBER'))));

        // // Ask for negotiated rates (optional)
        // // $rateInformation = new \Ups\Entity\RateInformation;
        // // $rateInformation->setNegotiatedRatesIndicator(1);
        // // $shipment->setRateInformation($rateInformation);

        // // Get shipment info
        try {

            $api = new \Ups\Shipping(env('UPS_ACCESS_KEY'), env('UPS_USER_ID'), env('UPS_PASSWORD'), env('UPS_SANDBOX'));

            $confirm = $api->confirm(\Ups\Shipping::REQ_NONVALIDATE, $shipment);
            // var_dump($confirm); // Confirm holds the digest you need to accept the result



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
            //    var_dump($e);
            // session()->put('error',$e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 200);
            // return redirect('/shipment/create')->withError($e->getMessage())->withInput();
        }



        return response()->json(['success' => true, 'data' => $confirm], 200);
    }

    public function getShipper(Request $request)
    {
        if ($request->ajax()) {

            $results = DB::select(
                "
            Declare
            @Status as Varchar(50),
            @Remark as Varchar(1000),
            @PartyID as Uniqueidentifier,
            @PartyName as varchar(100),
            @AddressLine1 as Varchar(100),
            @AddressLine2 as Varchar(100),
            @City as varchar(100),
            @State as Varchar(100),
            @CountryCode as Varchar(2),
            @CountryName as Varchar(100),
            @CountryId as Uniqueidentifier,
            @ProvinceCode as Varchar(2),
            @ProvinceName as Varchar(100),
            @ProvinceId as Uniqueidentifier,
            @Pin as Varchar(50),
            @FirstName as Varchar(50),
            @LastName as Varchar(50),
            @PhoneNumber as Varchar(50),
            @Email as Varchar(50)
            EXEC dbo.sp_PartyInfo
            @UPSAccountNo = ?,
            @Status = @Status  OUTPUT,
            @Remark = @Remark  OUTPUT,
            @PartyID = @PartyID OUTPUT,
            @PartyName= @PartyName  OUTPUT,
            @AddressLine1 = @AddressLine1 OUTPUT,
            @AddressLine2 =@AddressLine2 OUTPUT,
            @City =@City  OUTPUT,
            @State = @State OUTPUT,
            @CountryCode =@CountryCode OUTPUT,
            @CountryName=@CountryName  OUTPUT,
            @CountryId =@CountryId OUTPUT,
            @ProvinceCode =@ProvinceCode OUTPUT,
            @ProvinceName=@ProvinceName  OUTPUT,
            @ProvinceId =@ProvinceId OUTPUT,
            @Pin = @Pin OUTPUT,
            @FirstName =@FirstName OUTPUT,
            @LastName=@LastName  OUTPUT,
            @PhoneNumber =@PhoneNumber OUTPUT,
            @Email = @Email OUTPUT
            Select   @Status as Status,
            @Remark as Remark,
            @PartyID as PartyID,
            @PartyName as PartyName,
            @AddressLine1 as AddressLine1,
            @AddressLine2 as AddressLine2,
            @City as City,
            @State as State,
            @CountryCode as CountryCode,
            @CountryName as CountryName,
            @CountryId as CountryId,
            @ProvinceCode as ProvinceCode,
            @ProvinceName as ProvinceName,
            @ProvinceId as ProvinceId,
            @Pin as Pin,
            @FirstName as FirstName,
            @LastName as LastName,
            @PhoneNumber as PhoneNumber,
            @Email as Email",
                [
                    $request->search,
                ]
            );

            return response()->json($results, 200);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request);
        $validator = $request->validate([
            // step one
            "shipFromName" => "required|min:1|max:35|string",
            "shipFromAttentionName" => 'nullable|max:35|string',
            "shipFromCountryOrTerritory" => "required|string",
            "shipFromPhoneNumber" => "required",
            "shipFromAddressLineOne" => "required|min:1|max:30",
            "shipFromAddressLineTwo" => "max:30",
            "shipFromPostalCode" => "min:1|max:9|nullable",
            "shipFromCity" => "required|min:1|max:30",
            "shipperStateProvinceCode" => "min:2|max:5",
            "shipFromEmail" =>  "",
            "shippersVATNo" => "",
            "shipperAccountNumber" => "required",
            // step two
            "shipToName" => "required|min:1|max:35|string",
            "shipToAttentionName" => "max:35",
            "shipToCountryOrTerritory" => "required|string",
            "shipToPhoneNumber" => "required",
            "shipToAddressLineOne" => "required||min:1|max:30",
            "shipToAddressLineTwo" => "max:30",
            "shipToCity" => "required|min:1|max:30",
            "shipToPostalCode" => "",
            "shippersVATNo" => "",
            "shipperAccountNumber" => "",
            // step three
            "packageType" => "required",
            "packageWeight" => "required",
            "packageLength" => "required",
            "packageWidth" => "required",
            "packageHeight" => "required",
            'descriptionOfGoods' => '',
            "declaredValueForCarriage" => 'required',
            "declaredValueForCarriageCurr" => 'required',
            // "receiversAccountNumber" => "",
            // "receiversVATNo"=> "",
            // "serviceLevel" => ""
            // step four
            "paymentMethod" => "",
            "transactionID" => ""
        ]);

        // $shipToCountryOrTerritory = json_decode($request->shipToCountryOrTerritory);
        // $shipFromCountryOrTerritory = json_decode($request->shipFromCountryOrTerritory);
        $shipToProvince = explode(',',$request->shipToProvince);
        $shipToState = explode(',',$request->shipToState);


        // manual validation state and province
        $validator =  Validator::make($request->input(), [
            'shipToProvince' => Rule::requiredIf(function () use ($request) {
                return $request->shipToCountryCode == 'CA';
            }),
            'shipToState' => Rule::requiredIf(function () use ($request) {
                return $request->shipToCountryCode == 'US';
            }),
            'shipToZipCode' => Rule::requiredIf(function () use ($request) {
                return $request->shipToCountryCode == 'US';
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

        try {
            DB::beginTransaction();

            //* create shipment
            $fitExpressShipmentInfor = new FIT_ExpressShipmentInfo();
            $fitExpressShipmentInfor->Id = Str::uuid();
            $fitExpressShipmentInfor->OfficeCode = Auth::user()->userProfile->ClientCode;
            $fitExpressShipmentInfor->OfficeID = Auth::user()->office->Id;
            $fitExpressShipmentInfor->UPSShipmentNo = $request->shippersAccountNumber;
            $fitExpressShipmentInfor->UPSTrackingNo =  'test2';// ! Required on db ?? should be optional
            $fitExpressShipmentInfor->ServiceLevel = "02";
            $fitExpressShipmentInfor->GoodDescription = $request->descriptonOfGoods;
            $fitExpressShipmentInfor->TotalPackages = 1;
            $fitExpressShipmentInfor->TotalGrossWeight = $request->packageWeight;
            $fitExpressShipmentInfor->TotalVolumeWeight = $request->volumetricWeight;
            $fitExpressShipmentInfor->TotalVolume = $request->packageVolume;
            $fitExpressShipmentInfor->TotalChgWeight = $request->chargeableWeight;
            $fitExpressShipmentInfor->TotalDeclaredValue = $request->declaredValueForCarriage;
            $fitExpressShipmentInfor->TotalDeclaredValueCurr = $request->declaredValueForCarriageCurr;
            $fitExpressShipmentInfor->ShipmentReferenceNo1 = $request->referenceOne;
            $fitExpressShipmentInfor->ShipmentReferenceNo2 = $request->referenceTwo;
            $fitExpressShipmentInfor->CreatedBy = Auth::user()->full_name;
            $fitExpressShipmentInfor->save();

            //* express product details
            $fitExpressProductDetails = new FIT_ExpressProductDetail();
            $fitExpressProductDetails->id = Str::uuid();
            $fitExpressProductDetails->ExpressShipmentInfoID = $fitExpressShipmentInfor->Id;
            // $fitExpressProductDetails->CountryCode = $request->shipFromCountryCode;//! Required on the db
            $fitExpressProductDetails->ProductCode = Str::uuid();
            $fitExpressProductDetails->Description = $request->descriptonOfGoods;
            $fitExpressProductDetails->PackageType = $request->packageType;
            $fitExpressProductDetails->Packages = 1;
            $fitExpressProductDetails->GrossWeight = $request->packageWeight;
            $fitExpressProductDetails->Length = $request->packageLength;
            $fitExpressProductDetails->Width = $request->packageWidth;
            $fitExpressProductDetails->Height = $request->packageHeight;
            $fitExpressProductDetails->Volume = $request->packageVolume;
            $fitExpressProductDetails->VolumeWeight = $request->volumetricWeight;
            $fitExpressProductDetails->ChgWeight =  $request->chargeableWeight;
            $fitExpressProductDetails->DeclaredValue = $request->declaredValueForCarriage;
            $fitExpressProductDetails->DeclaredValueCurr =  $request->declaredValueForCarriageCurr;
            $fitExpressProductDetails->IsUpsExpressEnvelope = 0;
            $fitExpressProductDetails->IsAllPackageofSameSize = 0;
            $fitExpressProductDetails->IsOnlyDocuments = 0;
            $fitExpressProductDetails->save();

            //* create party FROM
            $fitExpressPartyDetails = new FIT_ExpressPartyDetail();
            $fitExpressPartyDetails->id = Str::uuid();
            $fitExpressPartyDetails->ExpressShipmentInfoID = $fitExpressShipmentInfor->Id;
            $fitExpressPartyDetails->PartyType = 'shipFrom';
            $fitExpressPartyDetails->UPSCode = Auth::user()->userProfile->ClientCode;
            $fitExpressPartyDetails->UPSID = Str::uuid();//! REquired ?? new explain
            $fitExpressPartyDetails->CompanyName = $request->shipFromName;
            $fitExpressPartyDetails->ShipFromAttentionName = $request->shipFromAttentionName;
            $fitExpressPartyDetails->AddressLine1 = $request->shipFromAddressLineOne;
            $fitExpressPartyDetails->AddressLine2 =  $request->shipFromAddressLineTwo;
            $fitExpressPartyDetails->City =  $request->shipFromCity;
            $fitExpressPartyDetails->Province = '';
            $fitExpressPartyDetails->ProvinceCode = '';
            $fitExpressPartyDetails->ProvinceID = Str::uuid();
            $fitExpressPartyDetails->PinCode =  $request->shipFromPostalCode;
            $fitExpressPartyDetails->Country = $request->shipFromCountryOrTerritory;
            $fitExpressPartyDetails->CountryCode =  $request->shipFromCountryCode ?? 'KE'; //! Reads nulls from request
            $fitExpressPartyDetails->CountryID = $request->shipFromCountryId;
            $fitExpressPartyDetails->ContactPerson = '';
            $fitExpressPartyDetails->ContactPhoneNo = $request->shipFromPhoneNumber;
            $fitExpressPartyDetails->ContractEmailID = $request->shipToEmail;
            $fitExpressPartyDetails->ReferenceNo = '';
            $fitExpressPartyDetails->save();

            //* create party TO
            $fitExpressPartyDetails = new FIT_ExpressPartyDetail();
            $fitExpressPartyDetails->id = Str::uuid();
            $fitExpressPartyDetails->ExpressShipmentInfoID = $fitExpressShipmentInfor->Id;
            $fitExpressPartyDetails->PartyType = 'shipTo';
            $fitExpressPartyDetails->UPSCode = Auth::user()->userProfile->ClientCode;
            $fitExpressPartyDetails->UPSID = Str::uuid();
            $fitExpressPartyDetails->CompanyName = $request->shipToName;
            $fitExpressPartyDetails->AddressLine1 = $request->shipToAddressLineOne;
            $fitExpressPartyDetails->AddressLine2 = $request->shipToAddressLineTwo;
            $fitExpressPartyDetails->City = $request->shipToCity;
            $fitExpressPartyDetails->Province = "";//! Need to be passed via request
            $fitExpressPartyDetails->ProvinceCode = "";//! Need to be passed via request
            $fitExpressPartyDetails->ProvinceID = Str::uuid();//! Need to be passed via request
            $fitExpressPartyDetails->PinCode = $request->shipToPostalCode;
            $fitExpressPartyDetails->Country = $request->shipToCountryOrTerritor ?? "Kenya";//! not in request ?? add it
            $fitExpressPartyDetails->CountryCode = $request->shipToCountryId ?? "KE";//! not in request ?? add it
            $fitExpressPartyDetails->CountryID = $request->shipToCountryCode ?? Str::uuid();//! not in request ?? add it
            $fitExpressPartyDetails->ContactPerson = '';
            $fitExpressPartyDetails->ContactPhoneNo = $request->shipToPhoneNumber;
            $fitExpressPartyDetails->ContractEmailID = $request->shipToEmail;
            $fitExpressPartyDetails->ReferenceNo = '';
            $fitExpressPartyDetails->save();

            DB::commit();
        } catch (\Exception $e) {
            dd($e); exit();
            DB::rollBack();
            // var_dump($e->getMessage());
            // return response()->json([
            //     'success' => false,
            //     'error' => 'Shipment Not created !!',
            // ], 422);
            // return response()->json(['success' => false, 'error' => $e->getMessage()], 200);
        }
        Alert::success('Success', 'Shipment Created');
        return redirect()->route('shipment.index');
        // return response()->json(['success' => true, 'success' => 'Shipment Created !!'], 200);

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Shipment  $shipment
     * @return \Illuminate\Http\Response
     */
    public function show($shipment)
    {
        $shipment_package = FIT_ExpressShipmentInfo::findOrFail($shipment)
            ->with(['fit_express_product_details', 'fit_express_party_detail'])->first();
            // dd($shipment_package);
        return view('shipment.view-shipment',compact('shipment_package'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Shipment  $shipment
     * @return \Illuminate\Http\Response
     */
    public function edit(Shipment $shipment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Shipment  $shipment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Shipment $shipment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Shipment  $shipment
     * @return \Illuminate\Http\Response
     */
    public function destroy(Shipment $shipment)
    {
        //
    }
}
