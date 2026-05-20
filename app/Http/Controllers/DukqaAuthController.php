<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DukqaAuthController extends Controller
{
    /**
     * Generate a temporary single-use token for document upload
     */
  public function generateToken(Request $request)
{
    $requestId = uniqid('auth_');

    Log::info("=== DUKQA TOKEN GENERATION REQUEST ===", [
        'request_id' => $requestId,
    ]);

    // Verify master key
    $masterKey = $request->header('X-Master-Key') ?? $request->input('master_key');

    // ← NEW: Diagnostic logs to see exactly what is being compared
    Log::info("Master key - Received from request", [
        'received'   => $masterKey,
        'headers'    => $request->header('X-Master-Key'),  // raw header value
        'input'      => $request->input('master_key'),     // if sent as form/query
    ]);

    Log::info("Master key - Expected from config", [
        'expected'   => config('services.dukqa.master_key'),
        'env_value'  => env('DUKQA_MASTER_KEY'),           // direct env lookup
        'config_raw' => config('services.dukqa'),          // full dukqa config array
    ]);

    if (!$masterKey || $masterKey !== config('services.dukqa.master_key')) {
        Log::warning("Invalid or missing master key", [
            'request_id' => $requestId,
        ]);
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized - Invalid or missing master key'
        ], 401);
    }

    // Generate secure token
    $token = 'dukqa_temp_' . Str::random(40);

    // Expiration time (configurable, default 3 minutes)
    $expiresAt = now()->addMinutes(config('services.dukqa.token_lifetime_minutes', 3));

    // Generate GUID for the id column (uniqueidentifier)
    $uuid = (string) Str::uuid();

    // Insert new token record
    DB::table('API_Integration_tokens')->insert([
        'id'          => $uuid,
        'token'       => $token,
        'is_used'     => false,
        'created_at'  => now(),
        'expires_at'  => $expiresAt,
        'used_at'     => null,
    ]);

    Log::info("Token generated successfully", [
        'request_id'   => $requestId,
        'token_id'     => $uuid,
        'expires_at'   => $expiresAt->toDateTimeString(),
        'token_prefix' => substr($token, 0, 20) . '...',
    ]);

    return response()->json([
        'success'            => true,
        'token'              => $token,
        'expires_at'         => $expiresAt->toIso8601String(),
        'expires_in_seconds' => $expiresAt->diffInSeconds(now()),
    ], 200);
}

}
