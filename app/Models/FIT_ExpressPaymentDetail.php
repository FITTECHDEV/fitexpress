<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FIT_ExpressPaymentDetail extends Model
{
    use HasFactory;
    protected $table = 'FIT_ExpressPaymentDetails';

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'CreatedOn' => 'datetime:Y-m-d H:m:s',
    ];

    const CREATED_AT = 'CreatedOn';
    const UPDATED_AT = 'LastModifiedOn';

    protected $guarded = [];

    // shipment
    public function fit_express_shipment_info(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(FIT_ExpressShipmentInfo::class, 'ExpressShipmentInfoID', 'Id');
    }

}
