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
use Illuminate\Http\Request;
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
Route::get('/tracking/{tracking_number}',[ShipmentController::class, 'track'] )->middleware('auth');

// send mail
Route::get('/shipment/send-shipper-mail/{id}', [ShipmentController::class, 'sendShipperMail']);
Route::get('/test/{id}', function($id){
    abort(404);
    $shipment = FIT_ExpressShipmentInfo::where('Id', $id)->first();
    $product = FIT_ExpressProductDetail::where('ExpressShipmentInfoID', $id)->first();

    $payment = FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', $id)->first();

    $rcpt = '';
    // update the receipt no columnt
    if ($payment->ReceiptNo == '') {
        $pay = new FIT_ExpressPaymentDetail();
        $rcpt = $pay->generateReceiptNo();
        // generate invoice / receipt no
      FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', $id)->update([
            'ReceiptNo' => $rcpt
        ]);
    }else{
       $rcpt = $payment->ReceiptNo;
    }
    $payment = FIT_ExpressPaymentDetail::where('ExpressShipmentInfoID', $id)->first();

    $shipTo = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $id)
            ->where('PartyType', 'shipTo')->pluck('Country');

    $shipFrom = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $id)
            ->where('PartyType', 'shipFrom')->select('ShipFromAttentionName','CompanyName')->first();

    $shipmentAccNo = Auth::user()->userProfile->ShippingAccount;

    // append the logo
    $path = public_path().'/images/freight-in-time-logo-Edit.png';
    $type = pathinfo($path, PATHINFO_EXTENSION);
    $data = file_get_contents($path);
    $logo = 'data:image/' . $type . ';base64,' . base64_encode($data);

    // pdf
    $content = view('invoice',['logo'=>$logo,'shipment' =>$shipment, 'shipmentNo'=>$shipmentAccNo, 'product' => $product,
    'payment' => $payment, 'shipTo' => $shipTo, 'shipFrom' => $shipFrom])->render();


            $html2pdf = new \Spipu\Html2Pdf\Html2Pdf('L', 'A5', 'en');
            $html2pdf->setDefaultFont('arial');
            // $html2pdf->setModeDebug();
            $html2pdf->writeHTML($content);
            // save to invoice folder i
          return  $html2pdf->Output();


});
// Route::get('/resources/{filename}', function($filename){
//     // $path = public_path() . '/images/' . $filename;
//     // if(!File::exists($path)) {
//     //     return response()->json(['message' => 'Image not found.'], 404);
//     // }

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

// Route::get('test',  [App\Http\Controllers\FITExpressDocumentController::class, 'uploadLocalFilesAzure']);
Route::get('/azure/{subDir}/{fileName}', function ($subDir, $fileName) {

    $remoteFilePath = 'KE-UPS/'.$subDir.'/'.$fileName;
    $disk = Storage::disk('azure');

    if (!$disk->exists($remoteFilePath))
    {
            abort(404);
    }
    
    $remoteUrl = $disk->url($remoteFilePath);

    if ($subDir != 'Others') {
        return Response::make(file_get_contents($remoteUrl), 200, [
            'Content-Type' => ($subDir == 'AWB') ? 'blob' : 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$fileName.'"'
        ]);
    }
    
    return $disk->download($remoteFilePath, $fileName,['Content-Type' => 'blob']);

})->middleware('auth');
