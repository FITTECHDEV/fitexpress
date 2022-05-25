<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ZipCode extends Model
{
    use HasFactory;

    public function validation($countryCode)
    {
        $booking_data = DB::select(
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

        return $booking_data[0];
    }
}
