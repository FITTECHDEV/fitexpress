<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SCMAPI extends Model
{
    use HasFactory;

    protected $primaryKey = 'ID';

    protected $table = 'FIT_ShipmentWeight';

    protected $fillable = ['Name','FilePath'];
    protected $guarded = [];

    const CREATED_AT = 'CreatedOn';
    const UPDATED_AT = 'LastModifiedOn';
    const DELETED_AT = 'DeletedOn';

}
