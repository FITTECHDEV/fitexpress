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

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/invoice/{id}', function ($id) {
    $shipment = FIT_ExpressShipmentInfo::where('Id', $id)->first();
    $product = FIT_ExpressProductDetail::where('ExpressShipmentInfoID', $id)->first();
    $payment = FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', $id)->first();
    $shipTo = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $id)
            ->where('PartyType', 'shipFrom')->pluck('Country');
    $shipFrom = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $id)
            ->where('PartyType', 'shipFrom')->pluck('CompanyName');


    return view('invoice.index', compact('shipment', 'product', 'payment', 'shipTo', 'shipFrom'));

})->middleware('auth')->name('shipment.invoice');

Route::get('/pdf/master',function()
{
//     // dd(auth()->User()->userProfile->UPSPassCode);
//     try {
//         //code...
//         $upsLoginPassword = Crypt::decryptString(auth()->User()->userProfile->UPSPassCode);
// // dd(auth()->User()->userProfile->UPSLoginID, $upsLoginPassword);
//     } catch (\Throwable $th) {
//         dd($th);
//     }

    // $data = [
    //     'title' => 'Welcome to Tutsmake.com',
    //     'date' => date('m/d/Y')
    // ];

    // $pdf = PDF::loadView('testPDF', $data);

    // return Response::download('pdfview.pdf');
});

Auth::routes();

Route::get('/', [App\Http\Controllers\ShipmentController::class, 'index'])->name('home');
Route::get('/profile', [App\Http\Controllers\UserController::class, 'profile'])->name('profile');
Route::get('getShipper', [App\Http\Controllers\ShipmentController::class, 'getShipper'])->name('getShipper');
Route::post('shipment/processShipment', [App\Http\Controllers\ShipmentController::class, 'processShipment'])->name('processShipment');
Route::resource('shipment', App\Http\Controllers\ShipmentController::class);
Route::get('/get-province-state', [App\Http\Controllers\ShipmentController::class, 'getProvinceState'])->name('shipment.getProvinceState');
Route::get('get-ups-contracts', [App\Http\Controllers\ShipmentController::class, 'getUpsContracts'])->name('shipment.getUpsContracts');

// send mail
Route::get('/shipment/send-shipper-mail/{id}', [ShipmentController::class,'sendShipperMail']);
// send whatsapp

// Route::post('fetch/province/state', [App\Http\Controllers\ShipmentController::class, 'getProvinceState'])->name('getProvinceState');
Route::get('/calculator', function(){
     $countries = DB::select(
        'SET NOCOUNT ON;
        Declare  @Filter as Varchar(50)
        Exec sp_CountryList @Filter = ?',
        ['']
    );
    return view('shipment.calculator', compact('countries'));
})->middleware('auth')->name('calculator');

Route::get('/country/list', function(){
return DB::select('SET NOCOUNT ON;
    Declare  @Filter as Varchar(50)
    Exec sp_CountryList @Filter = ?', ['']);
})->middleware('auth');

Route::resource('settings', SettingsController::class);
