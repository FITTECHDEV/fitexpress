<?php

use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ShipmentController;
use App\Models\FIT_ExpressDocument;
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
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Request;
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
Route::get('/test/', function(Request $request){
    dd(public_path('documents'));
    exit();
    $this->validate($request, [
        'filenames' => 'required',
        'filenames.*' => 'required'
    ]);

    $files = [];
    if($request->hasfile('filenames'))
    {
        foreach($request->file('filenames') as $file)
        {
            $name = time().rand(1,100).'.'.$file->extension();
            $file->move(public_path('documents'), $name);  
            $files[] = $name;  
        }
    }

    $file= new FIT_ExpressDocument();
    $file->filenames = $files;
    $file->save();

    return back()->with('success', 'Data Your files has been successfully added');
});

// Route::get('/resources/{filename}', function($filename){
//     // $path = public_path() . '/images/' . $filename;
//     // if(!File::exists($path)) {
//     //     return response()->json(['message' => 'Image not found.'], 404);
//     // }

//     // $file = File::get($path);
//     // $type = File::mimeType($path);

//     // $response = Response::make($file, 200);
//     // $response->header("Content-Type", $type);

//     // return $response;
// });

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

    // Route::get('log-viewer', [\Rap2hpoutre\LaravelLogViewer\LogViewerController::class, 'index']);
});
