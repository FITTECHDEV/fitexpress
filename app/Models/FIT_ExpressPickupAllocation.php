<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FIT_ExpressPickupAllocation extends Model
{
    protected $table = 'FIT_ExpressPickupAllocation'; // Updated to correct table name
    protected $primaryKey = 'Id';
    public $incrementing = false;
    protected $keyType = 'string';

   protected $fillable = [
    'Id', // Ensure Id is included
    'PickupRequestID', 'AllocatedOn', 'AllocatedTo', 'AllocatedToPhoneNo', 'AllocatedBy',
    'AllocationRemark', 'VehicleNo', 'VehicleType', 'LocationArrival', 'LocationDeparture',
    'PickupRemark', 'Status', 'IsActive', 'IsDeleted', 'CreatedBy', 'CreatedOn',
    'LastModifiedBy', 'LastModifiedOn'
];

    protected $casts = [
        'Id' => 'string',
        'PickupRequestID' => 'string',
        'AllocatedOn' => 'datetime',
        'LocationArrival' => 'datetime',
        'LocationDeparture' => 'datetime',
        'CreatedOn' => 'datetime',
        'LastModifiedOn' => 'datetime',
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

    public function pickup()
    {
        return $this->belongsTo(FIT_ExpressPickupRequest::class, 'PickupRequestID', 'Id');
    }
}
