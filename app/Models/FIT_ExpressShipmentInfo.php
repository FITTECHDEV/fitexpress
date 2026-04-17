<?php

namespace App\Models;

use App\Scopes\SysCountryCodeScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * @method static select(string $string)
 */
class FIT_ExpressShipmentInfo extends Model
{
    use HasFactory;

    protected $table = "FIT_ExpressShipmentInfo";

    //    protected $primaryKey = 'Id';

    //    protected $fillable = [
    //        'UPSShipmentNo',
    //        'UPSTrackingNo',
    //        'Filename',
    //        'ShipmentStatus',
    //        'ShipmentStatus',
    //        'IsDeleted',
    //        'IsActive',
    //        'CreatedBy',
    //        'ServiceProviderID',
    //        'ServiceProviderCode'
    //    ];

    protected $guarded = [];

    const CREATED_AT = 'CreatedOn';
    const UPDATED_AT = 'LastModifiedOn';
    const DELETED_AT = 'DeletedOn';

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        // static::addGlobalScope('SysCountryCode', function(Builder $builder){
        //     $builder->where('OfficeCode', '=', Session::get('SysCountryCode'));
        // });
    }

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'CreatedOn' => 'datetime:Y-m-d H:m:s',
    ];

    public function localTrackingNo()
    {

        $y = date('y');

        $user = Auth::user();

        $officeInitial = $user->OfficeCode;



        switch (Trim($officeInitial)) {
            case 'FETZ':
                $pre_ship_code = 'TZO' . $y;
                break;
            case 'UPS':
                $pre_ship_code = 'KEO' . $y;
                break;
            default:
                $pre_ship_code = trim($officeInitial) . 'O' . $y;
                break;
        }

        // $user->OfficeCode;



        $receiptNo = DB::select("Select  right( '00000' + cast(Isnull(Max(Cast(Right(SI.UPSShipmentNo,5) as numeric(18,0))),0)+1  as varchar(5)),5) as ShipnentNo
                        from FIT_ExpressShipmentInfo SI With (Nolock)
                        Where Len(SI.UPSShipmentNo) = 10 and SI.UPSShipmentNo Is not null and
                         Left(SI.UPSShipmentNo,5) = '$pre_ship_code' ");

        // and SI.ServiceType = 'Local'

        $ship_code = $pre_ship_code . '' . $receiptNo[0]->ShipnentNo;

        return $ship_code;
    }

    // packages
    public function fit_express_product_details(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(FIT_ExpressProductDetail::class, 'ExpressShipmentInfoID', 'Id');
    }


    //party details
    public function fit_express_party_detail()
    {
        return $this->hasMany(FIT_ExpressPartyDetail::class, 'ExpressShipmentInfoID', 'Id');
    }

    //payment details
    public function fit_express_payment_details()
    {
        return $this->hasOne(FIT_ExpressPaymentDetail::class, 'ExpressShipmentInfoID', 'Id');
    }
    // has many documents
    public function fit_express_documents()
    {
        return $this->hasMany(FIT_ExpressDocument::class, 'ExpressShipmentInfoID', 'Id');
    }


    // public function cleanStats($stats)
    // {
    //     // dd($stats);
    //     $output = ['Processed' => 0, 'Pending' => 0, 'PendingSubmission' => 0, 'Submitted' => 0, 'Delivered' => 0, 'Cancelled' => 0, 'PendingCancel' => 0];
    //     foreach ($stats as $key => $stat) {

    //         if ($stat->ShipmentStatus == 'Pending') {
    //             $output['Pending'] += $stat->StatusCount ?? 0;
    //         }

    //         if ($stat->ShipmentStatus == 'Submitted') {
    //             $output['Submitted'] += $stat->StatusCount ?? 0;
    //         }

    //         if ($stat->ShipmentStatus == 'Delivered') {
    //             $output['Delivered'] += $stat->StatusCount ?? 0;
    //         }
    //         if ($stat->ShipmentStatus == 'Cancelled') {
    //             // dd($stat->StatusCount);
    //             $output['Cancelled'] += $stat->StatusCount ?? 0;
    //         }
    //         if ($stat->ProcessingStatus == 'PendingSubmission') {
    //             $output['PendingSubmission'] += $stat->ProcessingSt ?? 0;
    //         }

    //         if ($stat->ProcessingStatus == 'Processed') {
    //             $output['Processed'] += $stat->Processed ?? 0;
    //         }

    //         // one stat
    //         // switch ($stat->ShipmentStatus) {
    //         //     case 'Pending':

    //         //         break;
    //         //     case 'PendingSubmission':
    //         //         $output['PendingSubmission'] = $stat->StatusCount;

    //         //         break;
    //         //     case 'PendingCancel':
    //         //         $output['PendingCancel'] = $stat->StatusCount;
    //         //         break;

    //         //     case 'Submitted':
    //         //         $output['Submitted'] = $stat->StatusCount;

    //         //         break;
    //         //     case 'Delivered':
    //         //         $output['Delivered'] = $stat->StatusCount;
    //         //         break;
    //         //     case 'Cancelled':
    //         //         $output['Cancelled'] = $stat->StatusCount;
    //         //         break;
    //         //     default:
    //         //         break;
    //         // }
    //     }
    //     // dd($output);
    //     $output = array_map(function ($arr) {
    //         return (int)$arr;
    //     }, $output);

    //     return $output;
    // }

    public function cleanStats($stats)
    {
        $output = [
            'Pending'           => 0,
            'PendingSubmission' => 0,
            'Submitted'         => 0,
            'Delivered'         => 0,
            'Cancelled'         => 0,
            'PendingCancel'     => 0,
        ];

        foreach ($stats as $stat) {
            $shipmentStatus   = trim($stat->ShipmentStatus ?? '');
            $processingStatus = trim($stat->ProcessingStatus ?? '');
            $count            = (int) ($stat->StatusCount ?? 0);
            $procCount        = (int) ($stat->ProcessingSt ?? 0);

            // Match your real data
            if ($shipmentStatus === 'Pending') {
                $output['Pending'] += $count;
            }

            if ($shipmentStatus === 'Submitted') {
                $output['Submitted'] += $count;
            }

            if ($shipmentStatus === 'Delivered') {
                $output['Delivered'] += $count;
            }

            if ($shipmentStatus === 'Cancelled') {
                $output['Cancelled'] += $count;
            }

            // PendingSubmission (comes from ProcessingStatus in your data)
            if ($processingStatus === 'PendingSubmission') {
                $output['PendingSubmission'] += $procCount;
            }

            // PendingCancel - flexible matching
            if (stripos($shipmentStatus, 'PendingCancel') !== false || stripos($shipmentStatus, 'Pending Cancel') !== false) {
                $output['PendingCancel'] += $count;
            }
            if (stripos($processingStatus, 'PendingCancel') !== false || stripos($processingStatus, 'Pending Cancel') !== false) {
                $output['PendingCancel'] += $procCount;
            }
        }

        return $output;
    }

    public function user()
    {
        return $this->hasOne(User::class, 'CreatedBy', 'LoginID');
    }


    public function getAramexDocumentType($packageWeight)
    {

        if ($packageWeight <= 0.25) {
            return ['PLX', 0]; //letter
        } elseif (($packageWeight > 0.25) && ($packageWeight <= 5)) {
            return ['PDX', 0]; //document
        } elseif ($packageWeight > 5) {
            return ['PPX', 1]; // parcel
        }
    }

    // public function GetRate($data)
    // {
    //     // dd($data);
    //     // [
    //     //     '3WW877', 'KE', 'in', 'ExpSaver',
    //     //     'Export', 20, 300, 'USD', 'Cost', 'Prepaid'
    //     // ]
    //     $values = array_values($data);
    //     $response = [];
    //     // dd($values);
    //     if ($data['chg_type'] == 'Revenue') {
    //         return DB::select("Select * from dbo.[Get_FITExpressRateTabular] (?,?,?,?,?,?,?,?,?,?)", $values);
    //     }

    //     switch ($data['provider']) {
    //         case 'FED':
    //             $response = DB::select("Select * from dbo.[Get_FEDRate] (?,?,?,?,?,?,?,?,?,?)", $values);
    //             break;
    //         case 'ARA':
    //             $response = DB::select("Select * from dbo.[Get_ARARate] (?,?,?,?,?,?,?,?,?,?)", $values);
    //             break;
    //         default:
    //             $response = DB::select("Select * from dbo.[Get_NATRate] (?,?,?,?,?,?,?,?,?,?)", $values);
    //             break;
    //     }

    //     return $response;
    // }
    public function GetRate($data)
    {
        $values = array_slice(array_values($data), 0, 10); // Take only the first 10 parameters
        $response = [];

        try {
            if ($data['chg_type'] == 'Revenue') {
                // Call table-valued function for revenue
                return DB::select("SELECT * FROM dbo.[Get_FITExpressRateTabular](?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", $values);
            }

            switch ($data['provider']) {
                case 'FED':
                    // Call table-valued function for FedEx cost
                    $response = DB::select("SELECT * FROM dbo.[Get_FEDRate](?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", $values);
                    break;
                case 'ARA':
                    // Call table-valued function for Aramex cost
                    $response = DB::select("SELECT * FROM dbo.[Get_ARARate](?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", $values);
                    break;
                default:
                    // Call table-valued function for other providers (EMX)
                    $response = DB::select("SELECT * FROM dbo.[Get_NATRate](?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", $values);
                    break;
            }
        } catch (\Exception $e) {
            Log::error('GetRate Error:', ['message' => $e->getMessage(), 'data' => $data]);
            return [];
        }

        return $response;
    }





    public function Get_FITExpressRate($data)
    {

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
                $shipmentID
            ]
        );

        $feedback = [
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

        return $feedback;
    }
}
