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

        $pre_ship_code = 'FED' . $y;

        $receiptNo = DB::select("Select  right( '00000' + cast(Isnull(Max(Cast(Right(SI.UPSShipmentNo,5) as numeric(18,0))),0)+1  as varchar(5)),5) as ShipnentNo
                        from FIT_ExpressShipmentInfo SI With (Nolock)
                        Where Len(SI.UPSShipmentNo) = 10 and SI.ShipmentStatus != 'PendingProcessing' and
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
        $output = ['PendingProcessing' => 0, 'Submitted' => 0, 'Delivered' => 0, 'Cancelled' => 0, 'PendingCancel' => 0];

        foreach ($stats as $key => $stat) {
            switch ($stat->ShipmentStatus) {
                case 'PendingProcessing':
                    $output['PendingProcessing'] = $stat->StatusCount;
                    break;
                case 'PendingCancel':
                    $output['PendingCancel'] = $stat->StatusCount;
                    break;
                case 'Submitted':
                    $output['Submitted'] = $stat->StatusCount;
                    break;
                case 'Delivered':
                    $output['Delivered'] = $stat->StatusCount;
                    break;
                case 'Cancelled':
                    $output['Cancelled'] = $stat->StatusCount;
                    break;
                default:
                    break;
            }
        }

        return $output;
    }

}
