<?php

use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ShipmentController;
use App\Models\FIT_ExpressPartyDetail;
use App\Models\FIT_ExpressPaymentDetail;
use App\Models\FIT_ExpressProductDetail;
use App\Models\FIT_ExpressShipmentInfo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use PhpParser\Node\Expr\PostDec;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

Auth::routes(['register' => false]);

Route::get('/', [App\Http\Controllers\ShipmentController::class, 'index'])->name('home');
Route::get('/home', [App\Http\Controllers\ShipmentController::class, 'index']);
Route::get('/profile', [App\Http\Controllers\UserController::class, 'profile'])->name('profile');
Route::get('getShipper', [App\Http\Controllers\ShipmentController::class, 'getShipper'])->name('getShipper');
Route::post('shipment/processShipment', [App\Http\Controllers\ShipmentController::class, 'processShipment'])->name('processShipment');
Route::resource('shipment', App\Http\Controllers\ShipmentController::class);
Route::get('/get-province-state', [App\Http\Controllers\ShipmentController::class, 'getProvinceState'])->name('shipment.getProvinceState');
Route::get('get-ups-contracts', [App\Http\Controllers\ShipmentController::class, 'getUpsContracts'])->name('shipment.getUpsContracts');

// send mail
Route::get('/shipment/send-shipper-mail/{id}', [ShipmentController::class, 'sendShipperMail']);
Route::get('/test', function(){
    return ' <img src="images/freight-in-time-logo-Edit.png" style="width:160" />';
});
// send whatsapp
Route::group(['middleware' => 'auth'], function () {
    Route::get('/calculator', function () {
        $countries = DB::select('SET NOCOUNT ON; Declare  @Filter as Varchar(50)
            Exec sp_CountryList @Filter = ?', ['']);
        return view('shipment.calculator', compact('countries'));
    })->name('calculator');

    Route::get('/country/list', function () {
        return DB::select('SET NOCOUNT ON; Declare  @Filter as Varchar(50) Exec sp_CountryList @Filter = ?', ['']);
    });

    Route::resource('settings', SettingsController::class);

    Route::get('logs', [\Rap2hpoutre\LaravelLogViewer\LogViewerController::class, 'index']);
});
