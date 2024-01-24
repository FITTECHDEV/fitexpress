<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrackingData extends Model
{
    use HasFactory;

    protected $table = "FIT_ExpressTracking";

    protected $guarded = [];

    const CREATED_AT = 'CreatedOn';
    const UPDATED_AT = 'LastModifiedOn';
    const DELETED_AT = 'DeletedOn';

    protected $casts = [
        'CreatedOn' => 'datetime:Y-m-d H:m:s',
    ];

}
