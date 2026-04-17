<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DukqaAuthController extends Controller
{
    /**
     * Generate a temporary single-use token for integration (documents, quotes, booking, etc.)
     */
    public function generateToken(Request $request)
    {
        $requestId = uniqid('auth_');

        Log::info("=== INTEGRATION TOKEN GENERATION REQUEST ===", [
            'request_id' => $requestId,
        ]);

        // Verify master key using the new standardized config
        $masterKey = $request->header('X-Master-Key') ?? $request->input('master_key');

        Log::info("Master key - Received from request", [
            'received' => $masterKey,
            'headers'  => $request->header('X-Master-Key'),
            'input'    => $request->input('master_key'),
        ]);

        Log::info("Master key - Expected from config", [
            'expected'  => config('services.integration.master_key'),
            'env_value' => env('INTEGRATION_MASTER_KEY'),
        ]);

        if (!$masterKey || $masterKey !== config('services.integration.master_key')) {
            Log::warning("Invalid or missing master key", ['request_id' => $requestId]);

            return response()->json([
                'success' => false,
                'message' => 'Unauthorized - Invalid or missing master key'
            ], 401);
        }

        // Generate token with configurable prefix (default: temp_)
        $tokenPrefix = config('services.integration.token_prefix', 'temp_');
        $token = $tokenPrefix . Str::random(40);

        // Expiration time (configurable)
        $expiresAt = now()->addMinutes(config('services.integration.token_lifetime_minutes', 3));

        $uuid = (string) Str::uuid();

        // Store token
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
            'token_prefix' => $tokenPrefix,
        ]);

        return response()->json([
            'success'            => true,
            'token'              => $token,
            'expires_at'         => $expiresAt->toIso8601String(),
            'expires_in_seconds' => $expiresAt->diffInSeconds(now()),
        ], 200);
    }
}


// public function generateToken(Request $request)
// {
//     $requestId = uniqid('auth_');

//     Log::info("=== INTEGRATION TOKEN GENERATION REQUEST ===", ['request_id' => $requestId]);

//     $masterKey = $request->header('X-Master-Key') ?? $request->input('master_key');

//     if (!$masterKey || $masterKey !== config('services.integration.master_key')) {
//         Log::warning("Invalid or missing master key", ['request_id' => $requestId]);
//         return response()->json([
//             'success' => false,
//             'message' => 'Unauthorized - Invalid or missing master key'
//         ], 401);
//     }

//     // Generate token (no DB insert for testing)
//     $token = config('services.integration.token_prefix', 'temp_') . Str::random(40);

//     $expiresAt = now()->addMinutes(config('services.integration.token_lifetime_minutes', 3));

//     Log::info("Token generated successfully (DB skipped for testing)", [
//         'request_id' => $requestId,
//         'token'      => $token,
//         'expires_at' => $expiresAt->toDateTimeString(),
//     ]);

//     return response()->json([
//         'success'            => true,
//         'token'              => $token,
//         'expires_at'         => $expiresAt->toIso8601String(),
//         'expires_in_seconds' => $expiresAt->diffInSeconds(now()),
//         'note'               => 'Token generated without saving to database (test mode)'
//     ], 200);
// }

