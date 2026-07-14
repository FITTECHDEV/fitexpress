<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\Mobile\Auth\MobileAuthController;
use App\Http\Controllers\API\Mobile\RatesController;
use App\Http\Controllers\API\Mobile\AppConfigController;
use App\Http\Controllers\API\SCMAPIController;
use App\Http\Controllers\SCMController;
use App\Http\Controllers\TrackingDataController;
use App\Http\Controllers\DukqaDocumentController;
use App\Http\Controllers\DukqaAuthController;
use App\Http\Controllers\WhatsAppWebhookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::post('login', [AuthController::class, 'login']);


// Route::group(['middleware' => 'api'], function () {
Route::post('confirm/shipment', [SCMAPIController::class, 'ConfirmShipment']);
Route::post('ups_weight_details_update', [SCMAPIController::class, 'SCMWeightDetailsUpdate']);
Route::post('add-update', [SCMAPIController::class, 'AddOrUpdateProduct']);

// });

Route::group(['prefix' => 'mobile'], function () {
    Route::post('auth/login', [MobileAuthController::class, 'login']);
    Route::post('auth/register', [MobileAuthController::class, 'register']);
    Route::post('get-rates', [RatesController::class, 'getCharges']);
    Route::post('config', [AppConfigController::class, 'getConfigs']);
});

// Route::get('/tracking-data', [TrackingDataController::class, 'getDataByTrackingOrShipmentNo']);

Route::get('/tracking-data/{trackingOrShipmentNo}', [TrackingDataController::class, 'getDataByTrackingOrShipmentNo']);

// Route::post('/shipment-tracking', [TrackingDataController::class, 'getResults']);

// Route::middleware(['cors'])->group(function () {
    // Route::post('/shipment-tracking', [TrackingDataController::class, 'getResults']);
    Route::get('/shipment-tracking/{trackType}/{trackNo}', [TrackingDataController::class, 'getResults']);

// });

Route::get('/milestone/{shipmentNo}', [SCMController::class, 'getMilestone']);
Route::get('/chargecodes', [SCMController::class, 'getChargeCodes']);
Route::get('/legalentities', [SCMController::class, 'getLegalEntities'])->name('legalentities.index');
Route::get('/chargecode-based-on', [SCMController::class, 'getChargecodeBasedOn']);
Route::get('/uom', [SCMController::class, 'getUOMOptions']);
Route::get('/currencies', [SCMController::class, 'getCurrencyOptions']);
Route::get('/currencies', [SCMController::class, 'getCurrencies']);
Route::get('/exchange-rate', [SCMController::class, 'getExchangeRate']);
Route::post('/add-manual-charge', [SCMController::class, 'addManualCharge'])->name('addManualCharge');
Route::post('/saveShipmentInfo', [SCMController::class, 'saveShipmentInfo'])->name('api.saveShipmentInfo');
Route::post('/update-contract-charge', [SCMController::class, 'updateContractCharge'])->name('api.updateContractCharge');

// Route::prefix('dukqa')->group(function () {
//     // Step 1: Generate token
//     Route::post('/auth/token', [DukqaAuthController::class, 'generateToken']);

//     // Step 2: Upload documents
//     Route::post('/documents/upload', [DukqaDocumentController::class, 'receiveDocuments']);
// });

// Route::post('/dukqa/quote-charges', [DukqaDocumentController::class, 'receiveQuoteCharges']);

// Route::get('/dukqa/documents', [DukqaDocumentController::class, 'getDocuments']);
// Route::post('/dukqa/booking', [DukqaDocumentController::class, 'importBooking']);

// Route::post('/rates/store', [SCMController::class, 'store'])->name('rates.store');

// Old dukqa endpoints (backward compatibility)
Route::prefix('dukqa')->group(function () {
    Route::post('/auth/token', [DukqaAuthController::class, 'generateToken']);
    Route::post('/documents/upload', [DukqaDocumentController::class, 'receiveDocuments']);
    Route::get('/documents', [DukqaDocumentController::class, 'getDocuments']);
    Route::post('/quote-charges', [DukqaDocumentController::class, 'receiveQuoteCharges']);
    Route::post('/booking', [DukqaDocumentController::class, 'importBooking']);
});

// // NEW v1 Endpoints (Clean version)
// Route::prefix('v1')->group(function () {

//     Route::post('/Auth_token', [DukqaAuthController::class, 'generateToken']);

//     Route::post('/Shipment', [DukqaDocumentController::class, 'receiveDocuments']);

//     // This is the problematic one - make sure it's GET and exact name
//     Route::get('/CorrespondenceOut', [DukqaDocumentController::class, 'getDocuments']);

//     Route::post('/GetQuote', [DukqaDocumentController::class, 'receiveQuoteCharges']);

//     Route::post('/CorrespondenceIn', [DukqaDocumentController::class, 'importBooking']);
// });


// TEMP TEST ROUTE - Remove later
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'Test route is working',
        'server_time' => now()->toDateTimeString(),
        'php_version' => phpversion()
    ]);
});
 // Important for Twilio
