<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustCountry extends Model
{
    // Define the table name if it does not match the model name convention
    protected $table = 'Cust_Country';

    // Disable timestamps if your table does not have them
    public $timestamps = false;
}
