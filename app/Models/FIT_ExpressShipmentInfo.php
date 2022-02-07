<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FIT_ExpressShipmentInfo extends Model
{
    use HasFactory;

    protected $table = "FIT_ExpressShipmentInfo";

    protected $guarded = [];

    protected $fillable = [
        'UPSShipmentNo',
        'UPSTrackingNo',
        'Filename'
    ];

    const CREATED_AT = 'CreatedOn';
    const UPDATED_AT = 'LastModifiedOn';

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

    // payment
    public function payment_detail(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne('App\Models\FIT_ExpressPaymentDetail', 'ExpressShipmentInfoID', 'Id');
    }
}
