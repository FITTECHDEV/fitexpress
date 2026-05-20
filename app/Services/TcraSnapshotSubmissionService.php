<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\TcraAuthenticationService;
use Exception;

class TcraSnapshotSubmissionService
{
    private $authService;
    private $baseUrl;
    private $timeout;
    private $verifySsl;
    private $retries;
    private $retryDelay;

    public function __construct(TcraAuthenticationService $authService)
    {
        $this->authService = $authService;
        $this->baseUrl = config('services.tcra.base_url');
        $this->timeout = config('services.tcra.timeout', 60);
        $this->verifySsl = config('services.tcra.verify_ssl', false);
        $this->retries = config('services.tcra.retries', 3);
        $this->retryDelay = config('services.tcra.retry_delay', 500);
    }
    public function submitSnapshot(string $date, string $officeCode = 'AR'): array
    {
        try {
            Log::info('TCRA Snapshot: Starting submission', [
                'date' => $date,
                'office_code' => $officeCode
            ]);

            $spResult = $this->callStoredProcedure($date, $officeCode);

            if ($spResult['status'] !== 'Success') {
                throw new Exception("SP Failed: " . implode(', ', $spResult['remarks']));
            }

            if (empty($spResult['json'])) {
                throw new Exception('No shipments found for the specified date');
            }

            $payload = json_decode($spResult['json'], true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception('Invalid JSON from SP: ' . json_last_error_msg());
            }

            $messageId = $payload[0]['msgInfo']['msgId']
                ?? $payload[0]['msgInfo.msgId']
                ?? 'unknown';

            Log::info('TCRA Snapshot: JSON generated', [
                'message_id' => $messageId,
                'shipment_count' => count($payload[0]['txnInfo'] ?? [])
            ]);

            $tcraPayload = $this->transformToTcraFormat($payload);

            $tcraResponse = $this->sendToTcraWithRetry($tcraPayload, $messageId);

            $this->saveSnapshotResponse($date, $messageId, $tcraResponse, $spResult['json']);

            // ==================== IMPROVED RESPONSE PROCESSING ====================
            $missingMsgIds = $tcraResponse['txnInfo']['missingMsgIds']
                ?? $tcraResponse['missingMsgIds']
                ?? [];

            $missingCount = count($missingMsgIds);

            $logContext = [
                'date'        => $date,
                'message_id'  => $messageId,
                'response_type' => $missingCount > 0 || isset($tcraResponse['txnInfo']) ? 'reconciliation' : 'submission',
                'missing_count' => $missingCount,
            ];

            if ($missingCount > 0) {
                $logContext['missing_msg_ids'] = array_column($missingMsgIds, 'msgId');
                $logContext['status'] = 'some_missing';
                Log::warning('TCRA Snapshot: Some messages are still missing at TCRA', $logContext);
            } else {
                $logContext['status'] = 'success';
                Log::info('TCRA Snapshot: Processed successfully', $logContext);
            }

            // Build return value
            $returnData = [
                'success'        => true,
                'message_id'     => $messageId,
                'response_type'  => $logContext['response_type'],
                'missing_count'  => $missingCount,
                'all_received'   => $missingCount === 0,
                'details'        => $tcraResponse
            ];

            if ($missingCount > 0) {
                $returnData['missing_msg_ids'] = array_column($missingMsgIds, 'msgId');
            }

            return $returnData;
        } catch (Exception $e) {
            $this->saveSnapshotFailure($date, $e->getMessage());

            Log::error('TCRA Snapshot: Submission failed', [
                'date'  => $date,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw $e;
        }
    }
    // public function submitSnapshot(string $date, string $officeCode = 'AR'): array
    // {
    //     try {
    //         Log::info('TCRA Snapshot: Starting submission', [
    //             'date' => $date,
    //             'office_code' => $officeCode
    //         ]);

    //         $spResult = $this->callStoredProcedure($date, $officeCode);

    //         if ($spResult['status'] !== 'Success') {
    //             throw new Exception("SP Failed: " . implode(', ', $spResult['remarks']));
    //         }

    //         if (empty($spResult['json'])) {
    //             throw new Exception('No shipments found for the specified date');
    //         }

    //         $payload = json_decode($spResult['json'], true);

    //         if (json_last_error() !== JSON_ERROR_NONE) {
    //             throw new Exception('Invalid JSON from SP: ' . json_last_error_msg());
    //         }

    //         $messageId = $payload[0]['msgInfo']['msgId'] ??
    //             $payload[0]['msgInfo.msgId'] ?? 'unknown';

    //         Log::info('TCRA Snapshot: JSON generated', [
    //             'message_id' => $messageId,
    //             'shipment_count' => count($payload[0]['txnInfo'] ?? [])
    //         ]);

    //         $tcraPayload = $this->transformToTcraFormat($payload);

    //         $tcraResponse = $this->sendToTcraWithRetry($tcraPayload, $messageId);

    //         $this->saveSnapshotResponse($date, $messageId, $tcraResponse, $spResult['json']);

    //         // Build richer log context
    //         $logContext = [
    //             'date'       => $date,
    //             'message_id' => $messageId,
    //         ];

    //         if (isset($tcraResponse['missingMsgIds'])) {
    //             $missingCount = count($tcraResponse['missingMsgIds']);
    //             $logContext['response_type']   = 'reconciliation';
    //             $logContext['missing_count']   = $missingCount;
    //             $logContext['status']          = $missingCount === 0 ? 'all_present' : 'some_missing';
    //             $logContext['missing_msg_ids'] = $missingCount > 0 ? array_column($tcraResponse['missingMsgIds'], 'msgId') : [];
    //         } else {
    //             $logContext['response_type'] = 'submission';
    //             $logContext['code']          = $tcraResponse['msgResponse']['code'] ?? 'unknown';
    //             $logContext['txn_id']        = $tcraResponse['msgResponse']['txnId'] ?? null;
    //         }

    //         Log::info('TCRA Snapshot: Processed successfully', $logContext);

    //         // Build return value
    //         $returnData = [
    //             'success'       => true,
    //             'message_id'    => $messageId,
    //             'response_type' => $logContext['response_type'] ?? 'unknown',
    //             'details'       => $tcraResponse
    //         ];

    //         if (isset($tcraResponse['missingMsgIds'])) {
    //             $missingCount = count($tcraResponse['missingMsgIds']);
    //             $returnData['missing_count'] = $missingCount;
    //             $returnData['all_received']  = $missingCount === 0;
    //             if ($missingCount > 0) {
    //                 $returnData['missing_msg_ids'] = array_column($tcraResponse['missingMsgIds'], 'msgId');
    //             }
    //         }

    //         return $returnData;
    //     } catch (Exception $e) {
    //         $this->saveSnapshotFailure($date, $e->getMessage());

    //         Log::error('TCRA Snapshot: Submission failed', [
    //             'date'  => $date,
    //             'error' => $e->getMessage(),
    //             'trace' => $e->getTraceAsString()
    //         ]);

    //         throw $e;
    //     }
    // }

    // private function callStoredProcedure(string $date, string $officeCode): array
    // {
    //     $result = DB::connection('sqlsrv')->select('
    //         SET NOCOUNT ON;

    //         DECLARE @Output VARCHAR(MAX);
    //         DECLARE @SubmissionJson VARCHAR(MAX);

    //         EXEC sp_TCRAVerificationSubmit
    //             @SubmittedDate = ?,
    //             @OfficeCode = ?,
    //             @Output = @Output OUTPUT,
    //             @SubmissionJson = @SubmissionJson OUTPUT;

    //         SELECT @Output AS Output, @SubmissionJson AS SubmissionJson;
    //     ', [$date, $officeCode]);

    //     if (empty($result)) {
    //         throw new Exception('Stored procedure returned no results');
    //     }

    //     $output = json_decode($result[0]->Output, true);

    //     if (json_last_error() !== JSON_ERROR_NONE) {
    //         throw new Exception('Invalid JSON from SP Output: ' . json_last_error_msg());
    //     }

    //     $status = $output['Status'] ?? 'Failed';
    //     $remarks = [];

    //     if (isset($output['Remarks'])) {
    //         $remarksData = is_string($output['Remarks']) ? json_decode($output['Remarks'], true) : $output['Remarks'];
    //         if (is_array($remarksData)) {
    //             $remarks = array_column($remarksData, 'Remark');
    //         }
    //     }

    //     return [
    //         'status'  => $status,
    //         'remarks' => $remarks,
    //         'json'    => $result[0]->SubmissionJson
    //     ];
    // }
    private function callStoredProcedure(string $date, string $officeCode): array
    {
        $result = DB::connection('sqlsrv')->select('
        SET NOCOUNT ON;

        DECLARE @Output VARCHAR(MAX);
        DECLARE @SubmissionJson VARCHAR(MAX);

        EXEC sp_TCRAVerificationSubmit
            @SubmittedDate = ?,
            @OfficeCode = ?,
            @Output = @Output OUTPUT,
            @SubmissionJson = @SubmissionJson OUTPUT;

        SELECT @Output AS Output, @SubmissionJson AS SubmissionJson;
    ', [$date, $officeCode]);

        if (empty($result)) {
            throw new Exception('Stored procedure returned no results');
        }

        // Parse the output
        $output = json_decode($result[0]->Output, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('Invalid JSON from SP Output: ' . json_last_error_msg());
        }

        $status = $output['Status'] ?? 'Failed';
        $remarks = [];

        if (isset($output['Remarks'])) {
            $remarksData = is_string($output['Remarks']) ? json_decode($output['Remarks'], true) : $output['Remarks'];
            if (is_array($remarksData)) {
                $remarks = array_column($remarksData, 'Remark');
            }
        }

        return [
            'status' => $status,
            'remarks' => $remarks,
            'json' => $result[0]->SubmissionJson
        ];
    }
    private function transformToTcraFormat(array $spData): array
    {
        if (empty($spData) || !isset($spData[0])) {
            throw new Exception('Invalid SP data format');
        }

        $event = $spData[0];

        $msgInfo = [
            'timestamp'     => $event['msgInfo']['timestamp'] ?? $event['msgInfo.timestamp'] ?? null,
            'msgId'         => $event['msgInfo']['msgId'] ?? $event['msgInfo.msgId'] ?? null,
            'operationCode' => $event['msgInfo']['operationCode'] ?? $event['msgInfo.operationCode'] ?? 'OT06',
            'operatorCode'  => $event['msgInfo']['operatorCode'] ?? $event['msgInfo.operatorCode'] ?? '1007',
            'operationType' => 'OT04',
        ];

        $txnInfo = $event['txnInfo'] ?? [];

        return [
            'msgInfo' => $msgInfo,
            'txnInfo' => $txnInfo
        ];
    }

    private function sendToTcraWithRetry(array $payload, string $messageId): array
    {
        $attempt = 0;
        $lastException = null;

        while ($attempt < $this->retries) {
            try {
                $attempt++;

                if ($attempt > 1) {
                    Log::info("TCRA Snapshot: Retry attempt {$attempt}/{$this->retries}", [
                        'message_id' => $messageId
                    ]);
                    usleep($this->retryDelay * 1000);
                }

                return $this->sendToTcra($payload, $messageId);
            } catch (Exception $e) {
                $lastException = $e;
                Log::warning("TCRA Snapshot: Attempt {$attempt} failed", [
                    'message_id' => $messageId,
                    'error'      => $e->getMessage()
                ]);

                if ($this->shouldNotRetry($e)) {
                    throw $e;
                }
            }
        }

        throw new Exception("TCRA API failed after {$this->retries} attempts: " . ($lastException?->getMessage() ?? 'Unknown error'));
    }

    private function shouldNotRetry(Exception $e): bool
    {
        $message = $e->getMessage();
        $nonRetryCodes = ['401', 'unauthorized', '400', 'bad request', 'RC02', 'invalid format', 'NOT VERIFIED'];

        foreach ($nonRetryCodes as $code) {
            if (stripos($message, $code) !== false) {
                return true;
            }
        }

        return false;
    }

    private function sendToTcra(array $payload, string $messageId): array
    {
        $fullUrl = $this->baseUrl . '/v1/api/snapshot/recon';

        $result = $this->authService->signAndSendEvents($fullUrl, $payload);

        Log::info('TCRA Snapshot: Raw API Response', [
            'message_id'    => $messageId,
            'http_code'     => $result['http_code'],
            'response_body' => $result['response']
        ]);

        if ($result['http_code'] !== 200) {
            throw new Exception("TCRA API HTTP Error [{$result['http_code']}]: " . $result['response']);
        }

        $responseData = json_decode($result['response'], true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('Invalid JSON response from TCRA: ' . json_last_error_msg());
        }

        // ==================== FIXED RECONCILIATION HANDLING ====================
        if (isset($responseData['msgInfo'])) {

            // missingMsgIds can be directly under root or inside txnInfo
            $missingMsgIds = null;

            if (isset($responseData['txnInfo']['missingMsgIds'])) {
                $missingMsgIds = $responseData['txnInfo']['missingMsgIds'];
            } elseif (isset($responseData['missingMsgIds'])) {
                $missingMsgIds = $responseData['missingMsgIds'];
            }

            if ($missingMsgIds !== null) {
                $missingCount = count($missingMsgIds);

                if ($missingCount > 0) {
                    Log::warning('TCRA Snapshot: Reconciliation - MISSING MESSAGES DETECTED', [
                        'message_id'      => $messageId,
                        'missing_count'   => $missingCount,
                        'missing_msg_ids' => array_column($missingMsgIds, 'msgId'),
                        'total_sent'      => count($payload['txnInfo'] ?? [])
                    ]);
                } else {
                    Log::info('TCRA Snapshot: Reconciliation - All messages already received', [
                        'message_id' => $messageId
                    ]);
                }

                return $responseData;   // Return full response for further processing
            }
        }

        // Fallback: Original success response format (msgResponse)
        if (isset($responseData['msgResponse'])) {
            $responseCode = $responseData['msgResponse']['code'] ?? null;
            if ($responseCode !== 'RC00') {
                throw new Exception("TCRA API Error [{$responseCode}]: " . ($responseData['msgResponse']['message'] ?? 'Unknown error'));
            }
            return $responseData;
        }

        // Fallback: Array format
        if (is_array($responseData) && !empty($responseData) && isset($responseData[0]['msgResponse'])) {
            $responseItem = $responseData[0];
            $responseCode = $responseItem['msgResponse']['code'] ?? null;
            if ($responseCode !== 'RC00') {
                throw new Exception("TCRA API Error [{$responseCode}]: " . ($responseItem['msgResponse']['message'] ?? 'Unknown error'));
            }
            return $responseItem;
        }

        // If we reach here, format is truly unknown
        throw new Exception('Invalid/unknown response format from TCRA API: ' . json_encode($responseData));
    }

    private function saveSnapshotResponse(string $date, string $messageId, array $tcraResponse, string $originalJson): void
    {
        $missingCount = count($tcraResponse['missingMsgIds'] ?? []);

        DB::connection('sqlsrv')->table('TCRA_FITExpressVerification')
            ->whereDate('MessageDate', $date)
            ->update([
                'MessageId'           => $messageId,
                'SubmittedOn'         => now(),
                'SubmittedJsonFile'   => $originalJson,
                'ResponseJsonFile'    => json_encode($tcraResponse),
                // Optional: if you add a column for this
                // 'MissingCount'     => $missingCount,
            ]);
    }

    private function saveSnapshotFailure(string $date, string $errorMessage): void
    {
        Log::error('TCRA Snapshot: Failed to submit', [
            'date'  => $date,
            'error' => $errorMessage
        ]);

        DB::connection('sqlsrv')->table('TCRA_FITExpressVerification')
            ->whereDate('MessageDate', $date)
            ->update([
                'ResponseJsonFile' => json_encode([
                    'error'     => substr($errorMessage, 0, 300),
                    'failed_at' => now()->toDateTimeString()
                ]),
            ]);
    }
}
