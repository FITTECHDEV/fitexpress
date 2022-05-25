<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Surcharge extends Model
{
    use HasFactory;

    public function surchargeCheck($countryCode, $zipCode)
    {
        $surcharge_data = DB::select(
            'SET NOCOUNT ON;
            Declare @CountryCode as Varchar(2),
            @ZipCode as Varchar(10),
            @SurchargeCheck as bit,
            @SurchargeType as Varchar(5),
            @Remark as Varchar(100)
                Exec [dbo].[sp_SurchargeCheck]
            @CountryCode = ?,
            @ZipCode = ?,
            @SurchargeCheck = @SurchargeCheck  OUTPUT,
            @SurchargeType = @SurchargeType  OUTPUT,
            @Remark = @Remark  OUTPUT
            Select @SurchargeCheck as surcharge, @SurchargeType as type, @Remark as remark',
            [$countryCode, $zipCode]
        );

        return $surcharge_data[0];
    }
}
