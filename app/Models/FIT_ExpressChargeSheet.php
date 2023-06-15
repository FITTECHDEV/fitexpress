<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FIT_ExpressChargeSheet extends Model
{
    use HasFactory;

    protected $table = 'FIT_ExpressChargeSheet';

    protected $key = 'Id';

    protected $keyType = 'string';

    const CREATED_AT = 'CreatedOn';
    const UPDATED_AT = 'LastModifiedOn';
    const DELETED_AT = 'DeletedOn';


    protected $fillable = [
        'Id',
        'ExpressShipmentInfoID',
        'SCMJobSheetID',
        'ChargeCodeId',
        'ChargSeq',
        'OfficeId',
        'Quantity',
        'UOMId',
        'UOMType',
        'BasedOnId',
        'EstChargeRate',
        'EstChargeCurrencyId',
        'EstChargeAmount',
        'EstChargeDiscountPerc',
        'EstDiscountAmount',
        'BaseCurrencyId',
        'BaseExchRate',
        'EstBaseAmount',
        'BaseAmount',
        'Status',
        'BillingDocumentHeaderId',
        'IsRevenue',
        'Remarks',
        'IsDeleted',
        'CreatedBy',
        'CreatedOn',
        'LastModifiedBy',
        'LastModifiedOn',
        'RowVersion',
        'Description',
    ];
}
