<?php

namespace App\Models;

use App\Scopes\SysCountryCodeScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

/**
 * @method static select(string $string)
 */
class FIT_ExpressShipmentInfo extends Model
{
    use HasFactory;

    protected $table = "FIT_ExpressShipmentInfo";

    //    protected $primaryKey = 'Id';

    protected $fillable = [
        'UPSShipmentNo',
        'UPSTrackingNo',
        'Filename',
        'ShipmentStatus',
        'ShipmentStatus',
        'IsDeleted',
        'IsActive',
        'CreatedBy',
    ];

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
        $officeInitial = Auth::user()->OfficeCode[0];

        $y = date('y');

        $pre_ship_code = 'KED' . $y;

        $receiptNo = DB::select("Select  right( '00000' + cast(Isnull(Max(Cast(Right(SI.UPSShipmentNo,5) as numeric(18,0))),0)+1  as varchar(5)),5) as ShipnentNo
                        from FIT_ExpressShipmentInfo SI With (Nolock)
                        Where Len(SI.UPSShipmentNo) = 10 and SI.ShipmentStatus != 'PendingSubmission' and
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


    public function cleanStats($stats)
    {
        // dd($stats);
        $output = ['Processed' => 0, 'Pending' => 0, 'PendingSubmission' => 0, 'Submitted' => 0, 'Delivered' => 0, 'Cancelled' => 0, 'PendingCancel' => 0];
        foreach ($stats as $key => $stat) {

            if ($stat->ShipmentStatus == 'Pending') {
                $output['Pending'] += $stat->StatusCount ?? 0;
            }

            if ($stat->ShipmentStatus == 'Submitted') {
                $output['Submitted'] += $stat->StatusCount ?? 0;
            }

            if ($stat->ShipmentStatus == 'Delivered') {
                $output['Delivered'] += $stat->StatusCount ?? 0;
            }
            if ($stat->ShipmentStatus == 'Cancelled') {
                // dd($stat->StatusCount);
                $output['Cancelled'] += $stat->StatusCount ?? 0;
            }
            if ($stat->ProcessingStatus == 'PendingSubmission') {
                $output['PendingSubmission'] += $stat->ProcessingSt ?? 0;
            }

            if ($stat->ProcessingStatus == 'Processed') {
                $output['Processed'] += $stat->Processed ?? 0;
            }

            // one stat
            // switch ($stat->ShipmentStatus) {
            //     case 'Pending':

            //         break;
            //     case 'PendingSubmission':
            //         $output['PendingSubmission'] = $stat->StatusCount;

            //         break;
            //     case 'PendingCancel':
            //         $output['PendingCancel'] = $stat->StatusCount;
            //         break;

            //     case 'Submitted':
            //         $output['Submitted'] = $stat->StatusCount;

            //         break;
            //     case 'Delivered':
            //         $output['Delivered'] = $stat->StatusCount;
            //         break;
            //     case 'Cancelled':
            //         $output['Cancelled'] = $stat->StatusCount;
            //         break;
            //     default:
            //         break;
            // }
        }
        // dd($output);
        $output = array_map(function ($arr) {
            return (int) $arr;
        }, $output);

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

    public function GetRate($data)
    {
        // [
        //     '3WW877', 'KE', 'in', 'ExpSaver',
        //     'Export', 20, 300, 'USD', 'Cost', 'Prepaid'
        // ]
        $values = array_values($data);
        $response = [];

        if($data['chg_type'] == 'Revenue'){
            return DB::select("Select * from dbo.[Get_FITExpressRateTabular] (?,?,?,?,?,?,?,?,?,?)", $values);
        }

        switch ($data['provider']) {
            case 'FED':
                $response = DB::select("Select * from dbo.[Get_FEDRate] (?,?,?,?,?,?,?,?,?,?)", $values);
                break;
            case 'ARA':
                $response = DB::select("Select * from dbo.[Get_FEDRate] (?,?,?,?,?,?,?,?,?,?)", $values);
                break;
            default:
                $response = [];
                break;
        }

        return $response;
    }
}
