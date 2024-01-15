<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FIT_ExpressTracking extends Model
{
    use HasFactory;

    protected $table = "FIT_ExpressTracking";

    protected $guarded = [];

    const CREATED_AT = 'CreatedOn';
    const UPDATED_AT = 'UpdatedOn';
    const DELETED_AT = 'DeletedOn';
}
