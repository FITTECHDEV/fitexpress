<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'CreatedOn' => 'datetime:Y-m-d H:m:s',
    ];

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
}
