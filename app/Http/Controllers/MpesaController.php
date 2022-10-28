<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MpesaController extends Controller
{
    public function processPayment(Request $request)
    {
        
        return response()->json(['status' => true]);
    }
}
