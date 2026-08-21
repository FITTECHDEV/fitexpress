<?php

namespace App\Http\Controllers;

use App\Mail\LabelGenerated;
use App\Mail\RequestedQuote;
use App\Models\Cust_ReasonMaster;
use App\Models\Fedex;
use App\Models\FIT_ExpressDocument;
use App\Models\FIT_ExpressPartyDetail;
use App\Models\FIT_ExpressPaymentDetail;
use App\Models\FIT_ExpressProductDetail;
use App\Models\FIT_ExpressShipmentInfo;
use App\Models\FIT_ExpressStatusHistory;
use App\Models\FIT_ExpressSubmissionDetail;
use App\Models\ServiceProviders;
use App\Models\Shipment;
use App\Models\Surcharge;
use App\Models\CustCountry;
use Aramex;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;
use Swift_TransportException;
use TCPDF;
use Ups\Entity\Address;
use Ups\Entity\BillShipper;
use Ups\Entity\Dimensions;
use Ups\Entity\ItemizedPaymentInformation;
use Ups\Entity\Package;
use Ups\Entity\PaymentInformation;
use Ups\Entity\ReferenceNumber;
use Ups\Entity\Service;
use Ups\Entity\ShipFrom;
use Ups\Entity\ShipmentCharge;
use Ups\Entity\ShipmentRequestLabelSpecification;
use Ups\Entity\ShipmentTotalWeight;
use Ups\Entity\ShipTo;
use Ups\Entity\UnitOfMeasurement;
use Ups\Shipping;
use Illuminate\Support\Facades\File as FacadesFile;
use App\Services\TcraIntegrationService;


class ShipmentController extends Controller
{
    public $SysCountryCode;
    /**
     *
     */
    protected $upsLoginID;
    protected $upsLoginPassword;
    protected $upsApiID;

    // Fetch the Skynet API base URL from the .env file
    private $apiBaseUrl;

    // Fetch the Skynet API key from the .env file
    private $apiKey;

    //Emirates
    private $apiBaseUrlEmirates;
    private $trackBaseUrlEmirates;

    //Fetch Emirates API KEY from the .env file
    private $emirateApiKey;

    //UPS
    private $upsBaseUrl;

    private $upsUserName;
    private $upsPassword;

    protected TcraIntegrationService $tcraService;
    public function __construct(TcraIntegrationService $tcraService)
    {
        $this->middleware(['auth', 'IsActive', 'can:FIT-Express-Access']);

        // Store TCRA Service
        $this->tcraService = $tcraService;

        // Session values
        $this->SysCountryCode = Session::get('SysCountryCode');
        $this->CountryId      = Session::get('CountryId');

        // Skynet
        $this->apiBaseUrl = env('SKYNET_BASE_URL');
        $this->apiKey     = env('SKYNET_API_KEY');

        // Emirates
        $this->apiBaseUrlEmirates = env('EMIRATES_BASE_URL');
        $this->emirateApiKey      = env('EMIRATES_API_kEY');
        $this->trackBaseUrlEmirates = env('EMIRATES_TRACk_URL');

        // UPS
        $this->upsBaseUrl   = env('UPS_BASE_URL');
        $this->upsUserName  = env('UPS_USERNAME');
        $this->upsPassword  = env('UPS_PASSWORD');
    }

    // public function __construct()
    // {
    //     $this->middleware(['auth', 'IsActive', 'can:FIT-Express-Access']);
    //     $this->SysCountryCode = Session::get('SysCountryCode');
    //     $this->CountryId = Session::get('CountryId');

    //     $this->apiBaseUrl = env('SKYNET_BASE_URL');
    //     $this->apiKey = env('SKYNET_API_KEY');

    //     // dd($this->apiBaseUrl, $this->apiKey);

    //     $this->apiBaseUrlEmirates = env('EMIRATES_BASE_URL');
    //     $this->emirateApiKey = env('EMIRATES_API_kEY');
    //     $this->trackBaseUrlEmirates = env('EMIRATES_TRACk_URL');

    //     // dd($this->apiBaseUrlEmirates,$this->emirateApiKey );

    //     $this->upsBaseUrl = env("UPS_BASE_URL");
    //     $this->upsUserName = env('UPS_USERNAME');
    //     $this->upsPassword = env('UPS_PASSWORD');
    // }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    // public function index()
    // {
    //     $user = Auth::user();
    //     if (!$user->can('view-fit-express-dashboard')) {
    //         abort(401);
    //     }

    //     $all_shipments = FIT_ExpressShipmentInfo::whereNull('FIT_ExpressShipmentInfo.DeletedOn')
    //         ->where('FIT_ExpressShipmentInfo.isActive', 1)
    //         ->where('FIT_ExpressShipmentInfo.isDeleted', 0)
    //         ->whereBetween('FIT_ExpressShipmentInfo.CreatedOn', [now()->subMonths(3), now()]);

    //     // Filter by the office code of the logged-in user
    //     $all_shipments = $all_shipments->where('FIT_ExpressShipmentInfo.OfficeCode', $user->OfficeCode);

    //     if (!$user->can('view-all-shipment')) {
    //         $all_shipments = $all_shipments->where('FIT_ExpressShipmentInfo.CreatedBy', $user->LoginID);
    //     }

    //     $total = $all_shipments->count();

    //     $shipment_status = $all_shipments
    //         ->select('ShipmentStatus', 'ProcessingStatus', DB::raw('COUNT(ShipmentStatus) AS StatusCount'), DB::raw('COUNT(ProcessingStatus) AS ProcessingSt'))
    //         ->groupBy('ShipmentStatus', 'ProcessingStatus')->get();

    //     $ship = new FIT_ExpressShipmentInfo();
    //     $stats = $ship->cleanStats($shipment_status);

    //     return view('shipment.index', ['total' => $total, 'shipments' => $stats, 'user' => $user]);
    // }

    public function index()
    {
        $user = Auth::user();
        if (!$user->can('view-fit-express-dashboard')) {
            abort(401);
        }

        $all_shipments = FIT_ExpressShipmentInfo::whereNull('FIT_ExpressShipmentInfo.DeletedOn')
            ->where('FIT_ExpressShipmentInfo.isActive', 1)
            ->where('FIT_ExpressShipmentInfo.isDeleted', 0)
            ->whereBetween('FIT_ExpressShipmentInfo.CreatedOn', [now()->subMonths(3), now()]);

        // Only apply OfficeCode filter if user does NOT have "view all" permission
        if (!$user->can('view-all-shipment')) {
            $all_shipments = $all_shipments->where('FIT_ExpressShipmentInfo.OfficeCode', $user->OfficeCode);
        }

        $total = $all_shipments->count();

        $shipment_status = $all_shipments
            ->select(
                'ShipmentStatus',
                'ProcessingStatus',
                DB::raw('COUNT(ShipmentStatus) AS StatusCount'),
                DB::raw('COUNT(ProcessingStatus) AS ProcessingSt')
            )
            ->groupBy('ShipmentStatus', 'ProcessingStatus')
            ->get();

        $ship = new FIT_ExpressShipmentInfo();
        $stats = $ship->cleanStats($shipment_status);

        return view('shipment.index', [
            'total'     => $total,
            'shipments' => $stats,
            'user'      => $user
        ]);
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
                [$request['country_code'] ?? '', $request['query']]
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
        return [];
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     */

    public function store(Request $request)
    {
        // dd($request->all());
        /**
         * serviceClass -> ExpSaver = Non-Document + Priority | FED - INTERNATIONAL_PRIORITY
         * serviceClass -> ExpSaverEO = Non-Document + Economy | FED - INTERNATIONAL_ECONOMY
         * serviceClass -> ExpSaverL = Letter + Priority
         * serviceClass -> ExpSaverLEO = Letter + Economy
         */

        //  Authorization
        $authUser = Auth::user();

        // variable declaration
        $datetime1 = Carbon::now();
        $packageSummary = [];
        $packages = [];
        // check and valdate the waybill number

        // file vlaidation
        if ($request->hasFile('attachmentNames')) {
            //file size
            $maxsize = 5000000; // bytes for 5 mb
            // Allowed Extensions
            $allowedfileExtension = ['pdf', 'jpg', 'jpeg', 'jfif', 'pjpeg', 'pjp', 'png', 'gif', 'bmp', 'tif', 'tiff'];
            foreach ($request->file('attachmentNames') as $key => $file) {
                $extension = $file->getClientOriginalExtension();
                $check = in_array(strtolower($extension), $allowedfileExtension);
                if (!$check) {
                    Alert::error('File Format', 'Only pdf, jpg, jpeg, jfif, pjpeg, pjp, png, gif, bmp, tif, and tiff images are allowed')->persistent(true, false);
                    return redirect()->back()->withInput();
                }
                if ($file->getSize() > $maxsize) {
                    Alert::error('File Size', 'File size should be less than 2MB')->persistent(true, false);
                    return redirect()->back()->withInput();
                }
            }
            // file description validation
            foreach (array_slice($request->attachmentDescription, 0, count($request->attachmentDescription) - 1) as $key => $desc) {
                if ($desc == null) {
                    Alert::error('Description Error ', 'Attachment Must have a Descritption.')->persistent(true, false);
                    return redirect()->back()->withInput();
                }
            }
        }

        $request->validate([
            'process' => 'required'
        ]);

        // validate for creation
        if ($request->complete) {


            // $request->validate([
            //     'waybillno' => 'sometimes|unique:FIT_ExpressShipmentInfo,UPSShipmentNo|required_if:serviceType,Local',
            // ]);
            $request->validate([
                'waybillno' => [
                    'sometimes',
                    'unique:FIT_ExpressShipmentInfo,UPSShipmentNo',
                    'required_if:serviceType,Local,ExportManual',
                ],
            ]);


            $request->validate([
                // step one
                // "shippersAccountNumber" => "required",
                'shippersAccountNumber' => 'required_unless:serviceType,Import',
                "shippersVATNo" => "",
                "shipFromName" => "required|min:1|max:35|string",
                "shipFromAttentionName" => "nullable|max:35|string",
                "shipFromAddressLineOne" => "required|min:1|max:35",
                "shipFromEmail" => "required",
                "shipFromAddressLineTwo" => "nullable|max:35",
                "shipFromPhoneNumber" => "required",
                "shipFromPhoneNumberCode" => "",
                "shipFromCountryOrTerritory" => "required|string",
                "shipFromCountryCode" => "required",
                "shipFromCountryId" => "required",
                "shipFromPOL" => "",
                "shipFromPOLCode" => "",
                "shipFromPOLId" => "",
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
                "shipToAddressLineOne" => "required|min:1|max:35",
                "shipToEmail" => "",
                "shipToAddressLineTwo" => "nullable|max:35",
                "shipToPhoneNumber" => "required",
                "shipToPhoneNumberCode" => "",
                "shipToCountryOrTerritory" => "required|string",
                "shipToCountryID" => "required",
                "shipToCountryCode" => "required",
                "shipToPOD" => "",
                "shipToPODCode" => "",
                "shipToPODId" => "",
                "shipToProvinceState" => "",
                "shipToProvinceStateID" => "",
                "shipToProvinceStateCode" => "",
                "shipToCity" => "",
                "shipToPostalZipCode" => "",
                // step three
                "descriptonOfGoods" => "required|string|max:60",
                // "declaredValueForCarriage" => "required",
                // "declaredValueForCarriageCurr" => "required",
                "declaredValueForCarriageCurrID" => "",
                "packageType" => "required",
                "packageTypeName" => "",
                "packageQuantity" => "",
                "insuranceCheckBox" => "",
                "packageLength" => "nullable",
                "packageWidth" => "nullable",
                "packageHeight" => "nullable",
                "uomDimension" => "",
                "documentType" => "",
                "paymentTerms" => "",
                "paymentTermsName" => "",
                "packageWeight" => "",
                "uomWeight" => "",
                "referenceOne" => "",
                "volumetricWeight" => "",
                "chargeableWeight" => "",
                "referenceTwo" => "",
                "vat" => "",
                "hsCode" => "",
                // step four
                "paymentMethod" => "required",
                "transactionID" => "",
                "shipmentType" => "",
                "ServiceLevel" => "",
                "packages" => "",
                "packageSummary" => ""
            ]);
        }

        // init packages and summary
        $packageSummary = json_decode($request->packageSummary)[0];
        $packages = json_decode($request->packages);
        // dd($request, $authUser,$packages, $packageSummary);
        // dd($request->serviceType, $packageSummary, $packages);

        try {
            $shipinfoID = Str::uuid();

            DB::transaction(function () use ($request, $authUser, $packages, $packageSummary, $shipinfoID) {

                //* create shipment
                $fitExpressShipmentInfor = new FIT_ExpressShipmentInfo();
                $fitExpressShipmentInfor->Id = $shipinfoID;
                $fitExpressShipmentInfor->OfficeCode = $authUser->OfficeCode;
                $fitExpressShipmentInfor->OfficeID = $authUser->OfficeID ?? null;
                $fitExpressShipmentInfor->UPSShipmentNo = $request->waybillno; // $request->shippersAccountNumber;
                $fitExpressShipmentInfor->BillToPartyCode = $request->shippersAccountNumber;
                $fitExpressShipmentInfor->UPSTrackingNo = null; // no tracking number at this point
                // $fitExpressShipmentInfor->ServiceLevel = $request->packageType;
                $fitExpressShipmentInfor->ServiceLevel = $request->ServiceLevel;
                $fitExpressShipmentInfor->PackageType = $request->packageType;
                $fitExpressShipmentInfor->GoodDescription = $request->descriptonOfGoods;
                $fitExpressShipmentInfor->TotalPackages = $packageSummary->totalPackages;
                $fitExpressShipmentInfor->PaymentTerms = $request->paymentTerms;
                $fitExpressShipmentInfor->PaymentTermsName = $request->paymentTermsName;
                // $fitExpressShipmentInfor->DocumentType = $packageSummary->docType[0];
                if (Auth::user()->userProfile->AccountType === 'CUSTOMER') {
                    $fitExpressShipmentInfor->DocumentType = 'ExpSaver';
                } else {
                    if ($request->serviceType === "Export") {
                        $fitExpressShipmentInfor->DocumentType = $packageSummary->docType;
                    } else if ($request->serviceType === "Import") {
                        $fitExpressShipmentInfor->DocumentType = 'ExpSaver';
                    } else {
                        $fitExpressShipmentInfor->DocumentType = $packageSummary->docType;
                    }
                }
                $fitExpressShipmentInfor->TotalGrossWeight = (float) $packageSummary->totalPackageWeight;
                $fitExpressShipmentInfor->TotalVolumeWeight = (float) $packageSummary->totalVolumeWeight;
                $fitExpressShipmentInfor->TotalVolume = (float) $packageSummary->totalVolume;
                $fitExpressShipmentInfor->TotalChgWeight = (float) $packageSummary->totalChargeableWeight;
                $fitExpressShipmentInfor->TotalDeclaredValue = (float) $packageSummary->totalDeclaredValue;
                $fitExpressShipmentInfor->TotalDeclaredValueCurr = $request->declaredValueForCarriageCurr;
                $fitExpressShipmentInfor->ShipmentReferenceNo1 = $request->referenceOne;
                $fitExpressShipmentInfor->ShipmentReferenceNo2 = $request->referenceTwo;
                $fitExpressShipmentInfor->IsInsured = $packageSummary->isInsured;
                $fitExpressShipmentInfor->ShipmentStatus = 'Pending';
                $fitExpressShipmentInfor->ProcessingStatus = 'Pending';
                $fitExpressShipmentInfor->ServiceType = ($request->serviceType == 'ExportManual') ? 'Export' : $request->serviceType;
                $fitExpressShipmentInfor->CreatedBy = $authUser->full_name;
                $fitExpressShipmentInfor->LastModifiedBy = $authUser->full_name;
                $fitExpressShipmentInfor->IsSurchargeApplicable = 0;
                $fitExpressShipmentInfor->SurchargeType = 'RAS';

                // dd($fitExpressShipmentInfor);
                // multiple products
                foreach ($packages as $package) {

                    // Check if chargeable weight is more than 68
                    if ((float) ($package->chargeableWeight) > 68) {
                        $fitExpressShipmentInfor->ServiceLevel = 'INTERNATIONAL_ECONOMY_FREIGHT';
                    }

                    $fitExpressProductDetails = new FIT_ExpressProductDetail();
                    $fitExpressProductDetails->Id = Str::uuid();
                    $fitExpressProductDetails->ExpressShipmentInfoID = $fitExpressShipmentInfor->Id;
                    $fitExpressProductDetails->ProductCode = 'general';
                    $fitExpressProductDetails->Description = $package->Description ?? $request->descriptonOfGoods; // From Request
                    $fitExpressProductDetails->PackageType = $package->packageType;
                    $fitExpressProductDetails->PackageName = preg_replace('/\s+/', ' ', $package->packageName);
                    $fitExpressProductDetails->Packages = 1;
                    $fitExpressProductDetails->UOMDimensions = 'CM'; //FIXME: always CM
                    $fitExpressProductDetails->UOMWeight = 'KG'; //FIXME: always KG
                    $fitExpressProductDetails->GrossWeight = (float) ($package->packageWeight); //FIXME: remove
                    $fitExpressProductDetails->Length = (float) ($package->packageLength);
                    $fitExpressProductDetails->Width = (float) ($package->packageWidth);
                    $fitExpressProductDetails->Height = (float) ($package->packageHeight);
                    $fitExpressProductDetails->Volume = (float) ($package->packageVolume); //FIXME: get package volume
                    $fitExpressProductDetails->VolumeWeight = isset($package->packageVolumeWeight) ? (float) ($package->packageVolumeWeight) : (float) $package->volumetricWeight; //FIXME: change to package volume
                    $fitExpressProductDetails->ChgWeight = (float) ($package->chargeableWeight);
                    $fitExpressProductDetails->DeclaredValue = (float) ($package->declaredValueForCarriage);
                    $fitExpressProductDetails->ProductBarcodeIndicator = $package->barcodeIndicator;
                    $fitExpressProductDetails->ProductInsuranceRequired = $package->isInsured;
                    $fitExpressProductDetails->ProductReferenceNo1 = $package->referenceOne;
                    $fitExpressProductDetails->ProductReferenceNo2 = $package->referenceTwo;
                    $fitExpressProductDetails->HSCode = $package->hsCode;
                    $fitExpressProductDetails->DeclaredValueCurr = $request->declaredValueForCarriageCurr; //FIXME: Get from request
                    $fitExpressProductDetails->IsUpsExpressEnvelope = 0; //TODO: support implementation
                    $fitExpressProductDetails->IsAllPackageofSameSize = 0; //TODO: support implementation
                    $fitExpressProductDetails->IsOnlyDocuments = 0; //TODO: support implementation
                    $fitExpressProductDetails->CreatedBy = $authUser->full_name;
                    $fitExpressProductDetails->LastModifiedBy = $authUser->full_name;
                    $fitExpressProductDetails->save();
                }

                $fitExpressPartyFromDetails = new FIT_ExpressPartyDetail();
                $fitExpressPartyFromDetails->Id = Str::uuid();
                $fitExpressPartyFromDetails->ExpressShipmentInfoID = $fitExpressShipmentInfor->Id;
                // $fitExpressPartyFromDetails->PartyType = 'shipFrom';
                // Check if serviceType is "Import"
                if ($request->serviceType === "Import") {
                    // Set PartyType to "ShipTo" if service type is Import
                    $fitExpressPartyFromDetails->PartyType = 'shipTo';
                } else {
                    // Default to "ShipFrom" otherwise
                    $fitExpressPartyFromDetails->PartyType = 'shipFrom';
                }

                $fitExpressPartyFromDetails->UPSCode = $request->shippersAccountNumber;
                $fitExpressPartyFromDetails->UPSAccountNumber = $request->shippersAccountNumber;
                $fitExpressPartyFromDetails->UPSID = str::uuid(); //TODO: get the right id
                $fitExpressPartyFromDetails->CompanyName = $request->shipFromName;
                $fitExpressPartyFromDetails->VATNumber = $request->shippersVATNo;
                $fitExpressPartyFromDetails->ShipFromAttentionName = $request->shipFromAttentionName;
                $fitExpressPartyFromDetails->AddressLine1 = $request->shipFromAddressLineOne;
                $fitExpressPartyFromDetails->AddressLine2 = $request->shipFromAddressLineTwo;
                $fitExpressPartyFromDetails->City = $request->shipFromCity;
                $fitExpressPartyFromDetails->Province = $request->shipFromProvinceState;
                $fitExpressPartyFromDetails->ProvinceCode = $request->shipFromProvinceStateCode;
                $fitExpressPartyFromDetails->ProvinceID = $request->shipFromProvinceStateID ?? null;
                $fitExpressPartyFromDetails->PinCode = $request->shipFromPostalZipCode;
                $fitExpressPartyFromDetails->Country = $request->shipFromCountryOrTerritory;
                $fitExpressPartyFromDetails->CountryCode = $request->shipFromCountryCode;
                $fitExpressPartyFromDetails->CountryID = $request->shipFromCountryId;
                $fitExpressPartyFromDetails->PortName = $request->shipFromPOL;
                $fitExpressPartyFromDetails->PortCode = $request->shipFromPOLCode;
                $fitExpressPartyFromDetails->PortID = $request->shipFromPOLId;
                $fitExpressPartyFromDetails->ContactPerson = $request->shipFromAttentionName;
                $fitExpressPartyFromDetails->ContactPhoneNo = $request->shipFromPhoneNumber;
                $fitExpressPartyFromDetails->ContactPhoneNoCode = $request->shipFromPhoneNumberCode;
                $fitExpressPartyFromDetails->ContractEmailID = $request->shipFromEmail;
                $fitExpressPartyFromDetails->ReferenceNo = $request->shipFromPhoneNumber;
                $fitExpressPartyFromDetails->CreatedBy = $authUser->full_name;
                $fitExpressPartyFromDetails->LastModifiedBy = $authUser->full_name;
                $fitExpressPartyFromDetails->save();

                //* create party TO
                $fitExpressPartyToDetails = new FIT_ExpressPartyDetail();
                $fitExpressPartyToDetails->Id = Str::uuid();
                $fitExpressPartyToDetails->ExpressShipmentInfoID = $fitExpressShipmentInfor->Id;
                // $fitExpressPartyToDetails->PartyType = 'shipTo';
                // Check if serviceType is "Import"
                if ($request->serviceType === "Import") {
                    // Set PartyType to "ShipTo" if service type is Import
                    $fitExpressPartyToDetails->PartyType = 'shipFrom';
                } else {
                    // Default to "ShipFrom" otherwise
                    $fitExpressPartyToDetails->PartyType = 'shipTo';
                }
                $fitExpressPartyToDetails->UPSCode = $request->receiversAccountNumber;
                $fitExpressPartyToDetails->UPSAccountNumber = $request->receiversAccountNumber;
                $fitExpressPartyToDetails->UPSID = str::uuid(); //TODO: get the right id
                $fitExpressPartyToDetails->CompanyName = $request->shipToName;
                $fitExpressPartyToDetails->VATNumber = $request->receiversVATNo;
                $fitExpressPartyToDetails->ShipFromAttentionName = $request->shipToAttentionName;
                $fitExpressPartyToDetails->AddressLine1 = $request->shipToAddressLineOne;
                $fitExpressPartyToDetails->AddressLine2 = $request->shipToAddressLineTwo;
                $fitExpressPartyToDetails->City = $request->shipToCity;
                $fitExpressPartyToDetails->Province = $request->shipToProvinceState; //! Need to be passed via request
                $fitExpressPartyToDetails->ProvinceCode = $request->shipToProvinceStateCode; //! Need to be passed via request
                $fitExpressPartyToDetails->ProvinceID = $request->shipToProvinceStateID ?? null; //! Need to be passed via request
                $fitExpressPartyToDetails->PinCode = $request->shipToPostalZipCode;
                $fitExpressPartyToDetails->Country = $request->shipToCountryOrTerritory;
                $fitExpressPartyToDetails->CountryCode = $request->shipToCountryCode;
                $fitExpressPartyToDetails->CountryID = $request->shipToCountryID;
                $fitExpressPartyToDetails->PortName = $request->shipToPOD;
                $fitExpressPartyToDetails->PortCode = $request->shipToPODCode;
                $fitExpressPartyToDetails->PortID = $request->shipToPODId;
                $fitExpressPartyToDetails->ContactPerson = $request->shipToAttentionName;
                $fitExpressPartyToDetails->ContactPhoneNo = $request->shipToPhoneNumber;
                $fitExpressPartyToDetails->ContactPhoneNoCode = $request->shipToPhoneNumberCode;
                $fitExpressPartyToDetails->ContractEmailID = $request->shipToEmail;
                $fitExpressPartyToDetails->ReferenceNo = $request->shipToPhoneNumber;
                $fitExpressPartyToDetails->CreatedBy = $authUser->full_name;
                $fitExpressPartyToDetails->LastModifiedBy = $authUser->full_name;
                $fitExpressPartyToDetails->save();

                $data = [];
                //calculate revenue and cost based on one package then sum it up
                $data['ClientCode'] = $request->shippersAccountNumber;
                $data['OriginCountry'] = str_starts_with($request->serviceType, 'Local') ? $request->shipFromProvinceStateCode : $request->shipFromCountryCode;
                $data['DestCountryCode'] = str_starts_with($request->serviceType, 'Local') ? $request->shipToProvinceStateCode : $request->shipToCountryCode;
                $data['ServiceClass'] = str_starts_with($request->serviceType, 'Local') ? 'ExpSaverO' : $request->serviceClass; //'ExpSaver'; //FIXME: use the totalPackageWeight
                $data['ServiceType'] = (ucfirst($request->serviceType) == 'ExportManual' || ucfirst($request->serviceType) == 'Export') ? 'Export' : 'Local';
                $data['WeightinKG'] = (float) $packageSummary->totalChargeableWeight; //FIXME: use the totalPackageWeight
                $data['DeclaredValue'] = (float) $packageSummary->totalDeclaredValue; //FIXME: total package declare val
                $data['DeclaredValueCurr'] = $request->declaredValueForCarriageCurr; //FIXME: default USD
                $data['ChargeType'] = 'Revenue';
                $data['FreightType'] = 'Prepaid';
                $data['surchargeCheck'] = 0;
                $data['surchargeType'] = ($request->surchargeType) ?? 'RAS';
                $data['InsuranceRequired'] = $packageSummary->isInsured;
                $data['shipmentID'] = null;
                $data['PackageType'] = $request->packageTypeName;

                // Revenue
                // Get the JsonResponse from your method
                $payment_details_response = $this->getFITExpressRate($data);

                // Convert JsonResponse content to array
                $payment_details = json_decode($payment_details_response->getContent(), true);

                // Check if the array is not empty and access the first element's ServiceProviderID
                if (!empty($payment_details) && isset($payment_details[0]['ServiceProviderID'])) {
                    $sp_id = $payment_details[0]['ServiceProviderID'];
                } else {
                    // Handle the case where ServiceProviderID is not present or the array is empty
                    $sp_id = null;
                }
                $sp_id = $request->ServiceProviderID;

                $sp_code = $request->spchangePreferredProviderCode ? $request->spchangePreferredProviderCode : $request->ServiceProviderCode;
                $service_type = $request->serviceType;


                if (!empty($request->spchangePreferredProviderCode) && !empty($request->ServiceProviderID)) {


                    //  save the initial sp
                    FIT_ExpressStatusHistory::create([
                        'Id' => Str::uuid(),
                        'ExpressShipmentID' => $shipinfoID,
                        'Entity' => 'SP_CHANGE',
                        'PreviousStatus' => $sp_code,
                        'PreviousStatusID' => $sp_id,
                        'CurrentStatus' => $request->spchangePreferredProviderCode,
                        'CurrentStatusID' => $request->ServiceProviderID,
                        'ReasonID' => $request->spChangeReasonId,
                        'ReasonDescription' => $request->spChangeReasonCode,
                        'ReasonRemark' => $request->spChangeReason,
                        'CreatedBy' => $authUser->full_name,
                        'LastModifiedBy' => $authUser->full_name,
                    ]);

                    $sp_id = $request->ServiceProviderID;
                    // $sp_code = $request->ServiceProviderCode;
                    $sp_code = $request->spchangePreferredProviderCode ? $request->spchangePreferredProviderCode : $request->ServiceProviderCode;
                } elseif (empty($sp_id) && empty($sp_code) && $service_type === 'Import') {
                    // $sp_id = (string) Str::uuid();

                    $sp_id = $request->ServiceProviderID;
                    // $sp_code = $request->ServiceProviderCode;
                    $sp_code = $request->spchangePreferredProviderCode ? $request->spchangePreferredProviderCode : $request->ServiceProviderCode;
                }

                $fitExpressShipmentInfor->ServiceProviderID = $sp_id;
                $fitExpressShipmentInfor->ServiceProviderCode = $sp_code;
                // dd($fitExpressShipmentInfor);
                $fitExpressShipmentInfor->save();
                // dd($request, $payment_details);
                $new_payment_details = new FIT_ExpressPaymentDetail();
                $new_payment_details->Id = Str::uuid();
                $new_payment_details->ExpressShipmentInfoID = $fitExpressShipmentInfor->Id;
                $new_payment_details->Zone = $payment_details[0]->Zone ?? null;
                $new_payment_details->FRTQty = (float) $request->frt_qty ?? null;
                $new_payment_details->FRTRate = (float) $request->frt_rates ?? null;
                $new_payment_details->FRTAmt = $request->freight ?? null;
                $new_payment_details->FRTDiscountPercentage = null;
                $new_payment_details->FRTDisAmount = null;
                $new_payment_details->FRTBaseAmt = $request->freight_base ?? null;
                $new_payment_details->FSCQty = $request->frt_qty ?? null;
                $new_payment_details->FSCRate = (float) $request->fsc_rates ?? null;
                $new_payment_details->FSCAmt = (float) $request->fsc ?? null;
                $new_payment_details->INSQty = (float) $request->insurance_qty ?? null;
                $new_payment_details->INSRate = (float) $request->insurance_rate ?? null;
                $new_payment_details->INSAmt = (float) $request->insurance ?? null;
                $new_payment_details->BillingCurrencyID = $request->declaredValueForCarriageCurrID;
                $new_payment_details->BillingCurrencyCode = $request->declaredValueForCarriageCurr;
                $new_payment_details->RoundoffBase = (float) $request->roundAmnt ?? null;
                $new_payment_details->PaymentMode = $request->paymentMethod;
                $new_payment_details->VAT = (float) str_replace(',', '', $request->vat) ?? null;
                $new_payment_details->AmtPaid = (float) $request->netAmountPayable;
                $new_payment_details->TransactionCharge = $request->transactionAmount;
                $new_payment_details->NetPayable = $request->netAmountPayable;
                $new_payment_details->RefNo = $request->transactionID;
                $new_payment_details->PaidOn = \Carbon\Carbon::now();
                $new_payment_details->CreatedBy = $authUser->full_name;
                $new_payment_details->save();
            });
        } catch (Exception $e) {
            Log::warning($e->getMessage());
            DB::rollBack();
            Alert::warning('Error', explode('.', $e->getMessage())[0])->persistent(false, true);
            return redirect()->back()->withInput();
        }

        // create shipment authorization
        if (!$authUser->can('create-shipment')) {
            Alert::info('Shipment Alert !', 'Shipment saved ! Though You do not have permission to create shipment on the system. Contact Admin.');
            abort(401);
        }

        try {
            if ($request->hasfile('attachmentNames')) {
                $input_data = $request->only(['attachmentNames', 'attachmentDescription']);
                foreach ($input_data['attachmentNames'] as $i => $file) {
                    $ext = $file->extension();
                    $name = $file->getClientOriginalName();
                    // move file to local
                    $file->move(public_path('documents'), $name);

                    $local_storage_path = public_path('documents') . "\\" . $name;
                    $new_file_name = basename($local_storage_path, '.' . $ext) . '_' . time() . '.' . $ext;
                    // Azure storage path
                    $storage_path = 'KE-UPS/Others/' . $new_file_name;
                    // move files to azure storage
                    Storage::disk('azure')->put($storage_path, file_get_contents($local_storage_path));
                    //*Delete local file
                    File::delete($local_storage_path);
                    // create a new file record
                    $expressDocument = new FIT_ExpressDocument();
                    $expressDocument->Id = Str::uuid();
                    $expressDocument->ExpressShipmentInfoID = $shipinfoID;
                    $expressDocument->DocumentType = 'Other';
                    $expressDocument->Name = $input_data['attachmentDescription'][$i] ?? '';
                    $expressDocument->FilePath = $storage_path;
                    $expressDocument->CreatedBy = $authUser->full_name;
                    $expressDocument->LastModifiedBy = $authUser->full_name;
                    $expressDocument->CreatedOn = Carbon::now();
                    $expressDocument->LastModifiedOn = Carbon::now();
                    $expressDocument->save();
                }
            }
        } catch (Exception $e) {
            Log::warning($e->getMessage());
            Alert::warning($e->getMessage())->persistent(true, false);
            return redirect(URL::signedRoute('shipment.show', [$shipinfoID]));
        }


        // if the user clicked create > create on scm else save
        if ($request->complete) {
            // create local shipment waybill
            $creation = $this->generateFITAWB($shipinfoID, $request->waybillno);

            if (!$creation[0]) {
                Alert::warning($creation[1])->persistent(true, false);
                return redirect(URL::signedRoute('shipment.show', [$shipinfoID]));
            } else {

                $process_shipment = [true, ''];

                if ($request->serviceType != "Local" && $request->serviceType != "LocalD" && ($authUser->can('process-shipment'))) {
                    if ($request->has('submitToServiceProvider')) {
                        $process_shipment = $this->processShipment($shipinfoID, $creation[2]);
                    } else if ($request->serviceType === "Import") {
                        // bypassed submission to sp
                        FIT_ExpressShipmentInfo::where('Id', $shipinfoID)->update([
                            'UPSTrackingNo'    => $request->waybillno,
                            'ShipmentStatus'   => 'Submitted',
                            'ProcessingStatus' => 'Processed',
                            'UPSSubmitDate'    => $request->SubmitionDate ?? Carbon::now(),
                        ]);
                    } else {
                        // bypassed submission to sp
                        FIT_ExpressShipmentInfo::where('Id', $shipinfoID)->update([
                            'UPSTrackingNo'    => "BYPASSED_SP",
                            'ShipmentStatus'   => 'Submitted',
                            'ProcessingStatus' => 'Processed',
                            'UPSSubmitDate'    => $request->SubmitionDate ?? Carbon::now(),
                        ]);
                    }
                } else if ($authUser->can('process-shipment')) {
                    FIT_ExpressShipmentInfo::where('id', $shipinfoID)->update([
                        'UPSTrackingNo'    => uniqid(),
                        'ShipmentStatus'   => 'Submitted',
                        'ProcessingStatus' => 'Processed',
                        'UPSSubmitDate'    => $request->SubmitionDate ?? Carbon::now(),
                        'ZPLFileString'    => '{}',
                    ]);
                    if (($request->serviceType != "Local" && $request->serviceType != "LocalD")) {
                        $this->processDocument([
                            'shipmentID'   => $shipinfoID,
                            'pkgId'        => 'E44C9C93-BD51-4EB8-87AD-AC3FD02CFC85',
                            'description'  => 'AramexAWB',
                            'documentName' => '1Z9W376F0400146576-AWB-label(s).pdf',
                            'documentPath' => 'KE-UPS/AWB/1Z9W376F0400146576-AWB-label(s).pdf',
                            'user'         => $authUser->full_name,
                        ]);
                    }
                }

                // ✅ Only call TCRA if processing succeeded
                if ($process_shipment[0]) {
                    $this->callTcraStatusUpdate((string) $shipinfoID, $authUser->full_name);
                }

                if (!$process_shipment[0]) {
                    Alert::info("Be Informed !!", $process_shipment[1])->persistent(true, false);
                    return redirect(URL::signedRoute('shipment.show', [$shipinfoID]));
                } else {
                    // create a submission
                    FIT_ExpressSubmissionDetail::create([
                        "Id" => Str::uuid(),
                        "Shipper" => $request->shipFromName,
                        "Consignee" => $request->shipToName,
                        "Destination" => $request->shipToCountryOrTerritory,
                        "Origin" => $request->shipFromCountryOrTerritory,
                        "ExpressShipmentInfoID" => $shipinfoID,
                        "ReferenceNo" => $creation[2],
                        "CreatedBy" => $authUser->full_name,
                        "LastModifiedBy" => $authUser->full_name,
                        "SubmissionStatus" => 'Pending_Billing',
                        "CreatedOn" => Carbon::now(),
                        "LastModifiedOn" => Carbon::now(),
                    ]);

                    try {
                        // generate invoice
                        $invoiceShipmentData = [
                            'shipmentID' => $shipinfoID,
                            'ServiceType' => ($request->serviceType == 'ExportManual' || $request->serviceType == 'Export') ? 'Export' : 'Local',
                            'ServiceClass' => (ucfirst($request->serviceType) == 'Local' || ucfirst($request->serviceType) == 'LocalD') ? 'Economy' : $request->serviceClass,
                            'UPSTrackingNo' => $creation[2],
                            'TotalPackages' => $packageSummary->totalPackages,
                            'TotalChgWeight' => (float) $packageSummary->totalChargeableWeight,
                            'UOMWeight' => 'KG',
                            'UOMDimensions' => 'CM',
                            'ShipToCountry' => $request->shipToCountryOrTerritory,
                            'ShipToProvince' => $request->shipToProvinceState,
                            'ShipFromAttentionName' => $request->shipFromAttentionName,
                            'CompanyName' => $request->shipToName,
                            'DocumentType' => $packageSummary->docType,
                            'PaymentMode' => $request->paymentMethod,
                            'RefNo' => $request->transactionID,
                            'NetPayable' => (float) $request->netAmountPayable,
                            'Length' => (float) $request->packageLength,
                            'Width' => (float) $request->packageWidth,
                            'Height' => (float) $request->packageHeight,
                        ];

                        $response = $this->generateCashSale($invoiceShipmentData);
                    } catch (Exception $e) {
                        Log::warning($e->getMessage());

                        Alert::info('Info', 'Generating the receipt ' . $e->getMessage())->persistent(true, false);

                        return redirect(URL::signedRoute('shipment.show', [$shipinfoID]));
                    }

                    if ($response[0]) {
                        $status = false;
                        if ($authUser->can('send-shipper-email')) {
                            $shipmentMailData = [
                                'mailToName' => $request->shipFromAttentionName,
                                'mailTo' => $request->shipFromEmail,
                                'ServiceType' => $invoiceShipmentData['ServiceType'],
                                'ServiceClass' => $invoiceShipmentData['ServiceClass'],
                                'shipmentInfo' => [
                                    'shipmentNo' => $creation[2],
                                    'destCountry' => $request->shipToCountryOrTerritory,
                                    'totalPackages' => $packageSummary->totalPackages,
                                    'chgWeight' => (float) $packageSummary->totalChargeableWeight,
                                ],
                                'paymentDetails' => [
                                    'amountPaid' => $request->netAmountPayable,
                                    'paymentMode' => $request->paymentMethod,
                                    'transactionNo' => $request->transactionID,
                                    'receiptNo' => $response[1],
                                ],
                                'shipToCountry' => $request->shipToCountryOrTerritory,
                            ];
                            //                            dd($shipmentMailData);
                            // Todo: fix mail schedule
                            $status = $this->sendShipperMail($shipmentMailData, true);

                            Alert::success('Shipment Created', 'Shipment Submitted Successfully.')->persistent(true, false);
                            return redirect(URL::signedRoute('shipment.show', [$shipinfoID]));
                        }

                        Log::notice(ucfirst($request->serviceType) . ' Shipment Created in ' . $datetime1->diffInSeconds(Carbon::now()) . ' Seconds ');

                        Alert::success('Shipment submitted sucessfully', 'We will sent you the Receipt and AWB via email shortly')->persistent(true, false);
                        return redirect(URL::signedRoute('shipment.show', [$shipinfoID]));
                    }
                }
            }
        } else {
            if ($request->serviceType === 'Import') {
                FIT_ExpressShipmentInfo::where('Id', $shipinfoID)->update([
                    'UPSShipmentNo' => $request->waybillno,
                    'UPSTrackingNo' => $request->waybillno,
                    'ShipmentStatus' => 'Submitted',
                    'ProcessingStatus' => 'PendingSubmission',
                    'UPSSubmitDate' => $request->SubmitionDate ?? Carbon::now(),
                ]);
                Log::notice(ucfirst($request->serviceType) . ' Shipment Updated in ' . $datetime1->diffInSeconds(Carbon::now()) . ' Seconds ');
                toast()->success('Shipement Saved');
            }
        }
        return redirect()->route('shipment.index');
    }



    private function callTcraStatusUpdate(string $shipmentId, string $submittedBy): void
    {
        try {
            $inputJson = json_encode([
                'FITExpressID'   => $shipmentId,
                'ActivityStatus' => 'Submitted',
                'SubmittedBy'    => $submittedBy,
                'ReasonID'       => null,
                'ReasonRemark'   => null,
            ]);

            $pdo  = DB::connection('sqlsrv')->getPdo();
            $stmt = $pdo->prepare("
            SET NOCOUNT ON;
            DECLARE @OutputJson VARCHAR(2000);
            EXEC dbo.sp_FITExpress_Statusupdate
                @InputJson  = ?,
                @OutputJson = @OutputJson OUTPUT;
            SELECT @OutputJson AS OutputJson;
        ");

            $stmt->execute([$inputJson]);

            $output = null;
            do {
                $rows = $stmt->fetchAll(\PDO::FETCH_OBJ);
                foreach ($rows as $row) {
                    if (isset($row->OutputJson)) {
                        $output = json_decode($row->OutputJson, true);
                        break 2;
                    }
                }
            } while ($stmt->nextRowset());

            Log::info('sp_FITExpress_Statusupdate - Result', [
                'shipment_id' => $shipmentId,
                'status'      => $output['Status'] ?? 'Unknown',
                'remarks'     => $output['Remarks'] ?? [],
            ]);

            if (($output['Status'] ?? '') === 'Failed') {
                Log::warning('sp_FITExpress_Statusupdate - Returned Failed', [
                    'shipment_id' => $shipmentId,
                    'remarks'     => $output['Remarks'] ?? [],
                ]);
                return;
            }

            // Push to TCRA immediately after Submitted
            $this->tcraService->pushSingleShipment($shipmentId);
        } catch (\Exception $e) {
            Log::error('sp_FITExpress_Statusupdate - Exception', [
                'shipment_id' => $shipmentId,
                'error'       => $e->getMessage(),
            ]);
            // Swallowed — TCRA failure must not roll back shipment creation
        }
    }



    public function getFITExpressRate($data = [], $calc = false)
    {
        $user = Auth::user();

        // Log everything being received
        Log::info('=== FIT Express Rate Called ===', [
            'method' => \request()->method(),
            'is_ajax' => \request()->ajax(),
            'calc' => $calc,
            'request_all' => \request()->all(),
            'data_array' => $data,
            'user_office_id' => $user->OfficeID
        ]);

        if (\request()->method() == 'GET' && \request()->ajax() && !$calc) {
            $params = [
                'ClientCode' => \request()->ClientCode,
                'OriginCountry' => \request()->OriginCountry,
                'DestCountryCode' => \request()->DestCountryCode,
                'ServiceType' => \request()->ServiceType,
                'WeightinKG' => \request()->WeightinKG,
                'DeclaredValue' => \request()->InsuranceRequired ? \request()->DeclaredValue : 0,
                'DeclaredValueCurr' => \request()->DeclaredValueCurr,
                'ChargeType' => \request()->ChargeType,
                'FreightType' => \request()->FreightType,
                'OfficeID' => $user->OfficeID,
                'PackageType' => \request()->PackageType
            ];
        } else {
            $params = [
                'ClientCode' => $data['ClientCode'],
                'OriginCountry' => $data['OriginCountry'],
                'DestCountryCode' => $data['DestCountryCode'],
                'ServiceType' => $data['ServiceType'],
                'WeightinKG' => $data['WeightinKG'],
                'DeclaredValue' => $data['InsuranceRequired'] ? $data['DeclaredValue'] : 0,
                'DeclaredValueCurr' => $data['DeclaredValueCurr'],
                'ChargeType' => $data['ChargeType'],
                'FreightType' => $data['FreightType'],
                'OfficeID' => $user->OfficeID,
                'PackageType' => $data['PackageType']
            ];
        }

        // Override OfficeID based on OriginCountry
        $officeMap = [
            'KE' => '3392D0A1-6882-4060-8F3E-AB4400A46C57',
            'TZ' => 'C74E2E59-0579-466B-85CF-AF9B00A0A707',
            // Add other countries and OfficeIDs as needed
        ];

        $params['OfficeID'] = $officeMap[$params['OriginCountry']] ?? $user->OfficeID;

        // Log final params
        Log::info('Final params before execution', $params);

        // Use positional parameters instead of named parameters
        $sql = "
    SET NOCOUNT ON;
    EXEC [dbo].[Get_ServiceProviderRates]
        @ClientCode = ?,
        @OriginCountry = ?,
        @DestCountryCode = ?,
        @ServiceType = ?,
        @WeightinKG = ?,
        @DeclaredValue = ?,
        @DeclaredValueCurr = ?,
        @ChargeType = ?,
        @FreightType = ?,
        @OfficeID = ?,
        @PackageType = ?;
    ";

        try {
            // Execute the SQL query with positional parameter binding
            $response = DB::select($sql, [
                $params['ClientCode'],           // 1
                $params['OriginCountry'],        // 2
                $params['DestCountryCode'],      // 3
                $params['ServiceType'],          // 4
                $params['WeightinKG'],           // 5
                $params['DeclaredValue'],        // 6
                $params['DeclaredValueCurr'],    // 7
                $params['ChargeType'],           // 8
                $params['FreightType'],          // 9
                $params['OfficeID'],             // 10
                $params['PackageType']           // 11
            ]);

            Log::info('Get_ServiceProviderRates Success', [
                'params' => $params,
                'result_count' => count($response)
            ]);

            return response()->json($response);
        } catch (\Exception $e) {
            // Log the full error with parameters
            Log::error('Get_ServiceProviderRates Failed', [
                'error_message' => $e->getMessage(),
                'error_code' => $e->getCode(),
                'params' => $params,
                'sql' => $sql,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // Function to return service providers as JSON
    public function getServiceProviders()
    {
        // Fetch all service providers
        $serviceProviders = ServiceProviders::all();

        // Return data as JSON
        return response()->json($serviceProviders);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create($serviceType)
    {
        try {
            $waybillNo = \request()->get('waybillno');
            $user = Auth::user();

            // user authorization
            if (!$user->can('create-shipment')) {
                abort(403);
            }

            // shipment configuration
            $shipmentConfig = [
                'ServiceType' => $serviceType,
                'waybillNo' => $waybillNo
            ];

            // Get User office id
            $SCMOfficeID = DB::table('Cust_office')
                ->where('ID', $user->OfficeID)
                ->pluck('SCMOfficeID');

            // Get all countries
            $countries = Cache::remember('countries', 1440, function () {
                return DB::select('SET NOCOUNT ON;
                        Declare @Filter as Varchar(50)
                        Exec sp_CountryList @Filter = ?', ['']);
            });

            // Get all local locations
            $localLocations = [];
            if ($serviceType != 'Export') {
                $serviceType = 'Local';
                $localLocations = Cache::remember('localLocations', 1440, function () {
                    return DB::select('SET NOCOUNT ON;
                    Declare @Filter as Varchar(50)
                    Exec sp_LocalLocationList @Filter = ?', ['']);
                });
            }
            // dd($user->OfficeID);
            // Get shipper's country
            $shipperCountry = DB::select('SET NOCOUNT ON;
                    Declare @OfficeID as Varchar(50)
                    Exec sp_BaseOfficeCountry @OfficeID = ?', [$user->OfficeID])[0];

            // Get user's set country currencies
            $currencies = $this->getCurrencyList($SCMOfficeID[0]);

            $currency = DB::select("SET NOCOUNT ON; EXEC [dbo].[sp_BaseOfficeCurrency] @OfficeID = ?", [$user->OfficeID]);

            $process = ($user->userprofile->AccountType == 'CUSTOMER') ? 0 : 1;

            $serviceProviderList = DB::select(DB::raw("Select * from Cust_ServiceProvider as CS where charindex(:serviceType, ServiceType) > 0"), ['serviceType' => $serviceType]);

            $spChangeMaster = Cust_ReasonMaster::where('Type', 'FITEXPRESS')->get();

            return view(
                'shipment.create-shipment',
                compact(
                    'spChangeMaster',
                    'serviceProviderList',
                    'process',
                    'localLocations',
                    'currency',
                    'countries',
                    'user',
                    'currencies',
                    'shipperCountry',
                    'shipmentConfig'
                )
            );
        } catch (\Exception $e) {
            // Log the exception (optional)
            \Log::error('Error creating shipment: ' . $e->getMessage());

            // Return a fallback view with an error message
            return view('errors.minimal', ['message' => 'Something went wrong. Please contact the admin.']);
        }
    }

    public function getCurrencyList($var = null)
    {
        $query = '';
        if (\request()->ajax()) {
            $query = \request()['query'];
        } else {
            $query = $var;
        }

        //validate empty
        if (!empty($query)) {
            $response = DB::select('SET NOCOUNT ON;
                Declare
                @OfficeID as Uniqueidentifier,
                @Filter as Varchar(50)
                    Exec [dbo].[sp_CurrencyList]
                @OfficeID = ?,
                @Filter = ?', [$query, '']);
        } else {
            $response = [];
        }

        return $response;
    }

    public function generateFITAWB($shipmentID, $waybillno)
    {

        $shipment = FIT_ExpressShipmentInfo::join('FIT_ExpressPartyDetails AS SF', function ($shipFromJoin) {
            $shipFromJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'SF.ExpressShipmentInfoID');
            $shipFromJoin->where('SF.PartyType', '=', 'shipFrom');
        })->join('FIT_ExpressPartyDetails AS ST', function ($shipToJoin) {
            $shipToJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'ST.ExpressShipmentInfoID');
            $shipToJoin->where('ST.PartyType', '=', 'shipTo');
        })->join('FIT_ExpressPaymentDetails AS PD', function ($paymentDetailsJoin) {
            $paymentDetailsJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'PD.ExpressShipmentInfoID');
        })->join('FIT_ExpressProductDetails AS PRD', function ($productDetailsJoin) {
            $productDetailsJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'PRD.ExpressShipmentInfoID');
        })
            ->where('FIT_ExpressShipmentInfo.Id', $shipmentID)
            ->whereNull('FIT_ExpressShipmentInfo.DeletedOn')
            ->where('FIT_ExpressShipmentInfo.IsDeleted', 0)
            ->where('FIT_ExpressShipmentInfo.IsActive', 1)
            ->whereNull('PRD.DeletedOn')
            ->where('PRD.IsDeleted', 0)
            ->where('PRD.IsActive', 1)
            ->select([
                'FIT_ExpressShipmentInfo.ShipmentReferenceNo1 as ShipmentReferenceNo1',
                'FIT_ExpressShipmentInfo.UPSShipmentNo as UPSShipmentNo',
                'FIT_ExpressShipmentInfo.ShipmentReferenceNo2 as ShipmentReferenceNo2',
                'FIT_ExpressShipmentInfo.GoodDescription as GoodsDescription',
                'FIT_ExpressShipmentInfo.TotalPackages as TotalPackages',
                'FIT_ExpressShipmentInfo.TotalChgWeight as TotalChgWeight',
                'FIT_ExpressShipmentInfo.BillToPartyCode as BillParty',
                'FIT_ExpressShipmentInfo.TotalDeclaredValueCurr as DeclaredValueCurr',
                'FIT_ExpressShipmentInfo.TotalDeclaredValue as DeclaredValue',
                'FIT_ExpressShipmentInfo.IsInsured as IsInsured',
                'FIT_ExpressShipmentInfo.ServiceLevel as ServiceLevel',
                'FIT_ExpressShipmentInfo.ServiceType as ServiceType',
                'SF.CompanyName           AS ShipFromCompanyName',
                // 'SF.CompanyName           AS ShipFromCompanyName',
                'SF.ShipFromAttentionName AS ShipFromAttentionName',
                'SF.AddressLine1          AS ShipFromAddressLine1',
                'SF.AddressLine2          AS ShipFromAddressLine2',
                'SF.PinCode               AS ShipFromPinCode',
                'SF.City                  AS ShipFromCity',
                'SF.Province          AS ShipFromProvince',
                'SF.ProvinceCode          AS ShipFromProvinceCode',
                'SF.CountryCode           AS ShipFromCountryCode',
                'SF.Country           AS ShipFromCountry',
                'SF.ContractEmailID       AS ShipFromContractEmailID',
                'SF.ContactPhoneNoCode    AS ShipFromContactPhoneNoCode',
                'SF.ContactPhoneNo        AS ShipFromContactPhoneNo',
                'ST.CompanyName           AS ShipToCompanyName',
                // 'ST.CompanyName           AS ShipToCompanyName',
                'ST.ShipFromAttentionName AS ShipToAttentionName',
                'ST.AddressLine1          AS ShipToAddressLine1',
                'ST.AddressLine2          AS ShipToAddressLine2',
                'ST.PinCode               AS ShipToPinCode',
                'ST.City                  AS ShipToCity',
                'ST.Province          AS ShipToProvince',
                'ST.ProvinceCode          AS ShipToProvinceCode',
                'ST.Country           AS ShipToCountry',
                'ST.CountryCode           AS ShipToCountryCode',
                'ST.ContractEmailID       AS ShipToContractEmailID',
                'ST.ContactPhoneNoCode    AS ShipToContactPhoneNoCode',
                'ST.ContactPhoneNo        AS ShipToContactPhoneNo',
                'ST.UPSAccountNumber        AS ShipToUpsAccountNumber',
                'ST.VATNumber               AS VATNumber',

                'PD.PaymentMode                 AS PaymentMode',
                'PD.NetPayable                  AS NetPayable',
                'PD.RefNo                   AS RefNo',
                'FIT_ExpressShipmentInfo.DocumentType   AS DocumentType',
            ])->first();
        // dd($shipment);
        // create new PDF document
        $pdf = new TCPDF('L', PDF_UNIT, 'A5', true, 'UTF-8', false);

        // set document information
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('Freight In Time');
        $pdf->SetTitle('Shipment AWB');
        $pdf->SetSubject('Air Waybill');
        $pdf->SetKeywords('Freight, Shipment, Shipping, AWB, Airwaybill');

        // remove default header/footer
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->setFontSubsetting(false);
        // set default monospaced font
        // $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        $pdf->SetMargins(3, 2, 2, false);

        // set image scale factor
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

        // set font
        $pdf->SetFont('times', '', 9);
        $pdf->SetAutoPageBreak(False, 0);
        // add a page
        $pdf->AddPage();

        // $style = array(
        //     'position' => 'C',
        //     'align' => '',
        //     'stretch' => true,
        //     'fitwidth' => true,
        //     'cellfitalign' => '',
        //     'border' => false,
        //     'hpadding' => 'auto',
        //     'vpadding' => 'auto',
        //     'fgcolor' => array(0, 0, 0),
        //     'bgcolor' => array(),
        //     //247, 249, 250
        //     'text' => true,
        //     'font' => 'helvetica',
        //     'fontsize' => 8,
        //     'stretchtext' => 4
        // );
        // $sl_arr = explode('_', $shipment->ServiceLevel);
        // $service_class = in_array('ECONOMY', $sl_arr) ? 'ECONOMY' : 'PRIORITY';
        // //dd($shipment, $service_class);

        // $awb_number = (($waybillno == NULL) && ($shipment->UPSShipmentNo == "")) ? $shipment->localTrackingNo() : ($shipment->UPSShipmentNo ?? $waybillno);
        // $service_type = $shipment->ServiceType == 'LocalD' ? 'Local' : $shipment->ServiceType;

        // $params = $pdf->serializeTCPDFtagParameters([$awb_number, "C93", 65, 1, '', '', '', $style, "N"]);

        $sl_arr = explode('_', $shipment->ServiceLevel);
        $service_class = in_array('ECONOMY', $sl_arr) ? 'ECONOMY' : 'PRIORITY';

        $awb_number = (($waybillno == NULL) && ($shipment->UPSShipmentNo == ""))
            ? $shipment->localTrackingNo()
            : ($shipment->UPSShipmentNo ?? $waybillno);

        $service_type = $shipment->ServiceType == 'LocalD' ? 'Local' : $shipment->ServiceType;

        // ==================== BARCODE STYLE ====================
        $style = array(
            'border' => false,
            'vpadding' => 'auto',
            'hpadding' => 'auto',
            'fgcolor' => array(0, 0, 0),
            'bgcolor' => false,
            'text' => true,
            'font' => 'helvetica',
            'fontsize' => 8,
            'stretchtext' => 0
        );




        // =================================================================
        $html = '
        <table style="font-size:10px; padding-top:10px; width:100%;">
            <tr>
                <td>
                    <img src="/images/logo2.jpg" alt="" style="width: 80px; height:65px;">
                </td>
                <td style="width: 15px;">
                </td>
                <td style="width: 135px; text-align: right;">
                    <span style="font-size:14px;"><strong>AirWay Bill</strong></span> <br>
                    Track your shipment online on <br>
                    www.freightintime.com <br>
                </td>
                <td style="width: 90px;">
                    <table style="height:6%">
                        <tr>
                            <td style="background-color:#7992cc; text-align: center;">
                                <span style="color:#000000;">ORG. STN</span>
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center; font-size:24px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black;">
                            ' . $shipment->ShipFromCountryCode . '
                            </td>
                        </tr>
                    </table>
                </td>
                <td style="width: 90px;">
                    <table>
                        <tr>
                            <td style="background-color:#7992cc; text-align: center;">
                                <span style="color:#000000;">DEST. STN</span>
                            </td>
                        </tr>

                        <tr>
                            <td  style="text-align: center; font-size:24px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black;">
                                ' . $shipment->ShipToCountryCode . '
                            </td>
                        </tr>
                    </table>
                </td>
                <td style="width: 15px;">
                </td>

            </tr>
        </table>
        &nbsp;
        ';

        $html .=
            '
            <table style="font-size:10px; padding-bottom:10px;">
            <tr>
                <td style="font-size:12px;">
                    <table>
                        <tr>
                            <td>
                                <table>
                                    <tr>
                                        <td>
                                            <table>
                                                <tr>
                                                    <td style="background-color:#7992cc; text-align: left;">
                                                        <span style="color:#000000; font-size:11px;"> 1. FROM (SENDER) </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td>Acc No.: <span style="color:#606060;">' . $shipment->BillParty . '</span> </td>
                                                                <td>Ref: <span style="color:#606060;"></span> </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td>Contact Person: <span style="color:#606060;">' . $shipment->ShipFromAttentionName . '</span> </td>
                                                                <td>Phone: <span style="color:#606060;">' . $shipment->ShipFromContactPhoneNo . '</span> </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td>ID/Passport No.: <span style="color:#606060;">' . $shipment->ShipFromContractEmailID . '</span> </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td>Company: <span style="color:#606060;">' . $shipment->ShipFromCompanyName . '</span></td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td><span style="color:#606060;">' . $shipment->ShipFromAddressLine1 . '</span></td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td><span style="color:#606060;">' . $shipment->ShipFromAddressLine2 . '</span></td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td>City: <span style="color:#606060;">' . $shipment->ShipFromCity . '</span> </td>
                                                                <td>Province: <span style="color:#606060;">' . ucwords(strtolower($shipment->ShipFromProvince)) . '</span> </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black; border-bottom: 1px solid black;  padding-bottom: 5px;">
                                                        <table>
                                                            <tr>
                                                                <td>Country: <span style="color:#606060;">' . $shipment->ShipFromCountry . '</span> </td>
                                                                <td>Postal: <span style="color:#606060;">' . $shipment->ShipFromPinCode . '</span> </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                                &nbsp;
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <table>
                                    <tr>
                                        <td>
                                            <table>
                                                <tr>
                                                    <td style="background-color:#7992cc; text-align: left;">
                                                        <span style="color:#000000; font-size:11px;"> 2. TO (RECEIVER) </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td>Acc No.: <span style="color:#606060;">' . $shipment->ShipToUpsAccountNumber . '</span> </td>
                                                                <td>Ref: <span style="color:#606060;"></span> </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td>Consignee: <span style="color:#606060;">' . $shipment->ShipToAttentionName . '</span> </td>
                                                                <td>Phone: <span style="color:#606060;">' . $shipment->ShipToContactPhoneNo . '</span> </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td>Tax ID: <span style="color:#606060;">' . $shipment->VATNumber . '</span> </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td>Company: <span style="color:#606060;">' . $shipment->ShipToCompanyName . '</span> </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td><span style="color:#606060;">' . $shipment->ShipToAddressLine1 . '</span></td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td><span style="color:#606060;">' . $shipment->ShipToAddressLine2 . '</span></td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td>City: <span style="color:#606060;">' . $shipment->ShipToCity . '</span> </td>
                                                                <td>Province: <span style="color:#606060;">' . ucwords(strtolower($shipment->ShipToProvince)) . '</span> </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black; border-bottom: 1px solid black; padding-bottom: 5px;">
                                                        <table>
                                                            <tr>
                                                                <td>Country: <span style="color:#606060;">' . $shipment->ShipToCountry . '</span> </td>
                                                                <td>Postal: <span style="color:#606060;">' . $shipment->ShipToPinCode . '</span> </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                                &nbsp;
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <table>
                                    <tr>
                                        <td>
                                            <table>
                                                <tr>
                                                    <td style="background-color:#7992cc; height:4%; text-align: left;">
                                                        <span style="color:#000000; font-size:11px;">3. SENDERS SIGNATURE AND AUTHORIZATION</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td>
                                                                    <span style="font-size:8px;">/We agree that FiT Express’ standard Conditions of Carriage apply to this shipment and limit FiT Express’ liability. The Warsaw convention may also apply (see reverse)<br> </span>
                                                                    <span style="font-size:8px;">/We understand that FiT Express does not transport cash or dangerous goods (see reverse). </span>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 60%; border-left: 1px solid black;">
                                                        <span style="font-size:10px;">Senders signature: </span>
                                                    </td>
                                                    <td style="width: 20%;">
                                                        <span style="font-size:8px;">Date:</span>
                                                    </td>
                                                    <td style="width: 20%; border-right: 1px solid black;">
                                                        <span style="font-size:8px;">Time:</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 60%; border-left: 1px solid black;  border-bottom: 1px solid black;">
                                                        <span style="font-size:10px;">FitExpress signature: </span>
                                                    </td>
                                                    <td style="width: 20%; border-bottom: 1px solid black;">
                                                        <span style="font-size:8px;">Date:</span>
                                                    </td>
                                                    <td style="width: 20%; border-right: 1px solid black; border-bottom: 1px solid black;">
                                                        <span style="font-size:8px;">Time:</span>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                                &nbsp;
                            </td>
                        </tr>

                    </table>
                </td>
                <td style="font-size:12px;">
                    <table>
                        <tr>
                            <td>
                                <table style="padding-bottom:5px;">
                                    <tr>
                                        <td>
                                            <table>
                                                <tr>
                                                    <td style="background-color:#7992cc; height:4%; text-align: left;">
                                                        <span style="color:#000000; font-size:12px;"> 4. SHIPMENT INFORMATION </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td>Total Packages: <span style="color:#606060;">' . $shipment->TotalPackages . '</span></td>
                                                                <td>Dimensions: <span style="color:#606060;"></span></td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td>Total Weight: <span style="color:#606060;">' . number_format($shipment->TotalChgWeight, 2) . '</span></td>
                                                                <td>Chargeable Weight: <span style="color:#606060;">' . number_format($shipment->TotalChgWeight, 2) . '</span> </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td>Description: <span style="color:#606060;">' . $shipment->GoodsDescription . '</span></td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black; border-bottom: 1px solid black; padding-bottom:5px;">
                                                        <table>
                                                            <tr>
                                                                <td>Ref 1: <span style="color:#606060;">' . $shipment->ShipmentReferenceNo1 . '</span></td>
                                                                <td>Ref 2: <span style="color:#606060;">' . $shipment->ShipmentReferenceNo2 . '</span></td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <table style="padding-bottom:5px;">
                                    <tr>
                                        <td>
                                            <table>
                                                <tr>
                                                    <td style="background-color:#7992cc; height:4%; text-align: left;">
                                                        <span style="color:#000000; font-size:10px;"> 5. PACKAGING </span>
                                                    </td>
                                                    <td style="background-color:#7992cc; height:4%; text-align: left;">
                                                        <span style="color:#000000; font-size:10px;"> 6. SERVICES </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                <input type="checkbox" name="box" value="1" checked="' . ($shipment->DocumentType == 'ExpSaverL' || $shipment->DocumentType == 'ExpSaverLEO' ? "checked" : "") . '" readonly="true" />
                                                                                &nbsp; <span style="font-size:8px;">Letter </span>
                                                                            </td>
                                                                            <td>
                                                                                <input type="checkbox" name="box" value="1" checked="' . ($shipment->DocumentType == 'ExpSaver' ? "" : "") . '" readonly="true" />
                                                                                &nbsp; <span style="font-size:8px;">Document </span>
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </td>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                <input type="checkbox" name="box" value="1" checked="' . ($service_class == 'ECONOMY' ? "" : "checked") . '" readonly="true" />
                                                                                &nbsp; <span style="font-size:8px;">Priority </span>
                                                                            </td>

                                                                            <td>

                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black; border-bottom: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                <input type="checkbox" name="box" value="1" checked="' . ($shipment->DocumentType == 'ExpSaver' || $shipment->DocumentType == 'ExpSaverEO' ? "checked" : "") . '" readonly="true" />
                                                                                &nbsp; <span style="font-size:8px;">Non-Document </span>
                                                                            </td>
                                                                            <td>
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </td>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                <input type="checkbox" name="box" value="1" checked="' . ($service_class == 'ECONOMY' ? "checked" : "") . '" readonly="true" />
                                                                                &nbsp; <span style="font-size:8px;">Economy </span>
                                                                            </td>
                                                                            <td>
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <table style="padding-bottom:5px;">
                                    <tr>
                                        <td>
                                            <table>
                                                <tr>
                                                    <td style="background-color:#7992cc; height:4%; text-align: left;">
                                                        <span style="color:#000000; font-size:10px;"> 7. TRANSPORTATION CHARGES </span>
                                                    </td>
                                                    <td style="background-color:#7992cc; height:4%; text-align: left;">
                                                        <span style="color:#000000; font-size:10px;"> 8. DUTIES AND TAXES </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td>
                                                                    <span style="font-size:7px;">
                                                                        Transport charges to: (Default Sender)
                                                                    </span>
                                                                </td>
                                                                <td>
                                                                    <span style="font-size:7px;">
                                                                        Duty and Tax charges to: (Default Sender)
                                                                    </span>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                <input type="checkbox" name="box" value="1" checked="' . ($shipment->TotalPackages >= '1' ? "checked" : "") . '" readonly="true" />
                                                                                &nbsp; <span style="font-size:8px;">Sender </span>
                                                                            </td>
                                                                            <td>

                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </td>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                <input type="checkbox" name="box" value="1" checked="' . ($shipment->TotalPackages >= '1' ? "checked" : "") . '" readonly="true" />
                                                                                &nbsp; <span style="font-size:8px;">Sender </span>
                                                                            </td>
                                                                            <td>

                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black; border-bottom: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                <input type="checkbox" name="box" value="1" checked="' . ($service_class == 'ECONOMY' ? "" : "") . '" readonly="true" />
                                                                                &nbsp; <span style="font-size:8px;">Receiver </span>
                                                                            </td>
                                                                            <td>

                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </td>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                <input type="checkbox" name="box" value="1" checked="' . ($service_class == 'ECONOMY' ? "" : "") . '" readonly="true" />
                                                                                &nbsp; <span style="font-size:8px;">Receiver </span>
                                                                            </td>

                                                                            <td>

                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <table style="padding-bottom:5px;">
                                    <tr>
                                        <td>
                                            <table>
                                                <tr>
                                                    <td style="background-color:#7992cc; height:4%; text-align: left;">
                                                        <span style="color:#000000; font-size:10px;"> 9. PAYMENT INSURANCE </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td>
                                                                    <span style="font-size:8px;"><b>Mode of Payment</b></span>
                                                                </td>
                                                                <td>
                                                                    <span style="font-size:8px;"><b>Insurance</b></span>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                <input type="checkbox" name="box" value="1" checked="' . ($shipment->PaymentMode == 'Cash' ? 'checked' : '') . '" readonly="true" />
                                                                                &nbsp; <span style="font-size:8px;">Cash </span>
                                                                            </td>
                                                                            <td>
                                                                                <input type="checkbox" name="box" value="1" checked="' . ($shipment->PaymentMode == 'Card' ? 'checked' : '') . '" readonly="true" />
                                                                                &nbsp; <span style="font-size:8px;">Card </span>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>
                                                                                <input type="checkbox" name="box" value="1" checked="' . ($shipment->PaymentMode == 'M-Pesa' ? 'checked' : '') . '" readonly="true" />
                                                                                &nbsp; <span style="font-size:8px;">Mobile Money </span>
                                                                            </td>
                                                                            <td>
                                                                                <input type="checkbox" name="box" value="1" checked="' . ($shipment->PaymentMode == 'Account' ? 'checked' : '') . '" readonly="true" />
                                                                                &nbsp; <span style="font-size:8px;">Cheque </span>
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </td>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td> <span style="font-size:8px;"> Insurance Coverage is available upon senders written request and payment therefore. </span> </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td><span style="font-size:8px;">Do you want Insurance Coverage?</span></td>
                                                                        </tr>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td>
                                                                    <span style="font-size:8px;">Amt Paid:</span>
                                                                    <span style="font-size:10px;">
                                                                         <b>' . ((number_format((float) $shipment->NetPayable, 2) <= 0) ? 'N/A ' : 'KES ' .
                number_format($shipment->NetPayable, 2) . '/-') . ' </b>
                                                                    </span>
                                                                </td>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                <input type="checkbox" name="box" value="1" checked="' . ($shipment->IsInsured ? 'checked' : '') . '" readonly="true" />
                                                                                &nbsp; <span style="font-size:8px;">Yes </span>
                                                                            </td>
                                                                            <td>
                                                                                <input type="checkbox" name="box" value="1" checked="' . ($shipment->IsInsured ? '' : 'checked') . '" readonly="true" />
                                                                                &nbsp; <span style="font-size:8px;">No </span>
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                                <td style="width:100%; border-left: 1px solid black; border-right: 1px solid black; border-bottom: 1px solid black;">
                                                        <table>
                                                            <tr>
                                                                <td>
                                                                    <span style="font-size:8px;">Transaction ID:</span>
                                                                    <span style="font-size:8px;">
                                                                        <b>' . $shipment->RefNo . '</b>
                                                             </span>
                </td>
                <td>
                    <span style="font-size:8px;">Declared Value in ' . $shipment->DeclaredValueCurr . ':</span>
                    <span style="font-size:10px;">
                        <b>' . ((number_format((float) $shipment->DeclaredValue, 2) <= 0) ? 'N/A ' : " $shipment->DeclaredValueCurr " .
                number_format($shipment->DeclaredValue, 2) . '/-') . ' </b>
                    </span>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span style="font-size:8px;">Date Submitted:</span>
                    <span style="font-size:10px;">
                        <b>' . date('d-M-Y') . '</b>
                    </span>
                </td>
            </tr>
            </table>
         </td>
         </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <table style="padding-bottom:5px;">
                                    <tr>
                                        <td>
                                            <table>
                                                <tr>
                                                    <td style="background-color:#7992cc; height:4%; text-align: left;">
                                                        <span style="color:#000000; font-size:10px;"> 10. RECEIVERS SIGNATURE </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 75%; border-left: 1px solid black;">
                                                        <span style="font-size:10px;">Receivers signature: </span>
                                                    </td>
                                                    <td style="width: 25%; border-right: 1px solid black;">
                                                        <span style="font-size:8px;">Date:</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 75%; border-left: 1px solid black; border-bottom: 1px solid black;">
                                                        <span style="font-size:10px;">Name: </span>
                                                    </td>
                                                    <td style="width: 25%; border-right: 1px solid black; border-bottom: 1px solid black;">
                                                        <span style="font-size:8px;">Time:</span>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        ';


        // ==================== GENERATE BARCODE (Top-Right Position) ====================
        Log::info('AWB Barcode - Positioning', ['awb_number' => $awb_number]);

        // output the HTML content first
        $pdf->writeHTML($html, true, false, true, false, '');

        // $pdf->SetXY(145, 8);

        $pdf->write1DBarcode(
            $awb_number,
            'C93',
            145,
            1,
            55,
            23,
            0.4,
            $style,
            'N'
        );

        Log::info('AWB Barcode Debug - AFTER write1DBarcode', [
            'awb_number' => $awb_number,
            'final_x'    => $pdf->GetX(),
            'final_y'    => $pdf->GetY(),
            'page'       => $pdf->getPage(),
        ]);




        // <img src="/images/ups/LOGO_S.gif" alt="">


        $local_awb_file_name = $awb_number . '-AWB-label(s).pdf';
        $local_file_path = storage_path() . '/invoices/' . $local_awb_file_name;
        // Close and output PDF document
        $pdf->Output($local_file_path, 'F');
        //Hard Coded Kenyan KES
        // upload file to azure
        Storage::disk('azure')->put('KE-UPS/AWB/' . $local_awb_file_name, file_get_contents($local_file_path));
        // delete local path
        File::delete($local_file_path);
        Log::notice($awb_number . ' FIT shipment Saved');

        // update shipment info
        FIT_ExpressShipmentInfo::where('Id', $shipmentID)->update([
            'UPSShipmentNo' => $awb_number,
            'LastModifiedBy' => Auth::user()->full_name,
            'ShipmentStatus' => 'Submitted',
            'ProcessingStatus' => 'PendingSubmission',

        ]);

        // update packages
        DB::table('FIT_ExpressProductDetails')->where('ExpressShipmentInfoID', $shipmentID)->update([
            'AWBFilePath' => 'KE-UPS/AWB/' . $local_awb_file_name,
            'PackageTrackingNo' => $awb_number,
            'AWBFileName' => $local_awb_file_name,
            'PackageTrackingNo' => $awb_number
        ]);

        // process document
        $this->processDocument([
            'shipmentID' => $shipmentID,
            'pkgId' => $shipmentID,
            'description' => 'AWB',
            'documentName' => $local_awb_file_name,
            'documentPath' => 'KE-UPS/AWB/' . $local_awb_file_name,
            'user' => Auth::user()->full_name,
        ]);

        return [true, 'FIT AWB Created', $awb_number];
    }

    public function rerunAWB($shipmentId)
    {
        try {
            $shipment = FIT_ExpressShipmentInfo::where('Id', $shipmentId)
                ->whereNull('DeletedOn')
                ->where('IsDeleted', 0)
                ->first();

            if (!$shipment) {
                return response()->json(['error' => 'Shipment not found'], 404);
            }

            // Store current status before rerun
            $currentStatus            = $shipment->ShipmentStatus;
            $currentProcessingStatus  = $shipment->ProcessingStatus;

            Log::info('Rerunning AWB', [
                'shipmentId'        => $shipmentId,
                'awb'               => $shipment->UPSShipmentNo,
                'currentStatus'     => $currentStatus,
                'processingStatus'  => $currentProcessingStatus,
            ]);

            [$success, $message, $awbNumber] = $this->generateFITAWB($shipmentId, $shipment->UPSShipmentNo);

            // Restore original status — generateFITAWB() always overwrites it
            FIT_ExpressShipmentInfo::where('Id', $shipmentId)->update([
                'ShipmentStatus'   => $currentStatus,
                'ProcessingStatus' => $currentProcessingStatus,
            ]);

            Log::info('Status restored after rerun', [
                'shipmentId'       => $shipmentId,
                'restoredStatus'   => $currentStatus,
                'restoredProcessing' => $currentProcessingStatus,
            ]);

            return response()->json([
                'success'            => $success,
                'message'            => $message,
                'awb_number'         => $awbNumber,
                'shipmentId'         => $shipmentId,
                'status_restored_to' => $currentProcessingStatus,
            ]);
        } catch (\Exception $e) {
            Log::error('Rerun AWB failed', [
                'shipmentId' => $shipmentId,
                'error'      => $e->getMessage(),
            ]);

            return response()->json([
                'error'      => $e->getMessage(),
                'shipmentId' => $shipmentId,
            ], 500);
        }
    }



    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param $shipment
     * @return Response
     */
    public function update(Request $request, $shipment)
    {
        // dd($request->all(),$shipment);
        $authUser = Auth::user();

        // Authorization
        if (!$authUser->can('edit-shipment')) {
            abort(401);
        }

        $datetime1 = Carbon::now();
        $packageSummary = [];
        $packages = [];

        if ($request->hasFile('attachmentNames')) {
            //file size
            $maxsize = 5000000; // bytes for 5 mb
            // Allowed Extensions
            $allowedfileExtension = ['pdf', 'jpg', 'jpeg', 'jfif', 'pjpeg', 'pjp', 'png', 'gif', 'bmp', 'tif', 'tiff'];

            foreach ($files = $request->file('attachmentNames') as $key => $file) {
                //check if file is empty
                $extension = $file->getClientOriginalExtension();
                $check = in_array(strtolower($extension), $allowedfileExtension);
                // dd($extension,$check);
                if (!$check) {
                    Alert::error('File Format', 'Only pdf, jpg, jpeg, jfif, pjpeg, pjp, png, gif, bmp, tif, and tiff images are allowed')->persistent(true, false);
                    return redirect()->back()->withInput();
                }
                // dd($file->getSize());
                if ($file->getSize() > $maxsize) {
                    Alert::error('File Size', 'File size should be less than 2MB')->persistent(true, false);
                    return redirect()->back()->withInput();
                }
            }
            foreach (array_slice($request->attachmentDescription, 0, count($request->attachmentDescription) - 1) as $key => $desc) {
                if ($desc == null) {
                    // dd($request->attachmentDescription);
                    Alert::error('Description Error ', 'Attachment Must have a Descritption.')->persistent(true, false);
                    return redirect()->back()->withInput();
                }
            }
        }


        if ($request->complete) {
            $validator = $request->validate([
                // step one
                "shippersAccountNumber" => "",
                "shippersVATNo" => "",
                "shipFromName" => "required|min:1|max:35|string",
                "shipFromAttentionName" => "nullable|max:35|string",
                "shipFromAddressLineOne" => "required|min:1|max:35",
                "shipFromEmail" => "",
                "shipFromAddressLineTwo" => "nullable|max:35",
                "shipFromPhoneNumber" => "required",
                "shipFromPhoneNumberCode" => "",
                "shipFromCountryOrTerritory" => "required|string",
                "shipFromCountryCode" => "required",
                "shipFromCountryId" => "required",
                "shipFromPOL" => "",
                "shipFromPOLCode" => "",
                "shipFromPOLId" => "",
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
                "shipToAddressLineOne" => "required|min:1|max:35",
                "shipToEmail" => "",
                "shipToAddressLineTwo" => "nullable|max:35",
                "shipToPhoneNumber" => "required",
                "shipToPhoneNumberCode" => "",
                "shipToCountryOrTerritory" => "required|string",
                "shipToCountryID" => "required",
                "shipToCountryCode" => "required",
                "shipToPOD" => "",
                "shipToPODCode" => "",
                "shipToPODId" => "",
                "shipToProvinceState" => "",
                "shipToProvinceStateID" => "",
                "shipToProvinceStateCode" => "",
                "shipToCity" => "",
                "shipToPostalZipCode" => "",
                // step three
                "descriptonOfGoods" => "required|string|max:60",
                // "declaredValueForCarriage" => "required",
                // "declaredValueForCarriageCurr" => "required",
                "declaredValueForCarriageCurrID" => "",
                "packageType" => "required",
                "packageTypeName" => "required",
                "packageQuantity" => "",
                "insuranceCheckBox" => "",
                "packageLength" => "nullable",
                "packageWidth" => "nullable",
                "packageHeight" => "nullable",
                "uomDimension" => "",
                "documentType" => "",
                "paymentTerms" => "",
                "paymentTermsName" => "",
                "packageWeight" => "",
                "referenceOne" => "",
                "volumetricWeight" => "",
                "chargeableWeight" => "",
                "referenceTwo" => "",
                "vat" => "",
                "hsCode" => "",
                // step four
                "paymentMethod" => "required",
                "transactionID" => "",
                "shipmentType" => "",
                "ServiceLevel" => "",
            ]);
        }

        $packageSummary = json_decode($request->packageSummary)[0];
        $packages = json_decode($request->packages);
        // dd($request->all(), $packageSummary, $packages);
        try {
            $full_name = $authUser->FirstName . " " . $authUser->LastName;
            DB::beginTransaction();
            // dd($request->ServiceLevel);
            //* update shipment
            FIT_ExpressShipmentInfo::where('Id', $shipment)->update([
                'OfficeCode' => $authUser->OfficeCode,
                'OfficeID' => $authUser->OfficeID,
                'UPSShipmentNo' => $request->waybillno,
                // $request->,
                'BillToPartyCode' => $request->shippersAccountNumber,
                'UPSTrackingNo' => null,
                'ServiceLevel' => $request->ServiceLevel,
                'PackageType' => $request->packageType,
                'GoodDescription' => $request->descriptonOfGoods,
                'TotalPackages' => $packageSummary->totalPackages,

                'PaymentTerms' => $request->paymentTerms,
                'PaymentTermsName' => $request->paymentTermsName,

                'DocumentType' => $packageSummary->docType,
                'TotalGrossWeight' => (float) $packageSummary->totalPackageWeight,
                'TotalVolumeWeight' => (float) $packageSummary->totalVolumeWeight,
                'TotalVolume' => (float) $packageSummary->totalVolume,
                'TotalChgWeight' => (float) $packageSummary->totalChargeableWeight,
                'TotalDeclaredValue' => (float) $packageSummary->totalDeclaredValue,
                'TotalDeclaredValueCurr' => $request->declaredValueForCarriageCurr,
                //FIXME: USD for now
                'ShipmentReferenceNo1' => $request->referenceOne,
                'ShipmentReferenceNo2' => $request->referenceTwo,
                'IsInsured' => $packageSummary->isInsured,
                // 'ShipmentStatus' => 'PendingSubmission',
                // 'ProcessingStatus' => 'PendingSubmission',
                'LastModifiedBy' => $full_name,
                // 'IsSurchargeApplicable' => ($request->surchargeRequired) ? 1 : 0,
                'IsSurchargeApplicable' => 0,
                'SurchargeType' => null, //'RAS',
            ]);

            // delete existing products
            // FIT_ExpressProductDetail::where('ExpressShipmentInfoID', $shipment)->delete();

            //*update product details
            foreach ($packages as $package) {
                if (empty($package->Id)) {
                    $fitExpressProductDetails = new FIT_ExpressProductDetail();
                    $fitExpressProductDetails->Id = Str::uuid();
                    $fitExpressProductDetails->ExpressShipmentInfoID = $shipment;
                    $fitExpressProductDetails->ProductCode = 'general';
                    $fitExpressProductDetails->Description = $package->Description ?? $request->descriptonOfGoods; // From Request
                    $fitExpressProductDetails->PackageType = $package->packageType;
                    $fitExpressProductDetails->PackageName = preg_replace('/\s+/', ' ', $package->packageName);
                    $fitExpressProductDetails->Packages = 1;
                    $fitExpressProductDetails->UOMDimensions = 'CM'; //FIXME: always CM
                    $fitExpressProductDetails->UOMWeight = 'KG'; //FIXME: always KG
                    $fitExpressProductDetails->GrossWeight = (float) ($package->packageWeight); //FIXME: remove
                    $fitExpressProductDetails->Length = (float) ($package->packageLength);
                    $fitExpressProductDetails->Width = (float) ($package->packageWidth);
                    $fitExpressProductDetails->Height = (float) ($package->packageHeight);

                    $fitExpressProductDetails->Volume = (float) ($package->packageVolume); //FIXME: get package volume
                    $fitExpressProductDetails->VolumeWeight = isset($package->packageVolumeWeight) ? (float) ($package->packageVolumeWeight) : (float) $package->volumetricWeight;; //FIXME: change to package volume
                    $fitExpressProductDetails->ChgWeight = (float) ($package->chargeableWeight);
                    $fitExpressProductDetails->DeclaredValue = (float) ($package->declaredValueForCarriage);
                    $fitExpressProductDetails->DeclaredValueCurr = $request->declaredValueForCarriageCurr; //FIXME: Get from request
                    $fitExpressProductDetails->ProductReferenceNo1 = $package->referenceOne;
                    $fitExpressProductDetails->ProductReferenceNo2 = $package->referenceTwo;
                    $fitExpressProductDetails->ProductBarcodeIndicator = $package->barcodeIndicator;
                    $fitExpressProductDetails->ProductInsuranceRequired = $package->isInsured;
                    $fitExpressProductDetails->HSCode = $package->hsCode;
                    $fitExpressProductDetails->IsUpsExpressEnvelope = 0; //TODO: support implementation
                    $fitExpressProductDetails->IsAllPackageofSameSize = 0; //TODO: support implementation
                    $fitExpressProductDetails->IsOnlyDocuments = 0; //TODO: support implementation
                    $fitExpressProductDetails->CreatedBy = $full_name;
                    $fitExpressProductDetails->LastModifiedBy = $full_name;
                    $fitExpressProductDetails->save();
                } else {
                    $fitExpressProductDetails = FIT_ExpressProductDetail::where('Id', $package->Id)->update([
                        // $fitExpressProductDetails->CountryCode = $request->shipFromCountryCode;//! Required on the db
                        'ProductCode' => 'general',
                        // TODO: get the right id
                        'Description' => $package->Description ?? $request->descriptonOfGoods,
                        'PackageType' => $package->packageType,
                        'PackageName' => preg_replace('/\s+/', ' ', $package->packageName),
                        'Packages' => 1,
                        'UOMDimensions' => 'CM',
                        //FIXME: always CM
                        'UOMWeight' => 'KG',
                        //FIXME: always KG
                        'GrossWeight' => (float) ($package->packageWeight),
                        'Length' => (float) ($package->packageLength),
                        'Width' => (float) ($package->packageWidth),
                        'Height' => (float) ($package->packageHeight),
                        'Volume' => (float) ($package->packageVolume),
                        'VolumeWeight' => (float) ($package->volumetricWeight),
                        'ChgWeight' => (float) ($package->chargeableWeight),
                        'DeclaredValue' => (float) ($package->declaredValueForCarriage),
                        'DeclaredValueCurr' => $request->declaredValueForCarriageCurr,
                        //FIXME: Get from request
                        'ProductBarcodeIndicator' => $package->barcodeIndicator,
                        'ProductInsuranceRequired' => $package->isInsured,
                        'ProductReferenceNo1' => $package->referenceOne,
                        'ProductReferenceNo2' => $package->referenceTwo,
                        'IsUpsExpressEnvelope' => 0,
                        'IsAllPackageofSameSize' => 0,
                        'IsOnlyDocuments' => 0,
                        'LastModifiedBy' => $full_name,
                    ]);
                }
            }
            // dd(FIT_ExpressProductDetail::where('ExpressShipmentInfoID', $shipment)->get());
            //* update party FROM
            FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $shipment)
                ->where('PartyType', 'shipFrom')->update([
                    'UPSCode' => $request->shippersAccountNumber,
                    'UPSAccountNumber' => $request->shippersAccountNumber,
                    'UPSID' => str::uuid(),
                    'CompanyName' => $request->shipFromName,
                    'VATNumber' => $request->shippersVATNo,
                    'ShipFromAttentionName' => $request->shipFromAttentionName,
                    'AddressLine1' => $request->shipFromAddressLineOne,
                    'AddressLine2' => $request->shipFromAddressLineTwo,
                    'City' => $request->shipFromCity ?? '',
                    'Province' => $request->shipFromProvinceState ?? '',
                    'ProvinceCode' => $request->shipFromProvinceStateCode ?? '',
                    'ProvinceID' => $request->shipFromProvinceStateID,
                    'PortName' => $request->shipFromPOL,
                    'PortCode' => $request->shipFromPOLCode,
                    'PortID' => $request->shipFromPOLId,
                    'PinCode' => $request->shipFromPostalZipCode,
                    'Country' => $request->shipFromCountryOrTerritory,
                    'CountryCode' => $request->shipFromCountryCode,
                    'CountryID' => $request->shipFromCountryId,
                    'ContactPerson' => $request->shipFromAttentionName,
                    'ContactPhoneNo' => $request->shipFromPhoneNumber,
                    'ContactPhoneNoCode' => $request->shipFromPhoneNumberCode,
                    'ContractEmailID' => $request->shipFromEmail,
                    'ReferenceNo' => $request->shipFromPhoneNumber,
                    'LastModifiedBy' => $full_name,
                ]);

            //* update party TO
            FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $shipment)
                ->where('PartyType', 'shipTo')->update([
                    'UPSCode' => $request->receiversAccountNumber,
                    'UPSAccountNumber' => $request->receiversAccountNumber,
                    'UPSID' => str::uuid(),
                    //TODO: get the right id
                    'CompanyName' => $request->shipToName,
                    'VATNumber' => $request->receiversVATNo,
                    'ShipFromAttentionName' => $request->shipToAttentionName,
                    'AddressLine1' => $request->shipToAddressLineOne,
                    'AddressLine2' => $request->shipToAddressLineTwo,
                    'City' => $request->shipToCity,
                    'Province' => $request->shipToProvinceState,
                    'ProvinceCode' => $request->shipToProvinceStateCode,
                    'ProvinceID' => $request->shipToProvinceStateID,
                    'PortName' => $request->shipToPOD,
                    'PortCode' => $request->shipToPODCode,
                    'PortID' => $request->shipToPODId,
                    'PinCode' => $request->shipToPostalZipCode,
                    'Country' => $request->shipToCountryOrTerritory,
                    'CountryCode' => $request->shipToCountryCode,
                    'CountryID' => $request->shipToCountryID,
                    'ContactPerson' => $request->shipToAttentionName,
                    'ContactPhoneNo' => $request->shipToPhoneNumber,
                    'ContactPhoneNoCode' => $request->shipToPhoneNumberCode,
                    'ContractEmailID' => $request->shipToEmail,
                    'ReferenceNo' => $request->shipToPhoneNumber,
                    'LastModifiedBy' => $full_name,
                ]);
            // dd($request->serviceClass, $request->all());

            $data = [];
            $data['ClientCode'] = $request->shippersAccountNumber;
            $data['OriginCountry'] = (ucfirst($request->serviceType) == 'Local' || ucfirst($request->serviceType) == 'LocalD') ? $request->shipFromProvinceStateCode : $request->shipFromCountryCode;
            $data['DestCountryCode'] = (ucfirst($request->serviceType) == 'Local' || ucfirst($request->serviceType) == 'LocalD') ? $request->shipToProvinceStateCode : $request->shipToCountryCode;
            $data['ServiceClass'] = (ucfirst($request->serviceType) == 'Local' || ucfirst($request->serviceType) == 'LocalD') ? 'ExpSaverO' : $request->serviceClass; //
            // $data['ServiceType'] = (ucfirst($request->serviceType) == 'ExportManual' || ucfirst($request->serviceType) == 'Export') ? 'Export' : 'Local';
            $data['ServiceType'] = (ucfirst($request->serviceType) == 'ExportManual' || ucfirst($request->serviceType) == 'Export')
                ? 'Export'
                : (ucfirst($request->serviceType) == 'Import' ? 'Import' : 'Local');

            $data['WeightinKG'] = (float) $packageSummary->totalChargeableWeight;
            $data['DeclaredValue'] = (float) $packageSummary->totalDeclaredValue;
            $data['DeclaredValueCurr'] = $request->declaredValueForCarriageCurr;
            $data['ChargeType'] = 'Revenue';
            $data['FreightType'] = 'Prepaid';
            $data['InsuranceRequired'] = $packageSummary->isInsured;
            $data['surchargeCheck'] = ($request->surchargeRequired == 'false') ? 0 : 1;
            $data['surchargeType'] = ($request->surchargeType) ?? 'RAS';
            $data['PackageType'] = $request->packageTypeName;

            // dd($data);
            // Revenue
            // Get the JsonResponse from your method
            $payment_details_response = $this->getFITExpressRate($data);

            // Convert JsonResponse content to array
            $payment_details = json_decode($payment_details_response->getContent(), true);



            $sp_id = $request->ServiceProviderID;

            // $sp_code = $request->spchangePreferredProviderCode;

            $sp_code = $request->spchangePreferredProviderCode ? $request->spchangePreferredProviderCode : $request->ServiceProviderCode;
            $service_type = $request->serviceType;

            if (!empty($request->spchangePreferredProviderCode) && !empty($request->ServiceProviderID)) {
                //  save the initial sp
                FIT_ExpressStatusHistory::create([
                    'Id' => Str::uuid(),
                    'ExpressShipmentID' => $shipment,
                    'Entity' => 'SP_CHANGE',
                    'PreviousStatus' => $sp_code,
                    'PreviousStatusID' => $sp_id,
                    'CurrentStatus' => $request->spchangePreferredProviderCode,
                    'CurrentStatusID' => $request->ServiceProviderID,
                    'ReasonID' => $request->spChangeReasonId,
                    'ReasonDescription' => $request->spChangeReasonCode,
                    'ReasonRemark' => $request->spChangeReason,
                    'CreatedBy' => $authUser->full_name,
                    'LastModifiedBy' => $authUser->full_name,
                ]);

                $sp_id = $request->ServiceProviderID;
                // $sp_code = $request->spchangePreferredProviderCode;
                $sp_code = $request->spchangePreferredProviderCode ? $request->spchangePreferredProviderCode : $request->ServiceProviderCode;
            } elseif (empty($sp_id) && empty($sp_code) && $service_type === 'Import') {

                $sp_id = $request->ServiceProviderID;
                // $sp_code = $request->ServiceProviderCode;
                $sp_code = $request->spchangePreferredProviderCode ? $request->spchangePreferredProviderCode : $request->ServiceProviderCode;
            }

            FIT_ExpressShipmentInfo::where('Id', $shipment)->update([
                'ServiceProviderID' => $sp_id,
                'ServiceProviderCode' => $sp_code,
            ]);


            FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', $shipment)->update([
                'Zone' => $request[0]['paymentZone'] ?? null,
                'FRTQty' => $payment_details[0]['FrtQty'] ?? null,
                'FRTRate' => $payment_details[0]['FRTRate'] ?? null,
                'FRTAmt' => $payment_details[0]['FRT'] ?? null,
                'FRTDiscountPercentage' => null,
                'FRTDisAmount' => null,
                'FRTBaseExRate' => $payment_details[0]['ExRate'] ?? null,
                'FRTBaseAmt' => $payment_details[0]['FRTBe'] ?? null,

                'FSCQty' => $payment_details[0]['FSCQty'] ?? null,
                'FSCRate' => $payment_details[0]['FSCRate'] ?? null,
                'FSCAmt' => $payment_details[0]['FSC'] ?? null,
                'FSCBaseExRate' => $payment_details[0]['FSCRate'] ?? null,
                'FSCBaseAmt' => $payment_details[0]['FSCBe'] ?? null,

                'INSQty' => $payment_details[0]['INSQty'] ?? null,
                'INSRate' => $payment_details[0]['INSRate'] ?? null,
                'INSAmt' => $payment_details[0]['INS'] ?? null,
                'INSBaseExRate' => $payment_details[0]['INSBe'] ?? null,
                'INSBaseAmt' => $payment_details[0]->INS_Base_Amt ?? null,
                // 'SURBaseExRate' => (float) $payment_details[0]['ExRate'],
                'BillingCurrencyID' => $request->declaredValueForCarriageCurrID,
                'BillingCurrencyCode' => $request->declaredValueForCarriageCurr,
                'RoundoffBase' => $request->roundAmnt,
                'TransactionCharge' => $request->transactionAmount,
                'NetPayable' => $request->netAmountPayable,
                'PaymentMode' => $request->paymentMethod,
                'VAT' => str_replace(',', '', $request->vat) ? str_replace(',', '', $request->vat) : null,
                'AmtPaid' => str_replace(',', '', $request->totalPayable) ? str_replace(',', '', $request->totalPayable) : null,
                'RefNo' => $request->transactionID,
                'PaidOn' => \Carbon\Carbon::now(),
                //TODO: change to Update on shipment creation on UP
                'CreatedBy' => $full_name,
            ]);

            DB::commit();
        } catch (QueryException $e) {
            Log::warning($e->getMessage());
            Alert::warning('Error', explode('.', $e->getMessage())[0])->persistent(false, true);
            DB::rollBack();
            return redirect()->back()->withInput();
        }
        try {
            // if the request has files
            if ($request->hasfile('attachmentNames')) {
                $input_data = $request->only(['attachmentNames', 'attachmentDescription']);
                foreach ($input_data['attachmentNames'] as $i => $file) {
                    // move file to the public storage folder (documents)
                    $ext = $file->extension();
                    $name = $file->getClientOriginalName();

                    $file->move(public_path('documents'), $name);
                    $local_storage_path = public_path('documents') . "\\" . $name;

                    $new_file_name = basename($local_storage_path, '.' . $ext) . '_' . time() . '.' . $ext;

                    // Azure storage path
                    $storage_path = 'KE-UPS/Others/' . $new_file_name;
                    // move files to azure storage
                    Storage::disk('azure')->put($storage_path, file_get_contents($local_storage_path));
                    // create a new file record
                    $expressDocument = new FIT_ExpressDocument();
                    $expressDocument->Id = Str::uuid();
                    $expressDocument->ExpressShipmentInfoID = $shipment;
                    $expressDocument->DocumentType = 'Other';
                    $expressDocument->Name = $input_data['attachmentDescription'][$i] ?? '';
                    $expressDocument->FilePath = $storage_path;
                    $expressDocument->CreatedBy = $authUser->full_name;
                    $expressDocument->LastModifiedBy = $authUser->full_name;
                    $expressDocument->CreatedOn = Carbon::now();
                    $expressDocument->LastModifiedOn = Carbon::now();
                    $expressDocument->save();
                    //delete local file
                    File::delete($local_storage_path);
                }
            }
        } catch (Exception $e) {
            Alert::warning($e->getMessage())->persistent(true, false);
            return redirect(URL::signedRoute('shipment.show', ['id' => $shipment, 'process' => $request->process]));
        }
        // if the user clicked create > create on scm else save
        if ($request->complete) {

            $creation = $this->generateFITAWB($shipment, $request->WaybillNo);

            if (!$creation[0]) {
                Alert::warning($creation[1])->persistent(true, false);
                return redirect()->back();
            } else {

                $process_shipment = [true, ''];

                if ($request->serviceType != "Local" && $request->serviceType != "LocalD" && ($authUser->can('process-shipment'))) {

                    if ($request->has('submitToServiceProvider')) {
                        $process_shipment = $this->processShipment($shipment, $creation[2]);
                    } else if ($request->serviceType === "Import") {
                        FIT_ExpressShipmentInfo::where('Id', $shipment)->update([
                            'UPSTrackingNo' => $request->WaybillNo,
                            'ShipmentStatus' => 'Submitted',
                            'ProcessingStatus' => 'Processed',
                            'UPSSubmitDate' => $request->SubmitionDate ?? Carbon::now(),
                        ]);
                    } else {
                        FIT_ExpressShipmentInfo::where('Id', $shipment)->update([
                            'UPSTrackingNo' => "BYPASSED_SP",
                            'ShipmentStatus' => 'Submitted',
                            'ProcessingStatus' => 'Processed',
                            'UPSSubmitDate' => $request->SubmitionDate ?? Carbon::now(),
                        ]);
                    }
                } else if ($authUser->can('process-shipment')) {
                    FIT_ExpressShipmentInfo::where('id', $shipment)->update([
                        'UPSTrackingNo' => uniqid(),
                        'ShipmentStatus' => 'Submitted',
                        'ProcessingStatus' => 'Processed',
                        'UPSSubmitDate' => $request->SubmitionDate ?? Carbon::now(),
                        'ZPLFileString' => '{}',
                    ]);
                    if (($request->serviceType != "Local" && $request->serviceType != "LocalD")) {
                        $this->processDocument([
                            'shipmentID' => $shipment,
                            'pkgId' => 'E44C9C93-BD51-4EB8-87AD-AC3FD02CFC85',
                            'description' => 'AramexAWB',
                            'documentName' => '1Z9W376F0400146576-AWB-label(s).pdf',
                            'documentPath' => 'KE-UPS/AWB/1Z9W376F0400146576-AWB-label(s).pdf',
                            'user' => $authUser->full_name,
                        ]);
                    }
                }


                if (!$process_shipment[0]) {
                    Alert::info("Be Informed !!", ($process_shipment[1]))->persistent(true, false);
                    return redirect(URL::signedRoute('shipment.show', [$shipment]));
                } else {

                    // exists ? update : create

                    $subDetail = FIT_ExpressSubmissionDetail::where("ExpressShipmentInfoID", $shipment)->exists();

                    if ($subDetail) {
                        FIT_ExpressSubmissionDetail::where("ExpressShipmentInfoID", $shipment)->update([
                            "Shipper" => $request->shipFromName,
                            "Consignee" => $request->shipToName,
                            "Destination" => $request->shipToCountryOrTerritory,
                            "Origin" => $request->shipFromCountryOrTerritory,
                            "ReferenceNo" => $creation[2],
                            "LastModifiedBy" => $authUser->full_name,
                            "LastModifiedOn" => Carbon::now(),
                        ]);
                    } else {
                        FIT_ExpressSubmissionDetail::create([
                            "Id" => Str::uuid(),
                            "Shipper" => $request->shipFromName,
                            "Consignee" => $request->shipToName,
                            "Destination" => $request->shipToCountryOrTerritory,
                            "Origin" => $request->shipFromCountryOrTerritory,
                            "ExpressShipmentInfoID" => $shipment,
                            "ReferenceNo" => $creation[2],
                            "CreatedBy" => $authUser->full_name,
                            "LastModifiedBy" => $authUser->full_name,
                            "SubmissionStatus" => 'Pending_Billing',
                            "CreatedOn" => Carbon::now(),
                            "LastModifiedOn" => Carbon::now(),
                        ]);
                    }

                    try {
                        $invoiceShipmentData = [
                            'shipmentID' => $shipment,
                            'ServiceType' => ($request->serviceType == 'ExportManual' || $request->serviceType == 'Export') ? 'Export' : 'Local',
                            'ServiceClass' => (ucfirst($request->serviceType) == 'Local' || ucfirst($request->serviceType) == 'LocalD') ? 'Economy' : $request->serviceClass,
                            'UPSTrackingNo' => $creation[2],
                            'TotalPackages' => $packageSummary->totalPackages,
                            'TotalChgWeight' => (float) $packageSummary->totalChargeableWeight,
                            'UOMWeight' => $request->uomWeight,
                            'UOMDimensions' => $request->uomDimension,
                            'ShipToCountry' => $request->shipToCountryOrTerritory,
                            'ShipToProvince' => $request->shipToProvinceState,
                            'ShipFromAttentionName' => $request->shipFromAttentionName,
                            'CompanyName' => $request->shipToName,
                            'DocumentType' => $packageSummary->docType,
                            'PaymentMode' => $request->paymentMethod,
                            'RefNo' => $request->transactionID,
                            'NetPayable' => (float) $request->netAmountPayable,
                            'Length' => (float) $request->packageLength,
                            'Width' => (float) $request->packageWidth,
                            'Height' => (float) $request->packageHeight,
                        ];
                        // at update
                        $response = $this->generateCashSale($invoiceShipmentData);
                    } catch (Exception $e) {
                        Log::warning($e->getMessage());
                        Alert::info('Info', 'Generating the receipt  ' . $e->getMessage())->persistent(true, false);
                        return redirect()->route('shipment.show', [$shipment]);
                    }

                    // send mail
                    $shipmentMailData = [
                        'mailToName' => $request->shipFromAttentionName,
                        'mailTo' => $request->shipFromEmail,
                        'ServiceType' => $invoiceShipmentData['ServiceType'],
                        'ServiceClass' => $invoiceShipmentData['ServiceClass'],
                        'shipmentInfo' => [
                            'shipmentNo' => $creation[2],
                            'destCountry' => $request->shipToCountryOrTerritory,
                            'totalPackages' => $packageSummary->totalPackages,
                            'chgWeight' => (float) $packageSummary->totalChargeableWeight,
                        ],
                        'paymentDetails' => [
                            'amountPaid' => $request->netAmountPayable,
                            'paymentMode' => $request->paymentMethod,
                            'transactionNo' => $request->transactionID,
                            'receiptNo' => $response[1],
                        ],
                        'shipToCountry' => $request->shipToCountryOrTerritory,
                    ];

                    $status = false;
                    if ($authUser->can('send-shipper-email')) {

                        $status = $this->sendShipperMail($shipmentMailData, true);

                        Alert::success('Shipment Created', 'Shipment submitted sucessfully')->persistent(true, false);
                        return redirect(URL::signedRoute('shipment.show', [$shipment]));
                    }
                    Log::notice(ucfirst($request->serviceType) . ' Shipment Created in ' . $datetime1->diffInSeconds(Carbon::now()) . ' Seconds ');


                    Alert::success('Shipment submitted sucessfully', 'We will sent you the Receipt and AWB via email shortly')->persistent(true, false);
                    return redirect(URL::signedRoute('shipment.show', [$shipment]));
                }
            }
        } else {
            Log::notice(ucfirst($request->serviceType) . ' Shipment Updated in ' . $datetime1->diffInSeconds(Carbon::now()) . ' Seconds ');
            toast()->success('Shipement Updated');
        }

        return redirect(URL::signedRoute('shipment.show', ['id' => $shipment, 'process' => $request->process]));
    }

    // public function processShipment($shipmentID, $waybillNo = null)
    // {

    //     $shipment = FIT_ExpressShipmentInfo::join('FIT_ExpressPartyDetails AS SF', function ($shipFromJoin) {
    //         $shipFromJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'SF.ExpressShipmentInfoID');
    //         $shipFromJoin->where('SF.PartyType', '=', 'shipFrom');
    //     })->join('FIT_ExpressPartyDetails AS ST', function ($shipToJoin) {
    //         $shipToJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'ST.ExpressShipmentInfoID');
    //         $shipToJoin->where('ST.PartyType', '=', 'shipTo');
    //     })->join('FIT_ExpressPaymentDetails AS PD', function ($paymentDetailsJoin) {
    //         $paymentDetailsJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'PD.ExpressShipmentInfoID');
    //     })->join('FIT_ExpressProductDetails AS PRD', function ($productDetailsJoin) {
    //         $productDetailsJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'PRD.ExpressShipmentInfoID');
    //     })->where('FIT_ExpressShipmentInfo.Id', $shipmentID)
    //         ->whereNull('FIT_ExpressShipmentInfo.DeletedOn')
    //         ->where('FIT_ExpressShipmentInfo.IsDeleted', 0)
    //         ->where('FIT_ExpressShipmentInfo.IsActive', 1)
    //         ->whereNull('PRD.DeletedOn')
    //         ->where('PRD.IsDeleted', 0)
    //         ->where('PRD.IsActive', 1)
    //         ->select([
    //             'FIT_ExpressShipmentInfo.Id',
    //             'FIT_ExpressShipmentInfo.UPSShipmentNo as UPSShipmentNo',
    //             'FIT_ExpressShipmentInfo.UPSTrackingNo as UPSTrackingNo',
    //             'FIT_ExpressShipmentInfo.ShipmentReferenceNo1 as ShipmentReferenceNo1',
    //             'FIT_ExpressShipmentInfo.ShipmentReferenceNo2 as ShipmentReferenceNo2',
    //             'FIT_ExpressShipmentInfo.GoodDescription as GoodsDescription',
    //             'FIT_ExpressShipmentInfo.TotalPackages as TotalPackages',
    //             'FIT_ExpressShipmentInfo.TotalChgWeight as TotalChgWeight',
    //             'FIT_ExpressShipmentInfo.PaymentTerms as PaymentTerms',
    //             'FIT_ExpressShipmentInfo.DocumentType as DocumentType',
    //             'FIT_ExpressShipmentInfo.ServiceProviderCode as ServiceProviderCode',
    //             'FIT_ExpressShipmentInfo.TotalDeclaredValue as TotalDeclaredValue',
    //             'FIT_ExpressShipmentInfo.TotalDeclaredValueCurr as TotalDeclaredValueCurr',
    //             'FIT_ExpressShipmentInfo.ServiceLevel as ServiceLevel', // fedex => INTERNATION_PRIORITY OR ECONOMY

    //             'SF.CompanyName           AS ShipFromCompanyName',
    //             'SF.CompanyName           AS ShipFromCompanyName',
    //             'SF.ShipFromAttentionName AS ShipFromAttentionName',
    //             'SF.AddressLine1          AS ShipFromAddressLine1',
    //             'SF.AddressLine2          AS ShipFromAddressLine2',
    //             'SF.PinCode               AS ShipFromPinCode',
    //             'SF.City                  AS ShipFromCity',
    //             'SF.ProvinceCode          AS ShipFromProvinceCode',
    //             'SF.CountryCode           AS ShipFromCountryCode',
    //             'SF.ContractEmailID       AS ShipFromContractEmailID',
    //             'SF.ContactPhoneNoCode    AS ShipFromContactPhoneNoCode',
    //             'SF.ContactPhoneNo        AS ShipFromContactPhoneNo',

    //             'ST.CompanyName           AS ShipToCompanyName',
    //             'ST.ShipFromAttentionName AS ShipToAttentionName',
    //             'ST.AddressLine1          AS ShipToAddressLine1',
    //             'ST.AddressLine2          AS ShipToAddressLine2',
    //             'ST.PinCode               AS ShipToPinCode',
    //             'ST.City                  AS ShipToCity',
    //             'ST.ProvinceCode          AS ShipToProvinceCode',
    //             'ST.CountryCode           AS ShipToCountryCode',
    //             'ST.ContractEmailID       AS ShipToContractEmailID',
    //             'ST.ContactPhoneNoCode    AS ShipToContactPhoneNoCode',
    //             'ST.ContactPhoneNo        AS ShipToContactPhoneNo',
    //         ])->first();

    //     $shipmentPackages = FIT_ExpressProductDetail::where('ExpressShipmentInfoID', $shipmentID)
    //         ->where('IsDeleted', 0)
    //         ->where('IsActive', 1)
    //         ->whereNull('DeletedOn')
    //         ->select([
    //             'Id',
    //             'Length AS Length',
    //             'Width AS Width',
    //             'Height AS Height',
    //             'ChgWeight AS ChgWeight',
    //             'Packages AS Packages',
    //             'PackageType AS PackageType',
    //             'Description AS PackageDescription',
    //             'ProductReferenceNo1',
    //             'ProductReferenceNo2',
    //             'ProductBarcodeIndicator',
    //             'ProductInsuranceRequired',
    //             'DeclaredValue',
    //             'DeclaredValueCurr',
    //             'UOMWeight',
    //             'UOMDimensions',
    //             'HSCode',
    //             'PackageTrackingNo'
    //         ])->get();

    //     if ($shipment->UPSTrackingNo != "") {
    //         return [false, 'Shipment Already Submitted To Service Provider', ''];
    //     }
    //     // service provider switch

    //     $sp = $shipment->ServiceProviderCode;

    //     // if($user->can('change-shipment-service-provider') && $prefered_provider != null){
    //     //     $sp =  $prefered_provider;
    //     // }

    //     // dd($sp, $shipment, $shipment->Id, $shipmentPackages, $waybillNo);

    //     switch ($sp) {
    //         case 'ARA':

    //             if (config('aramex.ENV') == 'TEST') {
    //                 FIT_ExpressShipmentInfo::where('id', $shipment->Id)->update([
    //                     'UPSTrackingNo' => uniqid(),
    //                     'ShipmentStatus' => 'Submitted',
    //                     'ProcessingStatus' => 'Processed',
    //                     'UPSSubmitDate' => $request->SubmitionDate ?? Carbon::now(),
    //                     'ZPLFileString' => '{}',
    //                 ]);

    //                 $this->processDocument([
    //                     'shipmentID' => $shipment->Id,
    //                     'pkgId' => 'E44C9C93-BD51-4EB8-87AD-AC3FD02CFC85',
    //                     'description' => 'AramexAWB',
    //                     'documentName' => '1Z9W376F0400146576-AWB-label(s).pdf',
    //                     'documentPath' => 'KE-UPS/AWB/1Z9W376F0400146576-AWB-label(s).pdf',
    //                     'user' => Auth::user()->full_name,
    //                 ]);

    //                 return [true, 'Test Shipment Created !!', $shipment->Id];
    //             }

    //             return $this->processShipmentAramex($shipment, $shipmentPackages, $waybillNo);

    //             break;
    //         case 'FED':
    //             return $this->processShipmentFED($shipment, $shipmentPackages, $waybillNo);
    //             break;
    //         case 'UPS':
    //             return $this->processShipmentUPS($shipment);
    //             // return $this->processShipmentUPSOLD($shipment->Id);
    //             // return [false, 'UPS service integration is currently unavailable. Please use the bypass option while we work on resolving this issue.', null];
    //             break;
    //         case 'SKY':
    //             return $this->processShipmentSKYNet($shipment);
    //             break;
    //         case 'EMX':
    //             return $this->processShipmentEmirates($shipment);
    //             break;
    //         default:
    //             return [false, 'Service Provider Not Found.', null];
    //             break;
    //     }

    //     // return [false, 'Shipment Not Pushed To Service Provider', null];
    // }
    public function processShipment($shipmentID, $waybillNo = null)
    {
        Log::info('processShipment called', [
            'shipmentID' => $shipmentID,
            'waybillNo' => $waybillNo ?? 'none',
            'user' => Auth::user()->full_name ?? 'system',
        ]);

        $shipment = FIT_ExpressShipmentInfo::join('FIT_ExpressPartyDetails AS SF', function ($shipFromJoin) {
            $shipFromJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'SF.ExpressShipmentInfoID');
            $shipFromJoin->where('SF.PartyType', '=', 'shipFrom');
        })->join('FIT_ExpressPartyDetails AS ST', function ($shipToJoin) {
            $shipToJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'ST.ExpressShipmentInfoID');
            $shipToJoin->where('ST.PartyType', '=', 'shipTo');
        })->join('FIT_ExpressPaymentDetails AS PD', function ($paymentDetailsJoin) {
            $paymentDetailsJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'PD.ExpressShipmentInfoID');
        })->join('FIT_ExpressProductDetails AS PRD', function ($productDetailsJoin) {
            $productDetailsJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'PRD.ExpressShipmentInfoID');
        })->where('FIT_ExpressShipmentInfo.Id', $shipmentID)
            ->whereNull('FIT_ExpressShipmentInfo.DeletedOn')
            ->where('FIT_ExpressShipmentInfo.IsDeleted', 0)
            ->where('FIT_ExpressShipmentInfo.IsActive', 1)
            ->whereNull('PRD.DeletedOn')
            ->where('PRD.IsDeleted', 0)
            ->where('PRD.IsActive', 1)
            ->select([
                'FIT_ExpressShipmentInfo.Id',
                'FIT_ExpressShipmentInfo.UPSShipmentNo as UPSShipmentNo',
                'FIT_ExpressShipmentInfo.UPSTrackingNo as UPSTrackingNo',
                'FIT_ExpressShipmentInfo.ShipmentReferenceNo1 as ShipmentReferenceNo1',
                'FIT_ExpressShipmentInfo.ShipmentReferenceNo2 as ShipmentReferenceNo2',
                'FIT_ExpressShipmentInfo.GoodDescription as GoodsDescription',
                'FIT_ExpressShipmentInfo.TotalPackages as TotalPackages',
                'FIT_ExpressShipmentInfo.TotalChgWeight as TotalChgWeight',
                'FIT_ExpressShipmentInfo.PaymentTerms as PaymentTerms',
                'FIT_ExpressShipmentInfo.DocumentType as DocumentType',
                'FIT_ExpressShipmentInfo.ServiceProviderCode as ServiceProviderCode',
                'FIT_ExpressShipmentInfo.TotalDeclaredValue as TotalDeclaredValue',
                'FIT_ExpressShipmentInfo.TotalDeclaredValueCurr as TotalDeclaredValueCurr',
                'FIT_ExpressShipmentInfo.ServiceLevel as ServiceLevel',
                'SF.CompanyName           AS ShipFromCompanyName',
                'SF.ShipFromAttentionName AS ShipFromAttentionName',
                'SF.AddressLine1          AS ShipFromAddressLine1',
                'SF.AddressLine2          AS ShipFromAddressLine2',
                'SF.PinCode               AS ShipFromPinCode',
                'SF.City                  AS ShipFromCity',
                'SF.ProvinceCode          AS ShipFromProvinceCode',
                'SF.CountryCode           AS ShipFromCountryCode',
                'SF.ContractEmailID       AS ShipFromContractEmailID',
                'SF.ContactPhoneNoCode    AS ShipFromContactPhoneNoCode',
                'SF.ContactPhoneNo        AS ShipFromContactPhoneNo',
                'ST.CompanyName           AS ShipToCompanyName',
                'ST.ShipFromAttentionName AS ShipToAttentionName',
                'ST.AddressLine1          AS ShipToAddressLine1',
                'ST.AddressLine2          AS ShipToAddressLine2',
                'ST.PinCode               AS ShipToPinCode',
                'ST.City                  AS ShipToCity',
                'ST.ProvinceCode          AS ShipToProvinceCode',
                'ST.CountryCode           AS ShipToCountryCode',
                'ST.ContractEmailID       AS ShipToContractEmailID',
                'ST.ContactPhoneNoCode    AS ShipToContactPhoneNoCode',
                'ST.ContactPhoneNo        AS ShipToContactPhoneNo',
            ])->first();

        if (!$shipment) {
            Log::error('processShipment: Shipment not found or not active', ['shipmentID' => $shipmentID]);
            return [false, 'Shipment not found or inactive', ''];
        }

        Log::debug('processShipment: Shipment loaded', [
            'shipmentID' => $shipment->Id,
            'serviceProvider' => $shipment->ServiceProviderCode,
            'existing_tracking' => $shipment->UPSTrackingNo ?? 'none',
        ]);

        $shipmentPackages = FIT_ExpressProductDetail::where('ExpressShipmentInfoID', $shipmentID)
            ->where('IsDeleted', 0)
            ->where('IsActive', 1)
            ->whereNull('DeletedOn')
            ->select([
                'Id',
                'Length AS Length',
                'Width AS Width',
                'Height AS Height',
                'ChgWeight AS ChgWeight',
                'Packages AS Packages',
                'PackageType AS PackageType',
                'Description AS PackageDescription',
                'ProductReferenceNo1',
                'ProductReferenceNo2',
                'ProductBarcodeIndicator',
                'ProductInsuranceRequired',
                'DeclaredValue',
                'DeclaredValueCurr',
                'UOMWeight',
                'UOMDimensions',
                'HSCode',
                'PackageTrackingNo'
            ])->get();

        Log::debug('processShipment: Packages count', ['count' => $shipmentPackages->count()]);

        if ($shipment->UPSTrackingNo != "") {
            Log::info('processShipment: Already submitted', ['trackingNo' => $shipment->UPSTrackingNo]);
            return [false, 'Shipment Already Submitted To Service Provider', ''];
        }

        $sp = $shipment->ServiceProviderCode ?? 'UNKNOWN';

        Log::info('processShipment: Switching provider', ['provider' => $sp]);

        switch ($sp) {
            case 'ARA':
                if (config('aramex.ENV') == 'TEST') {
                    Log::info('processShipment: ARA TEST mode - creating dummy submission');
                    FIT_ExpressShipmentInfo::where('id', $shipment->Id)->update([
                        'UPSTrackingNo' => uniqid(),
                        'ShipmentStatus' => 'Submitted',
                        'ProcessingStatus' => 'Processed',
                        'UPSSubmitDate' => $request->SubmitionDate ?? Carbon::now(),
                        'ZPLFileString' => '{}',
                    ]);

                    $this->processDocument([
                        'shipmentID' => $shipment->Id,
                        'pkgId' => 'E44C9C93-BD51-4EB8-87AD-AC3FD02CFC85',
                        'description' => 'AramexAWB',
                        'documentName' => '1Z9W376F0400146576-AWB-label(s).pdf',
                        'documentPath' => 'KE-UPS/AWB/1Z9W376F0400146576-AWB-label(s).pdf',
                        'user' => Auth::user()->full_name,
                    ]);

                    return [true, 'Test Shipment Created !!', $shipment->Id];
                }

                Log::info('processShipment: Delegating to processShipmentAramex');
                return $this->processShipmentAramex($shipment, $shipmentPackages, $waybillNo);

            case 'FED':
                Log::info('processShipment: Delegating to FED');
                return $this->processShipmentFED($shipment, $shipmentPackages, $waybillNo);
            case 'UPS':
                Log::info('processShipment: Delegating to UPS');
                return $this->processShipmentUPS($shipment);
            case 'SKY':
                Log::info('processShipment: Delegating to SKYNet');
                return $this->processShipmentSKYNet($shipment);
            case 'EMX':
                Log::info('processShipment: Delegating to Emirates');
                return $this->processShipmentEmirates($shipment);
            default:
                Log::warning('processShipment: Unknown service provider', ['provider' => $sp]);
                return [false, 'Service Provider Not Found.', null];
        }
    }
    /**
     * @param $data
     * @return bool
     */
    public function processDocument($data): bool
    {
        try {

            // create a new file record
            $expressDocument = new FIT_ExpressDocument();
            $expressDocument->Id = Str::uuid();
            $expressDocument->ExpressShipmentInfoID = $data['shipmentID']; //TODO: add package id
            $expressDocument->ExpressProductDetailsId = $data['pkgId'] ?? $data['shipmentID']; //TODO: add package id
            $expressDocument->DocumentType = $data['description'];
            $expressDocument->Name = $data['documentName'];
            $expressDocument->FilePath = $data['documentPath'];
            $expressDocument->CreatedBy = $data['user'];
            $expressDocument->LastModifiedBy = $data['user'];
            $expressDocument->CreatedOn = Carbon::now();
            $expressDocument->LastModifiedOn = Carbon::now();
            $expressDocument->save();
        } catch (Exception $th) {
            Log::warning($th->getMessage());
        }

        return true;
    }

    // public function processShipmentAramex($shipment, $shipmentPackages, $ref = null)
    // {

    //     if (!empty($shipment->UPSTrackingNo)) {
    //         return [false, 'Shipment Already Submitted To Service Provider', ''];
    //     }

    //     $phone = $shipment->ShipFromContactPhoneNoCode . '' . $shipment->ShipFromContactPhoneNo;
    //     $phone2 = $shipment->ShipToContactPhoneNoCode . '' . $shipment->ShipToContactPhoneNo;
    //     try {

    //         $documentTypeInfo = $this->getAramexDocumentType($shipment->DocumentType);

    //         $shipment_data = [
    //             'shipper' => [
    //                 'name' => trim($shipment->ShipFromAttentionName),
    //                 'company_name' => $shipment->ShipFromCompanyName,
    //                 'email' => $shipment->ShipFromContractEmailID,
    //                 'phone' => $phone,
    //                 'cell_phone' => $phone,
    //                 'country_code' => $shipment->ShipFromCountryCode,
    //                 'city' => $shipment->ShipFromCity,
    //                 'zip_code' => $shipment->ShipFromPinCode,
    //                 'line1' => $shipment->ShipFromAddressLine1,
    //                 'line2' => $shipment->ShipFromAddressLine2,
    //                 'line3' => NULL,
    //             ],
    //             'consignee' => [
    //                 'name' => trim($shipment->ShipToAttentionName),
    //                 'company_name' => $shipment->ShipToCompanyName,
    //                 'email' => $shipment->ShipToContractEmailID,
    //                 'phone' => $phone2,
    //                 'cell_phone' => $phone2,
    //                 //                    'country_code' => $shipment->ShipToCountryCode == 'GB' ? 'UK' : $shipment->ShipToCountryCode,
    //                 'country_code' => $shipment->ShipToCountryCode,
    //                 'city' => $shipment->ShipToCity,
    //                 'zip_code' => $shipment->ShipToPinCode,
    //                 'line1' => $shipment->ShipToAddressLine1,
    //                 'line2' => $shipment->ShipToAddressLine2,
    //                 'line3' => NULL,
    //             ],
    //             'shipping_date_time' => time() + 50000,
    //             'due_date' => time() + 60000,
    //             'comments' => NULL,
    //             'services' => ($shipment->PaymentTerms == 'F/D') ? 'FRDM' : NULL,
    //             'pickup_location' => 'at reception',
    //             // 'product_group' => 'DOM', // DOM - Domestic / EXP - Export
    //             'product_type' => $documentTypeInfo[0],
    //             'customs_value_amount' => $documentTypeInfo[1],
    //             // 'payment_type' => ($shipment->PaymentTerms == 'P/P' ? 'P' : ''), // P/P or F/D
    //             'pickup_guid' => NULL,
    //             'weight' => $shipment->TotalChgWeight,
    //             'number_of_pieces' => $shipment->TotalPackages,
    //             'description' => $shipment->GoodsDescription,
    //             'reference1' => $shipmentPackages[0]->ProductReferenceNo1,
    //             'reference2' => $shipmentPackages[0]->ProductReferenceNo2,
    //             'foreign_hawb' => null,
    //             'shipper_reference' => $ref,
    //             'consignee_reference' => null
    //         ];

    //         $callResponse = Aramex::createShipment($shipment_data);

    //         // dd($shipment_data, $callResponse);

    //     } catch (Exception $ex) {

    //         return [false, $ex->getMessage()];
    //     }

    //     if (!empty($callResponse->error)) {
    //         $errors = [];
    //         foreach ($callResponse->errors as $errorObject) {
    //             /** @var TYPE_NAME $errors */
    //             $errors[] = '<li>' . $errorObject->Code . ':' . $errorObject->Message . '</li>';
    //         }
    //         return [false, ($errors)];
    //     } else {
    //         // extract your data here, for example
    //         $shipmentId = $callResponse->Shipments->ProcessedShipment->ID;
    //         $labelUrl = $callResponse->Shipments->ProcessedShipment->ShipmentLabel->LabelURL;
    //         $document_name = 'Aramex-AWB-' . $shipmentId . '.pdf';

    //         Log::notice($labelUrl);

    //         try {
    //             $remoteFilePath = 'KE-UPS/AWB/' . $document_name;
    //             Storage::disk('azure')->put($remoteFilePath, file_get_contents($labelUrl));
    //         } catch (Exception $ex) {
    //             Log::warning($ex->getMessage());
    //             //                return [false, $ex->getMessage()];
    //         }

    //         $this->processDocument([
    //             'shipmentID' => $shipment->Id,
    //             'pkgId' => $shipmentPackages[0]->Id,
    //             'description' => 'AramexAWB',
    //             'documentName' => $document_name,
    //             'documentPath' => $remoteFilePath,
    //             'user' => Auth::user()->full_name,
    //         ]);

    //         $call_response = json_encode($callResponse);

    //         // save the shipment response and no
    //         FIT_ExpressShipmentInfo::where('id', $shipment->Id)->update([
    //             'UPSTrackingNo' => $shipmentId,
    //             'ShipmentStatus' => 'Submitted',
    //             'ProcessingStatus' => 'Processed',
    //             'UPSSubmitDate' => $request->SubmitionDate ?? Carbon::now(),
    //             'ShipmentDataSent' => json_encode($shipment_data),
    //             'ZPLFileString' => $call_response,
    //         ]);

    //         return [true, 'Shipment Created !!', $shipmentId];
    //     }
    // }
    // public function processShipmentAramex($shipment, $shipmentPackages, $ref = null)
    // {
    //     Log::info('processShipmentAramex START', [
    //         'shipment_id' => $shipment->Id,
    //         'tracking_before' => $shipment->UPSTrackingNo ?? 'none',
    //         'ref' => $ref ?? 'none',
    //         'document_type' => $shipment->DocumentType ?? 'unknown',
    //     ]);

    //     if (!empty($shipment->UPSTrackingNo)) {
    //         Log::info('processShipmentAramex: Already submitted - early exit');
    //         return [false, 'Shipment Already Submitted To Service Provider', ''];
    //     }

    //     $phone = $shipment->ShipFromContactPhoneNoCode . '' . $shipment->ShipFromContactPhoneNo;
    //     $phone2 = $shipment->ShipToContactPhoneNoCode . '' . $shipment->ShipToContactPhoneNo;

    //     try {
    //         $documentTypeInfo = $this->getAramexDocumentType($shipment->DocumentType);

    //         Log::debug('processShipmentAramex: Prepared document type', [
    //             'docType' => $shipment->DocumentType,
    //             'aramex_type' => $documentTypeInfo[0] ?? 'unknown',
    //             'customs_value' => $documentTypeInfo[1] ?? 0,
    //         ]);

    //         $shipment_data = [
    //             'shipper' => [
    //                 'name' => trim($shipment->ShipFromAttentionName ?? ''),
    //                 'company_name' => $shipment->ShipFromCompanyName ?? '',
    //                 'email' => $shipment->ShipFromContractEmailID ?? '',
    //                 'phone' => $phone,
    //                 'cell_phone' => $phone,
    //                 'country_code' => $shipment->ShipFromCountryCode ?? '',
    //                 'city' => $shipment->ShipFromCity ?? '',
    //                 'zip_code' => $shipment->ShipFromPinCode ?? '',
    //                 'line1' => $shipment->ShipFromAddressLine1 ?? '',
    //                 'line2' => $shipment->ShipFromAddressLine2 ?? '',
    //                 'line3' => null,
    //             ],
    //             'consignee' => [
    //                 'name' => trim($shipment->ShipToAttentionName ?? ''),
    //                 'company_name' => $shipment->ShipToCompanyName ?? '',
    //                 'email' => $shipment->ShipToContractEmailID ?? '',
    //                 'phone' => $phone2,
    //                 'cell_phone' => $phone2,
    //                 'country_code' => $shipment->ShipToCountryCode ?? '',
    //                 'city' => $shipment->ShipToCity ?? '',
    //                 'zip_code' => $shipment->ShipToPinCode ?? '',
    //                 'line1' => $shipment->ShipToAddressLine1 ?? '',
    //                 'line2' => $shipment->ShipToAddressLine2 ?? '',
    //                 'line3' => null,
    //             ],
    //             'shipping_date_time' => time() + 50000,
    //             'due_date' => time() + 60000,
    //             'comments' => null,
    //             'services' => ($shipment->PaymentTerms == 'F/D') ? 'FRDM' : null,
    //             'pickup_location' => 'at reception',
    //             'product_type' => $documentTypeInfo[0],
    //             'customs_value_amount' => $documentTypeInfo[1],
    //             'pickup_guid' => null,
    //             'weight' => $shipment->TotalChgWeight,
    //             'number_of_pieces' => $shipment->TotalPackages,
    //             'description' => $shipment->GoodsDescription ?? 'Goods',
    //             'reference1' => $shipmentPackages[0]->ProductReferenceNo1 ?? '',
    //             'reference2' => $shipmentPackages[0]->ProductReferenceNo2 ?? '',
    //             'foreign_hawb' => null,
    //             'shipper_reference' => $ref,
    //             'consignee_reference' => null
    //         ];

    //         Log::debug('processShipmentAramex: Calling Aramex::createShipment', [
    //             'payload_summary' => [
    //                 'shipper_country' => $shipment_data['shipper']['country_code'],
    //                 'consignee_country' => $shipment_data['consignee']['country_code'],
    //                 'weight' => $shipment_data['weight'],
    //                 'pieces' => $shipment_data['number_of_pieces'],
    //                 'ref1' => $shipment_data['reference1'],
    //             ]
    //         ]);

    //         $callResponse = Aramex::createShipment($shipment_data);

    //         Log::debug('processShipmentAramex: Aramex response received', [
    //             'response_type' => gettype($callResponse),
    //             'has_error' => !empty($callResponse->error ?? false),
    //             'raw_response' => json_encode($callResponse, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
    //         ]);
    //     } catch (Exception $ex) {
    //         Log::error('processShipmentAramex: Exception during Aramex call', [
    //             'message' => $ex->getMessage(),
    //             'file' => $ex->getFile(),
    //             'line' => $ex->getLine(),
    //             'trace' => $ex->getTraceAsString(),
    //         ]);
    //         return [false, $ex->getMessage()];
    //     }

    //     if (!empty($callResponse->error)) {
    //         $errors = [];
    //         foreach ($callResponse->errors ?? [] as $errorObject) {
    //             $errors[] = '<li>' . ($errorObject->Code ?? 'UNKNOWN') . ':' . ($errorObject->Message ?? 'No message') . '</li>';
    //         }

    //         $errorHtml = implode('', $errors);
    //         Log::warning('processShipmentAramex: Aramex returned errors', [
    //             'error_count' => count($errors),
    //             'errors_html' => $errorHtml,
    //         ]);

    //         return [false, $errorHtml];
    //     }

    //     // Success path
    //     try {
    //         $shipmentId = $callResponse->Shipments->ProcessedShipment->ID ?? null;
    //         $labelUrl = $callResponse->Shipments->ProcessedShipment->ShipmentLabel->LabelURL ?? null;

    //         if (!$shipmentId || !$labelUrl) {
    //             Log::error('processShipmentAramex: Missing shipmentId or labelUrl in success response');
    //             return [false, 'Invalid response from Aramex - missing ID or label'];
    //         }

    //         $document_name = 'Aramex-AWB-' . $shipmentId . '.pdf';

    //         Log::notice('processShipmentAramex: Aramex success - downloading label', [
    //             'shipmentId' => $shipmentId,
    //             'labelUrl' => $labelUrl,
    //         ]);

    //         $remoteFilePath = 'KE-UPS/AWB/' . $document_name;

    //         Storage::disk('azure')->put($remoteFilePath, file_get_contents($labelUrl));

    //         Log::info('processShipmentAramex: Label uploaded to Azure', ['path' => $remoteFilePath]);

    //         $this->processDocument([
    //             'shipmentID' => $shipment->Id,
    //             'pkgId' => $shipmentPackages[0]->Id ?? null,
    //             'description' => 'AramexAWB',
    //             'documentName' => $document_name,
    //             'documentPath' => $remoteFilePath,
    //             'user' => Auth::user()->full_name,
    //         ]);

    //         $call_response = json_encode($callResponse);

    //         FIT_ExpressShipmentInfo::where('id', $shipment->Id)->update([
    //             'UPSTrackingNo' => $shipmentId,
    //             'ShipmentStatus' => 'Submitted',
    //             'ProcessingStatus' => 'Processed',
    //             'UPSSubmitDate' => request()->SubmitionDate ?? Carbon::now(),
    //             'ShipmentDataSent' => json_encode($shipment_data),
    //             'ZPLFileString' => $call_response,
    //         ]);

    //         Log::info('processShipmentAramex: SUCCESS - shipment processed', [
    //             'trackingNo' => $shipmentId,
    //             'document_name' => $document_name,
    //         ]);

    //         return [true, 'Shipment Created !!', $shipmentId];
    //     } catch (Exception $ex) {
    //         Log::error('processShipmentAramex: Failed in success path (label/download/update)', [
    //             'message' => $ex->getMessage(),
    //             'trace' => $ex->getTraceAsString(),
    //         ]);
    //         return [false, 'Failed to process Aramex label/upload: ' . $ex->getMessage()];
    //     }
    // }



    public function processShipmentAramex($shipment, $shipmentPackages, $ref = null)
    {
        Log::info('processShipmentAramex START', [
            'shipment_id' => $shipment->Id,
            'tracking_before' => $shipment->UPSTrackingNo ?? 'none',
            'ref' => $ref ?? 'none',
            'document_type' => $shipment->DocumentType ?? 'unknown',
        ]);

        if (!empty($shipment->UPSTrackingNo)) {
            Log::info('processShipmentAramex: Already submitted - early exit');
            return [false, 'Shipment Already Submitted To Service Provider', ''];
        }

        $phone = $shipment->ShipFromContactPhoneNoCode . '' . $shipment->ShipFromContactPhoneNo;
        $phone2 = $shipment->ShipToContactPhoneNoCode . '' . $shipment->ShipToContactPhoneNo;

        Log::debug('processShipmentAramex: Phone numbers built', [
            'shipper_phone' => $phone,
            'consignee_phone' => $phone2,
        ]);

        try {
            $documentTypeInfo = $this->getAramexDocumentType($shipment->DocumentType);

            $customsValueAmount = $documentTypeInfo[1] ?? (float) ($shipment->TotalDeclaredValue ?? 0);

            Log::debug('processShipmentAramex: Prepared document type', [
                'docType' => $shipment->DocumentType,
                'aramex_type' => $documentTypeInfo[0] ?? 'unknown',
                'customs_value' => $customsValueAmount,
                'declared_value_on_record' => $shipment->TotalDeclaredValue ?? null,
            ]);

            $shipment_data = [
                'shipper' => [
                    'name' => trim($shipment->ShipFromAttentionName ?? ''),
                    'company_name' => $shipment->ShipFromCompanyName ?? '',
                    'email' => $shipment->ShipFromContractEmailID ?? '',
                    'phone' => $phone,
                    'cell_phone' => $phone,
                    'country_code' => $shipment->ShipFromCountryCode ?? '',
                    'city' => $shipment->ShipFromCity ?? '',
                    'zip_code' => $shipment->ShipFromPinCode ?? '',
                    'line1' => $shipment->ShipFromAddressLine1 ?? '',
                    'line2' => $shipment->ShipFromAddressLine2 ?? '',
                    'line3' => null,
                ],
                'consignee' => [
                    'name' => trim($shipment->ShipToAttentionName ?? ''),
                    'company_name' => $shipment->ShipToCompanyName ?? '',
                    'email' => $shipment->ShipToContractEmailID ?? '',
                    'phone' => $phone2,
                    'cell_phone' => $phone2,
                    'country_code' => $shipment->ShipToCountryCode ?? '',
                    'city' => $shipment->ShipToCity ?? '',
                    'zip_code' => $shipment->ShipToPinCode ?? '',
                    'line1' => $shipment->ShipToAddressLine1 ?? '',
                    'line2' => $shipment->ShipToAddressLine2 ?? '',
                    'line3' => null,
                ],
                'shipping_date_time' => time() + 50000,
                'due_date' => time() + 60000,
                'comments' => null,
                'services' => ($shipment->PaymentTerms == 'F/D') ? 'FRDM' : null,
                'pickup_location' => 'at reception',
                'product_type' => $documentTypeInfo[0],
                'customs_value_amount' => $customsValueAmount,
                'pickup_guid' => null,
                'weight' => $shipment->TotalChgWeight,
                'number_of_pieces' => $shipment->TotalPackages,
                'description' => $shipment->GoodsDescription ?? 'Goods',
                'reference1' => $shipmentPackages[0]->ProductReferenceNo1 ?? '',
                'reference2' => $shipmentPackages[0]->ProductReferenceNo2 ?? '',
                'foreign_hawb' => null,
                'shipper_reference' => $ref,
                'consignee_reference' => null,
            ];

            Log::debug('processShipmentAramex: Full payload being sent to Aramex', [
                'full_payload' => $shipment_data,
                'payload_summary' => [
                    'shipper_country' => $shipment_data['shipper']['country_code'],
                    'consignee_country' => $shipment_data['consignee']['country_code'],
                    'weight' => $shipment_data['weight'],
                    'pieces' => $shipment_data['number_of_pieces'],
                    'product_type' => $shipment_data['product_type'],
                    'customs_value_amount' => $shipment_data['customs_value_amount'],
                    'services' => $shipment_data['services'],
                    'ref1' => $shipment_data['reference1'],
                    'ref2' => $shipment_data['reference2'],
                    'shipper_reference' => $shipment_data['shipper_reference'],
                ],
            ]);

            $callResponse = Aramex::createShipment($shipment_data);

            // Log::debug('processShipmentAramex: Raw Aramex response received', [
            //     'response' => json_encode($callResponse, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
            // ]);
        } catch (Exception $ex) {
            Log::error('processShipmentAramex: Exception during Aramex call', [
                'message' => $ex->getMessage(),
                'file' => $ex->getFile(),
                'line' => $ex->getLine(),
                'trace' => $ex->getTraceAsString(),
                'partial_response' => isset($callResponse)
                    ? json_encode($callResponse, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
                    : 'no response captured',
            ]);
            return [false, $ex->getMessage()];
        }

        if (!empty($callResponse->error)) {
            $errors = [];
            foreach ($callResponse->errors ?? [] as $errorObject) {
                $errors[] = '<li>' . ($errorObject->Code ?? 'UNKNOWN') . ':' . ($errorObject->Message ?? 'No message') . '</li>';
            }

            $errorHtml = implode('', $errors);
            Log::warning('processShipmentAramex: Aramex returned errors', [
                'error_count' => count($errors),
                'errors_html' => $errorHtml,
                'full_error_response' => json_encode($callResponse, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
            ]);

            return [false, $errorHtml];
        }

        // Success path
        try {
            $shipmentId = $callResponse->Shipments->ProcessedShipment->ID ?? null;
            $labelUrl = $callResponse->Shipments->ProcessedShipment->ShipmentLabel->LabelURL ?? null;

            Log::debug('processShipmentAramex: Parsing success response', [
                'shipmentId' => $shipmentId,
                'labelUrl' => $labelUrl,
            ]);

            if (!$shipmentId || !$labelUrl) {
                Log::error('processShipmentAramex: Missing shipmentId or labelUrl in success response', [
                    'full_response' => json_encode($callResponse, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
                ]);
                return [false, 'Invalid response from Aramex - missing ID or label'];
            }

            $document_name = 'Aramex-AWB-' . $shipmentId . '.pdf';

            Log::notice('processShipmentAramex: Aramex success - downloading label', [
                'shipmentId' => $shipmentId,
                'labelUrl' => $labelUrl,
            ]);

            $remoteFilePath = 'KE-UPS/AWB/' . $document_name;

            Storage::disk('azure')->put($remoteFilePath, file_get_contents($labelUrl));

            Log::info('processShipmentAramex: Label uploaded to Azure', ['path' => $remoteFilePath]);

            $this->processDocument([
                'shipmentID' => $shipment->Id,
                'pkgId' => $shipmentPackages[0]->Id ?? null,
                'description' => 'AramexAWB',
                'documentName' => $document_name,
                'documentPath' => $remoteFilePath,
                'user' => Auth::user()->full_name,
            ]);

            $call_response = json_encode($callResponse);

            FIT_ExpressShipmentInfo::where('id', $shipment->Id)->update([
                'UPSTrackingNo' => $shipmentId,
                'ShipmentStatus' => 'Submitted',
                'ProcessingStatus' => 'Processed',
                'UPSSubmitDate' => request()->SubmitionDate ?? Carbon::now(),
                'ShipmentDataSent' => json_encode($shipment_data),
                'ZPLFileString' => $call_response,
            ]);

            Log::info('processShipmentAramex: SUCCESS - shipment processed', [
                'trackingNo' => $shipmentId,
                'document_name' => $document_name,
                'azure_path' => $remoteFilePath,
            ]);

            return [true, 'Shipment Created !!', $shipmentId];
        } catch (Exception $ex) {
            Log::error('processShipmentAramex: Failed in success path (label/download/update)', [
                'message' => $ex->getMessage(),
                'file' => $ex->getFile(),
                'line' => $ex->getLine(),
                'trace' => $ex->getTraceAsString(),
                'full_response' => isset($callResponse)
                    ? json_encode($callResponse, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
                    : 'no response captured',
            ]);
            return [false, 'Failed to process Aramex label/upload: ' . $ex->getMessage()];
        }
    }


    /**
     * @param $documentType
     * @return array
     */
    public function getAramexDocumentType($documentType): array
    {
        if ($documentType == 'ExpSaverL' || $documentType == 'ExpSaveLEO') {
            return ['PLX', 0]; // letter
        } else if ($documentType == 'ExpSaverD') {
            return ['PDX', 0]; // document
        } else {
            return ['PPX', null]; // parcel — real value supplied by caller
        }
    }

    /**
     * @param $shipment
     * @param $shipmentPackages
     * @param $waybillNo
     * @return array
     */
    public function processShipmentFED($shipment, $shipmentPackages, $waybillNo = null): array
    {

        $fedex = new Fedex();

        return $fedex->processShipmentFedex($shipment, $shipmentPackages, $waybillNo);
    }

    // Function to Submit Shipment to SKYNET
    public function processShipmentSKYNet($shipment)
    {


        // Step 2: Execute SKYNET stored procedure to get JSON payload
        $shipmentId = $shipment->Id;
        $result = $this->executeSKYNETStoredProcedure($shipmentId);


        // Check for failure in the stored procedure execution
        if ($result['status'] === 'Failed') {
            return [false, 'Failed to retrieve SKYNET payload', $shipment->Id];
        }

        // Extract the JSON payload from the stored procedure result
        $jsonPayload = $result['jsonQuery'];

        // Decode the JSON string to convert it into an array
        $dataArray = json_decode($jsonPayload, true);


        // Make a POST request to the Skynet API with the retrieved payload
        $endpoint = '/shipments';
        $apiUrl = $this->apiBaseUrl . $endpoint;

        $headers = [
            'Content-Type' => 'application/json',
            'Token' => $this->apiKey,
        ];


        $response = Http::withHeaders($headers)->post($apiUrl, $dataArray);

        // Check for HTTP request success
        if ($response->successful()) {
            $responseData = $response->json();

            // Check for success in SKYNET API response
            if (isset($responseData[0]['ShipmentNumber']) && !empty($responseData[0]['ShipmentNumber'])) {
                // Shipment processed successfully
                $shipmentNumber = $responseData[0]['ShipmentNumber'];
                $labelUrl = $responseData[0]['LabelURL'];

                $labelContent = Http::get($labelUrl)->body();

                $document_name = $shipmentNumber . '-SKYnet-AWB.pdf';
                $local_path = storage_path() . '/labels/' . $document_name;

                file_put_contents($local_path, $labelContent);

                $remoteFilePath = 'KE-UPS/AWB/' . $document_name;

                try {
                    Storage::disk('azure')->put($remoteFilePath, file_get_contents($local_path));
                } catch (Exception $ex) {
                    Log::warning($ex->getMessage());
                    return [false, $ex->getMessage(), null];
                }


                $this->processDocument([
                    'shipmentID' => $shipment->Id,
                    'pkgId' => $shipment->Id,
                    'description' => 'SkyNetAWB',
                    'documentName' => $document_name,
                    'documentPath' => $remoteFilePath,
                    'user' => Auth::user()->full_name,
                ]);

                $call_response = json_encode($responseData);

                if (isset($responseData[0]['ShipmentNumber']) && !empty($responseData[0]['ShipmentNumber'])) {
                    // save the shipment response and no
                    FIT_ExpressShipmentInfo::where('Id', $shipment->Id)->update([
                        'UPSTrackingNo' => $shipmentNumber,
                        'ShipmentStatus' => 'Submitted',
                        'ProcessingStatus' => 'Processed',
                        'UPSSubmitDate' => $request->SubmitionDate ?? Carbon::now(),
                        'ShipmentDataSent' => json_encode($jsonPayload),
                        'ZPLFileString' => $call_response,
                    ]);
                }

                // update packages
                DB::table('FIT_ExpressProductDetails')->where('ExpressShipmentInfoID', $shipment->Id)->update([
                    'AWBFilePath' => 'KE-UPS/AWB/' . $document_name,
                    'PackageTrackingNo' => $shipmentNumber,
                    'AWBFileName' => $document_name
                ]);

                FacadesFile::delete($local_path);

                return [true, 'Shipment processed successfully', $shipment->Id, $shipmentNumber, $labelUrl];
            } else {
                // Unexpected response format
                return [false, 'Unexpected response format. SKYNET API response: ' . json_encode($responseData), $shipment->Id];
            }
        } else {
            // Failed HTTP request
            return [false, 'Failed to make HTTP request to SKYNET API', $shipment->Id];
        }
    }

    public function processShipmentEmirates($shipment)
    {
        Log::info('Starting processShipmentEmirates for shipment ID: ' . $shipment->Id);

        $shipmentId = $shipment->Id;
        Log::info('Shipment ID: ' . $shipmentId);

        $result = $this->executeEmiratesStoredProcedure($shipmentId);
        Log::info('Stored procedure result: ' . json_encode($result));

        // Check for failure in the stored procedure execution
        if ($result['status'] === 'Failed') {
            Log::error('Stored procedure failed for shipment ID: ' . $shipmentId);
            return [false, 'Failed to retrieve Emirate payload', $shipment->Id];
        }

        // Extract the JSON payload from the stored procedure result
        $jsonPayload = $result['jsonQuery'];
        Log::info('JSON Payload: ' . $jsonPayload);

        // Decode the JSON string to convert it into an array
        $dataArray = json_decode($jsonPayload, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::error('JSON decoding failed: ' . json_last_error_msg());
            return [false, 'Invalid JSON payload', $shipment->Id];
        }
        Log::info('Decoded Data Array: ' . json_encode($dataArray));

        // Make a POST request to the Emirates API with the retrieved payload
        $endpoint = '/api/Shipments/create';
        $apiUrl = $this->apiBaseUrlEmirates . $endpoint;
        Log::info('API URL: ' . $apiUrl);

        $headers = [
            'Content-Type' => 'application/json',
            'Token' => $this->emirateApiKey,
        ];
        Log::info('Request Headers: ' . json_encode($headers));

        $response = Http::withHeaders($headers)->post($apiUrl, $dataArray);
        Log::info('POST Response Status: ' . $response->status());

        // Check for HTTP request success
        if ($response->successful()) {
            $responseData = $response->json();
            // Log only the first 500 characters to avoid huge logs
            Log::info('Emirates API Response (truncated): ' . substr(json_encode($responseData), 0, 50) . '...');


            // Check for success in Emirates API response
            if (isset($responseData['awbNumber']) && !empty($responseData['awbNumber'])) {
                // Shipment processed successfully
                $shipmentNumber = $responseData['awbNumber'];
                $labelUrl = $responseData['labelUrl'];
                Log::info('Shipment Number: ' . $shipmentNumber);
                Log::info('Label URL: ' . $labelUrl);

                // Ensure full URL for label
                $labelUrl = strpos($labelUrl, 'http') === 0 ? $labelUrl : rtrim($this->apiBaseUrlEmirates, '/') . $labelUrl;
                Log::info('Constructed Label URL: ' . $labelUrl);

                // Get and validate label content with retry mechanism
                $maxRetries = 3;
                $retryCount = 0;
                $labelContent = null;

                while ($retryCount < $maxRetries) {
                    $labelResponse = Http::withHeaders([
                        'Token' => $this->emirateApiKey,
                        'Accept' => 'application/pdf',
                    ])->withOptions([
                        'allow_redirects' => [
                            'max' => 5,
                            'strict' => true,
                            'referer' => true,
                            'protocols' => ['http', 'https'],
                        ],
                    ])->get($labelUrl);
                    Log::info('Label Fetch Attempt ' . ($retryCount + 1) . ' Status: ' . $labelResponse->status());
                    Log::info('Label Response Headers: ' . json_encode($labelResponse->headers()));

                    if ($labelResponse->successful()) {
                        $labelContent = $labelResponse->body();
                        Log::info('Label Content Size: ' . strlen($labelContent) . ' bytes');
                        Log::info('Label Content Preview: ' . substr($labelContent, 0, 10));

                        if (strpos($labelContent, '%PDF') === 0) {
                            break;
                        }
                        Log::warning('Invalid PDF content from labelUrl: ' . $labelUrl);
                    } else {
                        Log::error('Label fetch failed: ' . $labelResponse->status() . ' - ' . $labelResponse->body());
                    }
                    $retryCount++;
                    sleep(2); // Wait 2 seconds before retrying
                }

                if ($labelContent === null) {
                    Log::error('Failed to fetch valid PDF after ' . $maxRetries . ' retries');
                    return [false, 'Failed to fetch valid PDF after retries', $shipment->Id];
                }

                // Save to local file
                $document_name = $shipmentNumber . '-Emirates-AWB.pdf';
                $local_path = storage_path('labels/' . $document_name);
                $directory = storage_path('labels');
                Log::info('Local File Path: ' . $local_path);

                // Ensure directory exists
                if (!is_dir($directory)) {
                    mkdir($directory, 0755, true);
                    Log::info('Created directory: ' . $directory);
                }

                $bytesWritten = file_put_contents($local_path, $labelContent);
                if ($bytesWritten === false || $bytesWritten === 0) {
                    Log::error('Failed to write label file to: ' . $local_path);
                    return [false, 'Failed to write label file', $shipment->Id];
                }
                Log::info('Label file written: ' . $bytesWritten . ' bytes');

                // Verify local file content
                $localContent = file_get_contents($local_path);
                Log::info('Local File Size After Write: ' . strlen($localContent) . ' bytes');
                Log::info('Local File Content Preview: ' . substr($localContent, 0, 10));

                $remoteFilePath = 'KE-UPS/AWB/' . $document_name;

                try {
                    Storage::disk('azure')->put($remoteFilePath, file_get_contents($local_path));
                    Log::info('File uploaded to Azure: ' . $remoteFilePath);
                } catch (Exception $ex) {
                    Log::error('Azure upload failed: ' . $ex->getMessage());
                    return [false, 'Azure upload failed: ' . $ex->getMessage(), $shipment->Id];
                }

                $this->processDocument([
                    'shipmentID' => $shipment->Id,
                    'pkgId' => $shipment->Id,
                    'description' => 'EmiratesAWB',
                    'documentName' => $document_name,
                    'documentPath' => $remoteFilePath,
                    'user' => Auth::user()->full_name,
                ]);
                Log::info('Document processed for shipment ID: ' . $shipment->Id);

                $call_response = json_encode($responseData);

                if (isset($responseData['awbNumber']) && !empty($responseData['awbNumber'])) {
                    // Save the shipment response and tracking number
                    FIT_ExpressShipmentInfo::where('Id', $shipment->Id)->update([
                        'UPSTrackingNo' => $shipmentNumber,
                        'ShipmentStatus' => 'Submitted',
                        'ProcessingStatus' => 'Processed',
                        'UPSSubmitDate' => $request->SubmitionDate ?? Carbon::now(),
                        'ShipmentDataSent' => json_encode($jsonPayload),
                        'ZPLFileString' => $call_response,
                    ]);
                    Log::info('Updated FIT_ExpressShipmentInfo for shipment ID: ' . $shipment->Id);
                }

                // Update packages
                DB::table('FIT_ExpressProductDetails')->where('ExpressShipmentInfoID', $shipment->Id)->update([
                    'AWBFilePath' => 'KE-UPS/AWB/' . $document_name,
                    'PackageTrackingNo' => $shipmentNumber,
                    'AWBFileName' => $document_name
                ]);
                Log::info('Updated FIT_ExpressProductDetails for shipment ID: ' . $shipment->Id);

                // Temporarily skip deletion for debugging
                // FacadesFile::delete($local_path);
                Log::info('Local file preserved for debugging: ' . $local_path);

                return [true, 'Shipment processed successfully', $shipment->Id, $shipmentNumber, $labelUrl];
            } else {
                // Handle case where API response indicates failure
                $errorMessage = $responseData['detail'] ?? $responseData['error'] ?? 'Internal Server Error';
                Log::error('Emirates API error: ' . $errorMessage);
                return [false, 'Emirates API error: ' . $errorMessage, $shipment->Id];
            }
        } else {
            $responseData = $response->json();
            Log::error('POST request failed: ' . $response->status() . ' - ' . json_encode($responseData));

            if (isset($responseData['errors'])) {
                // Extract and format unique detailed error messages
                $errorDetails = [];
                foreach ($responseData['errors'] as $error) {
                    $uniqueErrors = array_unique($error);
                    $errorDetails = array_merge($errorDetails, $uniqueErrors);
                }
                $errorDetails = array_unique($errorDetails);
                $errorMessage = implode("; ", $errorDetails);
            } else {
                $errorMessage = $responseData['error'] ?? 'Internal Server Error';
            }
            Log::error('Emirates error: ' . $errorMessage);
            return [false, 'Emirates error: ' . $errorMessage, $shipment->Id];
        }
    }


    //SKYNET Stored Procedure
    private function executeSKYNETStoredProcedure($shipmentId)
    {
        $result = DB::select('
            DECLARE @return_value int,
                    @Status varchar(10),
                    @Remark varchar(100),
                    @JsonQuery nvarchar(max)

            EXEC @return_value = [dbo].[sp_SkyNetShipmentJson]

                @ShipmentID = ?,
                @Status = @Status OUTPUT,
                @Remark = @Remark OUTPUT,
                @JsonQuery = @JsonQuery OUTPUT

            SELECT @Status as Status, @Remark as Remark, @JsonQuery as JsonQuery, @return_value as ReturnValue
        ', [$shipmentId]);

        // The result will contain the output parameters
        $status = $result[0]->Status;
        $remark = $result[0]->Remark;
        $jsonQuery = $result[0]->JsonQuery;
        $returnValue = $result[0]->ReturnValue;

        return ['status' => $status, 'remark' => $remark, 'jsonQuery' => $jsonQuery, 'returnValue' => $returnValue];
    }

    //Emirates post Stored Procedure
    private function executeEmiratesStoredProcedure($shipmentId)
    {
        $result = DB::select('
            DECLARE @return_value int,
                    @Status varchar(10),
                    @Remark varchar(100),
                    @JsonQuery nvarchar(max)

            EXEC @return_value = [dbo].[sp_EmiratesPostShipmentJson]
                @ShipmentID = ?,
                @Status = @Status OUTPUT,
                @Remark = @Remark OUTPUT,
                @JsonQuery = @JsonQuery OUTPUT

            SELECT @Status as Status, @Remark as Remark, @JsonQuery as JsonQuery, @return_value as ReturnValue
        ', [$shipmentId]);

        // The result will contain the output parameters
        $status = $result[0]->Status;
        $remark = $result[0]->Remark;
        $jsonQuery = $result[0]->JsonQuery;
        $returnValue = $result[0]->ReturnValue;

        return ['status' => $status, 'remark' => $remark, 'jsonQuery' => $jsonQuery, 'returnValue' => $returnValue];
    }

    private function executeUPSStoredProcedure($shipmentId)
    {
        $result = DB::select('
            DECLARE @return_value int,
                    @Status varchar(10),
                    @Remark varchar(100),
                    @JsonQuery nvarchar(max)

            SET NOCOUNT ON;EXEC @return_value = [dbo].[sp_UPShipmentJson]
                @ShipmentID = ?,
                @Status = @Status OUTPUT,
                @Remark = @Remark OUTPUT,
                @JsonQuery = @JsonQuery OUTPUT

            SELECT @Status as Status, @Remark as Remark, @JsonQuery as JsonQuery, @return_value as ReturnValue
        ', [$shipmentId]);

        // The result will contain the output parameters
        $status = $result[0]->Status;
        $remark = $result[0]->Remark;
        $jsonQuery = $result[0]->JsonQuery;
        $returnValue = $result[0]->ReturnValue;

        return ['status' => $status, 'remark' => $remark, 'jsonQuery' => $jsonQuery, 'returnValue' => $returnValue];
    }

    public function getUpsAccessToken()
    {
        $endpoint = '/security/v1/oauth/token';
        $url = $this->upsBaseUrl . $endpoint;

        try {
            $response = Http::withBasicAuth($this->upsUserName, $this->upsPassword)
                ->asForm()
                ->post($url, [
                    'grant_type' => 'client_credentials',
                ]);

            if ($response->successful()) {
                // Return only the access token string
                return $response->json('access_token');
            }

            // Log error if token retrieval failed
            \Log::error('UPS Token Request Failed: ' . $response->body());
            return null;
        } catch (\Exception $e) {
            // Log any exception that occurred during the token request
            \Log::error('UPS Token Request Failed: ' . $e->getMessage());
            return null;
        }
    }

    public function processShipmentUPS($shipment)
    {
        $shipmentId = $shipment->Id;
        $result = $this->executeUPSStoredProcedure($shipmentId);

        if ($result['status'] === 'Failed') {
            return [false, 'Failed to retrieve UPS payload', $shipment->Id];
        }

        $jsonPayload = $result['jsonQuery'];
        $dataArray = json_decode($jsonPayload, true);

        $endpoint = '/api/shipments/v2403/ship';
        $apiUrl = $this->upsBaseUrl . $endpoint;

        $accessToken = $this->getUpsAccessToken();

        if (!$accessToken) {
            return [false, 'Failed to retrieve UPS access token', $shipment->Id];
        }

        $response = Http::withToken($accessToken)->post($apiUrl, $dataArray);

        if ($response->successful()) {
            $responseData = $response->json();

            if (isset($responseData['ShipmentResponse']['ShipmentResults'])) {
                $shipmentResults = $responseData['ShipmentResponse']['ShipmentResults'];
                $trackingNumber = $shipmentResults['ShipmentIdentificationNumber'];
                $labelBase64 = $shipmentResults['PackageResults'][0]['ShippingLabel']['GraphicImage'] ?? null;

                if ($labelBase64) {
                    // Decode the GIF label from Base64
                    $decodedLabel = base64_decode($labelBase64);
                    $documentName = $trackingNumber . '-UPS-Label.gif';
                    $localPath = storage_path('labels/' . $documentName);

                    // Write the GIF file locally
                    file_put_contents($localPath, $decodedLabel);

                    // Define remote file path on Azure
                    $remoteFilePath = 'KE-UPS/AWB/' . $documentName;

                    try {
                        // Upload the GIF file to Azure
                        Storage::disk('azure')->put($remoteFilePath, file_get_contents($localPath));

                        // Process the document record with GIF path
                        $this->processDocument([
                            'shipmentID' => $shipment->Id,
                            'pkgId' => $shipment->Id,
                            'description' => 'UPS Shipment Label',
                            'documentName' => $documentName,
                            'documentPath' => $remoteFilePath,
                            'user' => Auth::user()->full_name,
                        ]);

                        $callResponse = json_encode($responseData);

                        // Update shipment information in the database
                        FIT_ExpressShipmentInfo::where('Id', $shipment->Id)->update([
                            'UPSTrackingNo' => $trackingNumber,
                            'ShipmentStatus' => 'Submitted',
                            'ProcessingStatus' => 'Processed',
                            'UPSSubmitDate' => $request->SubmitionDate ?? Carbon::now(),
                            'ShipmentDataSent' => json_encode($jsonPayload),
                            'ZPLFileString' => $callResponse,
                        ]);

                        DB::table('FIT_ExpressProductDetails')->where('ExpressShipmentInfoID', $shipment->Id)->update([
                            'AWBFilePath' => $remoteFilePath,
                            'PackageTrackingNo' => $trackingNumber,
                            'AWBFileName' => $documentName,
                        ]);

                        // Clean up local file
                        \File::delete($localPath);

                        return [true, 'UPS Shipment processed successfully with GIF label', $shipment->Id, $trackingNumber, $remoteFilePath];
                    } catch (\Exception $ex) {
                        \Log::warning($ex->getMessage());
                        return [false, $ex->getMessage(), null];
                    }
                } else {
                    return [false, 'UPS API response missing label information', $shipment->Id];
                }
            } else {
                $errorMessage = $responseData['error'] ?? 'Unknown error in UPS response';
                return [false, 'UPS API error: ' . $errorMessage, $shipment->Id];
            }
        } else {
            $responseData = $response->json();
            $errorDetails = [];

            if (isset($responseData['response']['errors'])) {
                foreach ($responseData['response']['errors'] as $error) {
                    $errorCode = $error['code'] ?? 'Unknown code';
                    $errorMessage = $error['message'] ?? 'Unknown error message';
                    $errorDetails[] = "Code: {$errorCode}, Message: {$errorMessage}";
                }
            } else {
                $errorDetails[] = $responseData['error'] ?? 'Internal Server Error';
            }

            $formattedErrorMessage = implode("; ", $errorDetails);
            return [false, $formattedErrorMessage, $shipment->Id];
        }
    }


    public function processShipmentUPS_PDF($shipment)
    {
        $shipmentId = $shipment->Id;
        $result = $this->executeUPSStoredProcedure($shipmentId);

        if ($result['status'] === 'Failed') {
            return [false, 'Failed to retrieve UPS payload', $shipment->Id];
        }

        $jsonPayload = $result['jsonQuery'];

        $dataArray = json_decode($jsonPayload, true);

        $endpoint = '/api/shipments/v2403/ship';
        $apiUrl = $this->upsBaseUrl . $endpoint;

        $accessToken = $this->getUpsAccessToken();

        if (!$accessToken) {
            return [false, 'Failed to retrieve UPS access token', $shipment->Id];
        }

        $response = Http::withToken($accessToken)->post($apiUrl, $dataArray);

        if ($response->successful()) {
            $responseData = $response->json();

            if (isset($responseData['ShipmentResponse']['ShipmentResults'])) {
                $shipmentResults = $responseData['ShipmentResponse']['ShipmentResults'];

                $trackingNumber = $shipmentResults['ShipmentIdentificationNumber'];
                $labelBase64 = $shipmentResults['PackageResults'][0]['ShippingLabel']['GraphicImage'] ?? null;

                if ($labelBase64) {
                    $decodedLabel = base64_decode($labelBase64);
                    $documentName = $trackingNumber . '-UPS-Label.pdf';
                    $localPath = storage_path('labels/' . $documentName);

                    file_put_contents($localPath, $decodedLabel);

                    $remoteFilePath = 'KE-UPS/AWB/' . $documentName;

                    try {
                        Storage::disk('azure')->put($remoteFilePath, file_get_contents($localPath));
                    } catch (\Exception $ex) {
                        \Log::warning($ex->getMessage());
                        return [false, $ex->getMessage(), null];
                    }

                    $this->processDocument([
                        'shipmentID' => $shipment->Id,
                        'pkgId' => $shipment->Id,
                        'description' => 'UPS Shipment Label',
                        'documentName' => $documentName,
                        'documentPath' => $remoteFilePath,
                        'user' => Auth::user()->full_name,
                    ]);

                    $callResponse = json_encode($responseData);

                    FIT_ExpressShipmentInfo::where('Id', $shipment->Id)->update([
                        'UPSTrackingNo' => $trackingNumber,
                        'ShipmentStatus' => 'Submitted',
                        'ProcessingStatus' => 'Processed',
                        'UPSSubmitDate' => \Carbon\Carbon::now(),
                        'ShipmentDataSent' => json_encode($jsonPayload),
                        'ZPLFileString' => $callResponse,
                    ]);

                    DB::table('FIT_ExpressProductDetails')->where('ExpressShipmentInfoID', $shipment->Id)->update([
                        'AWBFilePath' => $remoteFilePath,
                        'PackageTrackingNo' => $trackingNumber,
                        'AWBFileName' => $documentName,
                    ]);

                    \File::delete($localPath);

                    return [true, 'UPS Shipment processed successfully', $shipment->Id, $trackingNumber, $remoteFilePath];
                } else {
                    return [false, 'UPS API response missing label information', $shipment->Id];
                }
            } else {
                $errorMessage = $responseData['error'] ?? 'Unknown error in UPS response';
                return [false, 'UPS API error: ' . $errorMessage, $shipment->Id];
            }
        } else {
            // Handle HTTP request failure with detailed error parsing
            $responseData = $response->json();
            $errorDetails = [];

            if (isset($responseData['response']['errors'])) {
                foreach ($responseData['response']['errors'] as $error) {
                    $errorCode = $error['code'] ?? 'Unknown code';
                    $errorMessage = $error['message'] ?? 'Unknown error message';
                    $errorDetails[] = "Code: {$errorCode}, Message: {$errorMessage}";
                }
            } else {
                $errorDetails[] = $responseData['error'] ?? 'Internal Server Error';
            }

            $formattedErrorMessage = implode("; ", $errorDetails);
            return [false, $formattedErrorMessage, $shipment->Id];
        }
    }

    public function processShipmentUPSOLD($shipment = null)
    {
        $account = Auth::user();
        //* DICTIONARY
        /**
         * ClientCode -  ups account number
         * UPSPassCode -  ups login password
         * ShippingAccount -  ups account number for shipping
         * UPSAPIID -  ups
         * UPSLoginID - ups login id / username
         */
        $validated['shipmentID'] = '';
        //ajax request
        if (\request()->ajax()) {
            $validated = \request()->validate([
                'shipmentID' => 'required'
            ]);
        } else {
            $validated['shipmentID'] = $shipment;
        }

        $shipments = FIT_ExpressShipmentInfo::join('FIT_ExpressPartyDetails AS SF', function ($shipFromJoin) {
            $shipFromJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'SF.ExpressShipmentInfoID');
            $shipFromJoin->where('SF.PartyType', '=', 'shipFrom');
        })->join('FIT_ExpressPartyDetails AS ST', function ($shipToJoin) {
            $shipToJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'ST.ExpressShipmentInfoID');
            $shipToJoin->where('ST.PartyType', '=', 'shipTo');
        })->join('FIT_ExpressPaymentDetails AS PD', function ($paymentDetailsJoin) {
            $paymentDetailsJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'PD.ExpressShipmentInfoID');
        })->join('FIT_ExpressProductDetails AS PRD', function ($productDetailsJoin) {
            $productDetailsJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'PRD.ExpressShipmentInfoID');
        })->where('FIT_ExpressShipmentInfo.Id', $validated['shipmentID'])
            ->whereNull('FIT_ExpressShipmentInfo.DeletedOn')
            ->where('FIT_ExpressShipmentInfo.IsDeleted', 0)
            ->where('FIT_ExpressShipmentInfo.IsActive', 1)
            ->whereNull('PRD.DeletedOn')
            ->where('PRD.IsDeleted', 0)
            ->where('PRD.IsActive', 1)
            ->select([
                'FIT_ExpressShipmentInfo.ShipmentReferenceNo1 as ShipmentReferenceNo1',
                'FIT_ExpressShipmentInfo.ShipmentReferenceNo2 as ShipmentReferenceNo2',
                'FIT_ExpressShipmentInfo.GoodDescription as GoodsDescription',
                'FIT_ExpressShipmentInfo.TotalPackages as TotalPackages',
                'FIT_ExpressShipmentInfo.TotalChgWeight as TotalChgWeight',
                'FIT_ExpressShipmentInfo.PaymentTerms as PaymentTerms',
                'SF.CompanyName           AS ShipFromCompanyName',
                'SF.CompanyName           AS ShipFromCompanyName',
                'SF.ShipFromAttentionName AS ShipFromAttentionName',
                'SF.AddressLine1          AS ShipFromAddressLine1',
                'SF.AddressLine2          AS ShipFromAddressLine2',
                'SF.PinCode               AS ShipFromPinCode',
                'SF.City                  AS ShipFromCity',
                'SF.ProvinceCode          AS ShipFromProvinceCode',
                'SF.CountryCode           AS ShipFromCountryCode',
                'SF.ContractEmailID       AS ShipFromContractEmailID',
                'SF.ContactPhoneNoCode    AS ShipFromContactPhoneNoCode',
                'SF.ContactPhoneNo        AS ShipFromContactPhoneNo',

                'ST.CompanyName           AS ShipToCompanyName',
                'ST.CompanyName           AS ShipToCompanyName',
                'ST.ShipFromAttentionName AS ShipToAttentionName',
                'ST.AddressLine1          AS ShipToAddressLine1',
                'ST.AddressLine2          AS ShipToAddressLine2',
                'ST.PinCode               AS ShipToPinCode',
                'ST.City                  AS ShipToCity',
                'ST.ProvinceCode          AS ShipToProvinceCode',
                'ST.CountryCode           AS ShipToCountryCode',
                'ST.ContractEmailID       AS ShipToContractEmailID',
                'ST.ContactPhoneNoCode    AS ShipToContactPhoneNoCode',
                'ST.ContactPhoneNo        AS ShipToContactPhoneNo',
            ])->first();

        $shipmentPackages = FIT_ExpressProductDetail::where('ExpressShipmentInfoID', $validated['shipmentID'])
            ->where('IsDeleted', 0)
            ->where('IsActive', 1)
            ->whereNull('DeletedOn')
            ->select(
                'Id',
                'Length AS Length',
                'Width AS Width',
                'Height AS Height',
                'ChgWeight AS ChgWeight',
                'Packages AS Packages',
                'PackageType AS PackageType',
                'Description AS PackageDescription',
                'ProductReferenceNo1',
                'ProductReferenceNo2',
                'ProductBarcodeIndicator',
                'ProductInsuranceRequired'
            )->get();

        // dd($shipments, $shipmentPackages);

        if (empty($shipments)) {
            Log::info('No Shipment Found. ID: ' . $validated['shipmentID']);
            Alert::info('No Shipment Found.');
            return redirect()->route('home');
        }
        // Start shipment
        $shipment = new \Ups\Entity\Shipment;
        // Set shipper
        $shipper = $shipment->getShipper();
        $shipper->setShipperNumber($account->userProfile->ShippingAccount);
        $shipper->setName(htmlentities($shipments->ShipFromCompanyName));
        $shipper->setCompanyName(htmlentities($shipments->ShipFromCompanyName));
        $shipper->setAttentionName(htmlentities($shipments->ShipFromAttentionName));
        $shipperAddress = $shipper->getAddress();
        $shipperAddress->setAddressLine1(htmlentities($shipments->ShipFromAddressLine1));
        $shipperAddress->setAddressLine2(htmlentities($shipments->ShipFromAddressLine2));
        $shipperAddress->setPostalCode($shipments->ShipFromPinCode);
        $shipperAddress->setCity($shipments->ShipFromCity);
        $shipperAddress->setStateProvinceCode($shipments->ShipFromProvinceCode); // required in US
        $shipperAddress->setCountryCode($shipments->ShipFromCountryCode);
        $shipper->setAddress($shipperAddress);
        $shipper->setEmailAddress($shipments->ShipFromContractEmailID);
        $shipper->setPhoneNumber($shipments->ShipFromContactPhoneNoCode . '' . $shipments->ShipFromContactPhoneNo);
        $shipment->setShipper($shipper);

        // ship To
        $shipTo = new ShipTo();
        $shipToAddress = new Address();
        $shipToAddress->setAddressLine1(htmlentities($shipments->ShipToAddressLine1));
        $shipToAddress->setAddressLine2(htmlentities($shipments->ShipToAddressLine2));
        $shipToAddress->setPostalCode($shipments->ShipToPinCode);
        $shipToAddress->setCity($shipments->ShipToCity);
        $shipToAddress->setStateProvinceCode($shipments->ShipToProvinceCode); // Required in US
        $shipToAddress->setCountryCode($shipments->ShipToCountryCode);
        $shipTo->setAddress($shipToAddress);
        $shipTo->setCompanyName(htmlentities($shipments->ShipToCompanyName));
        $shipTo->setAttentionName(htmlentities($shipments->ShipToAttentionName));
        $shipTo->setEmailAddress($shipments->ShipToContractEmailID);
        $shipTo->setPhoneNumber($shipments->ShipToContactPhoneNoCode . '' . $shipments->ShipToContactPhoneNo);
        $shipment->setShipTo($shipTo);

        // From address
        $shipFrom = new ShipFrom();
        $shipFromAddress = new Address();
        $shipFromAddress->setAddressLine1($shipments->ShipFromAddressLine1);
        $shipFromAddress->setAddressLine2($shipments->ShipFromAddressLine2);
        $shipFromAddress->setPostalCode($shipments->ShipFromPinCode);
        $shipFromAddress->setCity($shipments->ShipFromCity);
        $shipFromAddress->setStateProvinceCode($shipments->ShipFromProvinceCode);
        $shipFromAddress->setCountryCode($shipments->ShipFromCountryCode);
        $shipFrom->setAddress($shipFromAddress);
        $shipFrom->setName($shipments->ShipFromCompanyName);
        // $shipFrom->getName()
        $shipFrom->setAttentionName($shipments->ShipFromAttentionName);
        $shipFrom->setCompanyName($shipments->ShipFromCompanyName);
        $shipFrom->setEmailAddress($shipments->ShipFromContractEmailID);
        $shipFrom->setPhoneNumber($shipments->ShipFromContactPhoneNoCode . '' . $shipments->ShipFromContactPhoneNo);
        $shipment->setShipFrom($shipFrom);

        // Set shipment service
        $service = new Service;
        $service->setCode('65'); //'UPS Worldwide Saver'
        $service->setDescription($service->getName());
        $shipment->setService($service);

        // Set shipment description
        $shipment->setDescription(htmlspecialchars($shipments->GoodsDescription));

        foreach ($shipmentPackages as $shipmentPakcage) {
            // Add shipment Package
            $package = new Package();
            $package->getPackagingType()->setCode($shipments->PackageType ?? '02'); // 02 my package 01 letter/envelope
            $package->getPackageWeight()->setWeight($shipmentPakcage->ChgWeight);
            $weightUnit = new UnitOfMeasurement;
            $weightUnit->setCode(UnitOfMeasurement::UOM_KGS); //KGS
            $weightUnit->setDescription('Kilograms');
            $package->getPackageWeight()->setUnitOfMeasurement($weightUnit);

            // Set dimensions
            $dimensions = new Dimensions();
            $dimensions->setHeight($shipmentPakcage->Height);
            $dimensions->setWidth($shipmentPakcage->Width);
            $dimensions->setLength($shipmentPakcage->Length);
            $unit = new UnitOfMeasurement;
            $unit->setCode(UnitOfMeasurement::UOM_CM); //CM
            $unit->setDescription('Centimeters');
            $dimensions->setUnitOfMeasurement($unit);
            $package->setDimensions($dimensions);

            //TODO: set Product reference number one
            $referenceNumber = new ReferenceNumber;
            $referenceNumber->setCode(ReferenceNumber::CODE_TRANSACTION_REFERENCE_NUMBER);
            $referenceNumber->setValue($shipmentPakcage->ProductReferenceNo1);
            $referenceNumber->setBarCodeIndicator($shipmentPakcage->ProductBarcodeIndicator);
            $package->setReferenceNumber($referenceNumber);

            //TODO: set Product reference number two
            $referenceNumber2 = new ReferenceNumber;
            $referenceNumber2->setCode(ReferenceNumber::CODE_TRANSACTION_REFERENCE_NUMBER);
            $referenceNumber2->setValue($shipmentPakcage->ProductReferenceNo2);
            // $referenceNumber2->setBarCodeIndicator($shipmentPakcage->ProductBarcodeIndicator);
            $package->setReferenceNumber2($referenceNumber2);
            // Add descriptions because it is a package
            $package->setDescription(htmlspecialchars($shipments->PackageDescription));
            // Add this package
            $shipment->addPackage($package);
        }

        // Set Reference Number
        $referenceNumber = new ReferenceNumber;
        $referenceNumber->setCode(ReferenceNumber::CODE_TRANSACTION_REFERENCE_NUMBER);
        $referenceNumber->setValue(htmlentities($shipments->ShipmentReferenceNo1));
        // $referenceNumber->setBarCodeIndicator(1);
        $shipment->setReferenceNumber($referenceNumber);

        $referenceNumber2 = new ReferenceNumber;
        $referenceNumber2->setCode(ReferenceNumber::CODE_TRANSACTION_REFERENCE_NUMBER);
        $referenceNumber2->setValue(htmlentities($shipments->ShipmentReferenceNo2));
        $shipment->setReferenceNumber2($referenceNumber2);

        // Shipment total weight
        $shipmentTotalWeight = new ShipmentTotalWeight;
        $shipmentTotalWeight->setWeight($shipments->TotalChgWeight);
        $shipmentTotalWeight->setUnitOfMeasurement($weightUnit);
        $shipment->setShipmentTotalWeight($shipmentTotalWeight);

        //shipment number of packages
        $shipment->setNumOfPiecesInShipment($shipments->TotalPackages);
        // Get shipment info
        try {
            // Set payment information env('SHIPPER_ACCOUNT_NUMBER') '' $account->UPSPassCode,$account->ShippingAccount,$account->UPSAPIID
            // TODO: check shipment (P/P, F/D, F/C)
            if ($shipments->PaymentTerms == "F/D") {
                $itemizedPaymentInformation = new ItemizedPaymentInformation();
                $ship_charge = new ShipmentCharge();
                $ship_charge->setType('01');
                $bill_shipper = new BillShipper();
                $bill_shipper->setAccountNumber($account->userProfile->ShippingAccount);
                $ship_charge->setBillShipper($bill_shipper);
                $itemizedPaymentInformation->setShipmentCharge($ship_charge);
                $shipment->setItemizedPaymentInformation($itemizedPaymentInformation);

                $ship_charge = new ShipmentCharge();
                $ship_charge->setType('02');
                $bill_shipper = new BillShipper();
                $bill_shipper->setAccountNumber($account->userProfile->ShippingAccount);
                $ship_charge->setBillShipper($bill_shipper);
                $itemizedPaymentInformation->setShipmentCharge($ship_charge);
                $shipment->setItemizedPaymentInformation($itemizedPaymentInformation);
            } else {
                $shipment->setPaymentInformation(new PaymentInformation('prepaid', (object) array("AccountNumber" => $account->userProfile->ShippingAccount)));
            }


            // decrypt logins
            $upsLoginPassword = Crypt::decryptString(auth()->User()->userProfile->UPSPassCode);
            $upsLoginId = Crypt::decryptString(auth()->User()->userProfile->UPSLoginID);
            $upsApiId = Crypt::decryptString(auth()->User()->userProfile->UPSAPIID);

            // dd($upsLoginPassword,$upsLoginId,$upsApiId,$account->userProfile->ShippingAccount);
            // env('UPS_ACCESS_KEY')env('UPS_USER_ID')env('UPS_PASSWORD') env('UPS_SANDBOX')
            $api = new Shipping($upsApiId, $upsLoginId, $upsLoginPassword, env('UPS_SANDBOX', true));

            $label_specs = new ShipmentRequestLabelSpecification('ZPL');
            $label_specs->setStockSizeHeight(4);
            $label_specs->setStockSizeWidth(6);

            $confirm = $api->confirm(Shipping::REQ_VALIDATE, $shipment, $label_specs);
            // Confirm holds the digest you need to accept the result
            // dd($confirm);
            $track = '';
            if ($confirm) {
                $accept = $api->accept($confirm->ShipmentDigest);

                $track = $accept->ShipmentIdentificationNumber;

                $label_file = $track . '-AWB-label(s).pdf';
                $awbPath = 'KE-UPS/AWB/' . $label_file;

                $gi = '';
                $isgi = '';
                // dd($accept->PackageResults);

                if (is_array($accept->PackageResults)) {
                    $isgi = base64_decode($accept->PackageResults[0]->LabelImage->InternationalSignatureGraphicImage);

                    foreach ($accept->PackageResults as $key => $packageResult) {
                        $gi .= base64_decode($packageResult->LabelImage->GraphicImage) . '^FT';

                        $pkgId = $shipmentPackages[$key]->Id;
                        //update document  AWBFileName
                        DB::table('FIT_ExpressProductDetails')->where('Id', $pkgId)->update([
                            'AWBFilePath' => $awbPath,
                            'PackageTrackingNo' => $packageResult->TrackingNumber,
                            'AWBFileName' => $label_file,
                        ]);
                    }
                    $this->processDocument([
                        'shipmentID' => $validated['shipmentID'],
                        'pkgId' => $pkgId,
                        'description' => 'AWB',
                        'documentName' => $label_file,
                        'documentPath' => $awbPath,
                        'user' => $account->full_name,
                    ]);
                } else {
                    $isgi = base64_decode($accept->PackageResults->LabelImage->InternationalSignatureGraphicImage);
                    $gi .= base64_decode($accept->PackageResults->LabelImage->GraphicImage);

                    DB::table('FIT_ExpressProductDetails')->where('Id', $shipmentPackages[0]->Id)->update([
                        'AWBFilePath' => $awbPath,
                        'PackageTrackingNo' => $accept->PackageResults->TrackingNumber,
                        'AWBFileName' => $label_file,
                    ]);

                    $this->processDocument([
                        'shipmentID' => $validated['shipmentID'],
                        'pkgId' => $shipmentPackages[0]->Id,
                        'description' => 'AWB',
                        'documentName' => $label_file,
                        'documentPath' => $awbPath,
                        'user' => $account->full_name,
                    ]);
                }


                // extract the shipment no
                $compStr = trim($isgi);
                $shipmentno = str_replace(' ', '', substr(explode('^F', $compStr)[2], 6));

                // save the shipment response and no
                FIT_ExpressShipmentInfo::where('id', $validated['shipmentID'])->update([
                    'UPSTrackingNo' => $track,
                    'UPSShipmentNo' => $shipmentno,
                    'ShipmentStatus' => 'Submitted',
                    'UPSSubmitDate' => \Carbon\Carbon::now(),
                    'ZPLFileString' => $gi,
                ]);

                // generate the label
                $curl = curl_init();
                $headers = array(
                    "Accept: application/pdf",
                    'X-Page-Size: A4',
                    'X-Page-Orientation: Portrait',
                    'X-Rotation: 90',
                    'X-Page-Vertical-Align: Top',
                    // 'X-Page-Layout: 1x2',//<column>x<row>
                    'X-Page-Align: ',
                    'X-Page-Vertical-Align: '
                );
                // adjust print density (8dpmm), label width (4 inches), label height (6 inches), and label index (0) as necessary
                curl_setopt($curl, CURLOPT_URL, 'http://api.labelary.com/v1/printers/8dpmm/labels/5x8/');
                curl_setopt($curl, CURLOPT_POST, TRUE);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $gi);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
                curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
                $result = curl_exec($curl);


                $retry = 0;
                while (curl_errno($curl) == 28 && $retry < 3) {
                    $result = curl_exec($curl);
                    $retry++;
                }


                $filename = $track . '-AWB-label(s).pdf';
                if (curl_getinfo($curl, CURLINFO_HTTP_CODE) == 200) {
                    $file = fopen($filename, 'w');
                    fwrite($file, $result);
                    // upload file
                    Storage::disk('azure')->put($awbPath, file_get_contents($filename));
                    fclose($file);
                    //delete local path
                    File::delete($filename);
                    Log::notice('ZPL File Created.');
                } else {
                    Log::warning('Error:' . $result);
                }
                curl_close($curl);

                // update payment details
                FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', $validated['shipmentID'])->update([
                    'UPSTransportChg' => $accept->ShipmentCharges->TransportationCharges->MonetaryValue,
                    'UPSServiceChg' => $accept->ShipmentCharges->ServiceOptionsCharges->MonetaryValue,
                    'UPSTotalChg' => $accept->ShipmentCharges->TotalCharges->MonetaryValue,
                    'UPSBillingWeight' => $accept->BillingWeight->Weight
                ]);
                if (\request()->ajax()) {
                    return response()->json(['success' => true, 'data' => $confirm], 200);
                } else {
                    Log::notice('Entity Created On UPS');
                    return [true, 'Entity Created On UPS', $track];
                }
            }
        } catch (Exception $e) {
            Log::warning($e->getMessage());
            if (\request()->ajax()) {

                return response()->json(['success' => false, 'error' => $e->getMessage()], 200);
            } else {
                Alert::warning('Error', explode('.', $e->getMessage())[0])->persistent(false, true);
                return [false, $e->getMessage()];
            }
        }
    }

    public function getShipper($accountNo = null)
    {
        $query = "";
        if (\request()->ajax()) {
            $query = \request()['query'];
        } else {
            $query = $accountNo;
        }

        $user = Auth::user();
        // Retrieve the OfficeID from the session
        $officeId = session('CountryId');
        // dd($officeId);
        $results = DB::select("SET NOCOUNT ON; EXEC [dbo].[sp_UPSClientList] @Office = ?,@Filter = ?", [$officeId, $query]);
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
                        "PortName" => $res->PortName,
                        "PortCode" => $res->PortCode,
                        "PortID" => $res->PortID,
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

        return $response;
    }

    public function ajaxValidateReceiverAccount(Request $request)
    {
        $accountNo = $request->input('query');
        $accounts = $this->getShipper($accountNo); // Reuse getShipper method
        $isValid = !empty($accounts) && collect($accounts)->contains('Code', $accountNo);

        return response()->json(['valid' => $isValid]);
    }

    public function generateCashSale($invoiceShipmentData)
    {
        $style = array(
            'position' => 'C',
            'align' => '',
            'stretch' => true,
            'fitwidth' => true,
            'cellfitalign' => '',
            'border' => false,
            'hpadding' => '5',
            'vpadding' => '5',
            'fgcolor' => array(0, 0, 0),
            'bgcolor' => array(),
            'text' => true,
            'font' => 'helvetica',
            'fontsize' => 8,
            'stretchtext' => 4
        );


        $payment = FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', $invoiceShipmentData['shipmentID'])->first();
        // dd($invoiceShipmentData, $payment);
        $receipt_no = ($payment->ReceiptNo == '') ? $payment->generateReceiptNo() : $payment->ReceiptNo;
        $invoiceShipmentData['ReceiptNo'] = $receipt_no;

        $html2pdf = new TCPDF('L', PDF_UNIT, 'A5', true, 'UTF-8', false);
        // $html2pdf->SetAutoPageBreak(TRUE, 0);
        // $html2pdf->setFontSubsetting(false);
        // $params = $html2pdf->serializeTCPDFtagParameters([$invoiceShipmentData['ReceiptNo'], "C93", 65, 1, "", "", "", $style, "N"]);
        $params = $html2pdf->serializeTCPDFtagParameters([$invoiceShipmentData['ReceiptNo'], "C93", 65, 1, 80, 25, 0.4, $style, "N"]);
        $dt = [
            'barcode' => $params,
            'data' => $invoiceShipmentData,
            'payment' => $payment
        ];
        // pdf view
        $content = view('docs.cashSale', $dt)->render();
        $receiptFileName = $invoiceShipmentData['ReceiptNo'] . '-Receipt.pdf';

        $invoice_local_path = public_path('invoices/' . $receiptFileName);

        try {

            $html2pdf->SetCreator(PDF_CREATOR);
            $html2pdf->SetAuthor('Freight In Time');
            $html2pdf->SetTitle('Local Shipment Receipt');
            $html2pdf->SetSubject('Waybill Receipt');
            $html2pdf->SetKeywords('Freight, Shipment, Shipping, Receipt, Airwaybill');
            // remove default header/footer
            $html2pdf->setPrintHeader(false);
            $html2pdf->setPrintFooter(false);
            // set default monospaced font
            // $html2pdf->SetDefaultMonospacedFont(html2pdf_FONT_MONOSPACED);
            // set margins
            $html2pdf->SetMargins(3, 5, 2, false);
            // set image scale factor
            $html2pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
            $html2pdf->SetFont('times', '', 10);
            $html2pdf->AddPage();
            // $html2pdf->setDefaultFont('arial');
            // $html2pdf->setModeDebug();
            $html2pdf->writeHTML($content);
            // save to invoice folder i
            $html2pdf->Output($invoice_local_path, 'F');
            // upload to azure
            $remote_path = 'KE-UPS/Receipt/' . $receiptFileName;
            // TODO: schedule file upload to azure
            $store = Storage::disk('azure')->put($remote_path, file_get_contents($invoice_local_path));

            if ($store) {
                //unlink from local storage
                File::delete($invoice_local_path);
            }


            DB::table('FIT_ExpressPaymentDetails')->where('Id', $payment->Id)
                ->update(['ReceiptNo' => $invoiceShipmentData['ReceiptNo']]);

            Log::notice('Receipt Generated.');
        } catch (Exception $e) {
            Log::warning($e->getMessage());
            return [false, $e->getMessage()];
        }

        $data = [
            'shipmentID' => $invoiceShipmentData['shipmentID'],
            'description' => 'Receipt',
            'documentName' => $receiptFileName,
            'documentPath' => 'KE-UPS/Receipt/' . $receiptFileName,
            'user' => Auth::user()->full_name,
        ];

        $this->processDocument($data);

        return [true, $receipt_no];
    }

    public function sendShipperMail($shipmentMailData, $criteria = false)
    {
        // TODO: minify this function
        $data = [];
        if (!\request()->ajax()) {
            // dd($shipmentMailData['mailToName']);
            // filename & shipfrom email
            $data['mailToName'] = $shipmentMailData['mailToName'];
            $data['mailTo'] = $shipmentMailData['mailTo'];
            $data['shipmentInfo'] = [
                'shipmentNo' => $shipmentMailData['shipmentInfo']['shipmentNo'],
                'destCountry' => $shipmentMailData['shipmentInfo']['destCountry'],
                'totalPackages' => $shipmentMailData['shipmentInfo']['totalPackages'],
                'chgWeight' => $shipmentMailData['shipmentInfo']['chgWeight'],
            ];

            $data['paymentDetails'] = [
                'amountPaid' => $shipmentMailData['paymentDetails']['amountPaid'],
                'paymentMode' => $shipmentMailData['paymentDetails']['paymentMode'],
                'transactionNo' => $shipmentMailData['paymentDetails']['transactionNo'],
                'receiptNo' => $shipmentMailData['paymentDetails']['receiptNo'],
            ];

            $data['shipToCountry'] = $shipmentMailData['shipToCountry'];
            //Log::info('Email data ready.');
            $invoice_path = Storage::disk('azure')->url('KE-UPS/Receipt/' . $shipmentMailData['paymentDetails']['receiptNo'] . '-Receipt.pdf');
            //Log::info('Azure Invoice path obtained.');
            //one or many waybills
            $label_path = '';
            if (Storage::disk('azure')->exists('KE-UPS/AWB/' . $shipmentMailData['shipmentInfo']['shipmentNo'] . '-AWB-label(s).pdf')) {
                $label_path = Storage::disk('azure')->url('KE-UPS/AWB/' . $shipmentMailData['shipmentInfo']['shipmentNo'] . '-AWB-label(s).pdf');
            } else {
                $label_path = Storage::disk('azure')->url('KE-UPS/AWB/' . $shipmentMailData['shipmentInfo']['shipmentNo'] . '-AWB.gif');
            }
            //Log::info(('Azure Label Path Obtained.'));
            $data['mailToAttachment'] = [$label_path];
            $data['ServiceType'] = $shipmentMailData['ServiceType'];
            $data['ServiceClass'] = $shipmentMailData['ServiceClass'];
            //            dd($shipmentMailData, $data);
        } else {
            $shipment_package = FIT_ExpressShipmentInfo::where('Id', $shipmentMailData)
                ->whereNull('DeletedOn')
                ->select('FileName', 'UPSTrackingNo', 'TotalPackages', 'TotalChgWeight')->first();

            $shipFromPartyDetails = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $shipmentMailData)->whereNull('DeletedOn')
                ->where('PartyType', 'shipFrom')->select('ContractEmailID', 'ContactPerson')->first();

            $shipToPartyDetails = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $shipmentMailData)->whereNull('DeletedOn')
                ->where('PartyType', 'shipTo')->select('ContractEmailID', 'ContactPerson', 'Country')->first();

            $paymentInformation = FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', $shipmentMailData)->whereNull('DeletedOn')
                ->select('AmtPaid', 'NetPayable', 'PaymentMode', 'RefNo', 'ReceiptNo')->first();

            if (empty($shipment_package) || empty($shipFromPartyDetails) || empty($shipToPartyDetails)) {
                if ($criteria) {
                    return false;
                }
                Alert::info('Shipment Not Found.');
                return redirect()->route('home');
            }
            // filename & shipfrom email
            $data['mailToName'] = $shipFromPartyDetails->ContactPerson;
            $data['mailTo'] = $shipFromPartyDetails->ContractEmailID;

            $invoice_path = Storage::disk('azure')->url('KE-UPS/Receipt/' . $paymentInformation->ReceiptNo . '-Receipt.pdf');
            //            $label_path = Storage::disk('azure')->url('KE-UPS/AWB/' . $shipment_package->UPSTrackingNo . '-AWB-label(s).pdf');

            $label_path = '';
            if (Storage::disk('azure')->exists('KE-UPS/AWB/' . $shipment_package->UPSTrackingNo . '-AWB-label(s).pdf')) {
                $label_path = Storage::disk('azure')->url('KE-UPS/AWB/' . $shipment_package->UPSTrackingNo . '-AWB-label(s).pdf');
            } else {
                $label_path = Storage::disk('azure')->url('KE-UPS/AWB/' . $shipment_package->UPSTrackingNo . '-AWB.gif');
            }

            $data['mailToAttachment'] = [$label_path];
            $data['shipmentInfo'] = [
                'shipmentNo' => $shipment_package->UPSTrackingNo,
                'destCountry' => $shipToPartyDetails->Country,
                'totalPackages' => $shipment_package->TotalPackages,
                'chgWeight' => $shipment_package->TotalChgWeight,
            ];

            $data['paymentDetails'] = [
                'amountPaid' => $paymentInformation->NetPayable,
                'paymentMode' => $paymentInformation->PaymentMode,
                'transactionNo' => $paymentInformation->RefNo,
                'receiptNo' => $paymentInformation->ReceiptNo,
            ];

            $data['shipToCountry'] = $shipToPartyDetails->Country;
        }

        // try {
        //     if (\request()->ajax()) {
        //         $ajax_request = \request()->emailAddresses;
        //         $array_emails = explode(',', $ajax_request);
        //         // validate emails
        //         $valid_emails = [];
        //         foreach ($array_emails as $key => $email) {
        //             $email = trim($email);
        //             if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        //                 array_push($valid_emails, $email);
        //             }
        //         }
        //         // send emails to respective recipients
        //         try {
        //             //                    dd("later ", $data);
        //             Mail::to($valid_emails)->later(now()->addMinutes(10), new LabelGenerated($data));
        //         } catch (Swift_TransportException $e) {
        //             Log::warning($e->getMessage());
        //             Alert::warning('Email(s) Not Sent !!', $e->getMessage())->persistent(false, true);
        //             return false;
        //         }
        //     } else {
        //         //                dd("data",$data);
        //         Mail::to($data['mailTo'])->send(new LabelGenerated($data));
        //         //Log::info('Email Sent.');
        //     }
        // } catch (Exception $e) {
        //     Log::warning($e->getMessage());
        //     if ($criteria) {
        //         return false;
        //     }
        //     Alert::warning('Error !!', $e->getMessage())->persistent(false, true);
        //     return redirect()->back();
        // }
        // if ($criteria) {
        //     return true;
        // }
        // if (\request()->ajax()) {
        //     Alert::success('Success !!', 'Emails Sent.')->persistent(false, true);
        //     return response()->json([true, 'Emails Sent']);
        //     exit();
        // }
        // Alert::success('Success !!', 'Email Sent To the shipper')->persistent(false, true);
        // return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param Shipment $shipment
     * @return Response
     */
    public function show($shipment)
    {
        $user = Auth::user();

        // Authorization
        if (!$user->can('view-shipment')) {
            abort(401);
        }

        $ship_from_party_details = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $shipment)
            ->whereNull('DeletedOn')->where('PartyType', 'shipFrom')->first();
        $ship_to_party_details = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $shipment)
            ->whereNull('DeletedOn')->where('PartyType', 'shipTo')->first();
        $payment_details = FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', $shipment)
            ->whereNull('DeletedOn')->first();

        $shipment_documents = FIT_ExpressDocument::where('ExpressShipmentInfoID', $shipment)
            ->whereNotIn('DocumentType', ['Receipt', 'AWB'])
            ->get();

        $shipment_package = FIT_ExpressShipmentInfo::where('Id', $shipment)
            ->where('IsActive', 1)
            ->where('IsDeleted', 0)
            ->whereNull('DeletedOn')
            ->first();
        // dd($shipment_package);
        $product_details = FIT_ExpressProductDetail::where('ExpressShipmentInfoID', $shipment)
            ->select([
                "Id",
                "Description",
                "PackageType AS packageType",
                "PackageName AS packageName",
                "GrossWeight AS packageWeight",
                "Length AS packageLength",
                "Width AS packageWidth",
                "Height AS packageHeight",
                "Volume AS packageVolume",
                "VolumeWeight AS volumetricWeight",
                "ChgWeight AS chargeableWeight",
                "ProductBarcodeIndicator AS barcodeIndicator",
                "ProductInsuranceRequired AS isInsured",
                "DeclaredValue AS declaredValueForCarriage",
                "ProductReferenceNo1 As referenceOne",
                "ProductReferenceNo2 As referenceTwo",
                "chgWeight AS chargeableWeight",
                "PackageTrackingNo",
                "AWBFilePath",
                "AWBFileName"
            ])
            ->whereNull('DeletedOn')
            ->get();


        if (empty($shipment_package) || empty($ship_from_party_details) || empty($product_details) || empty($payment_details)) {
            Alert::info('Shipment Not Found');
            return redirect()->route('home');
        }

        // load all countries into cache
        $countries = Cache::remember('countries', 1440, function () {
            return DB::select('SET NOCOUNT ON; Declare  @Filter as Varchar(50) Exec sp_CountryList @Filter = ?', ['']);
        });

        //*if shipment status is pending > edit else > show
        $view = '';
        $copy = false;

        if (($shipment_package->ShipmentStatus == "Pending") && $user->can('edit-shipment')) {
            $view = 'shipment.edit-shipment';
        } else if ((\request()->has('copy') && \request()->copy == "1") && $user->can('copy-shipment')) {
            $copy = true;
            $view = 'shipment.edit-shipment';
        } else if (($shipment_package->ShipmentStatus == "Submitted") && ($shipment_package->ProcessingStatus == "PendingSubmission") && $user->can('process-shipment')) {
            $view = 'shipment.edit-shipment';
        } else if ((($shipment_package->ShipmentStatus == "Submitted") || ($shipment_package->ShipmentStatus == "Delivered") || ($shipment_package->ShipmentStatus == "Cancelled")) && $user->can('view-shipment')) {
            $view = 'shipment.show-shipment';
        } else {
            abort(401);
        }

        $SCMOfficeID = DB::table('Cust_office')->where('ID', $user->OfficeID)->pluck('SCMOfficeID');
        $shipperCountry = DB::select('SET NOCOUNT ON; Declare  @OfficeID as Varchar(50)
                        Exec sp_BaseOfficeCountry @OfficeID = ?', [$user->OfficeID])[0];


        $currencies = $this->getCurrencyList($SCMOfficeID[0]);
        $currency = DB::select("SET NOCOUNT ON; EXEC [dbo].[sp_BaseOfficeCurrency] @OfficeID = ?", [$user->OfficeID]);
        $cancelShipmentReasons = [];
        if ($view == 'shipment.show-shipment') {
            $cancelShipmentReasons = DB::table('Cust_ReasonMaster')
                ->select('ID', 'Code', 'Description')
                ->where('IsActive', 1)
                ->where('IsDeleted', 0)
                ->get()
                ->toJson();
        }

        // shipment configuration
        $shipmentConfig = [
            'ServiceType' => $shipment_package->ServiceType,
            'waybillNo' => $shipment_package->UPSShipmentNo,
        ];
        // get all local locations
        $localLocations = Cache::remember('localLocations', 1440, function () {
            return DB::select('SET NOCOUNT ON;
                Declare  @Filter as Varchar(50)
                Exec sp_LocalLocationList @Filter = ?', ['']);
        });
        //        $serviceProviderList = FIT_ExpressServiceProvider::all();
        $serviceProviderList = DB::select(DB::raw("Select * from Cust_ServiceProvider as CS where charindex(:serviceType, ServiceType) > 0"), ['serviceType' => $shipment_package->ServiceType]);

        $spChangeMaster = Cust_ReasonMaster::where('Type', 'FITEXPRESS')->get();

        return view(
            $view,
            compact(
                'spChangeMaster',
                'copy',
                'localLocations',
                'user',
                'shipment_documents',
                'shipperCountry',
                'currencies',
                'currency',
                'countries',
                'shipment_package',
                'payment_details',
                'product_details',
                'ship_to_party_details',
                'ship_from_party_details',
                'cancelShipmentReasons',
                'shipmentConfig',
                'serviceProviderList'
            )
        );
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Shipment $shipment
     * @return Response
     */
    public function edit(Shipment $shipment)
    {
        //
    }

    public function track($shipment_id)
    {
        $shipment = FIT_ExpressShipmentInfo::where('Id', $shipment_id)
            ->select(['UPSTrackingNo', 'LastModifiedOn', 'ServiceProviderCode'])->first();

        $code = $shipment->ServiceProviderCode;
        $tracking_no = $shipment->UPSTrackingNo;


        switch ($code) {
            case 'ARA':
                // $shipments = ['32437641202'];

                $data = Aramex::trackShipments([$tracking_no]);
                // dd($data);
                if ($data->HasErrors) {
                    $track = [];
                    return response()->json([
                        'trackingNumber' => $shipment,
                        'track' => $track,
                        'status' => true,
                        'provider' => 'ARA',
                        'message' => 'Tracking Complete'
                    ]);
                } else {
                    if (count((array) $data->TrackingResults) > 0) {
                        $track = ((array) $data->TrackingResults->KeyValueOfstringArrayOfTrackingResultmFAkxlpY);
                        // Store $track in the cache
                        Cache::put('aramex_track_results', $track, now()->addMinutes(60));
                    } else {
                        $track = [];
                    }
                    return response()->json([
                        'trackingNumber' => $shipment,
                        'track' => $track,
                        'status' => true,
                        'provider' => 'ARA',
                        'message' => 'Tracking Complete'
                    ]);
                }
            case 'FED':
                $fed = new Fedex();
                $token_response = $fed->generateToken();

                if (!$token_response[0]) {
                    return response()->json([
                        'trackingNumber' => $tracking_no,
                        'track' => [],
                        'status' => false,
                        'provider' => 'FED',
                        'message' => $token_response[1]
                    ]);
                }
                // request json
                $token = $token_response[1];
                $tracking_data = [
                    "includeDetailedScans" => true,
                    "associatedType" => "STANDARD_MPS",

                    "masterTrackingNumberInfo" => [
                        "trackingNumberInfo" => [
                            "trackingNumber" => $tracking_no,
                        ]
                    ],

                ];
                // request push
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $token,
                    'X-locale' => 'en_US',
                    'Content-Type' => 'application/json'
                ])->post(
                    config('fedex.tracking_multipiece_url'),
                    $tracking_data
                );
                // response object
                $response_obj = $response->object();
                // dd($tracking_data,$response_obj);
                // error response
                if (isset($response_obj->output->completeTrackResults[0]->trackResults[0]->error->code)) {
                    $title = $response_obj->output->completeTrackResults[0]->trackResults[0]->error->code;
                    $message = $response_obj->output->completeTrackResults[0]->trackResults[0]->error->message;
                    $status_code = 'warning';

                    // if($response_obj->output->completeTrackResults[0]->trackResults[0]->error->code == 'TRACKING.TRACKINGNUMBER.NOTFOUND'){
                    //     $title = 'DELIVERED';
                    //     $message = 'Shipment Delivered Kindly Contact Admin for detailed details.';
                    //     $status_code = 'info';
                    // }

                    Log::warning([$response_obj]);

                    return response()->json([
                        'trackingNumber' => $tracking_no,
                        'track' => [],
                        'status' => false,
                        'statusCode' => $status_code,
                        'provider' => 'FED',
                        'title' => $title,
                        'message' => $message,
                    ]);
                }

                $track = [];


                // from for shipment
                $detail = [
                    "location" => '',
                    "description" => '',
                    'timestamp' => ''
                ];

                $scan_results = $response_obj->output->completeTrackResults[0]->trackResults[0]->scanEvents;
                // dd($scan_results);
                // Store $scan_results in the cache
                Cache::put('fedex_scan_results', $scan_results, now()->addMinutes(60));

                foreach ($scan_results as $scan_result) {
                    $detail['location'] = ($scan_result->scanLocation->city ?? "") . ' ' . ($scan_result->scanLocation->countryName ?? "") . ', ' . ($scan_result->scanLocation->countryCode ?? "");
                    $detail['description'] = str_replace('FedEx', 'Service Provider', $scan_result->eventDescription);
                    $detail['timestamp'] = Carbon::parse($scan_result->date)->format('Y-m-d H:i:s');

                    array_push($track, (object) $detail);
                }

                // $track = array_reverse($track);
                // dd($track);
                return response()->json([
                    'trackingNumber' => $tracking_no,
                    'track' => $track,
                    'status' => true,
                    'provider' => 'FED',
                    'title' => "TRACKING COMPLETE",
                    'message' => "Track Details Appended",
                ]);

            case 'SKY':

                // Make a Get request to the Skynet API with the reference Number
                $endpoint = '/tracks';
                $apiUrl = $this->apiBaseUrl . $endpoint;

                $headers = [
                    'Content-Type' => 'application/json',
                    'Token' => $this->apiKey,
                ];


                $response = Http::withHeaders($headers)->get($apiUrl, ['ReferenceNumber' => $tracking_no]);

                if ($response->successful()) {
                    // Successful request
                    $data = $response->json();
                    // Extracting only the TrackingDetail array from the response
                    $trackingDetails = $data['TrackingDetail'];

                    //Store Sky Track Details in the Cache
                    Cache::put('skynet_track_results', $trackingDetails, now()->addMinutes(60));

                    return response()->json([
                        'trackingNumber' => $tracking_no,
                        'track' => $trackingDetails,
                        'status' => true,
                        'provider' => 'SKY',
                        'title' => "TRACKING COMPLETE",
                        'message' => "Track Details Appended",
                    ]);
                } else {
                    // Error handling
                    $statusCode = $response->status();
                    $errorResponse = $response->json();
                    return response()->json(['error' => "Error $statusCode", 'message' => $errorResponse], $statusCode);
                }
            case 'EMX':
                // Make a GET request to the Skynet API with the reference Number
                $endpoint = '/api/Tracking';
                $apiUrl = $this->trackBaseUrlEmirates . $endpoint;

                $headers = [
                    'Content-Type' => 'application/json',
                ];

                $response = Http::withHeaders($headers)->get($apiUrl, ['awbNumber' => $tracking_no]);

                if ($response->successful()) {
                    // Successful request
                    $data = $response->json();

                    // Extract events
                    $events = $data[0]['events'];

                    Cache::put('emirates_track_events', $events, now()->addMinutes(60));

                    return response()->json([
                        'trackingNumber' => $tracking_no,
                        'track' => $events,
                        'status' => true,
                        'provider' => 'EMX',
                        'title' => "TRACKING COMPLETE",
                        'message' => "Track Details Appended",
                    ]);
                } else {
                    // Error handling
                    $statusCode = $response->status();
                    $errorResponse = $response->json();
                    return response()->json(['error' => "Error $statusCode", 'message' => $errorResponse], $statusCode);
                }
            case 'UPS':
                $baseUrl = $this->upsBaseUrl;
                $token = $this->getUpsAccessToken();

                // Query parameters for the request
                $query = [
                    'locale' => 'en_US',
                    'returnSignature' => 'false',
                    'returnMilestones' => 'false',
                    'returnPOD' => 'false',
                ];

                // Make the GET request using Laravel's HTTP client
                $response = Http::withToken($token)
                    ->withHeaders([
                        'transId' => 'string',
                        'transactionSrc' => 'testing',
                    ])
                    ->get("{$baseUrl}/api/track/v1/details/{$tracking_no}", $query);

                // Check for errors and return the appropriate response
                if ($response->failed()) {
                    return response()->json([
                        'error' => 'Failed to fetch tracking details.',
                        'details' => $response->json(),
                    ], $response->status());
                }

                // Parse the response JSON
                $data = $response->json();

                // Extract tracking events (activities) if available
                $activities = $data['trackResponse']['shipment'][0]['package'][0]['activity'] ?? [];

                // Prepare the response data
                return response()->json([
                    'trackingNumber' => $tracking_no,
                    'track' => $activities,       // Pass the activities array
                    'status' => true,
                    'provider' => 'UPS',
                    'title' => "TRACKING COMPLETE",
                    'message' => "Track Details Appended",
                ]);
        }


        // try {

        //     $tracking = new Tracking(
        //         config('fitexpress.ups_access_key'),
        //         config('fitexpress.ups_user_id'),
        //         config('fitexpress.ups_password')
        //     );

        //     $track = $tracking->track($tracking_no)->Package->Activity;

        //     return response()->json([
        //         'trackingNumber' => $tracking_no,
        //         'track' => $track,
        //         'status' => true,
        //         'message' => 'Tracking Complete'
        //     ]);
        // } catch (Exception $e) {
        //     Log::warning($e);
        //     return response()->json([
        //         'trackingNumber' => $tracking_no,
        //         'track' => [],
        //         'status' => false,
        //         'message' => $e->getMessage()
        //     ]);
        // }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Shipment $shipment
     * @return Response
     */
    public function deletePackage(Request $request)
    {
        $package = FIT_ExpressProductDetail::where('Id', $request->packageID)->exists();
        if ($package) {
            DB::table('FIT_ExpressProductDetails')->where('Id', $request->packageID)->update([
                'IsActive' => 0,
                'IsDeleted' => 1,
                'DeletedOn' => now(),
            ]);
        }

        return response()->json(['status' => true, 'title' => 'success', 'message' => 'Your Package has been Deleted !!']);
    }

    public function calculateShipmentData(Request $request)
    {
        $request_all = $request->all();
        // dd($request_all);

        $request_all['InsuranceRequired'] = $request_all['InsuranceRequired'] == 'false' ? 0 : 1;
        //unset inc
        // unset($request_all['InsuranceRequired']);
        // dd($request_all);
        $data = [
            'countryCode' => $request_all['DestCountryCode'],
            'zipCode' => $request_all['ZipCode'],
            'criteria' => ($request_all['Criteria'] == 'Zipcode') ? 'ZIpCode' : 'City'
        ];
        // dd($data);
        // check surcharge if not local
        $surcharge = [];
        if ($request_all['ServiceType'] != 'Local') {
            $surcharge = $this->checkSurcharge($data);
        } else {
            $surcharge = [
                'surcharge' => false,
                'type' => '',
                'remark' => 'Surcharge Not Applicable.',
            ];
        }
        // dd($surcharge);
        // remove zipcode and criteria from data
        unset($request_all['ZipCode'], $request_all['Criteria']);
        // dd($surcharge['surcharge']);
        // dd($request_all,$data, $surcharge);
        // update surcharge required and type in data
        $request_all['surchargeCheck'] = ((bool) $surcharge['surcharge']) ? 1 : 0;
        $request_all['surchargeType'] = $surcharge['type'];
        $request_all['WeightinKG'] = (float) $request_all['WeightinKG'];

        // dd($request_all,$data, $surcharge, $request_all);
        // dd($request_all);
        // process contract
        $contract = $this->getFITExpressRate($request_all, true);
        $resp_data = (array) $contract->getData();

        // dd($request_all,$data, $surcharge, $request_all, $resp_data);

        // dd($resp_data);
        $ajax_response = [
            'Status' => $resp_data['Status'],
            'Remark' => $resp_data['Remark'],
            'Zone' => $resp_data['Zone'],
            'Freight' => $resp_data['Freight'],
            'FSC' => $resp_data['FSC'],
            'INS' => $resp_data['INS'],
            'VAT' => $resp_data['VAT'] ?? 0.00,
            'SurchargeBase' => $resp_data['SurchargeBase'] ?? 0.00,
            'SurchargeRequired' => $surcharge['surcharge'],
            'SurchargeType' => $surcharge['type'],
            'SurchargeRemarks' => $surcharge['remark'],

        ];
        // dd($ajax_response);
        return response()->json($ajax_response);
    }

    public function checkSurcharge($data)
    {
        $countrycode = $data['countryCode']; //UG
        $zipcode = $data['zipCode']; // null
        $criteria = $data['criteria']; // City
        // dd($countrycode, $zipcode, $criteria,);
        // dd(empty($criteria));
        if (empty($criteria) || ($criteria == 'null')) {
            return [
                'surcharge' => false,
                'type' => '',
                'remark' => 'Surcharge Not Applicable.',
            ];
        }
        if (empty($countrycode) || empty($zipcode)) {
            return [
                'surcharge' => false,
                'type' => '',
                'remark' => 'Ship to Country/Ship To Province Or Zipcode not Provided.',
            ];
        }

        $surcharge = new Surcharge();
        $results = $surcharge->surchargeCheck($countrycode, $zipcode, $criteria);
        return $results;
    }

    /**
     * cancelShipment
     *
     * @param mixed $request
     * @return void
     */

    public function cancelShipment(Request $request)
    {
        // Authorize user
        if (!Auth::user()->can('cancel-shipment')) {
            return response()->json(['ResponseStatusCode' => 0, 'ResponseStatusDescription' => 'UNAUTHORISED']);
        }

        // Validate request
        if (empty($request->shipmentID)) {
            return response()->json(['ResponseStatusCode' => 0, 'ResponseStatusDescription' => 'REQUEST NOT PROPERLY FORMATTED !!']);
        }

        // Handle FedEx cancellation
        if ($request->serviceProviderCode == 'FED') {
            $fedex = new Fedex();
            $cancel_data = [
                "accountNumber" => ["value" => config('fedex.shipping_account')],
                "emailShipment" => "false",
                "senderCountryCode" => $request->senderCountryCode,
                "deletionControl" => "DELETE_ALL_PACKAGES",
                "trackingNumber" => $request->shipmentIdentificationNumber
            ];

            $token = $fedex->generateToken();

            if (!$token[0]) {
                return response()->json(['ResponseStatusCode' => 0, 'ResponseStatusDescription' => $token[1]]);
            }

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token[1],
            ])->put(
                config('fedex.cancel_url'),
                $cancel_data
            );

            if (!$response->ok()) {
                return response()->json(['ResponseStatusCode' => 0, 'ResponseStatusDescription' => $response->object()->errors[0]->code]);
            }

            if (isset($response->object()->output->cancelledShipment) && !$response->object()->output->cancelledShipment) {
                Log::warning($response->json());
                return response()->json(['ResponseStatusCode' => 0, 'ResponseStatusDescription' => $response->object()->output->message]);
            }
        }

        // Update shipment status locally and call stored procedure
        try {
            $void = $this->udpateVoidedShipment(
                $request->shipmentID,
                "Cancelled",
                $request->cancelReason,
                $request->cancelCode,
                $request->cancelID
            );

            Log::info("Shipment Voided locally.");

            if ($void) {
                // Call stored procedure after successful shipment cancellation

                $cancel_status = DB::select(
                    'SET NOCOUNT ON;
                            Declare
                            @ShipmentInfoID as Uniqueidentifier,
                            @Status as Varchar(20),
                            @Remark as Varchar(100)
                                Exec [dbo].[sp_SCMBookingCancellation]
                            @ShipmentInfoID = ?,
                            @status=@status OUTPUT,
                            @Remark =@Remark OUTPUT
                            Select @Status as Status, @Remark as Remark',
                    [$request->shipmentID]
                );

                $status = $cancel_status[0]->Status ?? 'Failed';
                $remark = $cancel_status[0]->Remark ?? 'Unknown error';

                if ($status === 'Success') {
                    return response()->json(['ResponseStatusCode' => 1, 'ResponseStatusDescription' => "Shipment Cancelled Successfully !!", 'Remark' => $remark]);
                } else {
                    return response()->json(['ResponseStatusCode' => 0, 'ResponseStatusDescription' => "Stored Procedure Failed !!", 'Remark' => $remark]);
                }
            }
        } catch (Exception $th) {
            Log::warning($th);
            return response()->json([
                "ResponseStatusCode" => 0,
                "ResponseStatusDescription" => "Failure",
                "Error" => [
                    "ErrorSeverity" => "Hard",
                    "ErrorCode" => "500",
                    "ErrorDescription" => $th->getMessage()
                ]
            ]);
        }
    }

    public function udpateVoidedShipment($shipmentID, $status = "Cancelled", $cancel_reason = null, $cancelCode = null, $cancellID = null)
    {
        DB::table('FIT_ExpressShipmentInfo')
            ->where('Id', $shipmentID)
            ->update([
                'ShipmentStatus' => $status,
                'IsDeleted' => 0,
                'IsActive' => 1,
                'CancelledOn' => Carbon::now()->toDateTimeString(),
                'CancelledBy' => Auth::user()->full_name,
                'CancelReasonID' => $cancellID,
                'CancelReasonCode' => $cancelCode,
                'CancelReason' => $cancel_reason
            ]);

        FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $shipmentID)->update([
            'DeletedOn' => Carbon::now()->toDateTimeString(),
            "DeletedBy" => Auth::user()->full_name,
        ]);

        return true;
    }
    // public function cancelShipment(Request $request)
    // {

    //     // dd($request);
    //     // check authorization
    //     if (!Auth::user()->can('cancel-shipment')) {
    //         // Alert::warning('You are unauthorised to cancel shipmets. !!')->persistent(true, false);
    //         return response()->json(['ResponseStatusCode' => 0, 'ResponseStatusDescription' => 'UNAUTHORISED']);
    //     }

    //     if (empty($request->shipmentID)) {
    //         Alert::warning('Request In not properly formatted !!')->persistent(true, false);
    //         // return redirect()->back();
    //         return response()->json(['ResponseStatusCode' => 0, 'ResponseStatusDescription' => 'REQUEST NOT PROPERLY FORMATTED !!']);
    //     }


    //     if ($request->serviceProviderCode == 'FED') {
    //         $cancel_data =
    //             [
    //                 "accountNumber" => [
    //                     "value" => config('fedex.shipping_account')
    //                 ],
    //                 "emailShipment" => "false",
    //                 "senderCountryCode" => $request->senderCountryCode,
    //                 "deletionControl" => "DELETE_ALL_PACKAGES",
    //                 "trackingNumber" => $request->shipmentIdentificationNumber
    //             ];
    //         $fedex = new Fedex();

    //         $token = $fedex->generateToken();

    //         if (!$token[0]) {
    //             // Alert::warning($token[1])->persistent(true, false);
    //             return response()->json(['ResponseStatusCode' => 0, 'ResponseStatusDescription' => $token[1]]);
    //         }

    //         $response = Http::withHeaders([
    //             'Authorization' => 'Bearer ' . $token[1],
    //         ])->put(
    //             config('fedex.cancel_url'),
    //             $cancel_data
    //         );

    //         if (!$response->ok()) {
    //             return response()->json(['ResponseStatusCode' => 0, 'ResponseStatusDescription' => $response->object()->errors[0]->code]);
    //         }
    //         // dd($response->successful(), $response->ok(), $response->object());

    //         if (isset($response->object()->output->cancelledShipment)) {
    //             if (!$response->object()->output->cancelledShipment) {
    //                 Log::warning($response->json());
    //                 return response()->json(['ResponseStatusCode' => 0, 'ResponseStatusDescription' => $response->object()->output->message]);
    //             }
    //         }
    //     }
    //     try {
    //         $remarks = [];
    //         // $ship = new \App\Models\Shipment();
    //         //
    //         // $availability = ($ship->isSiteAvailible($cancel_url));
    //         // if (!$availability) {
    //         //     return response()->json([
    //         //         "TransactionReference" => [],
    //         //         "ResponseStatusCode" => "0",
    //         //         "ResponseStatusDescription" => "Failure",
    //         //         "Error" => [
    //         //             "ErrorSeverity" => "Hard",
    //         //             "ErrorCode" => "500",
    //         //             "ErrorDescription" => "Server Not Found."
    //         //         ]
    //         //     ]);
    //         // }
    //         $shipmentIdentificationNumber = ($request->shipmentIdentificationNumber);

    //         // $shipmentIdentificationNumber = "1Z3WW8700422217249";
    //         // 1Z12345E0390817264 //Request is processed, and shipment is voided.
    //         // 1Z12345E0392508488 //Error 190101, Time for voiding has expired.
    //         // 1Z12345E1290420899 //Error 190103, A completed order cannot be voided.


    //         // $shipmentIdentificationNumber

    //         // $xml_array_response = $this->voidShipmentUPS($shipmentIdentificationNumber);

    //         // Log::info(json_encode($xml_array_response));

    //         // if ($xml_array_response[0]['Response']['ResponseStatusCode'] == 1) {
    //         //cancell the shipment on scm
    //         // todo: test cacelation on SCM
    // $cancel_status = DB::select(
    //     'SET NOCOUNT ON;
    //             Declare
    //             @ShipmentInfoID as Uniqueidentifier,
    //             @Status as Varchar(20),
    //             @Remark as Varchar(100)
    //                 Exec [dbo].[sp_SCMBookingCancellation]
    //             @ShipmentInfoID = ?,
    //             @status=@status OUTPUT,
    //             @Remark =@Remark OUTPUT
    //             Select @Status as Status, @Remark as Remark',
    //     [$request->shipmentID]
    // );

    //         // Log::info($cancel_status[0]->Remark);

    //         // update shipment status to cancelled
    //         $void = $this->udpateVoidedShipment($request->shipmentID, "Cancelled", $request->cancelReason, $request->cancelCode, $request->cancelID);

    //         Log::info("Shipment Voided locally.");

    //         if ($void) {
    //             return response()->json(['ResponseStatusCode' => 1, 'ResponseStatusDescription' => "Shipment Cancelled Successfully !!"]);
    //         }
    //         // else {
    //         //     // Update shipment status
    //         //     $this->udpateVoidedShipment($request->shipmentID, "PendingCancel", $request->cancelReason, $request->cancelCode, $request->cancelID);
    //         //     Log::info("Shipment Void locally updated to pendingcancel.");

    //         //     // get shipment number
    //         //     $shipmentNumber = DB::table('FIT_ExpressShipmentInfo')
    //         //         ->where('id', $request->shipmentID)
    //         //         ->pluck('UPSShipmentNo');

    //         //     // send an email to ups admin
    //         //     Mail::to(['it3@freight-in-time.com', 'amay@freight-in-time.com', 'sotieno@ups.com'])
    //         //         ->send(new RequestToCancelShipment($shipmentIdentificationNumber, $shipmentNumber[0]));

    //         //     Log::info("MAil Sent to UPS admn.");
    //         // }
    //     } catch (Exception $th) {
    //         // Log::warning($th);
    //         // return response()->json([
    //         //     "TransactionReference" => [],
    //         //     "ResponseStatusCode" => "0",
    //         //     "ResponseStatusDescription" => "Failure",
    //         //     "Error" => [
    //         //         "ErrorSeverity" => "Hard",
    //         //         "ErrorCode" => "500",
    //         //         "ErrorDescription" => $th->getMessage()
    //         //     ]
    //         // ]);
    //     }

    //     // Log::info(json_encode($xml_array_response[0]['Response']));

    //     // return response()->json($xml_array_response[0]['Response']);
    // }

    // /**
    //  * voidShipmentUPS
    //  *
    //  * @param mixed $tracking_no
    //  * @return void
    //  */

    // public function udpateVoidedShipment(
    //     $shipmentID,
    //     $status = "Cancelled",
    //     $cancel_reason = null,
    //     $cancelCode = null,
    //     $cancellID = null
    // ) {

    //     DB::table('FIT_ExpressShipmentInfo')
    //         ->where('Id', $shipmentID)
    //         ->update([
    //             'ShipmentStatus' => $status,
    //             'IsDeleted' => 0,
    //             'IsActive' => 1,
    //             'CancelledOn' => Carbon::now()->toDateTimeString(),
    //             'CancelledBy' => Auth::user()->full_name,
    //             'CancelReasonID' => $cancellID,
    //             'CancelReasonCode' => $cancelCode,
    //             'CancelReason' => $cancel_reason
    //         ]);

    //     FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $shipmentID)->update([
    //         'DeletedOn' => Carbon::now()->toDateTimeString(),
    //         "DeletedBy" => Auth::user()->full_name,
    //     ]);

    //     return true;
    // }

    /**
     * voidShipmentUPS
     *
     * @param mixed $tracking_no
     * @return array
     */
    public function voidShipmentUPS($tracking_no): array
    {

        // decrypt logins
        $upsLoginPassword = Crypt::decryptString(auth()->User()->userProfile->UPSPassCode);
        $upsLoginId = Crypt::decryptString(auth()->User()->userProfile->UPSLoginID);
        $upsApiId = Crypt::decryptString(auth()->User()->userProfile->UPSAPIID);
        $cancel_url = config('fitexpress.ups_cancel_shipment_debug') ? config('fitexpress.ups_void_test_url') : config('fitexpress.ups_void_prod_url');


        $xml_row = '<?xml version="1.0" encoding="UTF-8"?>
                         <AccessRequest xml:lang="en-US">
                            <AccessLicenseNumber>' . $upsApiId . '</AccessLicenseNumber>
                            <UserId>' . $upsLoginId . '</UserId>
                            <Password>' . $upsLoginPassword . '</Password>
                         </AccessRequest>
                      <?xml version="1.0" encoding="UTF-8"?>
                      <VoidShipmentRequest>
                        <Request>
                           <RequestAction>1</RequestAction>
                        </Request>
                           <ShipmentIdentificationNumber>' . $tracking_no . '</ShipmentIdentificationNumber>
                      </VoidShipmentRequest>';


        // 1Z12345E0390817264 //Request is processed, and shipment is voided.
        // 1Z12345E0392508488 //Error 190101, Time for voiding has expired.
        // 1Z12345E1290420899 //Error 190103, A completed order cannot be voided.

        $clean_xml = preg_replace('/&(?!#?[a-z0-9]+;)/', '&amp;', $xml_row);

        $curl = curl_init();

        curl_setopt_array(
            $curl,
            array(
                CURLOPT_URL => $cancel_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => $xml_row,
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/xml, application/x-www-form-urlencoded, charset=utf-8',
                    "Content-Length: " . strlen($xml_row),
                    "Connection: keep-alive",
                    "Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8"
                ),
            )
        );

        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        Log::info($httpCode);

        /** retry link access */
        $retry = 0;
        while ((curl_errno($curl) == 28 || curl_errno($curl) == 22 || $httpCode != 200) && $retry < 2) {
            $response = curl_exec($curl);
            $retry++;
        }

        // check for curl errors
        if (curl_errno($curl)) {
            $error_msg = curl_error($curl);
        }

        curl_close($curl);

        if (isset($error_msg)) {
            Log::warning($error_msg);
        }

        $xml = simplexml_load_string($response, null, LIBXML_NOCDATA);
        $json = json_encode($xml);
        $xml_array_response = json_decode($json, TRUE);

        return [$xml_array_response, $httpCode];
    }

    public function voidShipmentSCM($tracking_no) {}

    public function confirmLocalWaybilID($waybillID = null)
    {

        if (\request()->ajax()) {
            $waybillID = \request()->waybillID;
            $response = DB::table('FIT_ExpressShipmentInfo')
                ->where('UPSShipmentNo', $waybillID)->exists();
            if ($response) {
                return response()->json([false, 'Waybill Already Exists !!']);
            } else {
                return response()->json([true, 'Waybill Not Found']);
            }
        }

        return DB::table('FIT_ExpressShipmentInfo')
            ->where('UPSShipmentNo', $waybillID)->exists();

        // }
    }

    public function sendQuote(): array
    {

        try {
            $data = \request()->data;
            $email = \request()->email;

            Mail::to($email)->send(new RequestedQuote($data));

            return ["status" => true, 'statusText' => $email];
        } catch (Exception $e) {
            return ["status" => false, 'statusText' => $e->getMessage()];
        }
    }

    public function searchShipment()
    {
        $query = \request()->param;

        $results = FIT_ExpressShipmentInfo::where('UPSTrackingNo', 'like', '%' . $query)
            ->select('Id AS pin', 'UPSTrackingNo AS value')
            ->take(10)
            ->get();


        return response()->json($results);
    }

    public function genereateDocument($type, $id)
    {
        if ($type == 'packing-list') {
            return $this->generateParkingList($id);
        } else if ($type == 'invoice') {
            return $this->generateInvoice($id);
        } else {
            return [false, []];
        }
    }

    public function generateParkingList($shipmentID)
    {
        /**
         * get the data from the sp -- done
         * create the template -- done
         * populate the template --done
         * upload to azure --done
         * update db data with azure link -- done
         * -- notify --done
         * return redirect back --done
         */

        # get data from sp
        $data = DB::select('Declare @ShipmentID varchar(10)
        Exec sp_CommercialInvoice_Header
        @ShipmentID = ?', [$shipmentID]);

        $details = DB::select('Declare @ShipmentID varchar(10)
        Exec sp_CommercialInvoice_Detail
        @ShipmentID = ?', [$shipmentID]);
        # valdiate
        if (!$data || count($data) < 0 || empty($data)) {
            return [false, []];
        }
        # get data to obj -> array
        $data = (array) ($data[0]);
        # convert data to uppercase
        foreach ($data as $key => $dat) {
            $data[$key] = Str::upper($dat);
        }


        # Create pdf instance
        $style = array(
            'position' => 'C',
            'align' => '',
            'stretch' => true,
            'fitwidth' => true,
            'cellfitalign' => '',
            'border' => false,
            'hpadding' => 'auto',
            'vpadding' => 'auto',
            'fgcolor' => array(0, 0, 0),
            'bgcolor' => array(247, 249, 250),
            'text' => true,
            'font' => 'helvetica',
            'fontsize' => 8,
            'stretchtext' => 4
        );
        $html2pdf = new TCPDF('P', PDF_UNIT, 'A4', true, 'UTF-8', false);
        $html2pdf->SetAutoPageBreak(TRUE, 0);
        $html2pdf->setFontSubsetting(false);
        $params = $html2pdf->serializeTCPDFtagParameters([$data['WaybillNumber'], "C93", 65, 1, "", "", "", $style, "N"]);

        # pdf view
        $content = view('docs.packinglist', [
            'barcode' => $params,
            'data' => $data,
            'details' => $details,
        ])->render();

        $html2pdf->SetCreator(PDF_CREATOR);
        $html2pdf->SetAuthor('Freight In Time');
        $html2pdf->SetTitle('PACKING LIST');
        $html2pdf->SetSubject('Packing List');
        $html2pdf->SetKeywords('Freight In Time, Shipment, Shipping, Packing List');
        $html2pdf->setPrintHeader(false);
        $html2pdf->setPrintFooter(false);
        $html2pdf->SetMargins(8, 5, 8, false);
        $html2pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        $html2pdf->SetFont('times', '', 10);
        $html2pdf->AddPage();
        $html2pdf->writeHTML($content);

        $parking_list_file_name = $data['WaybillNumber'] . '-packing-list.pdf';
        // $parking_list_local_path = public_path('parking-lists/' . $parking_list_file_name);

        // save to parkinglist folder F
        $html2pdf->Output($parking_list_file_name, 'I');

        // $parking_list_remote_path = 'KE-UPS/Parking_Lists/' . $parking_list_file_name;

        // $parking_list_file_in_azure = Storage::disk('azure')->exists($parking_list_remote_path);

        // if (!$parking_list_file_in_azure) {
        //     Storage::disk('azure')->put($parking_list_remote_path, file_get_contents($parking_list_local_path));
        // }

        # update db
        // $data = [
        //     'shipmentID' => $shipmentID,
        //     'description' => 'ParkingList',
        //     'documentName' => $parking_list_file_name,
        //     'documentPath' => $parking_list_remote_path,
        //     'user' => Auth::user()->full_name,
        // ];

        // $this->processDocument($data);

        //Alert::success('Success', 'Parkinglist Generated')->persistent(false, true);

        //unlink from local storage
        // File::delete($parking_list_local_path);

        return redirect()->back();
    }

    public function generateInvoice($shipmentID)
    {
        /**
         * get the data from the sp -- done
         * create the template --done
         * populate the template -- done         *
         * upload to azure get link
         * update db data with azure link
         * -- notify
         * return true
         */
        # get data from sp
        $data = DB::select('Declare @ShipmentID varchar(10)
                            Exec sp_CommercialInvoice_Header
                            @ShipmentID = ?', [$shipmentID]);

        $details = DB::select('Declare @ShipmentID varchar(10)
                            Exec sp_CommercialInvoice_Detail
                            @ShipmentID = ?', [$shipmentID]);
        # valdiate
        if (!$data || count($data) < 0 || empty($data)) {
            return [false, []];
        }

        # get data to obj -> array
        $data = (array) ($data[0]);
        # convert data to uppercase
        foreach ($data as $key => $dat) {
            $data[$key] = Str::upper($dat);
        }

        # Create pdf instance
        $html2pdf = new TCPDF('P', PDF_UNIT, 'A4', true, 'UTF-8', false, true);
        $html2pdf->SetAutoPageBreak(TRUE, 0);
        $html2pdf->setFontSubsetting(false);
        # create pdf image
        $barcode_path = $this->generateBarcodePNG($data['WaybillNumber']);

        // pdf view
        $content = view('docs.invoice', [
            'data' => $data,
            'details' => $details,
            'image' => '',
        ])->render();

        $html2pdf->SetCreator(PDF_CREATOR);
        $html2pdf->SetAuthor('Freight In Time');
        $html2pdf->SetTitle('INVOICE');
        $html2pdf->SetSubject('Parking List');
        $html2pdf->SetKeywords('Freight In Time, Shipment, Shipping, Parking List');
        $html2pdf->setPrintHeader(false);
        $html2pdf->setPrintFooter(false);
        $html2pdf->SetMargins(8, 5, 8, false);
        $html2pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        $html2pdf->SetFont('times', '', 10);
        $html2pdf->AddPage();
        $html2pdf->writeHTML($content);

        $invoice_file_name = $data['WaybillNumber'] . '-invoice.pdf';

        // $invoice_local_path = public_path('invoices/' . $invoice_file_name);

        // save to invoice folder F
        $html2pdf->Output($invoice_file_name, 'I');

        // # delete barcode
        File::delete($barcode_path);

        // $invoice_remote_path = 'KE-UPS/Invoices/' . $invoice_file_name;

        // $invoice_file_in_azure = Storage::disk('azure')->exists($invoice_remote_path);

        // if (!$invoice_file_in_azure) {
        //     Storage::disk('azure')->put($invoice_remote_path, file_get_contents($invoice_local_path));
        // }

        // # update db
        // $data = [
        //     'shipmentID' => $shipmentID,
        //     'description' => 'Invoice',
        //     'documentName' => $invoice_file_name,
        //     'documentPath' => $invoice_remote_path,
        //     'user' => Auth::user()->full_name,
        // ];

        // $this->processDocument($data);

        // Alert::success('Success', 'Invoice Generated')->persistent(false, true);
        // //unlink from local storage
        // File::delete($invoice_local_path);

        // return redirect()->back();
    }

    public function generateBarcodePNG($code)
    {
        $generatorPNG = new \Picqer\Barcode\BarcodeGeneratorPNG();

        $image = $generatorPNG->getBarcode($code, $generatorPNG::TYPE_CODE_93, 3, 50);

        $path = public_path(trim($code) . '.png');

        file_put_contents($path, $image);

        return $path;
    }

    public function uploadScans(Request $request)
    {
        if ($request->hasFile('file')) {

            $file = $request->file('file');
            $name = $request->name;
            $shipmentID = $request->shipmentID;

            $filename = $file->getClientOriginalName();
            $path = $file->move(storage_path('invoices'), $filename);
            $folder = ($name == 'invoice') ? 'Invoices' : 'Parking_Lists';
            $invoice_remote_path = 'KE-UPS/' . $folder . '/' . $filename;
            // $invoice_file_in_azure = Storage::disk('azure')->exists($invoice_remote_path);

            // if (!$invoice_file_in_azure) {
            Storage::disk('azure')->put($invoice_remote_path, file_get_contents($path));
            // }

            # update db
            $data = [
                'shipmentID' => $shipmentID,
                'description' => $name,
                'documentName' => $filename,
                'documentPath' => $invoice_remote_path,
                'user' => Auth::user()->full_name,
            ];

            $this->processDocument($data);

            // //unlink from local storage
            File::delete($path);


            return response()->json(['success' => true, 'path' => $path, 'message' => 'File uploaded successfully !!']);
        }

        return response()->json(['success' => false, 'path' => '', 'message' => 'File not found']);
    }

    public function getPOLPOD($locationType = null)
    {
        // Retrieve request parameters
        $request = request()->all();
        // dd($request);
        // Execute the stored procedure with the given parameters
        $response = DB::select(
            'SET NOCOUNT ON;
            DECLARE @LocationType AS CHAR(3),
                    @IncludeCountry AS BIT,
                    @CountryCode AS CHAR(2),
                    @Filter AS VARCHAR(50);
            EXEC [dbo].[sp_LocationList]
                @LocationType = ?,
                @IncludeCountry = ?,
                @CountryCode = ?,
                @Filter = ?',
            [
                $locationType,
                $request['includeCountry'] ?? 1,
                $request['includeCode'] ?? '',
                $request['query'] ?? ''
            ]
        );

        // Format the response for autocomplete
        $locations = [];
        foreach ($response as $location) {
            if (isset($location->LocationID)) {
                $locations[] = [
                    "id" => $location->LocationID,
                    "value" => $location->LocationName,
                    "label" => $location->LocationName,
                    "code" => $location->LocationCode,
                ];
            }
        }

        // Return JSON response
        return response()->json($locations);
    }


    public function getCurrency(Request $request)
    {
        // Capture the filter input
        $filter = $request->input('filter', '');

        // Execute the stored procedure with the filter parameter
        $currencies = DB::select('EXEC dbo.sp_CurrencyMaster @Filter = ?', [$filter]);

        // Map results to simplify the data for autocomplete
        $currencyCodes = array_map(function ($currency) {
            return [
                'id' => $currency->CurrencyID,
                'label' => $currency->CurrencyCode,
                'value' => $currency->CurrencyCode
            ];
        }, $currencies);

        // Return JSON response
        return response()->json($currencyCodes);
    }

    public function getDefaultPort(Request $request)
    {

        // Input Country Code from Request or Default
        $countryCode = $request->input('country_code', ''); // Default to empty if not provided

        try {
            // Execute the Stored Procedure
            $result = DB::select('EXEC [dbo].[sp_DefaultPort] :country_code', [
                'country_code' => $countryCode,
            ]);

            // Check if a valid result was returned
            if (count($result) > 0) {
                // Extract the data (assuming a single result row)
                $responseData = $result[0];

                // Example: Assign the first row values to variables
                $portCode = $responseData->PortCode ?? null;
                $portName = $responseData->PortName ?? null;
                $portId = $responseData->PortID ?? null;

                return response()->json([
                    'status' => 'success',
                    'port_code' => $portCode,
                    'port_name' => $portName,
                    'port_id' => $portId,
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No data found or invalid country code.',
                ], 404);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    public function markInTransit($shipmentId)
    {
        try {
            Log::info('Mark InTransit - Step 1: Request received', [
                'shipment_id' => $shipmentId,
                'user'        => Auth::user()->LoginID ?? 'UNKNOWN'
            ]);

            $shipment = DB::connection('sqlsrv')
                ->table('FIT_ExpressShipmentInfo')
                ->where('Id', $shipmentId)
                ->first();

            if (!$shipment) {
                return response()->json(['success' => false, 'message' => 'Shipment not found'], 404);
            }

            if ($shipment->ShipmentStatus !== 'Submitted') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only Submitted shipments can be marked as In Transit'
                ], 400);
            }

            $this->callStatusUpdateSP($shipmentId, 'InTransit', Auth::user()->LoginID ?? 'System');

            Log::info('Mark InTransit - Success', [
                'shipment_id' => $shipmentId,
                'shipment_no' => $shipment->UPSShipmentNo,
                'marked_by'   => Auth::user()->LoginID
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Shipment ' . $shipment->UPSShipmentNo . ' marked as In Transit'
            ]);
        } catch (\Exception $e) {
            Log::error('Mark InTransit - EXCEPTION', [
                'shipment_id'   => $shipmentId,
                'error_message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function markDelivered($shipmentId)
    {
        try {
            Log::info('Mark Delivered - Step 1: Request received', [
                'shipment_id' => $shipmentId,
                'user'        => Auth::user()->LoginID ?? 'UNKNOWN'
            ]);

            $shipment = DB::connection('sqlsrv')
                ->table('FIT_ExpressShipmentInfo')
                ->where('Id', $shipmentId)
                ->first();

            if (!$shipment) {
                return response()->json(['success' => false, 'message' => 'Shipment not found'], 404);
            }

            if ($shipment->ShipmentStatus === 'Delivered') {
                return response()->json([
                    'success' => false,
                    'message' => 'Shipment is already marked as Delivered'
                ], 400);
            }

            if ($shipment->ShipmentStatus !== 'InTransit') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only In Transit shipments can be marked as Delivered'
                ], 400);
            }

            $this->callStatusUpdateSP($shipmentId, 'Delivered', Auth::user()->LoginID ?? 'System');

            Log::info('Mark Delivered - Success', [
                'shipment_id' => $shipmentId,
                'shipment_no' => $shipment->UPSShipmentNo,
                'marked_by'   => Auth::user()->LoginID
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Shipment ' . $shipment->UPSShipmentNo . ' marked as Delivered'
            ]);
        } catch (\Exception $e) {
            Log::error('Mark Delivered - EXCEPTION', [
                'shipment_id'   => $shipmentId,
                'error_message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }


    private function callStatusUpdateSP(string $shipmentId, string $activityStatus, string $submittedBy)
    {
        Log::info('sp_FITExpress_Statusupdate - Called', [
            'shipment_id'     => $shipmentId,
            'activity_status' => $activityStatus,
            'submitted_by'    => $submittedBy
        ]);

        $inputJson = json_encode([
            'FITExpressID'   => $shipmentId,
            'ActivityStatus' => $activityStatus,
            'SubmittedBy'    => $submittedBy,
            'ReasonID'       => null,
            'ReasonRemark'   => null,
        ]);

        Log::info('sp_FITExpress_Statusupdate - Input JSON', [
            'shipment_id' => $shipmentId,
            'input_json'  => $inputJson
        ]);

        $pdo  = DB::connection('sqlsrv')->getPdo();
        $stmt = $pdo->prepare("
        SET NOCOUNT ON;
        DECLARE @OutputJson VARCHAR(2000);
        EXEC dbo.sp_FITExpress_Statusupdate
            @InputJson  = ?,
            @OutputJson = @OutputJson OUTPUT;
        SELECT @OutputJson AS OutputJson;
        ");

        $stmt->execute([$inputJson]);

        $output = null;
        do {
            $rows = $stmt->fetchAll(\PDO::FETCH_OBJ);
            foreach ($rows as $row) {
                if (isset($row->OutputJson)) {
                    $output = json_decode($row->OutputJson, true);
                    break 2;
                }
            }
        } while ($stmt->nextRowset());

        if (!$output) {
            throw new \Exception('No response received from status update procedure.');
        }

        Log::info('sp_FITExpress_Statusupdate - Completed', [
            'shipment_id' => $shipmentId,
            'status'      => $output['Status'] ?? 'Unknown',
            'remarks'     => $output['Remarks'] ?? []
        ]);

        if (($output['Status'] ?? '') === 'Failed') {
            $errorMsg = collect($output['Remarks'] ?? [])
                ->pluck('Remark')
                ->join(' | ');

            throw new \Exception('Status update failed: ' . ($errorMsg ?: 'Unknown error'));
        }

        return $output;
    }

    public function fakeFITExpressRate()
{
    // Accept the same parameters the real method expects
    $params = [
        'ClientCode'        => request('ClientCode'),
        'OriginCountry'     => request('OriginCountry'),
        'DestCountryCode'   => request('DestCountryCode'),
        'ServiceType'       => request('ServiceType'),
        'WeightinKG'        => request('WeightinKG'),
        'DeclaredValue'     => request('DeclaredValue', 0),
        'DeclaredValueCurr' => request('DeclaredValueCurr', 'USD'),
        'ChargeType'        => request('ChargeType'),
        'FreightType'       => request('FreightType'),
        'PackageType'       => request('PackageType'),
    ];

    // Always return a successful-looking response (based on the KE→US case that returned 4 rates)
    $fakeResponse = [
        [
            "ServiceProvider"     => "UPS",
            "ServiceProviderCode" => "UPS",
            "ServiceName"         => "UPS Express Saver",
            "ServiceCode"         => "65",
            "TransitDays"         => 3,
            "BaseRate"            => 27.25,
            "FuelSurcharge"       => 0.00,
            "TotalRate"           => 27.25,
            "Currency"            => "USD",
            "Weight"              => (float) ($params['WeightinKG'] ?? 1),
            "Origin"              => $params['OriginCountry'] ?? "KE",
            "Destination"         => $params['DestCountryCode'] ?? "US",
            "ChargeType"          => $params['ChargeType'] ?? "Revenue",
            "FreightType"         => $params['FreightType'] ?? "Prepaid",
        ],
        [
            "ServiceProvider"     => "DHL",
            "ServiceProviderCode" => "DHL",
            "ServiceName"         => "DHL Express Worldwide",
            "ServiceCode"         => "P",
            "TransitDays"         => 2,
            "BaseRate"            => 31.50,
            "FuelSurcharge"       => 1.20,
            "TotalRate"           => 32.70,
            "Currency"            => "USD",
            "Weight"              => (float) ($params['WeightinKG'] ?? 1),
            "Origin"              => $params['OriginCountry'] ?? "KE",
            "Destination"         => $params['DestCountryCode'] ?? "US",
            "ChargeType"          => $params['ChargeType'] ?? "Revenue",
            "FreightType"         => $params['FreightType'] ?? "Prepaid",
        ],
        [
            "ServiceProvider"     => "ARA",
            "ServiceProviderCode" => "ARA",
            "ServiceName"         => "ARA Economy",
            "ServiceCode"         => "ECO",
            "TransitDays"         => 5,
            "BaseRate"            => 19.80,
            "FuelSurcharge"       => 0.00,
            "TotalRate"           => 19.80,
            "Currency"            => "USD",
            "Weight"              => (float) ($params['WeightinKG'] ?? 1),
            "Origin"              => $params['OriginCountry'] ?? "KE",
            "Destination"         => $params['DestCountryCode'] ?? "US",
            "ChargeType"          => $params['ChargeType'] ?? "Revenue",
            "FreightType"         => $params['FreightType'] ?? "Prepaid",
        ],
        [
            "ServiceProvider"     => "FedEx",
            "ServiceProviderCode" => "FDX",
            "ServiceName"         => "FedEx International Priority",
            "ServiceCode"         => "IP",
            "TransitDays"         => 2,
            "BaseRate"            => 34.10,
            "FuelSurcharge"       => 2.15,
            "TotalRate"           => 36.25,
            "Currency"            => "USD",
            "Weight"              => (float) ($params['WeightinKG'] ?? 1),
            "Origin"              => $params['OriginCountry'] ?? "KE",
            "Destination"         => $params['DestCountryCode'] ?? "US",
            "ChargeType"          => $params['ChargeType'] ?? "Revenue",
            "FreightType"         => $params['FreightType'] ?? "Prepaid",
        ],
    ];

    return response()->json($fakeResponse);
}

}
