<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\Mobile\Auth\MobileAuthController;
use App\Http\Controllers\API\Mobile\RatesController;
use App\Http\Controllers\API\Mobile\AppConfigController;
use App\Http\Controllers\API\SCMAPIController;
use App\Http\Controllers\SCMController;
use App\Http\Controllers\TrackingDataController;
use Illuminate\Http\Request;
use App\Http\Controllers\DukqaDocumentController;
use App\Http\Controllers\DukqaAuthController;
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
Route::post('/shipments/datatable', [SCMController::class, 'datatable'])->name('shipments.datatable');
// ==============================================
// PRODUCTION INTEGRATION API ROUTES
// ==============================================

Route::prefix('integration')->group(function () {

    // Authentication
    Route::post('/auth/token', [DukqaAuthController::class, 'generateToken']);

    // Bookings
    Route::post('/bookings/import', [DukqaDocumentController::class, 'importBooking']);

    // Documents
    Route::post('/documents/upload', [DukqaDocumentController::class, 'receiveDocuments']);
    Route::get('/documents', [DukqaDocumentController::class, 'getDocuments']);

    // Booking Status
    Route::get('/bookings/status', [DukqaDocumentController::class, 'bookingStatus'])
         ->name('integration.booking.status');

    Route::get('/bookings/{booking_no}/details', [DukqaDocumentController::class, 'bookingDetail'])
         ->name('integration.booking.detail');

});

// Optional: Keep old dukqa routes for backward compatibility (UAT + old partners)
Route::prefix('dukqa')->group(function () {
    Route::post('/auth/token', [DukqaAuthController::class, 'generateToken']);
    Route::post('/documents/upload', [DukqaDocumentController::class, 'receiveDocuments']);
    Route::get('/documents', [DukqaDocumentController::class, 'getDocuments']);
    Route::post('/booking', [DukqaDocumentController::class, 'importBooking']);
    Route::get('/bookings/status', [DukqaDocumentController::class, 'bookingStatus']);
});




