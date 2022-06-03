<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Laravel\Scout\Searchable;

class Surcharge extends Model
{
    use HasFactory, Searchable;

    public function surchargeCheck($countryCode, $zipCode, $criteria)
    {

        // $countryCodes = [
        //     'AR',
        //     'AT',
        //     'AU',
        //     'BR',
        //     'BY',
        //     'CH',
        //     'CN',
        //     'CR',
        //     'CZ',
        //     'DE',
        //     'DK',
        //     'ES',
        //     'FI',
        //     'FR',
        //     'GE',
        //     'GR',
        //     'GT',
        //     'HR',
        //     'HU',
        //     'ID',
        //     'IN',
        //     'IT',
        //     'JP',
        //     'KZ',
        //     'LK',
        //     'MX',
        //     'MY',
        //     'NL',
        //     'NO',
        //     'NP',
        //     'NZ',
        //     'OM',
        //     'PH',
        //     'PL',
        //     'PR',
        //     'PT',
        //     'QA',
        //     'RU',
        //     'SE',
        //     'SM',
        //     'TH',
        //     'TJ',
        //     'TR',
        //     'TW',
        //     'UA',
        //     'US',
        //     'VN',
        //     'ZA'
        // ];

        // $found = in_array($countryCode, $countryCodes);

        $results = [
            "surcharge" => false,
            "type" => null,
            "remark" => "Surcharge Not Applicable."
        ];

        // if ($found) {
        $feedback = ZipCode::where($criteria, $zipCode)
        ->where('CountryCode',$countryCode)
            ->select('DestinationType as type')
            ->first();
        if ($feedback) {
            $results = [
                "surcharge" => true,
                "type" => $feedback->type,
                "remark" => "Surcharge Applicable."
            ];
        }

        // }

        return ($results);



        // $surcharge_data = DB::select(
        //     'SET NOCOUNT ON;
        //     Declare @CountryCode as Varchar(2),
        //     @ZipCode as Varchar(10),
        //     @SurchargeCheck as bit,
        //     @SurchargeType as Varchar(5),
        //     @Remark as Varchar(100)
        //         Exec [dbo].[sp_SurchargeCheck]
        //     @CountryCode = ?,
        //     @ZipCode = ?,
        //     @SurchargeCheck = @SurchargeCheck  OUTPUT,
        //     @SurchargeType = @SurchargeType  OUTPUT,
        //     @Remark = @Remark  OUTPUT
        //     Select @SurchargeCheck as surcharge, @SurchargeType as type, @Remark as remark',
        //     [$countryCode, $zipCode]
        // );

        // return $surcharge_data[0];
    }
}
