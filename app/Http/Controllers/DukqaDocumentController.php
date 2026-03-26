<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\DukqaDocumentService;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Jobs\UploadDocumentToAzure;
use PDO;

class DukqaDocumentController extends Controller
{
    protected $documentService;

    public function __construct(DukqaDocumentService $documentService)
    {
        $this->documentService = $documentService;
    }

    /**
     * Receive documents from Dukqa (file upload endpoint)
     * POST /api/dukqa/documents/upload
     */


    public function receiveDocuments(Request $request)
    {
        $requestId = uniqid('req_');

        Log::info("=== DUKQA DOCUMENT UPLOAD/UPDATE REQUEST START ===", [
            'request_id'   => $requestId,
            'has_files'    => $request->hasFile('documents'),
            'file_count'   => $request->hasFile('documents') ? count($request->file('documents')) : 0,
            'reference_id' => $request->input('reference_id'),
            'document_type' => $request->input('document_type'),
        ]);

        $authResult = $this->authenticate($request);

        if (!$authResult['valid']) {
            Log::warning("AUTHENTICATION FAILED", [
                'request_id' => $requestId,
                'reason'     => $authResult['reason'],
            ]);

            return response()->json([
                'success' => false,
                'message' => $authResult['message']
            ], 401);
        }

        Log::info("Authentication successful", [
            'request_id' => $requestId,
            'token_id'   => $authResult['token_id']
        ]);

        // document_type is now optional
        $validator = Validator::make($request->all(), [
            'documents'     => 'nullable|array|max:1',
            'documents.*'   => 'file|mimes:pdf,doc,docx,jpg,jpeg,png,xlsx,xls|max:10240',
            'reference_id'  => 'required|string|max:255',
            'document_type' => 'nullable|string|max:100',           // ← optional
            'metadata'      => 'nullable|string|json',
        ]);

        if ($validator->fails()) {
            Log::error("VALIDATION FAILED", [
                'request_id' => $requestId,
                'errors'     => $validator->errors()->toArray(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors()
            ], 422);
        }

        Log::info("Validation passed", ['request_id' => $requestId]);

        $metadataRaw = $request->input('metadata');
        $metadata = is_string($metadataRaw) ? (json_decode($metadataRaw, true) ?? []) : ($metadataRaw ?? []);

        Log::info("Parsed metadata", [
            'request_id' => $requestId,
            'metadata'   => $metadata,
            'raw_input'  => $metadataRaw,
        ]);

        $referenceId   = $request->input('reference_id');
        $documentType  = $request->input('document_type');

        try {
            // NO document_type check anymore — finds latest success record by reference only
            $existingRecord = DB::table('API_Integration_Stagging')
                ->where('reference_id', $referenceId)
                ->where('Status', 'success')
                ->latest('CreatedOn')
                ->first();

            if ($existingRecord) {
                Log::info("Existing document found - treating as UPDATE", [
                    'request_id'   => $requestId,
                    'upload_id'    => $existingRecord->Id ?? $existingRecord->id,
                    'reference_id' => $referenceId,
                    'document_type' => $documentType ?? '(none)',
                ]);

                if ($request->hasFile('documents')) {
                    $file = $request->file('documents')[0];
                    $newLocalPath = $file->store('dukqa-staging/' . now()->format('Y-m-d') . '/' . $referenceId);

                    $recordId = $existingRecord->Id ?? $existingRecord->id;

                    UploadDocumentToAzure::dispatch([
                        'request_id'       => $requestId,
                        'file_id'          => uniqid('file_'),
                        'uploadId'         => $recordId,
                        'local_path'       => $newLocalPath,
                        'original_filename' => $file->getClientOriginalName(),
                        'reference_id'     => $referenceId,
                        'metadata'         => $metadata,
                        'document_type'    => $documentType,
                    ]);

                    DB::table('API_Integration_Stagging')
                        ->where('Id', $recordId)
                        ->update([
                            'Status'         => 'superseded',
                            'LastModifiedOn' => now(),
                        ]);

                    return response()->json([
                        'success'   => true,
                        'message'   => 'Document update queued (new file version)',
                        'upload_id' => $recordId,
                    ], 200);
                }

                // Metadata-only update
                $updates = [];
                if ($metadata !== json_decode($existingRecord->metadata ?? '{}', true)) {
                    $updates['metadata'] = json_encode($metadata);
                }

                if (!empty($updates)) {
                    DB::table('API_Integration_Stagging')
                        ->where('Id', $existingRecord->Id ?? $existingRecord->id)
                        ->update(array_merge($updates, ['LastModifiedOn' => now()]));
                }

                return response()->json([
                    'success'   => true,
                    'message'   => 'Metadata updated (no new file provided)',
                    'upload_id' => $existingRecord->Id ?? $existingRecord->id,
                ], 200);
            }

            // New upload
            Log::info("No existing document found - treating as NEW upload", [
                'request_id'   => $requestId,
                'reference_id' => $referenceId,
                'document_type' => $documentType ?? '(none)',
            ]);

            if (!$request->hasFile('documents')) {
                return response()->json([
                    'success' => false,
                    'message' => 'No file provided for new upload'
                ], 422);
            }

            $result = $this->documentService->processDocuments(
                $request->file('documents'),
                $metadata,
                $referenceId,
                $requestId
            );

            DB::table('API_Integration_tokens')
                ->where('id', $authResult['token_id'])
                ->update([
                    'is_used' => true,
                    'used_at' => now(),
                ]);

            Log::info("=== DUKQA NEW UPLOAD SUCCESS ===", [
                'request_id'      => $requestId,
                'processed_count' => count($result),
                'reference_id'    => $referenceId,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Documents received and queued for processing',
                'data'    => $result
            ], 200);
        } catch (\Exception $e) {
            Log::error("=== DUKQA UPLOAD/UPDATE REQUEST FAILED ===", [
                'request_id' => $requestId,
                'error'      => $e->getMessage(),
                'trace'      => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to process documents'
            ], 500);
        }
    }

    /**
     * Authenticate using temporary single-use token
     */
    protected function authenticate(Request $request)
    {
        $providedToken = $request->header('X-API-Token') ?? $request->input('api_token');

        if (!$providedToken) {
            return [
                'valid'   => false,
                'reason'  => 'no_token',
                'message' => 'Unauthorized - No API token provided'
            ];
        }

        // Find token record
        $tokenRecord = DB::table('API_Integration_tokens')
            ->where('token', $providedToken)
            ->first();

        if (!$tokenRecord) {
            return [
                'valid'   => false,
                'reason'  => 'invalid_token',
                'message' => 'Unauthorized - Invalid API token'
            ];
        }

        // Check if already used
        if ($tokenRecord->is_used) {
            return [
                'valid'   => false,
                'reason'  => 'token_used',
                'message' => 'Unauthorized - Token has already been used'
            ];
        }

        // Check expiration
        if (now()->greaterThan($tokenRecord->expires_at)) {
            return [
                'valid'   => false,
                'reason'  => 'token_expired',
                'message' => 'Unauthorized - Token has expired'
            ];
        }

        return [
            'valid'    => true,
            'token_id' => $tokenRecord->id, // This is a string (GUID)
        ];
    }


    /**
     * Receive JSON from Dukqa, validate token, call SP_Quote_QuotationCharges, return result
     */
    public function receiveQuoteCharges(Request $request)
    {
        $requestId = uniqid('quote_req_');

        Log::info("=== DUKQA QUOTE REQUEST START ===", [
            'request_id' => $requestId,
        ]);

        $authResult = $this->authenticate($request);

        if (!$authResult['valid']) {
            Log::warning("QUOTE AUTH FAILED", ['request_id' => $requestId]);
            return response()->json([
                'success' => false,
                'message' => $authResult['message']
            ], 401);
        }

        Log::info("Quote authentication successful", ['request_id' => $requestId]);

        // Get raw JSON body
        $inputJson = $request->getContent();

        if (empty($inputJson) || json_decode($inputJson) === null) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or empty JSON payload'
            ], 422);
        }

        try {
            // Run declare + SET NOCOUNT ON + exec + select in ONE batch
            $result = DB::select("

            SET NOCOUNT ON;
            DECLARE @Output VARCHAR(MAX);
            EXEC dbo.sp_Quote_QuotationCharges @InputJson = ?, @Output = @Output OUTPUT;
            SELECT @Output AS Output;
        ", [$inputJson]);

            if (empty($result) || !isset($result[0]->Output)) {
                throw new \Exception("Stored procedure did not return output");
            }

            $output = $result[0]->Output;

            // Parse the output as JSON array (your SP returns JSON string)
            $parsed = json_decode($output, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::warning("SP output is not valid JSON", [
                    'request_id' => $requestId,
                    'raw_output' => $output,
                    'json_error' => json_last_error_msg(),
                ]);
            }

            Log::info("=== DUKQA QUOTE REQUEST SUCCESS ===", [
                'request_id'     => $requestId,
                'output_length'  => strlen($output),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Quote charges calculated successfully',
                'data'    => $parsed ?? $output,  // parsed array or raw string
            ], 200);
        } catch (\Exception $e) {
            Log::error("=== DUKQA QUOTE REQUEST FAILED ===", [
                'request_id' => $requestId,
                'error'      => $e->getMessage(),
                'trace'      => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to calculate quote charges',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Retrieve list of generated documents (e.g. EPOD, Invoice) for a shipment
     * Returns temporary signed download URLs
     */
    // public function getDocuments(Request $request)
    // {
    //     $requestId = uniqid('doc_get_');

    //     Log::info("=== DUKQA DOCUMENT RETRIEVAL START ===", ['request_id' => $requestId]);

    //     $authResult = $this->authenticate($request);

    //     if (!$authResult['valid']) {
    //         Log::warning("DOCUMENT RETRIEVAL AUTH FAILED", ['request_id' => $requestId]);
    //         return response()->json([
    //             'success' => false,
    //             'message' => $authResult['message']
    //         ], 401);
    //     }

    //     $validator = Validator::make($request->query(), [
    //         'shipment_number' => 'required|string|max:100',
    //         'document_type'   => 'nullable|string|max:100',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Validation failed',
    //             'errors'  => $validator->errors()
    //         ], 422);
    //     }

    //     $shipmentNumber = $request->query('shipment_number');
    //     $docType        = $request->query('document_type');

    //     try {
    //         // Prepare input
    //         $input = [
    //             'OperationType'     => 'DocumentationProcess',
    //             'Action'            => 'GetDetails',
    //             'ReferenceNo'       => $shipmentNumber,
    //             'ReferenceType'     => 'Job',
    //             'DocumentType'      => $docType ?? '',
    //         ];

    //         $input['SubmittedDatetime'] = now()->format('YmdHis');
    //         $input['SubmittedBy']       = 'API_User';

    //         $inputJson = json_encode($input, JSON_UNESCAPED_SLASHES);

    //         Log::debug("Calling SP with input", ['input_json' => $inputJson]);

    //         // Raw query with positional binding – no prepare, no OUTPUT keyword issues
    //         $outputJson = '';

    //         $result = DB::select("
    //             DECLARE @OutputJson NVARCHAR(MAX);
    //             EXEC [dbo].[sp_API_DocumentationProcess] ?, @OutputJson OUTPUT;
    //             SELECT @OutputJson AS OutputJson;
    //         ", [$inputJson]);

    //         $outputJson = $result[0]->OutputJson ?? '{}';

    //         Log::debug("SP returned raw output", ['output_json' => $outputJson]);

    //         $parsed = json_decode($outputJson, true) ?? [];

    //         $documents = [];

    //         // SP returns single object
    //         if (!empty($parsed['FilePath'])) {
    //             $azurePath = $parsed['FilePath'];

    //             $signedUrl = Storage::disk('azure')->temporaryUrl(
    //                 $azurePath,
    //                 now()->addDays(7),
    //                 [
    //                     'response-content-disposition' => 'attachment; filename="' . urlencode(basename($azurePath)) . '"'
    //                 ]
    //             );

    //             $documents[] = [
    //                 'filename'       => basename($azurePath),
    //                 'document_type'  => $parsed['DocumentType'] ?? $docType ?? 'Unknown',
    //                 'uploaded_on'    => null,
    //                 'download_url'   => $signedUrl,
    //                 'expires_at'     => now()->addDays(7)->toIso8601String(),
    //             ];
    //         }

    //         if (empty($documents)) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'No documents found for this shipment'
    //             ], 404);
    //         }

    //         Log::info("Documents retrieved successfully", [
    //             'request_id'      => $requestId,
    //             'shipment_number' => $shipmentNumber,
    //             'count'           => count($documents),
    //         ]);

    //         return response()->json([
    //             'success'         => true,
    //             'message'         => 'Documents retrieved successfully',
    //             'shipment_number' => $shipmentNumber,
    //             'documents'       => $documents
    //         ], 200);

    //     } catch (\Exception $e) {
    //         Log::error("DOCUMENT RETRIEVAL FAILED", [
    //             'request_id' => $requestId,
    //             'error'      => $e->getMessage(),
    //             'trace'      => $e->getTraceAsString(),
    //         ]);

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to retrieve documents',
    //             'error'   => $e->getMessage()
    //         ], 500);
    //     }
    // }

    public function getDocuments(Request $request)
    {
        $requestId = uniqid('doc_get_');

        Log::info("=== DUKQA DOCUMENT RETRIEVAL START ===", ['request_id' => $requestId]);

        $authResult = $this->authenticate($request);

        if (!$authResult['valid']) {
            Log::warning("DOCUMENT RETRIEVAL AUTH FAILED", ['request_id' => $requestId]);
            return response()->json([
                'success' => false,
                'message' => $authResult['message']
            ], 401);
        }

        $validator = Validator::make($request->query(), [
            'shipment_number' => 'required|string|max:100',
            'document_type'   => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors()
            ], 422);
        }

        $shipmentNumber = $request->query('shipment_number');
        $docType        = $request->query('document_type');

        try {
            // Prepare input for SP - GetDetails
            $input = [
                'OperationType'     => 'DocumentationProcess',
                'Action'            => 'GetDetails',
                'ReferenceNo'       => $shipmentNumber,
                'ReferenceType'     => 'Job',
                'DocumentType'      => $docType ?? '',
            ];

            $input['SubmittedDatetime'] = now()->format('YmdHis');
            $input['SubmittedBy']       = 'API_User';

            $inputJson = json_encode($input, JSON_UNESCAPED_SLASHES);

            Log::debug("Calling SP with input", ['input_json' => $inputJson]);

            // Raw query with positional binding – matches your working version
            $outputJson = '';

            $result = DB::select("
            DECLARE @OutputJson NVARCHAR(MAX);
            EXEC [dbo].[sp_API_DocumentationProcess] ?, @OutputJson OUTPUT;
            SELECT @OutputJson AS OutputJson;
        ", [$inputJson]);

            $outputJson = $result[0]->OutputJson ?? '{}';

            Log::debug("SP returned raw output", ['output_json' => $outputJson]);

            // Fix: SP may return comma-separated objects instead of a proper JSON array
            $trimmed = trim($outputJson);
            if (!empty($trimmed) && $trimmed[0] !== '[') {
                $trimmed = '[' . $trimmed . ']';
            }

            $parsed = json_decode($trimmed, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error("JSON decode failed", [
                    'error'       => json_last_error_msg(),
                    'output_json' => $outputJson,
                ]);
                $parsed = [];
            }

            $documents = [];

            // Handle array or single object (SP returns array of objects)
            $items = is_array($parsed) ? $parsed : [$parsed];

            foreach ($items as $item) {
                $azurePath = $item['FilePath'] ?? null;

                if (empty($azurePath)) {
                    continue;
                }

                $signedUrl = Storage::disk('azure')->temporaryUrl(
                    $azurePath,
                    now()->addDays(7),
                    [
                        'response-content-disposition' => 'attachment; filename="' . urlencode(basename($azurePath)) . '"'
                    ]
                );

                $documents[] = [
                    'filename'       => basename($azurePath),
                    'document_type'  => $item['DocumentType'] ?? $docType ?? 'Unknown',
                    'uploaded_on'    => null,
                    'download_url'   => $signedUrl,
                    'expires_at'     => now()->addDays(7)->toIso8601String(),
                ];
            }

            if (empty($documents)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No documents found for this shipment'
                ], 404);
            }

            Log::info("Documents retrieved successfully", [
                'request_id'      => $requestId,
                'shipment_number' => $shipmentNumber,
                'count'           => count($documents),
            ]);

            return response()->json([
                'success'         => true,
                'message'         => 'Documents retrieved successfully',
                'shipment_number' => $shipmentNumber,
                'documents'       => $documents
            ], 200);
        } catch (\Exception $e) {
            Log::error("DOCUMENT RETRIEVAL FAILED", [
                'request_id' => $requestId,
                'error'      => $e->getMessage(),
                'trace'      => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve documents',
                'error'   => $e->getMessage()
            ], 500);
        }
    }


/**
 * Import Booking Data from Dukqa
 * POST /api/dukqa/booking
 */
public function importBooking(Request $request)
{
    $requestId = uniqid('booking_');

    Log::info("=== DUKQA BOOKING IMPORT START ===", [
        'request_id' => $requestId,
    ]);

    // Authenticate using the same token system as documents
    $authResult = $this->authenticate($request);

    if (!$authResult['valid']) {
        Log::warning("BOOKING IMPORT AUTH FAILED", ['request_id' => $requestId]);
        return response()->json([
            'success' => false,
            'message' => $authResult['message']
        ], 401);
    }

    // Accept raw JSON body
    $bookingJson = $request->getContent();

    if (empty($bookingJson)) {
        return response()->json([
            'success' => false,
            'message' => 'No JSON payload received'
        ], 400);
    }

    // Optional: Validate it's a valid JSON
    $decoded = json_decode($bookingJson, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid JSON format'
        ], 422);
    }

    Log::info("Booking JSON received successfully", [
        'request_id'     => $requestId,
        'booking_no'     => $decoded['Booking']['BasicDetails']['BookingNo'] ?? 'unknown',
        'message_type'   => $decoded['Message']['Header']['MessageType'] ?? 'unknown',
    ]);

    // For now we just log it (you will call SPs later)
    // You can store it temporarily if you want
    // DB::table('temp_booking_imports')->insert([...]);

    return response()->json([
        'success' => true,
        'message' => 'Booking data received successfully',
        'booking_no' => $decoded['Booking']['BasicDetails']['BookingNo'] ?? null,
        'request_id' => $requestId
    ], 200);
}

/**
 * Import Booking Data from Dukqa + Store in API_Integration_Stagging
 * POST /api/dukqa/booking
 */
// public function importBooking(Request $request)
// {
//     $requestId = uniqid('booking_');

//     Log::info("=== DUKQA BOOKING IMPORT START ===", [
//         'request_id' => $requestId,
//     ]);

//     // Authenticate using the same token system
//     $authResult = $this->authenticate($request);

//     if (!$authResult['valid']) {
//         Log::warning("BOOKING IMPORT AUTH FAILED", ['request_id' => $requestId]);
//         return response()->json([
//             'success' => false,
//             'message' => $authResult['message']
//         ], 401);
//     }

//     // Get raw JSON body
//     $rawJson = $request->getContent();

//     if (empty($rawJson)) {
//         return response()->json([
//             'success' => false,
//             'message' => 'No JSON payload received'
//         ], 400);
//     }

//     // Validate it's proper JSON
//     $decoded = json_decode($rawJson, true);
//     if (json_last_error() !== JSON_ERROR_NONE) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Invalid JSON format'
//         ], 422);
//     }

//     // Extract useful fields
//     $bookingNo = $decoded['Booking']['BasicDetails']['BookingNo'] ?? 'UNKNOWN';
//     $referenceId = $bookingNo;   // We use BookingNo as Reference_id

//     try {
//         $id = (string) Str::uuid();   // Generate new GUID for Id

//         DB::table('API_Integration_Stagging')->insert([
//             'Id'                => $id,
//             'Reference_id'      => $referenceId,
//             'Module'            => 'Booking',                    // or 'DukqaBooking'
//             'InboundJson'       => $rawJson,                     // ← Full raw JSON stored here
//             'Status'            => 'Received',
//             'Description'       => 'Booking imported from Dukqa',
//             'ReferenceModuleID' => null,
//             'CreatedOn'         => now(),
//             'LastModifiedOn'    => now(),
//             'UploadedOn'        => now(),
//         ]);

//         Log::info("Booking successfully stored in API_Integration_Stagging", [
//             'request_id'   => $requestId,
//             'booking_no'   => $bookingNo,
//             'record_id'    => $id,
//         ]);

//         return response()->json([
//             'success'    => true,
//             'message'    => 'Booking data received and stored successfully',
//             'booking_no' => $bookingNo,
//             'record_id'  => $id,
//             'request_id' => $requestId
//         ], 200);

//     } catch (\Exception $e) {
//         Log::error("BOOKING IMPORT FAILED", [
//             'request_id' => $requestId,
//             'error'      => $e->getMessage(),
//             'trace'      => $e->getTraceAsString(),
//         ]);

//         return response()->json([
//             'success' => false,
//             'message' => 'Failed to store booking data',
//             'error'   => $e->getMessage()
//         ], 500);
//     }
// }




}
