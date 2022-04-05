<?php

namespace App\Http\Controllers;

use App\Mail\LabelGenerated;
use App\Models\FIT_ExpressDocument;
use App\Models\FIT_ExpressPartyDetail;
use App\Models\FIT_ExpressPaymentDetail;
use App\Models\FIT_ExpressProductDetail;
use App\Models\FIT_ExpressShipmentInfo;
use App\Models\Shipment;
use App\Models\UserProfile;
use Exception;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use phpDocumentor\Reflection\Types\Array_;
use Ramsey\Uuid\Guid\Guid;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use stdClass;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Ups\Entity\PaymentInformation;
use Ups\Entity\ShipmentRequestLabelSpecification;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use PDF;
use Spipu\Html2Pdf\Html2Pdf;


class ShipmentController extends Controller
{
    /**
     *
     */
    protected $upsLoginID;
    protected $upsLoginPassword;
    protected $upsApiID;

    public function __construct()
    {
        $this->middleware(['auth']);

    }

    public function sendShipperMail($id, $criteria = false)
    {

        $shipment_package = FIT_ExpressShipmentInfo::where('Id', $id)
            ->whereNull('DeletedOn')->select('FileName', 'UPSTrackingNo', 'TotalPackages', 'TotalChgWeight')->first();

        $shipFromPartyDetails = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $id)->whereNull('DeletedOn')
            ->where('PartyType', 'shipFrom')->select('ContractEmailID', 'ContactPerson')->first();

        $shipToPartyDetails = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $id)->whereNull('DeletedOn')
            ->where('PartyType', 'shipTo')->select('ContractEmailID', 'ContactPerson', 'Country')->first();

        $paymentInformation = FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', $id)->whereNull('DeletedOn')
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

        $invoice_path = Storage::disk('azure')->url('KE-UPS/Receipt/'.$paymentInformation->ReceiptNo.'-Receipt.pdf');
        $label_path = Storage::disk('azure')->url('KE-UPS/AWB/'.$shipment_package->UPSTrackingNo.'-AWB.gif');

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
        // dd($data); exit();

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
                try{
                    Mail::to($valid_emails)->later(now()->addMinutes(5),new LabelGenerated($data));
                }catch(\Swift_TransportException $e){
                    Log::warning($e->getMessage());
                    Alert::warning('Email(s) Not Sent !!', $e->getMessage())->persistent(false,true);
                    return false;
                }
            }else{
                Mail::to($data['mailTo'])->later(now()->addMinutes(5),new LabelGenerated($data));
            }


        }catch(\Swift_TransportException $e){
            Log::warning($e->getMessage());

            // dd($e); exit();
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
        Alert::success('Success !!', 'Email Sent To the shipper')->persistent(false, true);
        return redirect()->back();
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $user = Auth::user();
        if (!Gate::allows('express-user', $user)) {
            Log::info('Unauthorised Access ', [$user->full_name, $user->EmployeeCode]);
            Alert::warning('Alert', 'UNAUTHORISED !!')->persistent(true, false);
            toast('Error', 'warning', 'top-right');
            Auth::logout();
            return redirect('/login');
            // abort(403);
        }

        $shipments = FIT_ExpressShipmentInfo::with(['fit_express_product_details', 'fit_express_party_detail', 'fit_express_payment_details'])
                    ->whereNull('DeletedOn')
                    ->select('Id', 'UPSTrackingNo', 'Filename','ShipmentStatus', 'FIT_ExpressShipmentInfo.CreatedOn AS CreatedOn', 'FIT_ExpressShipmentInfo.CreatedBy AS CreatedBy', 'LastModifiedOn')
                    ->orderBy('FIT_ExpressShipmentInfo.CreatedOn', 'desc')
                    ->paginate(150);


        $counts = FIT_ExpressShipmentInfo::select('ShipmentStatus', DB::raw('COUNT(*) as aggregate'))
                    ->whereNull('DeletedOn');

        if (!auth()->User()->userProfile->isAdmin() && !auth()->User()->userProfile->isManager()) {
            $shipments = FIT_ExpressShipmentInfo::with(['fit_express_product_details', 'fit_express_party_detail', 'fit_express_payment_details'])
                ->whereNull('DeletedOn')
                ->select('Id', 'UPSTrackingNo', 'Filename','ShipmentStatus', 'FIT_ExpressShipmentInfo.CreatedOn AS CreatedOn', 'FIT_ExpressShipmentInfo.CreatedBy AS CreatedBy', 'LastModifiedOn')
                ->where('FIT_ExpressShipmentInfo.CreatedBy', Auth::user()->full_name)
                ->orderBy('FIT_ExpressShipmentInfo.CreatedOn', 'desc')
                ->paginate(100);
            $counts = $counts->where('CreatedBy', Auth::user()->full_name);
        }
        $data = $counts->groupBy('ShipmentStatus')->get()->toArray();
        // dd($data);
        $values = array_values($data);
        // get labels
        $labels = [];
        foreach ($values as $key => $value) {
            $labels[$key] = $value['ShipmentStatus'];
        }
        $stringKeys = array_map('strval', $labels);
        $data = array_combine($stringKeys, $values);
        return view('shipment.index', ['shipments' => $shipments, 'data' => $data, 'user' => $user]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user = Auth::user();

        if (!$user->canCreateShipment()) {
            abort(401);
        }

        $SCMOfficeID = DB::table('Cust_office')->where('ID', $user->OfficeID)->pluck('SCMOfficeID');

        $countries = Cache::remember('countries', 1440, function () {
            return DB::select('SET NOCOUNT ON;
                Declare  @Filter as Varchar(50)
                Exec sp_CountryList @Filter = ?', ['']);
        });

        $shipperCountry = DB::select('SET NOCOUNT ON;
                Declare  @OfficeID as Varchar(50)
                Exec sp_BaseOfficeCountry @OfficeID = ?', [$user->OfficeID]);

        $shipperCountry = $shipperCountry[0];

        // dd($shipperCountry);


        $currencies = $this->getCurrencyList($SCMOfficeID[0]);
        // dd($currencies);
        return view('shipment.create-shipment', compact('countries', 'user', 'currencies', 'shipperCountry'));
    }

    public function getCurrencyList($var = null)
    {
        $query = '';
        if (\request()->ajax()) {
            $query = \request()['query'];
        } else {
            $query = $var;
        }

        // dd($var);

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
    }

    public function getUpsContracts($data = [])
    {
        // dd(request());

        if (\request()->method() == 'GET') {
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
        }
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

        // if kes return base else return usd

        if (\request()->method() == 'GET') {
        //     if ($DeclaredValueCurr == 'KES') {
                $ajax_response = [
                    'Status' => $response[0]->Status,
                    'Remark' => $response[0]->Status_Remark,
                    'Zone' => $response[0]->Zone,
                    'Freight' => $response[0]->Freight_In_Base,
                    'FSC' =>$response[0]->FSC_In_Base,
                    'INS' => $response[0]->INS_Base_Amt,
                    'VAT' =>$response[0]->VAT_Base_Amt
                ];
            // }else{
            //     $ajax_response = [
            //         'Status' => $response[0]->Status,
            //         'Remark' => $response[0]->Status_Remark,
            //         'Zone' => $response[0]->Zone,
            //         'Freight' => $response[0]->Freight,
            //         'FSC' =>$response[0]->FSC_Amt,
            //         'INS' => $response[0]->InS_Amt,
            //         'VAT' =>$response[0]->VAT_Amt,
            //     ];
            // }
            // dd($ajax_response);
            return response()->json($ajax_response);
        }


        return $response;
    }

    public function generateInvoice($id)
    {
        $shipment = FIT_ExpressShipmentInfo::where('Id', $id)->first();
        $product = FIT_ExpressProductDetail::where('ExpressShipmentInfoID', $id)->first();

        $payment = FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', $id)->first();

        $rcpt = '';
        // update the receipt no columnt
        if ($payment->ReceiptNo == '') {
            $pay = new FIT_ExpressPaymentDetail();
            $rcpt = $pay->generateReceiptNo();
            // generate invoice / receipt no
            FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', $id)->update([
                'ReceiptNo' => $rcpt
            ]);
        } else {
            $rcpt = $payment->ReceiptNo;
        }
        $payment = FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', $id)->first();

        $shipTo = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $id)
            ->where('PartyType', 'shipTo')->pluck('Country');

        $shipFrom = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $id)
            ->where('PartyType', 'shipFrom')->select('ShipFromAttentionName', 'CompanyName')->first();

        $shipmentAccNo = Auth::user()->userProfile->ShippingAccount;

        // append the logo in base 64 format
        $path = public_path() . '/images/freight-in-time-logo-Edit.png';
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = file_get_contents($path);
        $logo = 'data:image/' . $type . ';base64,' . base64_encode($data);

        // pdf view
        $content = view('invoice', ['logo' => $logo, 'shipment' => $shipment, 'shipmentNo' => $shipmentAccNo, 'product' => $product,
            'payment' => $payment, 'shipTo' => $shipTo, 'shipFrom' => $shipFrom])->render();

        $receiptFileName = $rcpt.'-Receipt.pdf';

        $invoice_local_path = public_path('invoices/'.$receiptFileName);

        /**
         * if the file does not exist in local or azure create it
         */
        $file_in_azure = Storage::disk('azure')->exists('KE-UPS/Receipt/'.$receiptFileName);

        if(!file_exists($invoice_local_path) || !$file_in_azure){
            // dd(!file_exists($invoice_local_path), !$file_in_azure);
            try{
                $html2pdf = new \Spipu\Html2Pdf\Html2Pdf('L', 'A5', 'en');
                $html2pdf->setDefaultFont('arial');
                // $html2pdf->setModeDebug();
                $html2pdf->writeHTML($content);
                // save to invoice folder i
                $html2pdf->Output($invoice_local_path, 'F');
                // upload to azure
                Storage::disk('azure')->put('KE-UPS/Receipt/'.$receiptFileName, file_get_contents($invoice_local_path));
                //unlink from local storage
                File::delete($invoice_local_path);
            }catch(Exception $e){
                log::warning($e->getMessage());
                return false;
            }

            $data = [
                'shipmentID' => $shipment->Id,
                'description' => 'Receipt',
                'documentName' => $receiptFileName,
                'documentPath' => 'KE-UPS/Receipt/'.$receiptFileName,
            ];

            $this->processDocument($data);

        }

        return true;
    }

    /**
     * process shipment
     */
    public function processShipment($shipment = null)
    {
        $account = auth()->user()->userProfile;
        //* DICTIONARY
        /**
         * ClientCode - 9W376F ups account number
         * UPSPassCode - Fit@2021 ups login password
         * ShippingAccount - 9W376F ups account number for shipping
         * UPSAPIID - CDA76E412E375CD1 ups api id
         * UPSLoginID - ups login id / username
         */
        // dd($account);
        $validated['shipmentID'] = '';
        //ajax request
        if (\request()->ajax()) {
            // get the shipment id from the request
            $validated = \request()->validate([
                'shipmentID' => 'required'
            ]);
        } else {
            $validated['shipmentID'] = $shipment;
        }


        $shipment_package = FIT_ExpressShipmentInfo::where('Id', $validated['shipmentID'])
            ->whereNull('DeletedOn')->first();

        $product_details = FIT_ExpressProductDetail::where('ExpressShipmentInfoID', $shipment_package->Id)
            ->whereNull('DeletedOn')->first();

        $shipFromPartyDetails = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $shipment_package->Id)
            ->whereNull('DeletedOn')
            ->where('PartyType', '=', 'shipFrom')->first();

        $shipToPartyDetails = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $shipment_package->Id)
            ->where('PartyType', 'shipTo')->first();
        // dd($shipToPartyDetails);
        if (empty($shipment_package) || empty($product_details) || empty($shipFromPartyDetails)) {
            Log::info('No Shipment Found. ID: ' . $shipment_package->Id);
            Alert::info('No Shipment Found.');
            return redirect()->route('home');
        }
        // Start shipment
        $shipment = new \Ups\Entity\Shipment;
        // Set shipper
        $shipper = $shipment->getShipper();
        $shipper->setShipperNumber($account->ShippingAccount);
        $shipper->setName(htmlentities($shipFromPartyDetails->CompanyName));
        $shipper->setCompanyName(htmlentities($shipFromPartyDetails->CompanyName));
        $shipper->setAttentionName(htmlentities($shipFromPartyDetails->ShipFromAttentionName));
        $shipperAddress = $shipper->getAddress();
        $shipperAddress->setAddressLine1(htmlentities($shipFromPartyDetails->AddressLine1));
        $shipperAddress->setAddressLine2(htmlentities($shipFromPartyDetails->AddressLine2));
        $shipperAddress->setPostalCode($shipFromPartyDetails->PinCode);
        $shipperAddress->setCity($shipFromPartyDetails->City);
        $shipperAddress->setStateProvinceCode($shipFromPartyDetails->ProvinceCode); // required in US
        $shipperAddress->setCountryCode($shipFromPartyDetails->CountryCode);
        $shipper->setAddress($shipperAddress);
        $shipper->setEmailAddress($shipFromPartyDetails->ContractEmailID);
        $shipper->setPhoneNumber($shipFromPartyDetails->ContactPhoneNoCode . '' . $shipFromPartyDetails->ContactPhoneNo);
        $shipment->setShipper($shipper);

        // ship To
        $shipTo = new \Ups\Entity\ShipTo();
        $shipToAddress = new \Ups\Entity\Address();
        $shipToAddress->setAddressLine1(htmlentities($shipToPartyDetails->AddressLine1));
        $shipToAddress->setAddressLine2(htmlentities($shipToPartyDetails->AddressLine2));
        $shipToAddress->setPostalCode($shipToPartyDetails->PinCode);
        $shipToAddress->setCity($shipToPartyDetails->City);
        $shipToAddress->setStateProvinceCode($shipToPartyDetails->ProvinceCode);  // Required in US
        $shipToAddress->setCountryCode($shipToPartyDetails->CountryCode);
        $shipTo->setAddress($shipToAddress);
        $shipTo->setCompanyName(htmlentities($shipToPartyDetails->CompanyName));
        $shipTo->setAttentionName(htmlentities($shipToPartyDetails->ShipFromAttentionName));
        $shipTo->setEmailAddress($shipToPartyDetails->ContractEmailID);
        $shipTo->setPhoneNumber($shipToPartyDetails->ContactPhoneNoCode . '' . $shipToPartyDetails->ContactPhoneNo);
        $shipment->setShipTo($shipTo);

        // From address
        $shipFrom = new \Ups\Entity\ShipFrom();
        $shipFromAddress = new \Ups\Entity\Address();
        $shipFromAddress->setAddressLine1($shipFromPartyDetails->AddressLine1);
        $shipFromAddress->setAddressLine2($shipFromPartyDetails->AddressLine2);
        $shipFromAddress->setPostalCode($shipFromPartyDetails->PinCode);
        $shipFromAddress->setCity($shipFromPartyDetails->City);
        $shipFromAddress->setStateProvinceCode($shipFromPartyDetails->ProvinceCode);
        $shipFromAddress->setCountryCode($shipFromPartyDetails->CountryCode);
        $shipFrom->setAddress($shipFromAddress);
        $shipFrom->setName($shipFromPartyDetails->CompanyName);
        // $shipFrom->getName()
        $shipFrom->setAttentionName($shipFromPartyDetails->ShipToAttentionName);
        $shipFrom->setCompanyName($shipFromPartyDetails->CompanyName);
        $shipFrom->setEmailAddress($shipFromPartyDetails->ContractEmailID);
        $shipFrom->setPhoneNumber($shipFromPartyDetails->ContactPhoneNoCode . '' . $shipFromPartyDetails->ContactPhoneNo);
        $shipment->setShipFrom($shipFrom);

        // Set shipment service
        $service = new \Ups\Entity\Service;
        $service->setCode('65'); //'UPS Worldwide Saver'
        $service->setDescription($service->getName());
        $shipment->setService($service);

        // Set shipment description
        $shipment->setDescription($shipment_package->GoodDescription);

        // Add shipment Package
        $package = new \Ups\Entity\Package();
        $package->getPackagingType()->setCode(\Ups\Entity\PackagingType::PT_PACKAGE); //02
        $package->getPackageWeight()->setWeight($product_details->ChgWeight);
        $weightUnit = new \Ups\Entity\UnitOfMeasurement;
        $weightUnit->setCode(\Ups\Entity\UnitOfMeasurement::UOM_KGS);//KGS
        $package->getPackageWeight()->setUnitOfMeasurement($weightUnit);

        // Set dimensions
        $dimensions = new \Ups\Entity\Dimensions();
        $dimensions->setHeight($product_details->Height);
        $dimensions->setWidth($product_details->Width);
        $dimensions->setLength($product_details->Length);
        $unit = new \Ups\Entity\UnitOfMeasurement;
        $unit->setCode(\Ups\Entity\UnitOfMeasurement::UOM_CM);//CM
        $dimensions->setUnitOfMeasurement($unit);
        $package->setDimensions($dimensions);

        // Add descriptions because it is a package
        $package->setDescription($product_details->GoodDescription);
        // $package->setDescription('Small Package');


        // Add this package
        $shipment->addPackage($package);

        // Set Reference Number
        $referenceNumber = new \Ups\Entity\ReferenceNumber;
        $referenceNumber->setCode(\Ups\Entity\ReferenceNumber::CODE_TRANSACTION_REFERENCE_NUMBER);
        $referenceNumber->setValue($shipment_package->ShipmentReferenceNo1);
        // $referenceNumber->setBarCodeIndicator(1);
        $shipment->setReferenceNumber($referenceNumber);

        $referenceNumber2 = new \Ups\Entity\ReferenceNumber;
        $referenceNumber2->setCode(\Ups\Entity\ReferenceNumber::CODE_TRANSACTION_REFERENCE_NUMBER);
        $referenceNumber2->setValue($shipment_package->ShipmentReferenceNo2);
        $shipment->setReferenceNumber2($referenceNumber2);

        // Shipment total weight
        $shipmentTotalWeight = new \Ups\Entity\ShipmentTotalWeight;
        $shipmentTotalWeight->setWeight($product_details->ChgWeight);
        $shipmentTotalWeight->setUnitOfMeasurement($weightUnit);
        $shipment->setShipmentTotalWeight($shipmentTotalWeight);

        //shipment number of packages
        $shipment->setNumOfPiecesInShipment($product_details->Packages);

        // dd($shipment);
        // Get shipment info
        try {
            // Set payment information env('SHIPPER_ACCOUNT_NUMBER') '9W376F' $account->UPSPassCode,$account->ShippingAccount,$account->UPSAPIID
            $shipment->setPaymentInformation(new \Ups\Entity\PaymentInformation('prepaid', (object)array("AccountNumber" => $account->ShippingAccount)));

            // decrypt logins
            $upsLoginPassword = Crypt::decryptString(auth()->User()->userProfile->UPSPassCode);
            $upsLoginId = Crypt::decryptString(auth()->User()->userProfile->UPSLoginID);
            $upsApiId = Crypt::decryptString(auth()->User()->userProfile->UPSAPIID);


            // env('UPS_ACCESS_KEY')env('UPS_USER_ID')env('UPS_PASSWORD') env('UPS_SANDBOX')
            $api = new \Ups\Shipping($upsApiId, $upsLoginId, $upsLoginPassword , env('UPS_SANDBOX', false));

            // $label_specs = new ShipmentRequestLabelSpecification('');

            $confirm = $api->confirm(\Ups\Shipping::REQ_VALIDATE, $shipment);
            // Confirm holds the digest you need to accept the result

            if ($confirm) {
                $accept = $api->accept($confirm->ShipmentDigest);

                // dd($accept); exit();

                // generate label
                $label_file = $accept->PackageResults->TrackingNumber . "-AWB.gif"; //label name pdf, png, gif, zpl, star, epl2 and spl.
                $base64_string = $accept->PackageResults->LabelImage->GraphicImage; //label string
                $ifp = fopen($label_file, 'wb'); //file
                fwrite($ifp, base64_decode($base64_string)); //create file

                // $html2pdf = new Html2Pdf();
                // $html2pdf = new \Spipu\Html2Pdf\Html2Pdf('L', 'A5', 'en');
                // // $html2pdf->setModeDebug();
                // $html2pdf->writeHTML('<img src="data:image/gif;base64, '.$base64_string.'" alt="logo">');
                // $html2pdf->output(public_path('labels/pdf/'.$accept->PackageResults->TrackingNumber.'.pdf'),'F');

                // AWB Azure Blob Path
                $awbPath = 'KE-UPS/AWB/'.$label_file;
                // store the file in the labels folder
                File::move($label_file, 'labels/' . $label_file);
                $localPath = asset('labels/'.$label_file);
                // upload the files to azure blob
                Storage::disk('azure')->put($awbPath, file_get_contents($localPath));
                fclose($ifp); //close the file
                // unlink local file
                File::delete($localPath);
                // save shipment number and tracking number
                FIT_ExpressShipmentInfo::where('Id', $validated['shipmentID'])->update([
                    // 'UPSShipmentNo' => $accept->ShipmentIdentificationNumber,
                    'UPSTrackingNo' => $accept->PackageResults->TrackingNumber,
                    'Filename' => $label_file,
                    'ShipmentStatus' => 'Submitted',
                    'UPSSubmitDate' => \Carbon\Carbon::now()
                ]);


                // update payment details 
                FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', $validated['shipmentID'])->update([
                    'UPSTransportChg' => $accept->ShipmentCharges->TransportationCharges->MonetaryValue,
                    'UPSServiceChg' =>  $accept->ShipmentCharges->ServiceOptionsCharges->MonetaryValue,
                    'UPSTotalChg' =>  $accept->ShipmentCharges->TotalCharges->MonetaryValue,
                    'UPSBillingWeight' => $accept->BillingWeight->Weight
                ]);

                $data = [
                    'shipmentID' => $validated['shipmentID'],
                    'description' => 'AWB',
                    'documentName' => $label_file,
                    'documentPath' => $awbPath,
                ];

                $this->processDocument($data);
            }

            // return response()->json(['success' => true, 'message' => $confirm->Response->ResponseStatusDescription]);

        } catch (\Exception $e) {
            // Alert::warning();
            Log::warning($e->getMessage());
            // dd($e); exit();
            // session()->put('error',$e->getMessage());
            if (\request()->ajax()) {
                return response()->json(['success' => false, 'error' => $e->getMessage()], 200);
            } else {
                Alert::warning('Error', explode('.', $e->getMessage())[0])->persistent(false, true);
                return [false, $e->getMessage()];
            }
            // return redirect('/shipment/create')->withError($e->getMessage())->withInput();
        }

        if (\request()->ajax()) {
            return response()->json(['success' => true, 'data' => $confirm], 200);
        } else {
            return [true, 'Entity Created On SCM'];
        }
    }

    public function processDocument($data)
    {
        try {
            // create a new file record
            $expressDocument = new FIT_ExpressDocument();
            $expressDocument->Id = Str::uuid();
            $expressDocument->ExpressShipmentInfoID = $data['shipmentID'];
            $expressDocument->DocumentType = $data['description'];
            $expressDocument->Name = $data['documentName'];
            $expressDocument->FilePath = $data['documentPath'];
            $expressDocument->CreatedBy = Auth::user()->full_name;
            $expressDocument->LastModifiedBy = Auth::user()->full_name;
            $expressDocument->CreatedOn = Carbon::now();
            $expressDocument->LastModifiedOn = Carbon::now();
            $expressDocument->save();

        } catch (Exception $th) {
            Log::warning($th->getMessage());
        }

        return true;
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

        // dd($request);

        if ($request->hasFile('attachmentNames')) {
            //file size
            $maxsize    = 2000000; // bytes for 2mb
            // Allowed Extensions
            $allowedfileExtension = ['pdf','jpg','jpeg','jfif','pjpeg','pjp','png','gif','bmp','tif','tiff'];

            foreach ($files = $request->file('attachmentNames') as $key => $file) {
                //check if file is empty
                $extension = $file->getClientOriginalExtension();
                $check = in_array($extension, $allowedfileExtension);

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
            foreach (array_slice($request->attachmentDescription,0, count($request->attachmentDescription) - 1) as $key => $desc) {
                if ($desc == null) {
                    // dd($request->attachmentDescription);
                    Alert::error('Description Error ', 'Attachment Must have a Descritption.')->persistent(true, false);
                    return redirect()->back()->withInput();
                }

            }

        }

        // validate only if it is creation
        if ($request->complete) {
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
                "shipToAddressLineOne" => "required|min:1|max:30",
                "shipToEmail" => "",
                "shipToAddressLineTwo" => "nullable|max:30",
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
                "declaredValueForCarriage" => "required",
                "declaredValueForCarriageCurr" => "required",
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
                "transactionID" => ""
            ]);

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
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }
        }


        try {

            $full_name = Auth::user()->full_name;

            DB::beginTransaction();

            //* create shipment
            $fitExpressShipmentInfor = new FIT_ExpressShipmentInfo();
            $fitExpressShipmentInfor->Id = Str::uuid();
            $fitExpressShipmentInfor->OfficeCode = Auth::user()->OfficeCode;
            $fitExpressShipmentInfor->OfficeID = Auth::user()->OfficeID ?? null;
            $fitExpressShipmentInfor->UPSShipmentNo = $request->shippersAccountNumber;
            $fitExpressShipmentInfor->BillToPartyCode = $request->shippersAccountNumber;
            $fitExpressShipmentInfor->UPSTrackingNo = null;// ! Required on db ?? should be optional
            $fitExpressShipmentInfor->ServiceLevel = $request->packageType;
            $fitExpressShipmentInfor->PackageType = $request->packageType;
            $fitExpressShipmentInfor->GoodDescription = $request->descriptonOfGoods;
            $fitExpressShipmentInfor->TotalPackages = 1;
            $fitExpressShipmentInfor->PaymentTerms = $request->paymentTerms;
            $fitExpressShipmentInfor->PaymentTermsName = $request->paymentTermsName;
            $fitExpressShipmentInfor->DocumentType = $request->documentType;
            $fitExpressShipmentInfor->TotalGrossWeight = (float)$request->packageWeight;
            $fitExpressShipmentInfor->TotalVolumeWeight = (float)$request->volumetricWeight;
            $fitExpressShipmentInfor->TotalVolume = (float)$request->packageVolume;
            $fitExpressShipmentInfor->TotalChgWeight = (float)$request->chargeableWeight;
            $fitExpressShipmentInfor->TotalDeclaredValue = (float)$request->declaredValueForCarriage;
            $fitExpressShipmentInfor->TotalDeclaredValueCurr = $request->declaredValueForCarriageCurr;
            $fitExpressShipmentInfor->ShipmentReferenceNo1 = $request->referenceOne;
            $fitExpressShipmentInfor->ShipmentReferenceNo2 = $request->referenceTwo;
            $fitExpressShipmentInfor->IsInsured = isset($request->insuranceCheckBox) ? 1 : 0;
            $fitExpressShipmentInfor->ShipmentStatus = 'Pending';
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
            $fitExpressProductDetails->PackageName = $request->packageTypeName;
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
            $fitExpressPartyToDetails->ShipFromAttentionName = $request->shipToAttentionName;
            $fitExpressPartyToDetails->AddressLine1 = $request->shipToAddressLineOne;
            $fitExpressPartyToDetails->AddressLine2 = $request->shipToAddressLineTwo;
            $fitExpressPartyToDetails->City = $request->shipToCity;
            $fitExpressPartyToDetails->Province = $request->shipToProvinceState;//! Need to be passed via request
            $fitExpressPartyToDetails->ProvinceCode = $request->shipToProvinceStateCode;//! Need to be passed via request
            $fitExpressPartyToDetails->ProvinceID = $request->shipToProvinceStateID ?? null;//! Need to be passed via request
            $fitExpressPartyToDetails->PinCode = $request->shipToPostalZipCode;
            $fitExpressPartyToDetails->Country = $request->shipToCountryOrTerritory;
            $fitExpressPartyToDetails->CountryCode = $request->shipToCountryCode;
            $fitExpressPartyToDetails->CountryID = $request->shipToCountryID;
            $fitExpressPartyToDetails->ContactPerson = $request->shipToAttentionName;
            $fitExpressPartyToDetails->ContactPhoneNo = $request->shipToPhoneNumber;
            $fitExpressPartyToDetails->ContactPhoneNoCode = $request->shipToPhoneNumberCode;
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
            $data['InsuranceRequired'] = isset($request->insuranceCheckBox) ? true : false;

            // Revenue
            $payment_details = $this->getUpsContracts($data);
           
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
            // $new_payment_details->ReceiptNo = $new_payment_details->generateReceeiptNo();
            $new_payment_details->PaymentMode = $request->paymentMethod;
            $new_payment_details->VAT = (float)str_replace(',', '', $request->vat) ?? null;
            $new_payment_details->AmtPaid = (float)str_replace(',', '', $request->totalPayable) ?? null;
            // $new_payment_details->PaymentTerms = $request->paymentTerms;
            $new_payment_details->TransactionCharge = $request-> transactionAmount;
            $new_payment_details->NetPayable = $request-> netAmountPayable; 
            $new_payment_details->RefNo = $request->transactionID;
            $new_payment_details->PaidOn = \Carbon\Carbon::now();
            $new_payment_details->CreatedBy = $full_name;
            $new_payment_details->save();
            //cost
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
            DB::commit();
        } catch (\Exception $e) {
            Log::warning($e->getMessage());
            DB::rollBack();
            Alert::warning('Error', explode('.', $e->getMessage())[0])->persistent(false, true);
            return redirect()->back()->withInput();
        }

        try {
            if($request->hasfile('attachmentNames'))
            {
                $input_data = $request->only(['attachmentNames','attachmentDescription']);

                // // dd($input_data);

                // $validator = Validator::make(
                //     $input_data, [
                //     'attachmentNames.*' => 'bail|mimes:pdf,jpg,jpeg,jfif,pjpeg,pjp,png,gif,bmp,tif,tiff|max:20000',
                //     'attachmentDescription.*' => 'bail|required'
                //     ],[
                //         'attachmentNames.*.required' => 'Please upload an image',
                //         'attachmentNames.*.mimes' => 'Only pdf, jpg, jpeg, jfif, pjpeg, pjp, png, gif, bmp, tif, and tiff images are allowed',
                //         'attachmentNames.*.max' => 'Sorry! Maximum allowed size for an image is 20MB',
                //         'attachmentDescription.*.required' => 'Attachment Description is required'
                //     ]
                // );

                // if ($validator->fails()) {
                //     DB::rollBack();
                //     Alert::warning(array_values($validator->getMessageBag()->toArray()))->persistent(true, false);
                //     return redirect()->route('shipment.show', [$fitExpressShipmentInfor->Id]);
                // }
                foreach($input_data['attachmentNames'] as $i => $file)
                {
                    // move file to the public storage folder (documents)
                    $ext = $file->extension();
                    $name = $file->getClientOriginalName();

                    $file->move(public_path('documents'), $name);
                    $local_storage_path = public_path('documents')."\\".$name;

                    $new_file_name = basename($local_storage_path, '.'.$ext).'_'.time().'.'.$ext;
                     // Azure storage path
                     $storage_path = 'KE-UPS/Others/'.$new_file_name;
                     // move files to azure storage
                     Storage::disk('azure')->put($storage_path,  file_get_contents($local_storage_path));
                    // $storage_path = public_path('documents')."\\".$name;
                    // create a new file record
                    $expressDocument = new FIT_ExpressDocument();
                    $expressDocument->Id =  Str::uuid();
                    $expressDocument->ExpressShipmentInfoID =  $fitExpressShipmentInfor->Id;
                    $expressDocument->DocumentType = 'Other';
                    $expressDocument->Name = $input_data['attachmentDescription'][$i] ?? $new_file_name;
                    // $expressDocument->Description = $request->file('attachmentDescription')[$i];
                    $expressDocument->FilePath = $storage_path;
                    $expressDocument->CreatedBy = Auth::user()->full_name;
                    $expressDocument->LastModifiedBy = Auth::user()->full_name;
                    $expressDocument->CreatedOn = Carbon::now();
                    $expressDocument->LastModifiedOn = Carbon::now();
                    $expressDocument->save();
                }
            }
        } catch (Exception $e) {
            Log::warning($e->getMessage());
            Alert::warning($e->getMessage())->persistent(true, false);
            return redirect()->route('shipment.show', [$fitExpressShipmentInfor->Id]);
        }

        // if the user clicked create > create on scm else save
        if ($request->complete) {
            // process shipment ups
            $creation = $this->processShipment($fitExpressShipmentInfor->Id);

            if (!$creation[0]) {
               Alert::warning($creation[1])->persistent(true, false);
               return redirect()->route('shipment.show', [$fitExpressShipmentInfor->Id]);
            }else{
                // generate invoice
                try {
                    $this->generateInvoice($fitExpressShipmentInfor->Id);

                } catch (Exception $e) {
                    Log::warning($e->getMessage());
                    Alert::info('Info', 'Generating the receipt'.$e->getMessage())->persistent(true, false);
                    return redirect()->route('shipment.show', [$fitExpressShipmentInfor->Id]);
                }
                // send mail
                // Todo: fix mail schedule 
            //    $status =  $this->sendShipperMail($fitExpressShipmentInfor->Id, true);
            //    if ($status) {
                     Alert::success('Success', 'Shipment Created')->persistent(true,false);
                    return redirect()->route('shipment.show', [$fitExpressShipmentInfor->Id]);

            //     } else {
            //         Alert::info('Email was not Sent to shipper.');
            //         return redirect()->route('shipment.show', [$fitExpressShipmentInfor->Id]);
            //     }
            }
        } else {
            toast()->success('Shipement Saved');
        }
        return redirect()->route('shipment.index');
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Shipment $shipment
     * @return \Illuminate\Http\Response
     */
    public function show($shipment)
    {

        $shipment_package = FIT_ExpressShipmentInfo::where('Id', $shipment)
            ->whereNull('DeletedOn')->first();


        $ship_from_party_details = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $shipment)
            ->whereNull('DeletedOn')->where('PartyType', 'shipFrom')->first();
        $ship_to_party_details = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $shipment)
            ->whereNull('DeletedOn')->where('PartyType', 'shipTo')->first();
        $product_details = FIT_ExpressProductDetail::where('ExpressShipmentInfoID', $shipment)
            ->whereNull('DeletedOn')->first();
        $payment_details = FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', $shipment)
            ->whereNull('DeletedOn')->first();
        $shipment_documents = FIT_ExpressDocument::where('ExpressShipmentInfoID', $shipment)
            ->whereNotIn('DocumentType', ['Receipt', 'AWB'])
            ->get();

        if (empty($shipment_package) || empty($ship_from_party_details) || empty($product_details) || empty($payment_details)) {
            Alert::info('Shipment Not Found');
            // abort(404,'Shipment Not Found');
            return redirect()->route('home');
        }

        $countries = Cache::remember('countries', 1440, function () {
            return DB::select('SET NOCOUNT ON; Declare  @Filter as Varchar(50) Exec sp_CountryList @Filter = ?', ['']);
        });

        //if shipment status is pending > edit else > show
        $view = '';
        if ($shipment_package->ShipmentStatus == "Pending") {
            $view = 'shipment.edit-shipment';
        } elseif (($shipment_package->ShipmentStatus == "Submitted") || 
                ($shipment_package->ShipmentStatus == "Delivered") || 
                ($shipment_package->ShipmentStatus == "Cancelled") ) {
            $view = 'shipment.show-shipment';
        } else {
            Log::info('Shipment details has error');
            Alert::success('Kindly contact Admin.');
            return redirect()->back();
        }
        $user = Auth::user();
        if(!$user->canCreateShipment()){
            $view = 'shipment.show-shipment';
        }
        // $currencies =$this->getCurrencyList($user->OfficeID);

        $user = Auth::user();

        $SCMOfficeID = DB::table('Cust_office')->where('ID', $user->OfficeID)->pluck('SCMOfficeID');
        $shipperCountry = DB::select('SET NOCOUNT ON; Declare  @OfficeID as Varchar(50)
                        Exec sp_BaseOfficeCountry @OfficeID = ?', [$user->OfficeID]);
        $shipperCountry = $shipperCountry[0];
        $currencies = $this->getCurrencyList($SCMOfficeID[0]);

        return view($view, compact('user','shipment_documents', 'shipperCountry', 'currencies', 'countries', 'shipment_package', 'payment_details', 'product_details', 'ship_to_party_details', 'ship_from_party_details'));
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
    public function update(Request $request, $shipment)
    {
        if ($request->hasFile('attachmentNames')) {
            //file size
            $maxsize    = 2000000; // bytes for 2mb
            // Allowed Extensions
            $allowedfileExtension = ['pdf','jpg','jpeg','jfif','pjpeg','pjp','png','gif','bmp','tif','tiff'];

            foreach ($files = $request->file('attachmentNames') as $key => $file) {
                //check if file is empty
                $extension = $file->getClientOriginalExtension();
                $check = in_array($extension, $allowedfileExtension);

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
            foreach (array_slice($request->attachmentDescription,0, count($request->attachmentDescription) - 1) as $key => $desc) {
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
                "shipFromAddressLineOne" => "required|min:1|max:30",
                "shipFromEmail" => "",
                "shipFromAddressLineTwo" => "nullable|max:30",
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
                "shipToAddressLineOne" => "required|min:1|max:30",
                "shipToEmail" => "",
                "shipToAddressLineTwo" => "nullable|max:30",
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
                "declaredValueForCarriage" => "required",
                "declaredValueForCarriageCurr" => "required",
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
                "transactionID" => ""
            ]);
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
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }
        }

        try {
            $full_name = Auth::user()->FirstName . " " . Auth::user()->LastName;
            DB::beginTransaction();

            //* update shipment
            $fitExpressShipmentInfor = FIT_ExpressShipmentInfo::where('Id', $shipment)->update([
                'OfficeCode' => Auth::user()->OfficeCode,
                'OfficeID' => Auth::user()->OfficeID,
                'UPSShipmentNo' => $request->shippersAccountNumber,
                'BillToPartyCode' => $request->shippersAccountNumber,
                'UPSTrackingNo' => null,
                'ServiceLevel' => $request->packageType,
                'PackageType' => $request->packageType,
                'GoodDescription' => $request->descriptonOfGoods,
                'TotalPackages' => $request->packageQuantity ?? null,
                'PaymentTerms' => $request->paymentTerms,
                'PaymentTermsName' => $request->paymentTermsName,
                'DocumentType' => $request->documentType,
                'TotalGrossWeight' => (float)str_replace(',', '', $request->packageWeight) ?? null,
                'TotalVolumeWeight' => (float)str_replace(',', '', $request->volumetricWeight) ?? null,
                'TotalVolume' => (float)str_replace(',', '', $request->packageVolume) ?? null,
                'TotalChgWeight' => (float)str_replace(',', '', $request->chargeableWeight) ?? null,
                'TotalDeclaredValue' => (float)str_replace(',', '', $request->declaredValueForCarriage) ?? null,
                'TotalDeclaredValueCurr' => $request->declaredValueForCarriageCurr,
                'ShipmentReferenceNo1' => $request->referenceOne,
                'ShipmentReferenceNo2' => $request->referenceTwo,
                'IsInsured' => isset($request->insuranceCheckBox) ? 1 : 0,
                'ShipmentStatus' => 'Pending',
                'LastModifiedBy' => $full_name,
            ]);


            //*update product details
            $fitExpressProductDetails = FIT_ExpressProductDetail::where('ExpressShipmentInfoID', $shipment)
                ->update([
                    // $fitExpressProductDetails->CountryCode = $request->shipFromCountryCode;//! Required on the db
                    'ProductCode' => Str::uuid(),// TODO: get the right id
                    'Description' => $request->descriptonOfGoods,
                    'PackageType' => $request->packageType,
                    'PackageName' => $request->packageTypeName,
                    'Packages' => $request->packageQuantity ?? null,
                    'UOMDimensions' => $request->uomDimension,
                    'UOMWeight' => $request->uomWeight ?? null,
                    'GrossWeight' => (float)str_replace(',', '', $request->packageWeight) ?? null,
                    'Length' => (float)str_replace(',', '', $request->packageLength) ?? null,
                    'Width' => (float)str_replace(',', '', $request->packageWidth) ?? null,
                    'Height' => (float)str_replace(',', '', $request->packageHeight) ?? null,
                    'Volume' => (float)$request->packageLength * (float)$request->packageWidth * (float)$request->packageHeight ?? null,
                    'VolumeWeight' => (float)$request->volumetricWeight ?? null,
                    'ChgWeight' => (float)str_replace(',', '', $request->chargeableWeight) ?? null,
                    'DeclaredValue' => (float)str_replace(',', '', $request->declaredValueForCarriage),
                    'DeclaredValueCurr' => $request->declaredValueForCarriageCurr,
                    'IsUpsExpressEnvelope' => 0,
                    'IsAllPackageofSameSize' => 0,
                    'IsOnlyDocuments' => 0,
                    'LastModifiedBy' => $full_name,
                ]);

            //* update party FROM
            $fitExpressPartyFromDetails = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $shipment)
                ->where('PartyType', 'shipFrom')->update([
                    'UPSCode' => $request->shippersAccountNumber,
                    'UPSAccountNumber' => $request->shippersAccountNumber,
                    'UPSID' => str::uuid(),//TODO: get the right id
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
            $fitExpressPartyToDetails = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $shipment)
                ->where('PartyType', 'shipTo')->update([
                    'UPSCode' => $request->receiversAccountNumber,
                    'UPSAccountNumber' => $request->receiversAccountNumber,
                    'UPSID' => str::uuid(), //TODO: get the right id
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

            $data = [];
            $data['ClientCode'] = $request->shippersAccountNumber;
            $data['OriginCountry'] = $request->shipFromCountryCode;
            $data['DestCountryCode'] = $request->shipToCountryCode;
            $data['ServiceClass'] = $request->documentType;
            $data['ServiceType'] = 'Export';
            $data['WeightinKG'] = (float)str_replace(',', '', $request->chargeableWeight);
            $data['DeclaredValue'] = (float)str_replace(',', '', $request->declaredValueForCarriage);
            $data['DeclaredValueCurr'] = $request->declaredValueForCarriageCurr;
            $data['ChargeType'] = 'Revenue';
            $data['FreightType'] = 'Prepaid';
            $data['InsuranceRequired'] = isset($request->insuranceCheckBox) ? true : false;


            $payment_details = $this->getUpsContracts($data);
            // Revenue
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
                'BillingCurrencyID' => $request->declaredValueForCarriageCurrID,
                'BillingCurrencyCode' => $request->declaredValueForCarriageCurr,
                'RoundoffBase' => $request->roundAmnt,
                    // update transactions and netpayable
                'TransactionCharge' => $request-> transactionAmount,                
                'NetPayable' => $request-> netAmountPayable, 
    
                // 'ReceiptNo' => $request->transactionID,
                'PaymentMode' => $request->paymentMethod,
                'VAT' => str_replace(',', '', $request->vat) ? str_replace(',', '', $request->vat) : null,
                'AmtPaid' => str_replace(',', '', $request->totalPayable) ? str_replace(',', '', $request->totalPayable) : null,
                'RefNo' => $request->transactionID,
                'PaidOn' => \Carbon\Carbon::now(), //TODO: change to Update on shipment creation on UP
                'CreatedBy' => $full_name,
                // $new_payment_details->PaymentTerms = $request->paymentTerms;
            ]);

            //cost
            $data['ChargeType'] = 'Cost';
            $payment_details = $this->getUpsContracts($data);

            FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', $shipment)->update([
                "FRTAPQty" => $payment_details[0]->Freight_Qty ?? null,
                "FRTAPRate" => $payment_details[0]->Freight_Rate ?? null,
                "FRTAPAmt" => $payment_details[0]->Freight ?? null,
                "FRTAPDiscountPercentage" => null,
                "FRTAPDisAmount" => null,
                "FRTAPBaseExRate" => $payment_details[0]->Ex_Rate ?? null,
                "FRTAPBaseAmt" => $payment_details[0]->Freight_In_Base ?? null,
                "FSCAPQty" => $payment_details[0]->FSC_Qty ?? null,
                "FSCAPRate" => $payment_details[0]->Ex_Rate ?? null,
                "FSCAPAmt" => $payment_details[0]->InS_Amt ?? null,
                "FSCAPBaseExRate" => $payment_details[0]->Ex_Rate ?? null,
                "FSCAPBaseAmt" => $payment_details[0]->Freight_In_Base ?? null,
                "INSAPQty" => $payment_details[0]->INS_Qty ?? null,
                "INSAPRate" => $payment_details[0]->Ex_Rate ?? null,
                "INSAPAmt" => $payment_details[0]->InS_Amt ?? null,
                "INSAPBaseExRate" => $payment_details[0]->Ex_Rate ?? null,
                "INSAPBaseAmt" => $payment_details[0]->INS_Base_Amt ?? null,
                "LastModifiedBy" => $full_name,
            ]);
            DB::commit();
        } catch (QueryException  $e) {
            Log::warning($e->getMessage());

            Alert::warning('Error', explode('.',$e->getMessage())[0])->persistent(false,true);;
            DB::rollBack();
            return redirect()->back()->withInput();
        }
        try {
            // dd($request, $request->hasfile('attachmentNames'));
            // if the request has files
            // $files = [];
            if($request->hasfile('attachmentNames')) {
                $input_data = $request->only(['attachmentNames','attachmentDescription']);
                // // 'mimes:txt,xls,xlsx,doc,docx,ppt,pptx,pdf, jpg,jpeg,png,bmp|max:20000'
                // $validator = Validator::make(
                //     $input_data, [
                //     'attachmentNames.*' => 'mimes:pdf,jpg,jpeg,jfif,pjpeg,pjp,png,gif,bmp,tif,tiff|max:20000',
                //     'attachmentDescription.*' => 'required'
                //     ],[
                //         'attachmentNames.*.required' => 'Please upload an image',
                //         'attachmentNames.*.mimes' => 'Only pdf, jpg, jpeg, jfif, pjpeg, pjp, png, gif, bmp, tif, and tiff images are allowed',
                //         'attachmentNames.*.max' => 'Sorry! Maximum allowed size for an image is 20MB',
                //         'attachmentDescription.*.required' => 'Attachment Description is required'
                //     ]
                // )->stopOnFirstFailure(true);

                // if ($validator->fails()) {
                //     DB::rollBack();
                //     Alert::info(array_values($validator->getMessageBag()->toArray()))->persistent(true, false);
                //     return redirect()->route('shipment.show', [$shipment]);
                // }

                foreach ($input_data['attachmentNames'] as $i => $file) {
                    // move file to the public storage folder (documents)
                    $ext = $file->extension();
                    $name = $file->getClientOriginalName();

                    $file->move(public_path('documents'), $name);
                    $local_storage_path = public_path('documents')."\\".$name;

                    $new_file_name = basename($local_storage_path, '.'.$ext).'_'.time().'.'.$ext;

                     // Azure storage path
                     $storage_path = 'KE-UPS/Others/'.$new_file_name;
                     // move files to azure storage
                     Storage::disk('azure')->put($storage_path,  file_get_contents($local_storage_path));
                    // create a new file record
                    $expressDocument = new FIT_ExpressDocument();
                    $expressDocument->Id =  Str::uuid();
                    $expressDocument->ExpressShipmentInfoID =  $shipment;
                    $expressDocument->DocumentType = 'Other';
                    $expressDocument->Name = $input_data['attachmentDescription'][$i] ?? $new_file_name;
                    $expressDocument->FilePath = $storage_path;
                    $expressDocument->CreatedBy = Auth::user()->full_name;
                    $expressDocument->LastModifiedBy = Auth::user()->full_name;
                    $expressDocument->CreatedOn = Carbon::now();
                    $expressDocument->LastModifiedOn = Carbon::now();
                    $expressDocument->save();

                    //delete local file
                    File::delete($local_storage_path);
                }
            }
        } catch (Exception $e) {
            Alert::warning($e->getMessage())->persistent(true, false);
            return redirect()->route('shipment.show', [$shipment]);
        }

        // if the user clicked create > create on scm else save
        if ($request->complete) {
            $creation = $this->processShipment($shipment);
            if (!$creation[0]) {
                Alert::warning($creation[1])->persistent(true, false);
               return redirect()->back();
            }else{
                // generate invoice
                try {
                    $this->generateInvoice($shipment);
                } catch (Exception $e) {
                    Log::warning($e->getMessage());
                    Alert::info('Info', 'Generating the receipt \n' . $e->getMessage())->persistent(true, false);
                    return redirect()->route('shipment.show', [$shipment]);
                }
                // send mail
                $status = $this->sendShipperMail($shipment, true);
                if ($status) {
                    Alert::success('Success', 'Shipment Created')->persistent(true, false);
                    return redirect()->route('shipment.show', [$shipment]);
                } else {
                    Alert::info('Email was not Sent to shipper.')->persistent(true, false);
                    return redirect()->route('shipment.show', [$shipment]);
                }
            }
        } else {
            toast()->success('Shipement Updated');
        }

        return redirect()->route('shipment.show', [$shipment]);
    }

    public function track($tracking_number)
    {

        try {
            $tracking = new \Ups\Tracking(env('UPS_ACCESS_KEY'), env('UPS_USER_ID'), env('UPS_PASSWORD'));

            return response()->json(['trackingNumber'=> $tracking_number,'track' => $tracking->track($tracking_number)->Package->Activity, 'status' => true]);

        } catch (Exception $e) {
            Log::warning($e);
            return response()->json(['trackingNumber'=> $tracking_number,'track' => [], 'status' => false]);
        }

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
