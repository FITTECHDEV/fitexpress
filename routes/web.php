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

// send mail
Route::get('/shipment/send-shipper-mail/{id}', [ShipmentController::class, 'sendShipperMail']);
Route::get('/test/{id}', function($id){
    // return '<img src="data:html,PCFET0NUWVBFIEhUTUwgUFVCTElDICItLy9JRVRGLy9EVEQgSFRNTCAzLjIvL0VOIj4KPGh0bWw+PGhlYWQ+PHRpdGxlPgpWaWV3L1ByaW50IExhYmVsPC90aXRsZT48bWV0YSBjaGFyc2V0PSJVVEYtOCI+PC9oZWFkPjxzdHlsZT4KICAgIC5zbWFsbF90ZXh0IHtmb250LXNpemU6IDgwJTt9CiAgICAubGFyZ2VfdGV4dCB7Zm9udC1zaXplOiAxMTUlO30KPC9zdHlsZT4KPGJvZHkgYmdjb2xvcj0iI0ZGRkZGRiI+CjxkaXYgY2xhc3M9Imluc3RydWN0aW9ucy1kaXYiPgo8dGFibGUgY2xhc3M9Imluc3RydWN0aW9ucy10YWJsZSIgbmFtZWJvcmRlcj0iMCIgY2VsbHBhZGRpbmc9IjAiIGNlbGxzcGFjaW5nPSIwIiB3aWR0aD0iNjAwIj48dHI+Cjx0ZCBoZWlnaHQ9IjM1MCIgYWxpZ249ImxlZnQiIHZhbGlnbj0idG9wIj4KPEIgY2xhc3M9ImxhcmdlX3RleHQiPlZpZXcvUHJpbnQgTGFiZWw8L0I+CiZuYnNwOzxicj4KJm5ic3A7PGJyPgo8b2wgY2xhc3M9InNtYWxsX3RleHQiPiA8bGk+PGI+UHJpbnQgdGhlIGxhYmVsOjwvYj4gJm5ic3A7ClNlbGVjdCBQcmludCBmcm9tIHRoZSBGaWxlIG1lbnUgaW4gdGhpcyBicm93c2VyIHdpbmRvdyB0byBwcmludCB0aGUgbGFiZWwgYmVsb3cuPGJyPjxicj48bGk+PGI+CkN1c3RvbXMgSW52b2ljZSA8L2I+ICZuYnNwOwotIDMgY29waWVzIG9mIGEgY29tcGxldGVkIGN1c3RvbXMgaW52b2ljZSBhcmUgcmVxdWlyZWQgZm9yIHNoaXBtZW50cyB3aXRoIGEgY29tbWVyY2lhbCB2YWx1ZSBiZWluZyBzaGlwcGVkIHRvL2Zyb20gbm9uLUVVIGNvdW50cmllcy4gIFBsZWFzZSBpbnN1cmUgdGhlIGN1c3RvbXMgaW52b2ljZSBjb250YWlucyBhZGRyZXNzIGluZm9ybWF0aW9uLCBwcm9kdWN0IGRldGFpbCAtIGluY2x1ZGluZyB2YWx1ZSwgc2hpcG1lbnQgZGF0ZSBhbmQgeW91ciBzaWduYXR1cmUuPGJyPjxicj48bGk+PGI+CkZvbGQgdGhlIHByaW50ZWQgbGFiZWwgYXQgdGhlIGRvdHRlZCBsaW5lLjwvYj4gJm5ic3A7ClBsYWNlIHRoZSBsYWJlbCBpbiBhIFVQUyBTaGlwcGluZyBQb3VjaC4gSWYgeW91IGRvIG5vdCBoYXZlIGEgcG91Y2gsIGFmZml4IHRoZSBmb2xkZWQgbGFiZWwgdXNpbmcgY2xlYXIgcGxhc3RpYyBzaGlwcGluZyB0YXBlIG92ZXIgdGhlIGVudGlyZSBsYWJlbC48YnI+PGJyPjxsaT48Yj5QaWNrdXAgYW5kIERyb3Atb2ZmPC9iPjx1bD48bGk+RGFpbHkgUGlja3VwIGN1c3RvbWVyczogSGF2ZSB5b3VyIHNoaXBtZW50KHMpIHJlYWR5IGZvciB0aGUgZHJpdmVyIGFzIHVzdWFsLiAgIDxsaT5UbyBTY2hlZHVsZSBhIFBpY2t1cCBvciB0byBmaW5kIGEgZHJvcC1vZmYgbG9jYXRpb24sIHNlbGVjdCB0aGUgUGlja3VwIG9yIERyb3Atb2ZmIGljb24gZnJvbSB0aGUgdG9vbCBiYXIuIDwvdWw+PGJyPjxsaT5UbyBhY2tub3dsZWRnZSB5b3VyIGFjY2VwdGFuY2Ugb2YgdGhlIG9yaWdpbmFsIGxhbmd1YWdlIG9mIHRoZSBhZ3JlZW1lbnQgd2l0aCBVUFMgYXMgc3RhdGVkIG9uIHRoZSBjb25maXJtIHBheW1lbnQgcGFnZSwgYW5kIHRvIGF1dGhvcml6ZSBVUFMgdG8gYWN0IGFzIGZvcndhcmRpbmcgYWdlbnQgZm9yIGV4cG9ydCBjb250cm9sIGFuZCBjdXN0b20gcHVycG9zZXMsIDxiPnNpZ24gYW5kIGRhdGUgaGVyZTo8L2I+Cjwvb2w+CjwvdGQ+Cgo8L3RyPgo8L3RhYmxlPjx0YWJsZSBib3JkZXI9IjEiIGNlbGxwYWRkaW5nPSIyIiBjZWxsc3BhY2luZz0iMCIgd2lkdGg9IjU2NCI+Cjx0cj4KPHRkIGFsaWduPSJsZWZ0IiB2YWxpZ249Im1pZGRsZSIgd2lkdGg9IjQyMyI+PGIgY2xhc3M9InNtYWxsX3RleHQiPiZuYnNwO1NoaXBwZXIncyBTaWduYXR1cmUmbmJzcDs8L2I+CjwvdGQ+Cjx0ZCBhbGlnbj0ibGVmdCIgdmFsaWduPSJtaWRkbGUiPjxiIGNsYXNzPSJzbWFsbF90ZXh0Ij4mbmJzcDtEYXRlIG9mIFNoaXBtZW50Jm5ic3A7PC9iPgo8L3RkPgo8L3RyPgo8dHI+Cjx0ZCBhbGlnbj0ibGVmdCIgaGVpZ2h0PSIyMCI+Jm5ic3A7PGJyPgo8L3RkPgo8dGQgYWxpZ249ImxlZnQiIGhlaWdodD0iMjAiPiZuYnNwOzxicj4KPC90ZD4KPC90cj4KPC90YWJsZT4KPHRhYmxlIGJvcmRlcj0iMCIgY2VsbHBhZGRpbmc9IjAiIGNlbGxzcGFjaW5nPSIwIiB3aWR0aD0iNjAwIj4KPHRyPgo8dGQgY2xhc3M9InNtYWxsX3RleHQiIGFsaWduPSJsZWZ0IiB2YWxpZ249InRvcCI+CiZuYnNwOyZuYnNwOyZuYnNwOwo8YSBuYW1lPSJmb2xkSGVyZSI+Rk9MRCBIRVJFPC9hPjwvdGQ+CjwvdHI+Cjx0cj4KPHRkIGFsaWduPSJsZWZ0IiB2YWxpZ249InRvcCI+PGhyPgo8L3RkPgo8L3RyPgo8L3RhYmxlPgoKPHRhYmxlPgo8dHI+Cjx0ZCBoZWlnaHQ9IjEwIj4mbmJzcDsKPC90ZD4KPC90cj4KPC90YWJsZT4KCjwvZGl2Pgo8dGFibGUgYm9yZGVyPSIwIiBjZWxscGFkZGluZz0iMCIgY2VsbHNwYWNpbmc9IjAiIHdpZHRoPSI2NTAiID48dHI+Cjx0ZCBhbGlnbj0ibGVmdCIgdmFsaWduPSJ0b3AiPgo8SU1HIFNSQz0iLi9sYWJlbDFaOVczNzZGMDQwNzEwNjU5OC5naWYiIGhlaWdodD0iMzkyIiB3aWR0aD0iNjUxIj4KPC90ZD4KPC90cj48L3RhYmxlPgo8L2JvZHk+CjwvaHRtbD4K"/>';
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

Route::get('test',  [App\Http\Controllers\FITExpressDocumentController::class, 'uploadLocalFilesAzure']);
Route::get('/azure/{subDir}/{fileName}', function ($subDir, $fileName) {

    $remoteFilePath = 'KE-UPS/'.$subDir.'/'.$fileName;
    $disk = Storage::disk('azure');

    if (!$disk->exists($remoteFilePath))
    {
            abort(404);
    }

    return $disk->download($remoteFilePath, $fileName,['Content-Type' => 'blob']);

})->middleware('auth');
