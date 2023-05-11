<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FIT_ExpressProductDetail extends Model
{
    use HasFactory;

    protected $table = "FIT_ExpressProductDetails";

    protected $key = 'Id';

    protected $fillable = [
        'IsActive',
        'IsDeleted'
    ];

    protected $guarded = [];

//    protected $primaryKey = 'Id';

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

    // shipment
    public function fit_express_shipment_info()
    {
        return $this->belongsTo(FIT_ExpressShipmentInfo::class, 'ExpressShipmentInfoID', 'Id');
    }

}
