<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FIT_ExpressDocument extends Model
{
    use HasFactory;

    protected $table = 'FIT_ExpressDocument';

    protected $key = 'Id';

    protected $guarded = [];

    const CREATED_AT = 'CreatedOn';
    const UPDATED_AT = 'LastModifiedOn';
    const DELETED_AT = 'DeletedOn';

    protected $fillable = [
        'ExpressShipmentInfoID',
        'DocumentType',
        'Name',
        'IsVisible',
        'IsPrinted',
        'PrintedOn',
        'FilePath',
        'DocumentStatus',
        'CreatedBy',
        'CreatedOn',
        'LastModifiedBy',
        'LastModifiedOn',
        'IsDeleted',
        'RowVersion',
        'UploadedOn',
        'ExpressProductDetailsId',
    ];


    // belongs to one shipment
    public function shipment()
    {
        return $this->belongsTo(FIT_ExpressShipmentInfo::class, 'ExpressShipmentInfoID', 'Id');
    }
}
