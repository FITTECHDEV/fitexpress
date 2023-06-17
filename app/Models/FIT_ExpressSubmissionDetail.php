<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FIT_ExpressSubmissionDetail extends Model
{
    use HasFactory;

    protected $table = "FIT_ExpressSubmissionDetails";

    protected $key = 'Id';
    protected $keyType = 'string';

    protected $fillable = [
        "Id",
        "ExpressShipmentInfoID",
        "Shipper",
        "Consignee",
        "Origin",
        "Destination",
        "Revenue",
        "Cost",
        "ReferenceNo",
        "FileRespondSend",
        "FileRespondReceived",
        "AddChargeRespond",
        "DocumentRespond",
        "SubmissionStatus",
        "CreatedBy",
        "LastModifiedBy",
        "CreatedOn",
        "LastModifiedOn",
        "DeletedOn",
        "DeletedBy",
    ];

    protected $guarded = [];

    const CREATED_AT = 'CreatedOn';
    const UPDATED_AT = 'LastModifiedOn';
    const DELETED_AT = 'DeletedOn';
}
