<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Laravel\Scout\Searchable;

class ZipCode extends Model
{
    use HasFactory;
    use Searchable;

    protected $table = 'Cust_CountryZipCode';

     /**
     * Get the value used to index the model.
     *
     * @return mixed
     */
    public function getScoutKey()
    {
        return $this->ZIpCode;
    }

    public function validation($countryCode)
    {
        $zipcode_data = DB::select(
            'SET NOCOUNT ON;
            Declare @CountryCode as Varchar(2),
            @Status as Varchar(10),
            @Result as Varchar(100),
            @MinZipCodelength as int,
            @MaxZipCodelength as int
                Exec [dbo].[sp_ZipcodeDetails]
            @CountryCode = ?,
            @Status = @Status  OUTPUT,
            @Result = @Result  OUTPUT,
            @MinZipCodelength = @MinZipCodelength  OUTPUT,
            @MaxZipCodelength = @MaxZipCodelength  OUTPUT
            Select @MinZipCodelength as minLength, @MaxZipCodelength as maxLength',
            [$countryCode]
        );

        return $zipcode_data[0];
    }
}
