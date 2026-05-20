<?php
// app/Http/Controllers/TcraSnapshotController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TcraSnapshotService;
use App\Services\TcraAuthenticationService;
use Illuminate\Support\Facades\Log;
use Exception;

class TcraSnapshotController extends Controller
{
    private $snapshotService;
    private $authService;

    public function __construct(
       // TcraSnapshotService $snapshotService,
        TcraAuthenticationService $authService
    ) {
        //$this->snapshotService = $snapshotService;
        $this->authService = $authService;
    }

    public function handleSnapshot(Request $request)
    {
        try {
            Log::info('TCRA Snapshot: Request received', [
                'headers' => [
                    'signature' => $request->header('signature'),
                    'integration-id' => $request->header('integration-id'),
                    'token-id' => $request->header('token-id'),
                ],
                'body' => $request->all()
            ]);

            // Validate TCRA's request
            $validated = $request->validate([
                'snapshotDate' => 'required|date_format:Y-m-d',
                'operatorCode' => 'required|string'
            ]);

            // Optional: Verify TCRA's signature on their request
            $this->verifyTcraSignature($request);

            // Generate snapshot data
            $responseData = $this->snapshotService->generateSnapshot(
                $validated['snapshotDate'],
                $validated['operatorCode']
            );

            // Sign our response
            $responseJson = $this->authService->canonicalJson($responseData);
            $signature = $this->authService->signRequest($responseJson);

            Log::info('TCRA Snapshot: Response sent', [
                'date' => $validated['snapshotDate'],
                'event_count' => count($responseData['eventsList'] ?? []),
                'signature' => $signature
            ]);

            // Return signed response
           return response($responseJson, 200)
    ->header('Content-Type', 'application/json')
    ->header('signature', $signature)
    ->header('integration-id', config('services.tcra.integration_id'))
    ->header('token-id', config('services.tcra.token_id'));

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('TCRA Snapshot: Validation failed', [
                'errors' => $e->errors()
            ]);

            return response()->json([
                'error' => 'Invalid request',
                'details' => $e->errors()
            ], 400);

        } catch (Exception $e) {
            Log::error('TCRA Snapshot: Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'Internal server error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    private function verifyTcraSignature(Request $request): void
    {
        $receivedSignature = $request->header('signature');

        if (!$receivedSignature) {
            Log::warning('TCRA Snapshot: No signature in request');
            // Optionally throw exception if signature is required
            // throw new Exception('Missing signature header');
            return;
        }

        // Get request body
        $requestBody = $request->getContent();

        // Generate expected signature (TCRA signs with their private key, we verify with their public key)
        // For now, we'll skip verification since we don't have TCRA's public key
        // When admin provides TCRA's public cert, implement verification here

        Log::info('TCRA Snapshot: Signature received (verification not implemented yet)', [
            'signature' => $receivedSignature
        ]);
    }
}
