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
use App\Models\Shipment;
use App\Models\Surcharge;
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

    public function __construct()
    {
        $this->middleware(['auth', 'IsActive', 'can:FIT-Express-Access']);
        $this->SysCountryCode = Session::get('SysCountryCode');

        $this->apiBaseUrl = env('SKYNET_BASE_URL');
        $this->apiKey = env('SKYNET_API_KEY');

        // dd($this->apiBaseUrl, $this->apiKey);
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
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

        if (!$user->can('view-all-shipment')) {
            $all_shipments = $all_shipments->where('FIT_ExpressShipmentInfo.CreatedBy', $user->LoginID);
        }

        $total = $all_shipments->count();

        $shipment_status = $all_shipments
            ->select('ShipmentStatus', 'ProcessingStatus', DB::raw('COUNT(ShipmentStatus) AS StatusCount'), DB::raw('COUNT(ProcessingStatus) AS ProcessingSt'))
            ->groupBy('ShipmentStatus', 'ProcessingStatus')->get();


        $ship = new FIT_ExpressShipmentInfo();
        $stats = $ship->cleanStats($shipment_status);

        return view('shipment.index', ['total' => $total, 'shipments' => $stats, 'user' => $user]);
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

    // public function getDocumentType($packageWeight)
    // {
    //     // if ($packageWeight <= 0.5) {
    //     //     return 'ExpSaverL'; //letter
    //     // } elseif (($packageWeight > 0.5) && ($packageWeight <= 5)) {
    //     //     return 'ExpSaverD'; //document
    //     // } elseif ($packageWeight > 5) {
    //     //     return 'ExpSaver';
    //     // }

    // }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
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

//            if ((isset($request->waybillno) || $request->waybillno != '') && $request->serviceType == 'Local') {
//                $request->validate([
//                    'waybillno' => 'unique:FIT_ExpressShipmentInfo,UPSShipmentNo',
//                ]);
//            }
            $request->validate([
                'waybillno' => 'sometimes|unique:FIT_ExpressShipmentInfo,UPSShipmentNo|required_if:serviceType,Local',
            ]);

            $request->validate([
                // step one
                "shippersAccountNumber" => "required",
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

        // dd($packages);
        try {
            $shipinfoID = Str::uuid();

            DB::transaction(function () use ($request, $authUser, $packages, $packageSummary, $shipinfoID) {

                //* create shipment
                $fitExpressShipmentInfor = new FIT_ExpressShipmentInfo();
                $fitExpressShipmentInfor->Id = $shipinfoID;
                $fitExpressShipmentInfor->OfficeCode = $authUser->OfficeCode;
                $fitExpressShipmentInfor->OfficeID = $authUser->OfficeID ?? null;
                $fitExpressShipmentInfor->UPSShipmentNo = $request->WaybillNo; // $request->shippersAccountNumber;
                $fitExpressShipmentInfor->BillToPartyCode = $request->shippersAccountNumber;
                $fitExpressShipmentInfor->UPSTrackingNo = null; // no tracking number at this point
                // $fitExpressShipmentInfor->ServiceLevel = $request->packageType;
                $fitExpressShipmentInfor->ServiceLevel = $request->ServiceLevel;
                $fitExpressShipmentInfor->PackageType = $request->packageType;
                $fitExpressShipmentInfor->GoodDescription = $request->descriptonOfGoods;
                $fitExpressShipmentInfor->TotalPackages = $packageSummary->totalPackages;
                $fitExpressShipmentInfor->PaymentTerms = $request->paymentTerms;
                $fitExpressShipmentInfor->PaymentTermsName = $request->paymentTermsName;
                $fitExpressShipmentInfor->DocumentType = $packageSummary->docType[0];
                //dd($fitExpressShipmentInfor->DocumentType = $packageSummary->docType[0]);
                $fitExpressShipmentInfor->TotalGrossWeight = (float)$packageSummary->totalPackageWeight;
                $fitExpressShipmentInfor->TotalVolumeWeight = (float)$packageSummary->totalVolumeWeight;
                $fitExpressShipmentInfor->TotalVolume = (float)$packageSummary->totalVolume;
                $fitExpressShipmentInfor->TotalChgWeight = (float)$packageSummary->totalChargeableWeight;
                $fitExpressShipmentInfor->TotalDeclaredValue = (float)$packageSummary->totalDeclaredValue;
                $fitExpressShipmentInfor->TotalDeclaredValueCurr = ucfirst($request->serviceType) == 'Local' ? 'KES' : 'USD';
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

                // multiple products
                foreach ($packages as $package) {
                    // Check if chargeable weight is more than 68
                    if ((float)($package->chargeableWeight) > 68) {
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
                    $fitExpressProductDetails->GrossWeight = (float)($package->packageWeight); //FIXME: remove
                    $fitExpressProductDetails->Length = (float)($package->packageLength);
                    $fitExpressProductDetails->Width = (float)($package->packageWidth);
                    $fitExpressProductDetails->Height = (float)($package->packageHeight);
                    $fitExpressProductDetails->Volume = (float)($package->packageVolume); //FIXME: get package volume
                    $fitExpressProductDetails->VolumeWeight = isset($package->packageVolumeWeight) ? (float)($package->packageVolumeWeight) : (float)$package->volumetricWeight; //FIXME: change to package volume
                    $fitExpressProductDetails->ChgWeight = (float)($package->chargeableWeight);
                    $fitExpressProductDetails->DeclaredValue = (float)($package->declaredValueForCarriage);
                    $fitExpressProductDetails->ProductBarcodeIndicator = $package->barcodeIndicator;
                    $fitExpressProductDetails->ProductInsuranceRequired = $package->isInsured;
                    $fitExpressProductDetails->ProductReferenceNo1 = $package->referenceOne;
                    $fitExpressProductDetails->ProductReferenceNo2 = $package->referenceTwo;
                    $fitExpressProductDetails->DeclaredValueCurr = ucfirst($request->serviceType) == 'Local' ? 'KES' : 'USD'; //FIXME: Get from request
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
                $fitExpressPartyFromDetails->PartyType = 'shipFrom';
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
                $fitExpressPartyToDetails->PartyType = 'shipTo';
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
                $data['WeightinKG'] = (float)$packageSummary->totalChargeableWeight; //FIXME: use the totalPackageWeight
                $data['DeclaredValue'] = (float)$packageSummary->totalDeclaredValue; //FIXME: total package declare val
                $data['DeclaredValueCurr'] = 'KES'; //FIXME: default USD
                $data['ChargeType'] = 'Revenue';
                $data['FreightType'] = 'Prepaid';
                $data['surchargeCheck'] = 0;
                $data['surchargeType'] = ($request->surchargeType) ?? 'RAS';
                $data['InsuranceRequired'] = $packageSummary->isInsured;
                $data['shipmentID'] = null;

                // Revenue
                $payment_details = $this->getFITExpressRate($data);
                $sp_id = $payment_details[0]->ServiceProviderID;
                $sp_code = $payment_details[0]->ServiceProviderCode;

                if (!empty($request->spchangePreferredProviderCode) && !empty($request->spchangePreferredProviderID)) {
                    //  save the initial sp
                    FIT_ExpressStatusHistory::create([
                        'Id' => Str::uuid(),
                        'ExpressShipmentID' => $shipinfoID,
                        'Entity' => 'SP_CHANGE',
                        'PreviousStatus' => $sp_code,
                        'PreviousStatusID' => $sp_id,
                        'CurrentStatus' => $request->spchangePreferredProviderCode,
                        'CurrentStatusID' => $request->spchangePreferredProviderID,
                        'ReasonID' => $request->spChangeReasonId,
                        'ReasonDescription' => $request->spChangeReasonCode,
                        'ReasonRemark' => $request->spChangeReason,
                        'CreatedBy' => $authUser->full_name,
                        'LastModifiedBy' => $authUser->full_name,
                    ]);

                    $sp_id = $request->spchangePreferredProviderID;
                    $sp_code = $request->spchangePreferredProviderCode;
                }


                $fitExpressShipmentInfor->ServiceProviderID = $sp_id;
                $fitExpressShipmentInfor->ServiceProviderCode = $sp_code;

                $fitExpressShipmentInfor->save();

                $new_payment_details = new FIT_ExpressPaymentDetail();
                $new_payment_details->Id = Str::uuid();
                $new_payment_details->ExpressShipmentInfoID = $fitExpressShipmentInfor->Id;
                $new_payment_details->Zone = $payment_details[0]->Zone ?? null;
                $new_payment_details->FRTQty = (float)$payment_details[0]->Freight_Qty ?? null;
                $new_payment_details->FRTRate = (float)$payment_details[0]->Freight_Rate ?? null;
                $new_payment_details->FRTAmt = (float)$payment_details[0]->Freight ?? null;
                $new_payment_details->FRTDiscountPercentage = null;
                $new_payment_details->FRTDisAmount = null;
                $new_payment_details->FRTBaseExRate = (float)$payment_details[0]->Ex_Rate ?? null;
                $new_payment_details->FRTBaseAmt = (float)$payment_details[0]->Freight_In_Base ?? null;
                $new_payment_details->FSCQty = (float)$payment_details[0]->FSC_Qty ?? null;
                $new_payment_details->FSCRate = (float)$payment_details[0]->FSC_rate ?? null;
                $new_payment_details->FSCAmt = (float)$payment_details[0]->FSC_Amt ?? null;
                $new_payment_details->FSCBaseExRate = (float)$payment_details[0]->Ex_Rate ?? null;
                $new_payment_details->FSCBaseAmt = (float)$payment_details[0]->FSC_In_Base ?? null;
                $new_payment_details->INSQty = (float)$payment_details[0]->INS_Qty ?? null;
                $new_payment_details->INSRate = (float)$payment_details[0]->INS_Rate ?? null;
                $new_payment_details->INSAmt = (float)$payment_details[0]->InS_Amt ?? null;
                $new_payment_details->INSBaseExRate = (float)$payment_details[0]->Ex_Rate ?? null;
                $new_payment_details->INSBaseAmt = (float)$payment_details[0]->INS_Base_Amt ?? null;
                $new_payment_details->BillingCurrencyID = $request->declaredValueForCarriageCurrID;
                $new_payment_details->BillingCurrencyCode = $request->declaredValueForCarriageCurr;
                $new_payment_details->RoundoffBase = $request->roundAmnt;
                $new_payment_details->PaymentMode = $request->paymentMethod;
                $new_payment_details->VAT = (float)str_replace(',', '', $request->vat) ?? null;
                $new_payment_details->AmtPaid = (float)$request->totalPayable;
                $new_payment_details->TransactionCharge = $request->transactionAmount;
                $new_payment_details->NetPayable = $request->netAmountPayable;
                $new_payment_details->RefNo = $request->transactionID;
                // FIXME : add searcharge test
                $new_payment_details->SURAmt = $payment_details[0]->Surcharge;
                $new_payment_details->SURRate = $payment_details[0]->SurchargeRate;
                $new_payment_details->SURQty = $payment_details[0]->SurchargeQty;
                $new_payment_details->SURBaseAmt = $payment_details[0]->SurchargeBase;
                $new_payment_details->SURBaseExRate = (float)$payment_details[0]->Ex_Rate ?? null;
                //$new_payment_details->ReceiptNo = $receiptNo;
                $new_payment_details->PaidOn = \Carbon\Carbon::now();
                $new_payment_details->CreatedBy = $authUser->full_name;
                $new_payment_details->save();

                //cost
                // $data['ChargeType'] = 'Cost';
                // $data['ServiceClass'] = $packageSummary->docType[0];
                // $payment_details = $this->getFITExpressRate($data);

                // FIT_ExpressPaymentDetail::where('Id', $new_payment_details->Id)->update([
                //     "FRTAPQty" => (float) $payment_details[0]->Freight_Qty,
                //     "FRTAPRate" => (float) $payment_details[0]->Freight_Rate,
                //     "FRTAPAmt" => (float) $payment_details[0]->Freight,
                //     "FRTAPDiscountPercentage" => null,
                //     "FRTAPDisAmount" => null,
                //     "FRTAPBaseExRate" => (float) $payment_details[0]->Ex_Rate,
                //     "FRTAPBaseAmt" => (float) $payment_details[0]->Freight_In_Base,
                //     "FSCAPQty" => (float) $payment_details[0]->FSC_Qty,
                //     "FSCAPRate" => (float) $payment_details[0]->FSC_rate,
                //     "FSCAPAmt" => (float) $payment_details[0]->FSC_Amt,
                //     "FSCAPBaseExRate" => (float) $payment_details[0]->Ex_Rate,
                //     "FSCAPBaseAmt" => (float) $payment_details[0]->FSC_In_Base,
                //     "INSAPQty" => (float) $payment_details[0]->INS_Qty,
                //     "INSAPRate" => (float) $payment_details[0]->INS_Rate,
                //     "INSAPAmt" => (float) $payment_details[0]->InS_Amt,
                //     "INSAPBaseExRate" => (float) $payment_details[0]->Ex_Rate,
                //     "INSAPBaseAmt" => (float) $payment_details[0]->INS_Base_Amt,
                //     'SURAPAmt' => $payment_details[0]->Surcharge,
                //     'SURAPRate' => $payment_details[0]->SurchargeRate,
                //     'SURAPQty' => $payment_details[0]->SurchargeQty,
                //     'SURAPBaseAmt' => $payment_details[0]->SurchargeBase,
                //     'SURAPBaseExRate' => (float) $payment_details[0]->Ex_Rate,
                //     "LastModifiedBy" => $authUser->full_name,
                // ]);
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
                    // todo: pass in the sp
                    if ($request->has('submitToServiceProvider')) {
                        $process_shipment = $this->processShipment($shipinfoID, $creation[2]);
                    } else {
                        // bypassed submission to sp
                        FIT_ExpressShipmentInfo::where('Id', $shipinfoID)->update([
                            'UPSTrackingNo' => "BYPASSED_SP",
                            'ShipmentStatus' => 'Submitted',
                            'ProcessingStatus' => 'Processed',
                            'UPSSubmitDate' => \Carbon\Carbon::now(),
                        ]);
                    }

                } else if ($authUser->can('process-shipment')) {
                    FIT_ExpressShipmentInfo::where('id', $shipinfoID)->update([
                        'UPSTrackingNo' => uniqid(),
                        'ShipmentStatus' => 'Submitted',
                        'ProcessingStatus' => 'Processed',
                        'UPSSubmitDate' => \Carbon\Carbon::now(),
                        'ZPLFileString' => '{}',
                    ]);
                    if (($request->serviceType != "Local" && $request->serviceType != "LocalD")) {
                        $this->processDocument([
                            'shipmentID' => $shipinfoID,
                            'pkgId' => 'E44C9C93-BD51-4EB8-87AD-AC3FD02CFC85',
                            'description' => 'AramexAWB',
                            'documentName' => '1Z9W376F0400146576-AWB-label(s).pdf',
                            'documentPath' => 'KE-UPS/AWB/1Z9W376F0400146576-AWB-label(s).pdf',
                            'user' => $authUser->full_name,
                        ]);
                    }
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
                            'TotalChgWeight' => (float)$packageSummary->totalChargeableWeight,
                            'UOMWeight' => 'KG',
                            'UOMDimensions' => 'CM',
                            'ShipToCountry' => $request->shipToCountryOrTerritory,
                            'ShipToProvince' => $request->shipToProvinceState,
                            'ShipFromAttentionName' => $request->shipFromAttentionName,
                            'CompanyName' => $request->shipToName,
                            'DocumentType' => $packageSummary->docType[1],
                            'PaymentMode' => $request->paymentMethod,
                            'RefNo' => $request->transactionID,
                            'NetPayable' => (float)$request->netAmountPayable,
                            'Length' => (float)$request->packageLength,
                            'Width' => (float)$request->packageWidth,
                            'Height' => (float)$request->packageHeight,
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
                                    'chgWeight' => (float)$packageSummary->totalChargeableWeight,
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
            Log::notice(ucfirst($request->serviceType) . ' Shipment Updated in ' . $datetime1->diffInSeconds(Carbon::now()) . ' Seconds ');
            toast()->success('Shipement Saved');
        }
        return redirect()->route('shipment.index');
    }

    public function getFITExpressRate($data = [], $calc = false)
    {
        $user = Auth::user();
        //dd($data);
        if (\request()->method() == 'GET' && \request()->ajax() && !$calc) {
            $ClientCode = \request()->ClientCode;
            $OriginCountry = \request()->OriginCountry;
            $DestCountryCode = \request()->DestCountryCode;
            $ServiceClass = \request()->ServiceClass;
            $ServiceType = \request()->ServiceType;
            $WeightinKG = \request()->WeightinKG;
            $DeclaredValue = \request()->InsuranceRequired ? \request()->DeclaredValue : 0;
            $DeclaredValueCurr = \request()->DeclaredValueCurr;
            $ChargeType = \request()->ChargeType;
            $FreightType = \request()->FreightType;
            $SurchargeCheck = \request()->surchargeCheck;
            $SurchargeType = \request()->surchargeType;
            $shipmentID = null;
            $OfficeID = $user->OfficeID;
        } else {
            $ClientCode = $data['ClientCode'];
            $OriginCountry = $data['OriginCountry'];
            $DestCountryCode = $data['DestCountryCode'];
            $ServiceClass = $data['ServiceClass'];
            $ServiceType = $data['ServiceType'];
            $WeightinKG = $data['WeightinKG'];
            $DeclaredValue = $data['InsuranceRequired'] ? $data['DeclaredValue'] : 0;
            $DeclaredValueCurr = $data['DeclaredValueCurr'];
            $ChargeType = $data['ChargeType'];
            $FreightType = $data['FreightType'];

            $SurchargeCheck = $data['surchargeCheck'];
            $SurchargeType = $data['surchargeType'];
            $shipmentID = $data['shipmentID'] ?? null;
            $OfficeID = $user->OfficeID;
        }

        $response = DB::select(
            "SET NOCOUNT ON;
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
            @Zone1 as varchar(20),
            @SUR as decimal(18,2) ,
            @SURRate as Decimal(18,2),
            @SURQty as decimal(18,2),
            @SURBase as decimal(18,2),
            @SurChargeApp as Bit,
            @SurChargeType as varchar(5),
            @ServiceProviderCode as Varchar(3) ,
            @ServiceProviderID as Uniqueidentifier,
            @ShipType as varchar(30)
                EXEC [Get_FITExpressRate]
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
            @SurChargeApp = ?,
            @SurChargeType = ?,
            @ShipmentID = ?,
            @OfficeID = ?,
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
            @Zone1 = @Zone1 Output,
            @SUR = @SUR Output,
            @SURRate =@SURRate Output,
            @SURQty =@SURQty Output,
            @SURBase =@SURBase Output,
            @ServiceProviderCode=  @ServiceProviderCode  Output,
            @ServiceProviderID = @ServiceProviderID  Output,
            @ShipType = @ShipType  Output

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
            @Zone1  as 'Zone',
            @SUR as Surcharge,
            @SURRate as SurchargeRate,
            @SURQty as SurchargeQty,
            @SURBase as SurchargeBase,
            @ServiceProviderCode as ServiceProviderCode,
            @ServiceProviderID as ServiceProviderID,
            @ShipType as ShipType",
            [
                $ClientCode,
                $OriginCountry,
                $DestCountryCode,
                $ServiceClass,
                $ServiceType,
                (float)$WeightinKG,
                (float)$DeclaredValue,
                $DeclaredValueCurr,
                $ChargeType,
                $FreightType,
                $SurchargeCheck,
                $SurchargeType,
                $shipmentID,
                $OfficeID
            ]
        );
        if (\request()->method() == 'GET') {
            $ajax_response = [
                'Status' => $response[0]->Status,
                'Remark' => $response[0]->Status_Remark,
                'Zone' => $response[0]->Zone,
                'Freight' => $response[0]->Freight_In_Base,
                'FSC' => $response[0]->FSC_In_Base,
                'INS' => $response[0]->INS_Base_Amt,
                'VAT' => $response[0]->VAT_Base_Amt,
                // 'Surcharge' => $response[0]->Surcharge,
                'SurchargeBase' => $response[0]->SurchargeBase,
                // 'SurchargeQty' => $response[0]->SurchargeQty,
                'ServiceProviderCode' => $response[0]->ServiceProviderCode,
                'ServiceProviderID' => $response[0]->ServiceProviderID,
                'ShipType' => $response[0]->ShipType // PRIORITY or ECONOMY
            ];
            return response()->json($ajax_response);
        }
        return $response;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create($serviceType)
    {

        //session()->forget('packages');

        $waybillNo = \request()->get('waybillno');
        $user = Auth::user();

        // user authorization
        if (!$user->can('create-shipment')) {
            abort(403);
        }
        // shipment configuration
        $shipmentConfig = [
            'ServiceType' => $serviceType,
            // Export or Local
            'waybillNo' => $waybillNo // Export or Local
        ];

        //Get User office id
        $SCMOfficeID = DB::table('Cust_office')
            ->where('ID', $user->OfficeID)
            ->pluck('SCMOfficeID');


        // get all countires

        $countries = Cache::remember('countries', 1440, function () {
            return DB::select('SET NOCOUNT ON;
                    Declare  @Filter as Varchar(50)
                    Exec sp_CountryList @Filter = ?', ['']);
        });


        // get all local locations
        $localLocations = [];
        if ($serviceType != 'Export') {
            $serviceType = 'Local';
            $localLocations = Cache::remember('localLocations', 1440, function () {
                return DB::select('SET NOCOUNT ON;
                Declare  @Filter as Varchar(50)
                Exec sp_LocalLocationList @Filter = ?', ['']);
            });
        }

        // get shippers country
        $shipperCountry = DB::select('SET NOCOUNT ON;
                Declare  @OfficeID as Varchar(50)
                Exec sp_BaseOfficeCountry @OfficeID = ?', [$user->OfficeID])[0];

        //dd($shipperCountry);

        // get user's set country currencies
        $currencies = $this->getCurrencyList($SCMOfficeID[0]);


        $currency = DB::select("SET NOCOUNT ON; EXEC [dbo].[sp_BaseOfficeCurrency] @OfficeID = ?", [$user->OfficeID]);

        //dd($currency);

        //dd($shipperCountry, $currencies);

        $process = ($user->userprofile->AccountType == 'CUSTOMER') ? 0 : 1;

        //        $serviceProviderList = FIT_ExpressServiceProvider::all(); // todo change according to serviceType
        $serviceProviderList = DB::select(DB::raw("Select * from Cust_ServiceProvider as CS where charindex(:serviceType, ServiceType) > 0"), ['serviceType' => $serviceType]);


        $spChangeMaster = Cust_ReasonMaster::where('Type', 'FITEXPRESS')->get();


        //dd($waybillNo);
        return view(
            'shipment.create-shipment',
            compact('spChangeMaster', 'serviceProviderList', 'process', 'localLocations', 'currency', 'countries', 'user', 'currencies', 'shipperCountry', 'shipmentConfig')
        );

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
            ])->first();
        //dd($shipment);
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
            'bgcolor' => array(),
            //247, 249, 250
            'text' => true,
            'font' => 'helvetica',
            'fontsize' => 8,
            'stretchtext' => 4
        );
        $sl_arr = explode('_', $shipment->ServiceLevel);
        $service_class = in_array('ECONOMY', $sl_arr) ? 'ECONOMY' : 'PRIORITY';
        //dd($shipment, $service_class);

        $awb_number = (($waybillno == NULL) && ($shipment->UPSShipmentNo == "")) ? $shipment->localTrackingNo() : ($shipment->UPSShipmentNo ?? $waybillno);
        $service_type = $shipment->ServiceType == 'LocalD' ? 'Local' : $shipment->ServiceType;
        $params = $pdf->serializeTCPDFtagParameters([$awb_number, "C93", 65, 1, "", "", "", $style, "N"]);

        $html = '
        <table style="font-size:10px; padding-bottom:5px">
            <tr>
                <td style="padding-right: 75px;">
                    <img src="/images/logo2.jpg" alt="" style="width: 100px; height:45px">
                </td>
                <td style="text-align: right;">
                    <span style="font-size:14px;"><strong>AirWay Bill</strong></span> <br>
                    Track your shipment online on <br>
                    www.freight In Time.com <br>
                </td>
                <td style="border: 1px solid black; width: 60px; height: 50px;">
                    <table style="width: 60px;">
                        <th style="border-bottom: 1px solid black; background-color:#7992cc; text-align: center;">
                            <span style="color:#ffffff;">ORG. STN</span>
                        </th>
                        <tr>
                            <td>
                                Dummy Data
                            </td>
                        </tr>
                    </table>
                </td>
                <td style="border: 1px solid black; width: 60px; height: 50px;">
                    <table style="width: 60px;">
                        <th style="border-bottom: 1px solid black; background-color:#7992cc; text-align: center;">
                            <span style="color:#ffffff;">DEST. STN</span>
                        </th>
                        <tr>
                            <td>
                                Dummy Data
                            </td>
                        </tr>
                    </table>
                </td>
                <td>
                    <table style="margin-left: 20px; width: 60px; text-align: center;">
                        <tr>
                            <td>
                                <h3> BarCode Test</h3>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        ';
        $html .=
        '
        <table style="font-size:7px; margin: 2px; width:100%">
            <tr>
                <td style="width: 175px;">
                    <table>
                        <th style="background-color:#7992cc; height:3%; text-align: left; padding: left 5px;">
                            <span style="color:#ffffff;"> 1. FROM (SENDER) </span>
                        </th>
                        <tr>
                            <td>
                                <table style="width:100%; border-left: 1px solid black; border-right: 1px solid black; border-bottom: 1px solid black;" >
                                    <tr>
                                        <td>
                                            Senders Account Number: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                        <td>
                                            Senders Ref: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Contact Person: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                        <td>
                                            Phone: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            ID/Passport No.: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Company: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Street Address: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Senders Account No.: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            City: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                        <td>
                                            Province/State: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>

                    <table>
                        <th style="background-color:#7992cc; height:3%; text-align: left; padding: left 5px;">
                            <span style="color:#ffffff;"> 2. TO (RECEIVER) </span>
                        </th>
                        <tr>
                            <td>
                                <table style="width:100%; border-left: 1px solid black; border-right: 1px solid black; border-bottom: 1px solid black;" >
                                    <tr>
                                        <td>
                                            Receivers Account Number: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                        <td>
                                            Receivers Ref: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Consignee: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                        <td>
                                            Phone: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Company: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Tax ID: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Street Address: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            City: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                        <td>
                                            Province/State: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Country: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                        <td>
                                            Postal/Zip Code: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>

                    <table>
                        <th style="background-color:#7992cc; height:3%; text-align: left; padding: left 5px;">
                            <span style="color:#ffffff;">3. SENDERS SIGNATURE AND AUTHORIZATION</span>
                        </th>
                        <tr>
                            <table style="border-left: 1px solid black; border-right: 1px solid black; border-bottom: 1px solid black;">
                                <tr>
                                    <td>
                                        <span style="font-size:8px;">/We agree that FiT Express’ standard Conditions of Carriage apply to this shipment and limit FiT Express’ liability. The Warsaw convention may also apply (see reverse)<br> </span>
                                        <span style="font-size:8px;">/We understand that FiT Express does not transport cash or dangerous goods (see reverse). <br> </span>

                                        <table>
                                            <tr>
                                                <td style = "padding-right: 20px; font-size:8px;">
                                                    Senders signature required: <span>Dummy Signature</span>
                                                </td>
                                                <td style = "padding-right: 20px; font-size:8px;">
                                                    Date: <span>Dummy Date</span>
                                                </td>
                                                <td style = "padding-right: 20px; font-size:8px;">
                                                    Time: <span>Dummy Time</span>
                                                </td>
                                            </tr>
                                        </table>
                                        <table>
                                            <tr>
                                                <td style = "padding-right: 20px; font-size:8px;">
                                                    Received by FitExpress: <span>Dummy Signature</span>
                                                </td>
                                                <td style = "padding-right: 20px; font-size:8px;">
                                                    Date: <span>Dummy Date</span>
                                                </td>
                                                <td style = "padding-right: 20px; font-size:8px;">
                                                    Time: <span>Dummy Time</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </tr>
                    </table>

                    <table  style="width:100%;">
                        <th style="background-color:#7992cc; height:3%; text-align: left; padding: left 5px;">
                            <span style="color:#ffffff;"> 4. SHIPMENT INFORMATION </span>
                        </th>
                        <tr>
                            <td>
                                <table style="width:100%; border-left: 1px solid black; border-right: 1px solid black; border-bottom: 1px solid black;" >
                                    <tr>
                                        <td>
                                            Total Packages: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                        <td>
                                            Dimensions: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Total Weight: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                        <td>
                                            Chargeable Weight: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Description: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Ref 1: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                        <td>
                                            Ref 2: <span style="color:#ff000000;">Dummy Data</span> 
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </td>
                <td style="width:175px;">
                    <table>
                        <tr>
                            <td>
                                <table  style="width:100%;">
                                    <th style="background-color:#7992cc; height:3%; text-align: left; padding: left 5px;">
                                        <span style="color:#ffffff;"> 5. PACKAGING </span>
                                    </th>
                                    <tr>
                                        <td>
                                            <table style="width:100%; border-left: 1px solid black; border-right: 1px solid black; border-bottom: 1px solid black;" >
                                                <tr>
                                                    <td>
                                                        Tick the appropriate box
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <table">
                                                            <tr>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                .
                                                                            </td>
                                                                            <td>
                                                                                Letter
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </td>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                .
                                                                            </td>
                                                                            <td>
                                                                                Document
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
                                                        <table">
                                                            <tr>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                .
                                                                            </td>
                                                                            <td>
                                                                                Non-Document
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
                            <td>
                                <table  style="width:100%;">
                                    <th style="background-color:#7992cc; height:3%; text-align: left; padding: left 5px;">
                                        <span style="color:#ffffff;"> 6. SERVICES </span>
                                    </th>
                                    <tr>
                                        <td>
                                            <table style="width:100%; border-left: 1px solid black; border-right: 1px solid black; border-bottom: 1px solid black;" >
                                                <tr>
                                                    <td>
                                                        Tick the appropriate box
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <table">
                                                            <tr>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                .
                                                                            </td>
                                                                            <td>
                                                                                Priority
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
                                                        <table">
                                                            <tr>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                .
                                                                            </td>
                                                                            <td>
                                                                                Economy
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
                    </table>
                    <table>
                        <tr>
                            <td>
                                <table  style="width:100%;">
                                    <th style="background-color:#7992cc; height:3%; text-align: left; padding: left 5px;">
                                        <span style="color:#ffffff;"> 7. TRANSPORTATION CHARGES </span>
                                    </th>
                                    <tr>
                                        <td>
                                            <table style="width:100%; border-left: 1px solid black; border-right: 1px solid black; border-bottom: 1px solid black;" >
                                                <tr>
                                                    <td>
                                                        Default to sender if not noted
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        Bill transport charges to
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <table">
                                                            <tr>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                .
                                                                            </td>
                                                                            <td>
                                                                                Sender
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
                                                        <table">
                                                            <tr>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                .
                                                                            </td>
                                                                            <td>
                                                                                Receiver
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
                            <td>
                                <table  style="width:100%;">
                                    <th style="background-color:#7992cc; height:3%; text-align: left; padding: left 5px;">
                                        <span style="color:#ffffff;"> 8. DUTIES AND TAXES </span>
                                    </th>
                                    <tr>
                                        <td>
                                            <table style="width:100%; border-left: 1px solid black; border-right: 1px solid black; border-bottom: 1px solid black;" >
                                                <tr>
                                                    <td>
                                                        Default to sender if not noted
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        Bill Duty and Tax charges to:
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <table">
                                                            <tr>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                .
                                                                            </td>
                                                                            <td>
                                                                                Sender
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
                                                        <table">
                                                            <tr>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                .
                                                                            </td>
                                                                            <td>
                                                                                Receiver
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
                    </table>
                    <table  style="width:100%;">
                        <th style="background-color:#7992cc; height:3%; text-align: left; padding: left 5px;">
                            <span style="color:#ffffff;"> 9. PAYMENT INSURANCE </span>
                        </th>
                        <tr>
                            <td>
                                <table style="width:100%; border-left: 1px solid black; border-right: 1px solid black; border-bottom: 1px solid black;" >
                                    <tr>
                                        <td>
                                            <table>
                                                <tr>
                                                    <td>
                                                        <b>Mode of Payment</b>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <table">
                                                            <tr>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                .
                                                                            </td>
                                                                            <td>
                                                                                Cash
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </td>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                .
                                                                            </td>
                                                                            <td>
                                                                                Card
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
                                                        <table">
                                                            <tr>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                .
                                                                            </td>
                                                                            <td>
                                                                                Mobile Money
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </td>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                .
                                                                            </td>
                                                                            <td>
                                                                                Cheque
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
                                                        Amount Paid: <span style="color:#ff000000;">Dummy Data</span> 
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        Transaction ID: <span style="color:#ff000000;">Dummy Data</span> 
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                        <td>
                                            <table>
                                                <tr>
                                                    <td>
                                                        <b>Insurance</b>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        Coverage is available upon sender’s written request and payment therefore. <br>
                                                        Do you want Insurance Coverage?<br>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <table">
                                                            <tr>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                .
                                                                            </td>
                                                                            <td>
                                                                                Yes
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </td>
                                                                <td>
                                                                    <table>
                                                                        <tr>
                                                                            <td>
                                                                                .
                                                                            </td>
                                                                            <td>
                                                                                No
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
                                                        Declared Value in USD  <span style="color:#ff000000;">Dummy Data</span> 
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                    <table  style="width:100%;">
                        <th style="background-color:#7992cc; height:3%; text-align: left; padding: left 5px;">
                            <span style="color:#ffffff;"> 10. RECEIVERS SIGNATURE </span>
                        </th>
                        <tr>
                            <td>
                                <table style="width:100%; border-left: 1px solid black; border-right: 1px solid black; border-bottom: 1px solid black;" >
                                    <tr>
                                        <td>
                                            Received shipment in good order and condition.
                                        </td>
                                    </tr>
                                    <tr>
                                        <table>
                                            <tr>
                                                <td>
                                                    Receivers signature required: <span>Sign</span>
                                                </td>
                                                <td>
                                                    <table>
                                                        <tr>
                                                            <td>
                                                                Date: <span>Date</span>
                                                            </td>
                                                            <td>
                                                                Time: <span>Time</span>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </tr>
                                    <tr>
                                        <td> Name: <span>name input</span></td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        ';

        $html .=
        '
        <table>
            <tr>
                <td>
                    <table>
                        <th>
                            FiT Express Conditions of Carriage: Terms and Conditions <br>
                        </th>
                        <tr>
                            <td>
                                1. When procuring FiT Express’s services, you, as “Customer”, agree, on your behalf and on behalf of the receiver of the Shipment (“Consignee”)
                                    and any third party with an interest in the Shipment that the terms and conditions under this agreement will apply. <br>

                                    &nbsp; 1. “Shipment” means all documents or parcels that travel under one waybill and which may be carried by any means FiT Express chooses,
                                    including air, road or any other carrier.<br>

                                    &nbsp; 2. A “waybill” will include any Shipment identifier or document produced by FiT Express or Customer automated systems such as a label,
                                    barcode, waybill or consignment note as well as any electronic version thereof. Customer understands and agrees that a Shipment will be
                                    subject to the Conditions of Carriage appearing on the face and the reverse sides of the waybill. <br>

                                    &nbsp; 3. “FiT Express” means all operating divisions and subsidiary under the FiT Group<br>

                                    &nbsp; 4. FiT Express reserves the right to refuse any documents or parcels from any person, firm, or company at its own discretion. <br>

                                    &nbsp; 5. FiT Express reserves the right to transport the Shipment by any route and procedure and by successive carriers and according to its own
                                        handling, storage and transportation methods. <br>

                                2. <b>Prohibited Shipments </b>

                                    &nbsp; Customer undertakes to ensure that a Shipment handled by FiT Express will not contain: (a) anything that cannot be transported safely or
                                    legally; (b) anything that is prohibited by any law, regulation, or statute; (c) bullion, currency, dangerous/hazardous shipment, combustible
                                    materials, drugs/narcotics, and will at all names comply with FiT Express’s Dangerous Goods policy[1]; (d) negotiable instruments in bearer
                                    form like bearer cheques/drafts, money orders, promissory notes, bearer bonds, bearer share certificates, stamps, open tickets, uncashed
                                    travelers` cheques, credit cards, or SIM cards (but not including gift cards); (e) contrary to the customs and practices of the destination country. <br>

                                3. Inspection <br>

                                    &nbsp; FiT Express reserves the right, but not the obligation, to open and inspect a Shipment without notice for safety, security, customs or other
                                    regulatory reasons.<br>

                                4. Packaging <br>

                                    &nbsp; The packaging of the Shipment is Customer’s sole responsibility, including the placing of the goods or documents in any container which may
                                    be supplied to Customer by FiT Express.FiT Express does not accept any responsibility for loss or damage to Shipment arising from inadequate
                                    or inappropriate packaging.FiT Express will not be liable for delay in delivery resulting from Customer’s failure to comply with its obligations
                                    in this respect. <br>

                                5. Customs <br>
                                    &nbsp; FiT Express may perform the following ativities on behalf of Customer and/or Consignee in order to provide the services:
                                    1. Complete any document, amend product or service codes, and pay any duties or taxes required under applicable laws and regulations
                                    (“Customs Duties”), and <br>
                                    2. Act as Customer’s forwarding agent for customs and export control purposes and as Consignee solely for the purpose of designating a
                                    customs broker to perform customs clearance and entry. Customer will provide FiT Express with all necessary documentation and fulfill
                                    all procedural requirements to expedite clearance of the Shipments as may be required by FiT Express. Customer will declare to FiT Express
                                    the contents and actual value of each Shipment before such Shipments are collected by FiT Express. Customer will be solely liable for any
                                    mis-declaration of the Shipment. <br>
                                6. Limitation of Liability <br>
                                    &nbsp;Subject to Clauses 2 and 6 hereof: <br>
                                    &nbsp; 1. FiT Express will be responsible for Customer’s shipment only while it is within FiT Express’s custody and control.FiT Express will not be
                                    liable for loss or damage of a Shipment while Shipment is out of FiT Express’s custody or control.FiT Express’S LIABILITY IS IN ANY EVENT
                                    LIMITED TO ONE HUNDRED DOLLARS (US$100) or its equivalent per Shipment unless a higher value is declared on the waybill at the time
                                    of tender and an additional charge is paid for, as assessed and determined by FiT Express, for each One Hundred Dollars (US$100) or fraction
                                    thereof, by which the insured value designated by Customer on the waybill exceeds One Hundred Dollars (US$100) per Shipment. <br>
                                    &nbsp; 2. Notwithstanding the foregoing, should Customer, at the time of tender, declare a higher value than One Hundred Dollars (US$100.00) on
                                    the waybill, FiT Express’s liability will in any event be limited to the lower of the insured value or the amount of any loss or damage actually
                                    sustained by Customer. <br>
                                    &nbsp; 3. The actual value of a Shipment will be ascertained by reference to its replacement, reconstitution or reconstruction value at the time and
                                    place of shipment, whichever is less, without reference to its commercial utility to Customer or to other items of consequential loss. <br>
                                    &nbsp; 4. NOTWITHSTANDING ANY OF THE FOREGOING, THE MAXIMUM INSURED VALUE ON ANY SHIPMENT ACCEPTED BY FiT Express IS TEN
                                    THOUSAND DOLLARS (US$10,000.00) AND IN NO EVENT WILL THE LIABILITY OF FiT Express EXCEED THAT AMOUNT. <br>
                                    &nbsp; 5. In no event will FiT Express be liable for any type of consequential or special or indirect or incidental damages or other indirect loss, however
                                    arising, whether or not FiT Express had knowledge that such damage might be incurred, including but not limited to loss of income, profit,
                                    interest, utility or loss of market. <br>
                                    &nbsp; 6. Customer will be liable for all losses, damages and expenses arising as a result of its failure to comply with its obligations under this
                                    agreement as a result of its negligence. <br>
                            </td>
                        </tr>
                    </table>
                </td>
                // Second Column
                <td>
                    7. Liabilities Not Assumed <br>
                        &nbsp; 1. FiT Express will be not liable for any loss, damage, delay, misdelivery, nondelivery not caused by its own negligence, or for any loss, damage,
                        delay, misdelivery or non-delivery caused by: (a) the act, default or omission of Customer or Consignee or any third party who claims an
                        interest in the shipment; (b) the nature of the Shipment or any defect, characteristic, or inherent vice thereof; (c) violation by Customer or
                        Consignee of any term or condition stated herein including, but not limited to, improper or insufficient packing, securing, marking or
                        addressing, misdescribing the contents of the Shipment or failure to observe any of the rules relating to shipments not acceptable for
                        transportation, whether such rules are now or hereafter promulgated by FiT Express; (d) Force Majeure; (e) acts or omissions of any postal
                        service, forwarder, or any other entity to whom a Shipment is tendered by FiT Express for transportation, regardless of whether Customer
                        requested or had knowledge of such third party delivery requirement; (f) electrical or magnetic injury, erasure, or other such damage to
                        electronic or photographic images or recordings in any form; or (g)damage due to insects or vermin. <br>

                    8. Customer’s Warranties and Indemnities <br>
                        &nbsp; Customer will indemnify and hold harmless FiT Express for any loss or damage arising out of Customer’s failure to comply with the following
                        warranties and representations: (a) all information provided by Customer is complete and accurate; (b) the Shipment is acceptable for transport;
                        (c) the Shipment was prepared in secure premises by reliable persons and was protected against unauthorized interference during preparation,
                        storage and any transportation to FiT Express; (d) Customer has complied with all applicable customs, import, export, data protection laws,
                        sanctions, embargos and other laws and regulations; and (e) Customer has obtained all necessary consents in relation to personal data provided
                        to FiT Express including Consignee’s data as may be required for transport, customs clearance and delivery, such as e-mail address and mobile
                        phone number. <br>
                    9. Fees<br>
                        &nbsp;1. All rates are in USD Dollars excluding all applicable duties, whether customs duties or otherwise, and do not include government ees, taxes
                        and VAT.<br>
                        &nbsp; 2. The rates are calculated according to the higher of gross or volumetric weight per piece and any piece may be remeasured or reweighed by
                        FiT Express for confirmation of the rate calculation.<br>
                        &nbsp; 3. Customer will pay or reimburse FiT Express for all Shipment or other charges due, or Customs Duties or import VAT owed for services
                        provided by FiT Express or incurred by FiT Express on Customer’s or Consignee’s behalf. Payment of Customs Duties may be requested prior
                        to delivery. All payments by Customer will be made free and clear of, and without reduction for, any withholding tax.<br>
                        &nbsp; 4. FiT Express will not be liable for any penalties imposed or loss or damage incurred due to Customer’s documents or goods being impounded
                        by customs or similar authorities and Customer hereby indemnifies FiT Express against such penalty or loss under clause 7. <br>
                        &nbsp; 5. Customer will report any disputes on the invoices submitied by FiT Express within seven (7) days from the time the invoice is received by
                        Customer, atier which the invoice is deemed accepted by Customer.<br>
                    10. Claims<br>
                        &nbsp;Any claim against FiT Express must be submitied in writing within thirty (30) days of the date of acceptance of Shipment by FiT Express.
                        Claims can be raised by sending an email directly to Customer Service Team: l.adika@fitexpress.africa Notwithstanding any of the foregoing,
                        no claim for loss or damage will be entertained until all transportation charges have been paid.<br>
                    11. Data Protection<br>
                        &nbsp; Where Customer is an individual (i.e., a natural person), FiT Express will act as a controller of any personal data provided by thecustomer to
                        FiT Express for the purpose of allowing the services to be provided. FiT Express will process those personal data under the terms of FiT Express’s
                        Privacy Policy. Where Customer is a company, or otherwise not an individual, process personal data provided by Customer in accordance with
                        the Data Processing Agreement <br>
                    12. Force Majeure <br>
                        &nbsp; If FiT Express is prevented from carrying out its obligations under this agreement by reason of force majeure event (including without limitations
                        any act of God, riots, strikes or lock-out, wars, government issued orders or directives, pandemics, epidemics, and similar events beyond the
                        reasonable control of FiT Express), then FiT Express will be temporarily relieved of its obligations, including delays in providing the Services, for
                        the period of time that the force majeure event persists. <br>
                    13. Returns <br>
                        &nbsp; 1. In the event that a Shipment remains in FiT Express’s possession for more than 21 days, FiT Express reserves the right to return the Shipment
                        to the Customer at an extra charge to be paid by the Customer.
                        &nbsp; 2. In the event the Customer is in default of this agreement and/or fails to accept delivery of returned Shipment, FiT Express will have the right
                        to dispose of such Shipment at FiT Express’s discretion, without the need to take any further legal action, or obtain a court order or a
                        judgement in that regard. Customer indemnifies and holds FiT Express harmless from and against any third party, including official authorities,
                        claims, liabilities, tax, penalties, or obligations of any nature whatsoever that may arise out of or in connection with disposing of such Shipment. <br>
                    14. Governing Law / Jurisdiction <br>
                        &nbsp; Any dispute arising under or in any way connected with this agreement will be subject, for the benefit of FiT Express, to the non-exclusive
                        jurisdiction of the courts of, and governed by the law of the country of origin of the Shipment and Customer irrevocably submits to such
                        jurisdiction, unless contrary to applicable law. <br>
                </td>
            </tr>
        </table>
        ';



        // <img src="/images/ups/LOGO_S.gif" alt="">
        // output the HTML content
        $pdf->writeHTML($html, true, false, true, false, '');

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


    public function generateAWBPDF($shipmentID=null){
        //$pdf = PDFNew::loadview('shipment.shipment-pdf');
        //return $pdf->download('report.pdf');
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
            ])->first();

            $attentionName = $shipment->ShipFromAttentionName; 
        return view('shipment.shipment-pdf', compact('attentionName'));
    }

    public function downloadAWBPDF(){

        $pdf = PDFNew::loadview('shipment.shipment-pdf')->setPaper('a5', 'landscape');
        return Pdf::loadFile(public_path().'/shipment.shipment-pdf')->save('/path-to/my_stored_file.pdf')->stream('download.pdf');
        return $pdf->download('report.pdf');
        //return view('shipment.shipment-pdf');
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
        //         dd($request->all(),$shipment);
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
                "shippersAccountNumber" => "required",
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
                // step four
                "paymentMethod" => "required",
                "transactionID" => "",
                "shipmentType" => "",
                "ServiceLevel" => "",
            ]);
            // manual validation state and province
        //            $validator = Validator::make($request->input(), [
        //                'shipToProvinceState' => Rule::requiredIf(function () use ($request) {
        //                    return ($request->shipToCountryCode == 'CA') || ($request->shipToCountryCode == 'IN') || ($request->shipToCountryCode == 'US');
        //                }),
        //                'shipFromProvinceState' => Rule::requiredIf(function () use ($request) {
        //                    return ($request->shipFromCountryCode == 'CA') || ($request->shipFromCountryCode == 'IN') || ($request->shipFromCountryCode == 'US');
        //                }),
        //                'shipToPostalZipCode' => Rule::requiredIf(function () use ($request) {
        //                    return ($request->shipFromCountryCode == 'CA') || ($request->shipFromCountryCode == 'IN') || ($request->shipFromCountryCode == 'US');
        //                }),
        //                'shipToPostalZipCode' => Rule::requiredIf(function () use ($request) {
        //                    return ($request->shipFromCountryCode == 'CA') || ($request->shipFromCountryCode == 'IN') || ($request->shipFromCountryCode == 'US');
        //                }),
        //            ]);
        //            if ($validator->fails()) {
        //                return redirect()->back()
        //                    ->withErrors($validator)
        //                    ->withInput();
        //            }
        }

        $packageSummary = json_decode($request->packageSummary)[0];
        $packages = json_decode($request->packages);


        try {
            $full_name = $authUser->FirstName . " " . $authUser->LastName;
            DB::beginTransaction();
            //* update shipment
            FIT_ExpressShipmentInfo::where('Id', $shipment)->update([
                'OfficeCode' => $authUser->OfficeCode,
                'OfficeID' => $authUser->OfficeID,
                // 'UPSShipmentNo' => $request->waybillno,
                // $request->,
                //'BillToPartyCode' => $request->, **This code is incomplete Check it Later
                'UPSTrackingNo' => null,
                'ServiceLevel' => $request->packageType,
                'PackageType' => $request->packageType,
                'GoodDescription' => $request->descriptonOfGoods,
                'TotalPackages' => $packageSummary->totalPackages,

                'PaymentTerms' => $request->paymentTerms,
                'PaymentTermsName' => $request->paymentTermsName,

                'DocumentType' => $packageSummary->docType[0],
                'TotalGrossWeight' => (float)$packageSummary->totalPackageWeight,
                'TotalVolumeWeight' => (float)$packageSummary->totalVolumeWeight,
                'TotalVolume' => (float)$packageSummary->totalVolume,
                'TotalChgWeight' => (float)$packageSummary->totalChargeableWeight,
                'TotalDeclaredValue' => (float)$packageSummary->totalDeclaredValue,
                'TotalDeclaredValueCurr' => ucfirst($request->serviceType) == 'Local' ? 'KES' : 'USD',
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
                'ServiceLevel' => $request->ServiceLevel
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
                    $fitExpressProductDetails->GrossWeight = (float)($package->packageWeight); //FIXME: remove
                    $fitExpressProductDetails->Length = (float)($package->packageLength);
                    $fitExpressProductDetails->Width = (float)($package->packageWidth);
                    $fitExpressProductDetails->Height = (float)($package->packageHeight);

                    $fitExpressProductDetails->Volume = (float)($package->packageVolume); //FIXME: get package volume
                    $fitExpressProductDetails->VolumeWeight = isset($package->packageVolumeWeight) ? (float)($package->packageVolumeWeight) : (float)$package->volumetricWeight;; //FIXME: change to package volume
                    $fitExpressProductDetails->ChgWeight = (float)($package->chargeableWeight);
                    $fitExpressProductDetails->DeclaredValue = (float)($package->declaredValueForCarriage);
                    $fitExpressProductDetails->DeclaredValueCurr = (ucfirst($request->serviceType) == 'Local' || ucfirst($request->serviceType) == 'LocalD') ? 'KES' : 'USD'; //FIXME: Get from request
                    $fitExpressProductDetails->ProductReferenceNo1 = $package->referenceOne;
                    $fitExpressProductDetails->ProductReferenceNo2 = $package->referenceTwo;
                    $fitExpressProductDetails->ProductBarcodeIndicator = $package->barcodeIndicator;
                    $fitExpressProductDetails->ProductInsuranceRequired = $package->isInsured;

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
                        'GrossWeight' => (float)($package->packageWeight),
                        'Length' => (float)($package->packageLength),
                        'Width' => (float)($package->packageWidth),
                        'Height' => (float)($package->packageHeight),
                        'Volume' => (float)($package->packageVolume),
                        'VolumeWeight' => (float)($package->volumetricWeight),
                        'ChgWeight' => (float)($package->chargeableWeight),
                        'DeclaredValue' => (float)($package->declaredValueForCarriage),
                        'DeclaredValueCurr' => (ucfirst($request->serviceType) == 'Local' || ucfirst($request->serviceType) == 'LocalD') ? 'KES' : 'USD',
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
            //dd($request->serviceClass, $request->all());

            $data = [];
            $data['ClientCode'] = $request->shippersAccountNumber;
            $data['OriginCountry'] = (ucfirst($request->serviceType) == 'Local' || ucfirst($request->serviceType) == 'LocalD') ? $request->shipFromProvinceStateCode : $request->shipFromCountryCode;
            $data['DestCountryCode'] = (ucfirst($request->serviceType) == 'Local' || ucfirst($request->serviceType) == 'LocalD') ? $request->shipToProvinceStateCode : $request->shipToCountryCode;
            $data['ServiceClass'] = (ucfirst($request->serviceType) == 'Local' || ucfirst($request->serviceType) == 'LocalD') ? 'ExpSaverO' : $request->serviceClass; //
            $data['ServiceType'] = (ucfirst($request->serviceType) == 'ExportManual' || ucfirst($request->serviceType) == 'Export') ? 'Export' : 'Local';
            $data['WeightinKG'] = (float)$packageSummary->totalChargeableWeight;
            $data['DeclaredValue'] = (float)$packageSummary->totalDeclaredValue;
            $data['DeclaredValueCurr'] = (ucfirst($request->serviceType) == 'Local' || ucfirst($request->serviceType) == 'LocalD') ? 'KES' : 'USD';
            $data['ChargeType'] = 'Revenue';
            $data['FreightType'] = 'Prepaid';
            $data['InsuranceRequired'] = $packageSummary->isInsured;
            $data['surchargeCheck'] = ($request->surchargeRequired == 'false') ? 0 : 1;
            $data['surchargeType'] = ($request->surchargeType) ?? 'RAS';

            // Revenue
            $payment_details = $this->getFITExpressRate($data);

            $sp_id = $payment_details[0]->ServiceProviderID;
            $sp_code = $payment_details[0]->ServiceProviderCode;


            if (!empty($request->spchangePreferredProviderCode) && !empty($request->spchangePreferredProviderID)) {
                //  save the initial sp
                FIT_ExpressStatusHistory::create([
                    'Id' => Str::uuid(),
                    'ExpressShipmentID' => $shipment,
                    'Entity' => 'SP_CHANGE',
                    'PreviousStatus' => $sp_code,
                    'PreviousStatusID' => $sp_id,
                    'CurrentStatus' => $request->spchangePreferredProviderCode,
                    'CurrentStatusID' => $request->spchangePreferredProviderID,
                    'ReasonID' => $request->spChangeReasonId,
                    'ReasonDescription' => $request->spChangeReasonCode,
                    'ReasonRemark' => $request->spChangeReason,
                    'CreatedBy' => $authUser->full_name,
                    'LastModifiedBy' => $authUser->full_name,
                ]);

                $sp_id = $request->spchangePreferredProviderID;
                $sp_code = $request->spchangePreferredProviderCode;
            }

            FIT_ExpressShipmentInfo::where('Id', $shipment)->update([
                'ServiceProviderID' => $sp_id,
                'ServiceProviderCode' => $sp_code,
            ]);


            FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', $shipment)->update([
                'Zone' => $payment_details[0]->Zone,
                'FRTQty' => $payment_details[0]->Freight_Qty ?? null,
                'FRTRate' => $payment_details[0]->Freight_Rate ?? null,
                'FRTAmt' => $payment_details[0]->Freight ?? null,
                'FRTDiscountPercentage' => null,
                'FRTDisAmount' => null,
                'FRTBaseExRate' => $payment_details[0]->Ex_Rate ?? null,
                'FRTBaseAmt' => $payment_details[0]->Freight_In_Base ?? null,

                'FSCQty' => $payment_details[0]->FSC_Qty ?? null,
                'FSCRate' => $payment_details[0]->FSC_rate ?? null,
                'FSCAmt' => $payment_details[0]->FSC_Amt ?? null,
                'FSCBaseExRate' => $payment_details[0]->Ex_Rate ?? null,
                'FSCBaseAmt' => $payment_details[0]->FSC_In_Base ?? null,

                'INSQty' => $payment_details[0]->INS_Qty ?? null,
                'INSRate' => $payment_details[0]->INS_Rate ?? null,
                'INSAmt' => $payment_details[0]->InS_Amt ?? null,
                'INSBaseExRate' => $payment_details[0]->Ex_Rate ?? null,
                'INSBaseAmt' => $payment_details[0]->INS_Base_Amt ?? null,
                // FIXME : add searcharge test
                'SURAmt' => $payment_details[0]->Surcharge,
                'SURRate' => $payment_details[0]->SurchargeRate,
                'SURQty' => $payment_details[0]->SurchargeQty,
                'SURBaseAmt' => $payment_details[0]->SurchargeBase,
                'SURBaseExRate' => (float)$payment_details[0]->Ex_Rate,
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

            //cost
            // $data['ChargeType'] = 'Cost';
            // $payment_details = $this->getFITExpressRate($data);

            // dd('Cost', $data, $payment_details);
            // FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', $shipment)->update([
            //     "FRTAPQty" => $payment_details[0]->Freight_Qty ?? null,
            //     "FRTAPRate" => $payment_details[0]->Freight_Rate ?? null,
            //     "FRTAPAmt" => $payment_details[0]->Freight ?? null,
            //     "FRTAPDiscountPercentage" => null,
            //     "FRTAPDisAmount" => null,
            //     "FRTAPBaseExRate" => $payment_details[0]->Ex_Rate ?? null,
            //     "FRTAPBaseAmt" => $payment_details[0]->Freight_In_Base ?? null,

            //     "FSCAPQty" => $payment_details[0]->FSC_Qty ?? null,
            //     "FSCAPRate" => $payment_details[0]->FSC_rate ?? null,

            //     "FSCAPAmt" => $payment_details[0]->FSC_Amt ?? null,

            //     "FSCAPBaseExRate" => $payment_details[0]->Ex_Rate ?? null,
            //     "FSCAPBaseAmt" => $payment_details[0]->FSC_In_Base ?? null,
            //     "INSAPQty" => $payment_details[0]->INS_Qty ?? null,

            //     "INSAPRate" => $payment_details[0]->INS_Rate ?? null,
            //     // FIXME:

            //     "INSAPAmt" => $payment_details[0]->InS_Amt ?? null,
            //     "INSAPBaseExRate" => $payment_details[0]->Ex_Rate ?? null,
            //     "INSAPBaseAmt" => $payment_details[0]->INS_Base_Amt ?? null,
            //     // FIXME : add searcharge test
            //     'SURAPAmt' => $payment_details[0]->Surcharge,
            //     'SURAPRate' => $payment_details[0]->SurchargeRate,
            //     'SURAPQty' => $payment_details[0]->SurchargeQty,
            //     'SURAPBaseAmt' => $payment_details[0]->SurchargeBase,
            //     'SURAPBaseExRate' => (float) $payment_details[0]->Ex_Rate,
            //     "LastModifiedBy" => $full_name,
            // ]);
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
                    } else {
                        FIT_ExpressShipmentInfo::where('Id', $shipment)->update([
                            'UPSTrackingNo' => "BYPASSED_SP",
                            'ShipmentStatus' => 'Submitted',
                            'ProcessingStatus' => 'Processed',
                            'UPSSubmitDate' => \Carbon\Carbon::now(),
                        ]);
                    }

                } else if ($authUser->can('process-shipment')) {
                    FIT_ExpressShipmentInfo::where('id', $shipment)->update([
                        'UPSTrackingNo' => uniqid(),
                        'ShipmentStatus' => 'Submitted',
                        'ProcessingStatus' => 'Processed',
                        'UPSSubmitDate' => \Carbon\Carbon::now(),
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
                            'TotalChgWeight' => (float)$packageSummary->totalChargeableWeight,
                            'UOMWeight' => $request->uomWeight,
                            'UOMDimensions' => $request->uomDimension,
                            'ShipToCountry' => $request->shipToCountryOrTerritory,
                            'ShipToProvince' => $request->shipToProvinceState,
                            'ShipFromAttentionName' => $request->shipFromAttentionName,
                            'CompanyName' => $request->shipToName,
                            'DocumentType' => $packageSummary->docType[1],
                            'PaymentMode' => $request->paymentMethod,
                            'RefNo' => $request->transactionID,
                            'NetPayable' => (float)$request->netAmountPayable,
                            'Length' => (float)$request->packageLength,
                            'Width' => (float)$request->packageWidth,
                            'Height' => (float)$request->packageHeight,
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
                            'chgWeight' => (float)$packageSummary->totalChargeableWeight,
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

    public function processShipment($shipmentID, $waybillNo = null)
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
                'FIT_ExpressShipmentInfo.ServiceLevel as ServiceLevel', // fedex => INTERNATION_PRIORITY OR ECONOMY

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
                'PackageTrackingNo'
            ])->get();

        if ($shipment->UPSTrackingNo != "") {
            return [false, 'Shipment Already Submitted To Service Provider', ''];
        }
        // service provider switch

        $sp = $shipment->ServiceProviderCode;

        // if($user->can('change-shipment-service-provider') && $prefered_provider != null){
        //     $sp =  $prefered_provider;
        // }

        // dd($sp, $shipment, $shipmentPackages, $waybillNo);

        switch ($sp) {
            case 'ARA':

                if (config('aramex.ENV') == 'TEST') {
                    FIT_ExpressShipmentInfo::where('id', $shipment->Id)->update([
                        'UPSTrackingNo' => uniqid(),
                        'ShipmentStatus' => 'Submitted',
                        'ProcessingStatus' => 'Processed',
                        'UPSSubmitDate' => \Carbon\Carbon::now(),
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

                return $this->processShipmentAramex($shipment, $shipmentPackages, $waybillNo);

                break;
            case 'FED':
                return $this->processShipmentFED($shipment, $shipmentPackages, $waybillNo);
                break;
            case 'UPS':
                return $this->processShipmentUPS($shipment->id);
                break;
            case 'SKY':
                return $this->processShipmentSKYNet($shipment);
                break;
            default:
                return [false, 'Service Provider Not Found.', null];
                break;
        }

        // return [false, 'Shipment Not Pushed To Service Provider', null];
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

    public function processShipmentAramex($shipment, $shipmentPackages, $ref = null)
    {

        if (!empty($shipment->UPSTrackingNo)) {
            return [false, 'Shipment Already Submitted To Service Provider', ''];
        }

        $phone = $shipment->ShipFromContactPhoneNoCode . '' . $shipment->ShipFromContactPhoneNo;
        $phone2 = $shipment->ShipToContactPhoneNoCode . '' . $shipment->ShipToContactPhoneNo;
        try {

            $documentTypeInfo = $this->getAramexDocumentType($shipment->DocumentType);

            $shipment_data = [
                'shipper' => [
                    'name' => trim($shipment->ShipFromAttentionName),
                    'company_name' => $shipment->ShipFromCompanyName,
                    'email' => $shipment->ShipFromContractEmailID,
                    'phone' => $phone,
                    'cell_phone' => $phone,
                    'country_code' => $shipment->ShipFromCountryCode,
                    'city' => $shipment->ShipFromCity,
                    'zip_code' => $shipment->ShipFromPinCode,
                    'line1' => $shipment->ShipFromAddressLine1,
                    'line2' => $shipment->ShipFromAddressLine2,
                    'line3' => NULL,
                ],
                'consignee' => [
                    'name' => trim($shipment->ShipToAttentionName),
                    'company_name' => $shipment->ShipToCompanyName,
                    'email' => $shipment->ShipToContractEmailID,
                    'phone' => $phone2,
                    'cell_phone' => $phone2,
//                    'country_code' => $shipment->ShipToCountryCode == 'GB' ? 'UK' : $shipment->ShipToCountryCode,
                    'country_code' => $shipment->ShipToCountryCode,
                    'city' => $shipment->ShipToCity,
                    'zip_code' => $shipment->ShipToPinCode,
                    'line1' => $shipment->ShipToAddressLine1,
                    'line2' => $shipment->ShipToAddressLine2,
                    'line3' => NULL,
                ],
                'shipping_date_time' => time() + 50000,
                'due_date' => time() + 60000,
                'comments' => NULL,
                'services' => ($shipment->PaymentTerms == 'F/D') ? 'FRDM' : NULL,
                'pickup_location' => 'at reception',
                // 'product_group' => 'DOM', // DOM - Domestic / EXP - Export
                'product_type' => $documentTypeInfo[0],
                'customs_value_amount' => $documentTypeInfo[1],
                // 'payment_type' => ($shipment->PaymentTerms == 'P/P' ? 'P' : ''), // P/P or F/D
                'pickup_guid' => NULL,
                'weight' => $shipment->TotalChgWeight,
                'number_of_pieces' => $shipment->TotalPackages,
                'description' => $shipment->GoodsDescription,
                'reference1' => $shipmentPackages[0]->ProductReferenceNo1,
                'reference2' => $shipmentPackages[0]->ProductReferenceNo2,
                'foreign_hawb' => null,
                'shipper_reference' => $ref,
                'consignee_reference' => null
            ];

            $callResponse = Aramex::createShipment($shipment_data);

            // dd($shipment_data, $callResponse);

        } catch (Exception $ex) {

            return [false, $ex->getMessage()];
        }

        if (!empty($callResponse->error)) {
            $errors = [];
            foreach ($callResponse->errors as $errorObject) {
                /** @var TYPE_NAME $errors */
                $errors[] = '<li>' . $errorObject->Code . ':' . $errorObject->Message . '</li>';
            }
            return [false, ($errors)];
        } else {
            // extract your data here, for example
            $shipmentId = $callResponse->Shipments->ProcessedShipment->ID;
            $labelUrl = $callResponse->Shipments->ProcessedShipment->ShipmentLabel->LabelURL;
            $document_name = 'Aramex-AWB-' . $shipmentId . '.pdf';

            Log::notice($labelUrl);

            try {
                $remoteFilePath = 'KE-UPS/AWB/' . $document_name;
                Storage::disk('azure')->put($remoteFilePath, file_get_contents($labelUrl));
            } catch (Exception $ex) {
                Log::warning($ex->getMessage());
        //                return [false, $ex->getMessage()];
            }

            $this->processDocument([
                'shipmentID' => $shipment->Id,
                'pkgId' => $shipmentPackages[0]->Id,
                'description' => 'AramexAWB',
                'documentName' => $document_name,
                'documentPath' => $remoteFilePath,
                'user' => Auth::user()->full_name,
            ]);

            $call_response = json_encode($callResponse);

            // save the shipment response and no
            FIT_ExpressShipmentInfo::where('id', $shipment->Id)->update([
                'UPSTrackingNo' => $shipmentId,
                'ShipmentStatus' => 'Submitted',
                'ProcessingStatus' => 'Processed',
                'UPSSubmitDate' => \Carbon\Carbon::now(),
                'ShipmentDataSent' => json_encode($shipment_data),
                'ZPLFileString' => $call_response,
            ]);

            return [true, 'Shipment Created !!', $shipmentId];
        }
    }

    /**
     * @param $documentType
     * @return array
     */
    public function getAramexDocumentType($documentType): array
    {
        if ($documentType == 'ExpSaverL' || $documentType == 'ExpSaveLEO') {
            return ['PLX', 0]; //letter
        } else if ($documentType == 'ExpSaverD') {
            return ['PDX', 0]; //document
        } else {
            return ['PPX', 1]; // parcel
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
    public function processShipmentSKYNet($shipment){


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

                if(isset($responseData[0]['ShipmentNumber']) && !empty($responseData[0]['ShipmentNumber'])){
                    // save the shipment response and no
                    FIT_ExpressShipmentInfo::where('Id', $shipment->Id)->update([
                        'UPSTrackingNo' => $shipmentNumber,
                        'ShipmentStatus' => 'Submitted',
                        'ProcessingStatus' => 'Processed',
                        'UPSSubmitDate' => \Carbon\Carbon::now(),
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

    //SKYNET Stored Procedure
    private function executeSKYNETStoredProcedure($shipmentId)
    {
        $result = DB::select('
            DECLARE @return_value int,
                    @Status varchar(10),
                    @Remark varchar(100),
                    @JsonQuery nvarchar(max)

            EXEC @return_value = [FITSYSUAT].[dbo].[sp_SkyNetShipmentJson]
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


    public function processShipmentUPS($shipment = null)
    {
        $account = Auth::user();
        //* DICTIONARY
        /**
         * ClientCode -  ups account number
         * UPSPassCode -  ups login password
         * ShippingAccount -  ups account number for shipping
         * UPSAPIID -  ups api id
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
                $shipment->setPaymentInformation(new PaymentInformation('prepaid', (object)array("AccountNumber" => $account->userProfile->ShippingAccount)));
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

        $results = DB::select("SET NOCOUNT ON; EXEC [dbo].[sp_UPSClientList] @Office = ?,@Filter = ?", [$user->OfficeID, $query]);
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

        return $response;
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
            $data['mailToAttachment'] = [$invoice_path, $label_path];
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

            $data['mailToAttachment'] = [$invoice_path, $label_path];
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

        try {
            if (\request()->ajax()) {
                $ajax_request = \request()->emailAddresses;
                $array_emails = explode(',', $ajax_request);
                // validate emails
                $valid_emails = [];
                foreach ($array_emails as $key => $email) {
                    $email = trim($email);
                    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        array_push($valid_emails, $email);
                    }
                }
                // send emails to respective recipients
                try {
//                    dd("later ", $data);
                    Mail::to($valid_emails)->later(now()->addMinutes(10), new LabelGenerated($data));
                } catch (Swift_TransportException $e) {
                    Log::warning($e->getMessage());
                    Alert::warning('Email(s) Not Sent !!', $e->getMessage())->persistent(false, true);
                    return false;
                }
            } else {
//                dd("data",$data);
                Mail::to($data['mailTo'])->send(new LabelGenerated($data));
                //Log::info('Email Sent.');
            }
        } catch (Exception $e) {
            Log::warning($e->getMessage());
            if ($criteria) {
                return false;
            }
            Alert::warning('Error !!', $e->getMessage())->persistent(false, true);
            return redirect()->back();
        }
        if ($criteria) {
            return true;
        }
        if (\request()->ajax()) {
            Alert::success('Success !!', 'Emails Sent.')->persistent(false, true);
            return response()->json([true, 'Emails Sent']);
            exit();
        }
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
                    if (count((array)$data->TrackingResults) > 0) {
                        $track = ((array)$data->TrackingResults->KeyValueOfstringArrayOfTrackingResultmFAkxlpY);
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
                    // "trackingNumberInfo" => [
                        "trackingNumberInfo" => [
                            "trackingNumber" => $tracking_no, #$tracking_no, # "772140898040" # $tracking_no 772153356083 772135314294 772135308510(Delivered)
                        ]
                    // ]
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

                foreach ($scan_results as $scan_result) {
                    $detail['location'] = ($scan_result->scanLocation->city ?? "") . ' ' . ($scan_result->scanLocation->countryName ?? "") . ', ' . ($scan_result->scanLocation->countryCode ?? "");
                    $detail['description'] = str_replace('FedEx', 'Service Provider', $scan_result->eventDescription);
                    $detail['timestamp'] = Carbon::parse($scan_result->date)->format('Y-m-d H:i:s');

                    array_push($track, (object)$detail);
                }

                // $track = array_reverse($track);

                return response()->json([
                    'trackingNumber' => $tracking_no,
                    'track' => $track,
                    'status' => true,
                    'provider' => 'FED',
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

        //     $track = $tracking->track($tracking_number)->Package->Activity;

        //     return response()->json([
        //         'trackingNumber' => $tracking_number,
        //         'track' => $track,
        //         'status' => true,
        //         'message' => 'Tracking Complete'
        //     ]);
        // } catch (Exception $e) {
        //     Log::warning($e);
        //     return response()->json([
        //         'trackingNumber' => $tracking_number,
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
        $request_all['surchargeCheck'] = ((bool)$surcharge['surcharge']) ? 1 : 0;
        $request_all['surchargeType'] = $surcharge['type'];
        $request_all['WeightinKG'] = (float)$request_all['WeightinKG'];

        // dd($request_all,$data, $surcharge, $request_all);
        // dd($request_all);
        // process contract
        $contract = $this->getFITExpressRate($request_all, true);
        $resp_data = (array)$contract->getData();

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

        // dd($request);
        // check authorization
        if (!Auth::user()->can('cancel-shipment')) {
            // Alert::warning('You are unauthorised to cancel shipmets. !!')->persistent(true, false);
            return response()->json(['ResponseStatusCode' => 0, 'ResponseStatusDescription' => 'UNAUTHORISED']);
        }

        if (empty($request->shipmentID)) {
            Alert::warning('Request In not properly formatted !!')->persistent(true, false);
            // return redirect()->back();
            return response()->json(['ResponseStatusCode' => 0, 'ResponseStatusDescription' => 'REQUEST NOT PROPERLY FORMATTED !!']);
        }


        if ($request->serviceProviderCode == 'FED') {
            $cancel_data =
                [
                    "accountNumber" => [
                        "value" => config('fedex.shipping_account')
                    ],
                    "emailShipment" => "false",
                    "senderCountryCode" => $request->senderCountryCode,
                    "deletionControl" => "DELETE_ALL_PACKAGES",
                    "trackingNumber" => $request->shipmentIdentificationNumber
                ];
            $fedex = new Fedex();

            $token = $fedex->generateToken();

            if (!$token[0]) {
                // Alert::warning($token[1])->persistent(true, false);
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
            // dd($response->successful(), $response->ok(), $response->object());

            if (isset($response->object()->output->cancelledShipment)) {
                if (!$response->object()->output->cancelledShipment) {
                    Log::warning($response->json());
                    return response()->json(['ResponseStatusCode' => 0, 'ResponseStatusDescription' => $response->object()->output->message]);
                }
            }
        }
        try {
            $remarks = [];
            // $ship = new \App\Models\Shipment();
            //
            // $availability = ($ship->isSiteAvailible($cancel_url));
            // if (!$availability) {
            //     return response()->json([
            //         "TransactionReference" => [],
            //         "ResponseStatusCode" => "0",
            //         "ResponseStatusDescription" => "Failure",
            //         "Error" => [
            //             "ErrorSeverity" => "Hard",
            //             "ErrorCode" => "500",
            //             "ErrorDescription" => "Server Not Found."
            //         ]
            //     ]);
            // }
            $shipmentIdentificationNumber = ($request->shipmentIdentificationNumber);

            // $shipmentIdentificationNumber = "1Z3WW8700422217249";
            // 1Z12345E0390817264 //Request is processed, and shipment is voided.
            // 1Z12345E0392508488 //Error 190101, Time for voiding has expired.
            // 1Z12345E1290420899 //Error 190103, A completed order cannot be voided.


            // $shipmentIdentificationNumber

            // $xml_array_response = $this->voidShipmentUPS($shipmentIdentificationNumber);

            // Log::info(json_encode($xml_array_response));

            // if ($xml_array_response[0]['Response']['ResponseStatusCode'] == 1) {
            //cancell the shipment on scm
            // todo: test cacelation on SCM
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

            // Log::info($cancel_status[0]->Remark);

            // update shipment status to cancelled
            $void = $this->udpateVoidedShipment($request->shipmentID, "Cancelled", $request->cancelReason, $request->cancelCode, $request->cancelID);

            Log::info("Shipment Voided locally.");

            if ($void) {
                return response()->json(['ResponseStatusCode' => 1, 'ResponseStatusDescription' => "Shipment Cancelled Successfully !!"]);
            }
            // else {
            //     // Update shipment status
            //     $this->udpateVoidedShipment($request->shipmentID, "PendingCancel", $request->cancelReason, $request->cancelCode, $request->cancelID);
            //     Log::info("Shipment Void locally updated to pendingcancel.");

            //     // get shipment number
            //     $shipmentNumber = DB::table('FIT_ExpressShipmentInfo')
            //         ->where('id', $request->shipmentID)
            //         ->pluck('UPSShipmentNo');

            //     // send an email to ups admin
            //     Mail::to(['it3@freight-in-time.com', 'amay@freight-in-time.com', 'sotieno@ups.com'])
            //         ->send(new RequestToCancelShipment($shipmentIdentificationNumber, $shipmentNumber[0]));

            //     Log::info("MAil Sent to UPS admn.");
            // }
        } catch (Exception $th) {
            // Log::warning($th);
            // return response()->json([
            //     "TransactionReference" => [],
            //     "ResponseStatusCode" => "0",
            //     "ResponseStatusDescription" => "Failure",
            //     "Error" => [
            //         "ErrorSeverity" => "Hard",
            //         "ErrorCode" => "500",
            //         "ErrorDescription" => $th->getMessage()
            //     ]
            // ]);
        }

        // Log::info(json_encode($xml_array_response[0]['Response']));

        // return response()->json($xml_array_response[0]['Response']);
    }

    /**
     * voidShipmentUPS
     *
     * @param mixed $tracking_no
     * @return void
     */

    public function udpateVoidedShipment(
        $shipmentID,
        $status = "Cancelled",
        $cancel_reason = null,
        $cancelCode = null,
        $cancellID = null
    )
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

    public function voidShipmentSCM($tracking_no)
    {
    }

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
        if ($type == 'parking-list') {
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
        $data = (array)($data[0]);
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
        $content = view('docs.parkinglist', [
            'barcode' => $params,
            'data' => $data,
            'details' => $details,
        ])->render();

        $html2pdf->SetCreator(PDF_CREATOR);
        $html2pdf->SetAuthor('Freight In Time');
        $html2pdf->SetTitle('PARKING LIST');
        $html2pdf->SetSubject('Parking List');
        $html2pdf->SetKeywords('Freight In Time, Shipment, Shipping, Parking List');
        $html2pdf->setPrintHeader(false);
        $html2pdf->setPrintFooter(false);
        $html2pdf->SetMargins(8, 5, 8, false);
        $html2pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        $html2pdf->SetFont('times', '', 10);
        $html2pdf->AddPage();
        $html2pdf->writeHTML($content);

        $parking_list_file_name = $data['WaybillNumber'] . '-parking-list.pdf';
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
        $data = (array)($data[0]);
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
            'image' => $barcode_path,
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
}
