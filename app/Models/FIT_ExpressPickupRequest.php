<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FIT_ExpressPickupRequest extends Model
{
    protected $table = 'FIT_ExpressPickupRequest';
    protected $primaryKey = 'Id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'Id', // Add Id to fillable
        'PickupRequestNo', 'OfficeCode', 'OfficeID', 'PartyType', 'UPSID', 'CustomerID', 'CustomerCode',
        'CompanyName', 'AttentionName', 'AddressLine1', 'AddressLine2', 'City', 'Province', 'ProvinceCode',
        'ProvinceID', 'PinCode', 'Country', 'CountryCode', 'CountryID', 'ContactPerson', 'ContactPhoneNoCode',
        'ContactPhoneNo', 'ContractEmailID', 'ShipmentInstruction', 'Status', 'ExpressShipmentInfoID',
        'ShipmentNo', 'TotalPackage', 'PackageType', 'IsActive', 'IsDeleted', 'CreatedBy', 'CreatedOn',
        'LastModifiedBy', 'LastModifiedOn', 'CancelledBy', 'CancelledOn', 'CancelledReason', 'CancelledRemark'
    ];

    protected $casts = [
        'Id' => 'string',
        'OfficeID' => 'string',
        'UPSID' => 'string',
        'CustomerID' => 'string',
        'ProvinceID' => 'string',
        'CountryID' => 'string',
        'ExpressShipmentInfoID' => 'string',
        'CancelledReason' => 'string',
        'CreatedOn' => 'datetime',
        'LastModifiedOn' => 'datetime',
        'CancelledOn' => 'datetime',
        'IsActive' => 'boolean',
        'IsDeleted' => 'boolean'
    ];

    public $timestamps = false;

    public function getCreatedAtAttribute()
    {
        return $this->CreatedOn;
    }

    public function getUpdatedAtAttribute()
    {
        return $this->LastModifiedOn;
    }

    public function allocation()
    {
        return $this->hasOne(FIT_ExpressPickupAllocation::class, 'PickupRequestID', 'Id');
    }
}
