<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FIT_ExpressDocument extends Model
{
    use HasFactory;

    protected $table = 'FIT_ExpressDocument';

    protected $guarded = [];

    const CREATED_AT = 'CreatedOn';
    const UPDATED_AT = 'LastModifiedOn';
    const DELETED_AT = 'DeletedOn';


    // belongs to one shipment
    public function shipment()
    {
        return $this->belongsTo(FIT_ExpressShipmentInfo::class,'ExpressShipmentInfoID', 'Id');
    }
}
