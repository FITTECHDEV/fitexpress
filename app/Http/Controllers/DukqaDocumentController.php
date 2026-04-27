<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\DukqaDocumentService;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Jobs\UploadDocumentToAzure;
use PDO;

class DukqaDocumentController extends Controller
{
    protected $documentService;

    public function __construct(DukqaDocumentService $documentService)
    {
        $this->documentService = $documentService;
    }
    public function bookingStatus()
    {
        $search = request('search');
        $statusFilter = request('status');

        $bookingsQuery = DB::table('API_Integration_Stagging as b')
            ->where('b.Module', 'BOOKING')
            ->select(
                'b.ReferenceID as BookingNo',
                'b.ReceivedOn as BookingReceivedOn',
                'b.Status as BookingStatus',
                DB::raw('COUNT(DISTINCT d.Id) as document_count'),
                DB::raw('COUNT(DISTINCT m.Id) as milestone_count'),
                DB::raw('MAX(COALESCE(m.ProcessedOn, d.ProcessedOn, b.ProcessedOn)) as LastActivity')
            )
            ->leftJoin('API_Integration_Stagging as d', function ($join) {
                $join->on('d.ReferenceID', '=', 'b.ReferenceID')
                    ->where('d.Module', 'Document');
            })
            ->leftJoin('API_Integration_Stagging as m', function ($join) {
                $join->on('m.ReferenceID', '=', 'b.ReferenceID')
                    ->where('m.Module', 'Milestone');
            })
            ->groupBy('b.ReferenceID', 'b.ReceivedOn', 'b.Status')
            ->orderBy('b.ReceivedOn', 'DESC');

        if ($search) {
            $bookingsQuery->where('b.ReferenceID', 'like', "%{$search}%");
        }
        if ($statusFilter) {
            $bookingsQuery->where('b.Status', $statusFilter);
        }

        $bookings = $bookingsQuery->paginate(20)->withQueryString();

        $bookingNos = $bookings->pluck('BookingNo')->toArray();

        // Milestones
        $milestones = DB::table('API_Integration_Stagging')
            ->where('Module', 'Milestone')
            ->whereIn('ReferenceID', $bookingNos)
            ->select('ReferenceID', 'CorespondenceJson', 'Status', 'ProcessedOn')
            ->orderBy('ProcessedOn', 'ASC')
            ->get()
            ->groupBy('ReferenceID')
            ->map(fn($group) => $group->map(function ($row) {
                $row->parsed = json_decode($row->CorespondenceJson, true) ?? [];
                return $row;
            }));

        // Documents
        $documents = DB::table('API_Integration_Stagging')
            ->where('Module', 'Document')
            ->whereIn('ReferenceID', $bookingNos)
            ->select('ReferenceID', 'Filename', 'AzurePath', 'FileType', 'Status', 'Description', 'ReceivedOn')
            ->orderBy('ReceivedOn', 'ASC')
            ->get()
            ->groupBy('ReferenceID');

        $statuses = DB::table('API_Integration_Stagging')
            ->where('Module', 'BOOKING')
            ->distinct()
            ->pluck('Status');

        return view('dukqa.booking-status', compact('bookings', 'milestones', 'documents', 'statuses'));
    }
    /**
     * Receive documents from Dukqa (file upload endpoint)
     * POST /api/dukqa/documents/upload
     */


    // public function receiveDocuments(Request $request)
    // {
    //     $requestId = uniqid('req_');

    //     Log::info("=== DUKQA UPLOAD REQUEST START ===", [
    //         'request_id'   => $requestId,
    //         'has_files'    => $request->hasFile('documents'),
    //         'file_count'   => $request->hasFile('documents') ? count($request->file('documents')) : 0,
    //         'reference_id' => $request->input('reference_id'),
    //     ]);

    //     // Authenticate with temporary token
    //     $authResult = $this->authenticate($request);

    //     if (!$authResult['valid']) {
    //         Log::warning("AUTHENTICATION FAILED", [
    //             'request_id' => $requestId,
    //             'reason'     => $authResult['reason'],
    //         ]);

    //         return response()->json([
    //             'success' => false,
    //             'message' => $authResult['message']
    //         ], 401);
    //     }

    //     Log::info("Authentication successful", [
    //         'request_id' => $requestId,
    //         'token_id'   => $authResult['token_id']
    //     ]);

    //     // Validation
    //     $validator = Validator::make($request->all(), [
    //         'documents'     => 'required|array|min:1|max:10',
    //         'documents.*'   => 'file|mimes:pdf,doc,docx,jpg,jpeg,png,xlsx,xls|max:10240',
    //         'reference_id'  => 'nullable|string|max:255',
    //         //    'metadata'      => 'nullable|array',
    //     ]);

    //     if ($validator->fails()) {
    //         Log::error("VALIDATION FAILED", [
    //             'request_id' => $requestId,
    //             'errors'     => $validator->errors()->toArray(),
    //         ]);

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Validation failed',
    //             'errors'  => $validator->errors()
    //         ], 422);
    //     }

    //     $referenceId = $request->input('reference_id');
    //     $metadata    = $request->input('metadata', []);

    //     try {
    //         // Process and queue documents
    //         $result = $this->documentService->processDocuments(
    //             $request->file('documents'),
    //             $metadata,
    //             $referenceId,
    //             $requestId
    //         );

    //         // Mark token as used (single-use)
    //         DB::table('API_Integration_tokens')
    //             ->where('id', $authResult['token_id'])
    //             ->update([
    //                 'is_used' => true,
    //                 'used_at' => now(),
    //             ]);

    //         Log::info("=== DUKQA UPLOAD REQUEST SUCCESS ===", [
    //             'request_id'      => $requestId,
    //             'processed_count' => count($result),
    //             'reference_id'    => $referenceId,
    //         ]);

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Documents received and queued for processing',
    //             'data'    => $result
    //         ], 200);
    //     } catch (\Exception $e) {
    //         Log::error("=== DUKQA UPLOAD REQUEST FAILED ===", [
    //             'request_id' => $requestId,
    //             'error'      => $e->getMessage(),
    //             'trace'      => $e->getTraceAsString(),
    //         ]);

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to process documents'
    //         ], 500);
    //     }
    // }
    public function receiveDocuments(Request $request)
    {
        $requestId = uniqid('req_');

        Log::info("=== DUKQA UPLOAD REQUEST START ===", [
            'request_id'   => $requestId,
            'has_files'    => $request->hasFile('documents'),
            'file_count'   => $request->hasFile('documents') ? count($request->file('documents')) : 0,
            'reference_id' => $request->input('reference_id'),
        ]);

        // Authenticate with temporary token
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

        // Validation
        $validator = Validator::make($request->all(), [
            'documents'     => 'required|array|min:1|max:10',
            'documents.*'   => 'file|mimes:pdf,doc,docx,jpg,jpeg,png,xlsx,xls|max:10240',
            'reference_id'  => 'nullable|string|max:255',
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

        $referenceId = $request->input('reference_id');
        $rawMetadata = $request->input('metadata', []);

        if (is_string($rawMetadata)) {
            $metadata = json_decode($rawMetadata, true) ?? [];
        } else {
            $metadata = is_array($rawMetadata) ? $rawMetadata : [];
        }

        // Resolve document_type
        $metadata['document_type'] = $request->input('document_type')
            ?? $request->input('metadata.document_type')
            ?? $metadata['document_type']
            ?? $metadata['type']
            ?? $metadata['DocumentType']
            ?? null;

        // Resolve PartnerRefID from any possible key the caller might send
        $metadata['partner_ref_id'] = $request->input('PartnerIdentifier')
            ?? $request->input('PartnerRefID')
            ?? $request->input('partner_ref_id')
            ?? $metadata['PartnerIdentifier']
            ?? $metadata['PartnerRefID']
            ?? null;

        Log::info("Raw metadata from request", [
            'request_id'        => $requestId,
            'metadata'          => $metadata,
            'document_type_raw' => $request->input('document_type'),
            'all_inputs'        => $request->except(['documents']),
        ]);

        try {
            // Process and queue documents
            $result = $this->documentService->processDocuments(
                $request->file('documents'),
                $metadata,
                $referenceId,
                $requestId
            );

            // Mark token as used (single-use)
            DB::table('API_Integration_tokens')
                ->where('id', $authResult['token_id'])
                ->update([
                    'is_used' => true,
                    'used_at' => now(),
                ]);

            Log::info("=== DUKQA UPLOAD REQUEST SUCCESS ===", [
                'request_id'      => $requestId,
                'processed_count' => count($result),
                'reference_id'    => $referenceId,
                'document_type'   => $metadata['document_type'] ?? 'Unknown',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Documents received and queued for processing',
                'data'    => $result
            ], 200);
        } catch (\Exception $e) {
            Log::error("=== DUKQA UPLOAD REQUEST FAILED ===", [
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
    // public function receiveQuoteCharges(Request $request)
    // {
    //     $requestId = uniqid('quote_req_');

    //     Log::info("=== DUKQA QUOTE REQUEST START ===", [
    //         'request_id' => $requestId,
    //     ]);

    //     $authResult = $this->authenticate($request);

    //     if (!$authResult['valid']) {
    //         Log::warning("QUOTE AUTH FAILED", ['request_id' => $requestId]);
    //         return response()->json([
    //             'success' => false,
    //             'message' => $authResult['message']
    //         ], 401);
    //     }

    //     Log::info("Quote authentication successful", ['request_id' => $requestId]);

    //     // Get raw JSON body
    //     $inputJson = $request->getContent();

    //     if (empty($inputJson) || json_decode($inputJson) === null) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Invalid or empty JSON payload'
    //         ], 422);
    //     }

    //     try {
    //         // Run declare + SET NOCOUNT ON + exec + select in ONE batch
    //         $result = DB::select("

    //         SET NOCOUNT ON;
    //         DECLARE @Output VARCHAR(MAX);
    //         EXEC dbo.sp_Quote_QuotationCharges @InputJson = ?, @Output = @Output OUTPUT;
    //         SELECT @Output AS Output;
    //     ", [$inputJson]);

    //         if (empty($result) || !isset($result[0]->Output)) {
    //             throw new \Exception("Stored procedure did not return output");
    //         }

    //         $output = $result[0]->Output;

    //         // Parse the output as JSON array (your SP returns JSON string)
    //         $parsed = json_decode($output, true);

    //         if (json_last_error() !== JSON_ERROR_NONE) {
    //             Log::warning("SP output is not valid JSON", [
    //                 'request_id' => $requestId,
    //                 'raw_output' => $output,
    //                 'json_error' => json_last_error_msg(),
    //             ]);
    //         }

    //         Log::info("=== DUKQA QUOTE REQUEST SUCCESS ===", [
    //             'request_id'     => $requestId,
    //             'output_length'  => strlen($output),
    //         ]);

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Quote charges calculated successfully',
    //             'data'    => $parsed ?? $output,  // parsed array or raw string
    //         ], 200);
    //     } catch (\Exception $e) {
    //         Log::error("=== DUKQA QUOTE REQUEST FAILED ===", [
    //             'request_id' => $requestId,
    //             'error'      => $e->getMessage(),
    //             'trace'      => $e->getTraceAsString(),
    //         ]);

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to calculate quote charges',
    //             'error'   => $e->getMessage()
    //         ], 500);
    //     }
    // }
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

        $inputJson = $request->getContent();

        if (empty($inputJson) || json_decode($inputJson) === null) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or empty JSON payload'
            ], 422);
        }

        Log::info("DUKQA QUOTE PAYLOAD RECEIVED", [
            'request_id' => $requestId,
            'payload'    => json_decode($inputJson, true),
        ]);

        try {
            $result = DB::select("
        SET NOCOUNT ON;
         DECLARE @OutputQuoteJson NVARCHAR(MAX);
         EXEC dbo.sp_Quote_GetQuotation_Charges
        @InputJson = ?,
        @OutputQuoteJson = @OutputQuoteJson OUTPUT;
         SELECT @OutputQuoteJson AS Output;
        ", [$inputJson]);

            if (empty($result) || !isset($result[0]->Output)) {
                throw new \Exception("Stored procedure did not return output");
            }

            $output = $result[0]->Output;

            // SP uses WITHOUT_ARRAY_WRAPPER so output is not a valid JSON array — wrap it
            $wrappedOutput = '[' . $output . ']';
            $parsed = json_decode($wrappedOutput, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::warning("SP output is not valid JSON", [
                    'request_id' => $requestId,
                    'raw_output' => $output,
                    'json_error' => json_last_error_msg(),
                ]);
            }

            Log::info("=== DUKQA QUOTE REQUEST SUCCESS ===", [
                'request_id'    => $requestId,
                'output_length' => strlen($output),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Quote charges calculated successfully',
                'data'    => $parsed ?? $output,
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
    //         // Prepare input for SP - GetDetails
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

    //         // Raw query with positional binding – matches your working version
    //         $outputJson = '';

    //         $result = DB::select("
    //         DECLARE @OutputJson NVARCHAR(MAX);
    //         EXEC [dbo].[sp_API_DocumentationProcess] ?, @OutputJson OUTPUT;
    //         SELECT @OutputJson AS OutputJson;
    //     ", [$inputJson]);

    //         $outputJson = $result[0]->OutputJson ?? '{}';

    //         Log::debug("SP returned raw output", ['output_json' => $outputJson]);

    //         // Fix: SP may return comma-separated objects instead of a proper JSON array
    //         $trimmed = trim($outputJson);
    //         if (!empty($trimmed) && $trimmed[0] !== '[') {
    //             $trimmed = '[' . $trimmed . ']';
    //         }

    //         $parsed = json_decode($trimmed, true);

    //         if (json_last_error() !== JSON_ERROR_NONE) {
    //             Log::error("JSON decode failed", [
    //                 'error'       => json_last_error_msg(),
    //                 'output_json' => $outputJson,
    //             ]);
    //             $parsed = [];
    //         }

    //         $documents = [];

    //         // Handle array or single object (SP returns array of objects)
    //         $items = is_array($parsed) ? $parsed : [$parsed];

    //         foreach ($items as $item) {
    //             $azurePath = $item['FilePath'] ?? null;

    //             if (empty($azurePath)) {
    //                 continue;
    //             }

    //             $signedUrl = Storage::disk('azure')->temporaryUrl(
    //                 $azurePath,
    //                 now()->addDays(7),
    //                 [
    //                     'response-content-disposition' => 'attachment; filename="' . urlencode(basename($azurePath)) . '"'
    //                 ]
    //             );

    //             $documents[] = [
    //                 'filename'       => basename($azurePath),
    //                 'document_type'  => $item['DocumentType'] ?? $docType ?? 'Unknown',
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
            'document_type'   => 'nullable|string|max:100|in:ALL,Bill Of Lading,Commercial Invoice,House Airway Bill,House Bill Of Lading,Master Airway Bill,Packing List Invoice,Proof Of Delivery,Way Bill,Quotation',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors()
            ], 422);
        }

        $shipmentNumber = $request->query('shipment_number');
        $docType        = $request->query('document_type', 'ALL');

        try {
            // Prepare input for SP - GetDetails
            $input = [
                'OperationType'     => 'DocumentationProcess',
                'Action'            => 'GetDetails',
                'ReferenceNo'       => $shipmentNumber,
                'ReferenceType'     => 'Job',
                'DocumentType'      => $docType,
                'SubmittedDatetime' => now()->format('YmdHis'),
                'SubmittedBy'       => 'API_User',
            ];

            $inputJson = json_encode($input, JSON_UNESCAPED_SLASHES);

            Log::debug("Calling SP with input", ['input_json' => $inputJson]);

            // SP Call - using your preferred single DB::select pattern
            $result = DB::select("
            SET NOCOUNT ON;
            DECLARE @OutputJson NVARCHAR(MAX);
            EXEC [dbo].[sp_API_DocumentationProcess]
                @InputJson = ?,
                @OutputJson = @OutputJson OUTPUT;
            SELECT @OutputJson AS OutputJson;
        ", [$inputJson]);

            $outputJson = $result[0]->OutputJson ?? '{}';

            Log::debug("SP returned raw output", ['output_json' => $outputJson]);

            // Handle possible comma-separated objects returned by SP
            $trimmed = trim($outputJson);
            if (!empty($trimmed) && $trimmed[0] !== '[') {
                $trimmed = '[' . $trimmed . ']';
            }

            $parsed = json_decode($trimmed, true) ?? [];

            $documents = [];

            $items = is_array($parsed) ? $parsed : [$parsed];

            foreach ($items as $item) {
                $azurePath = $item['FilePath'] ?? null;

                if (empty($azurePath)) {
                    continue;
                }

                // ==================== PERMANENT URL (No Expiry) ====================
                $signedUrl = Storage::disk('azure')->url($azurePath);

                $documents[] = [
                    'filename'       => basename($azurePath),
                    'document_type'  => $item['DocumentType'] ?? $docType ?? 'Unknown',
                    'uploaded_on'    => $item['UploadedOn'] ?? null,
                    'download_url'   => $signedUrl,
                    // 'expires_at' removed because URL is permanent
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
                'document_type'   => $docType,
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
     * Import Booking Data from Dukqa + Store + Call SP
     * POST /api/dukqa/booking
     */



    // public function importBooking(Request $request)
    // {
    //     $requestId = uniqid('booking_');

    //     $bookingJson = $request->getContent();

    //     Log::info("=== DUKQA BOOKING IMPORT START ===", [
    //         'request_id'     => $requestId,
    //         'full_payload'   => $bookingJson,
    //         'payload_size'   => strlen($bookingJson),
    //     ]);

    //     $authResult = $this->authenticate($request);

    //     if (!$authResult['valid']) {
    //         Log::warning("BOOKING IMPORT AUTH FAILED", ['request_id' => $requestId]);
    //         return response()->json([
    //             'success' => false,
    //             'message' => $authResult['message']
    //         ], 401);
    //     }

    //     if (empty($bookingJson)) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'No JSON payload received'
    //         ], 400);
    //     }

    //     $decoded = json_decode($bookingJson, true);
    //     if (json_last_error() !== JSON_ERROR_NONE) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Invalid JSON format'
    //         ], 422);
    //     }

    //     $bookingNo = $decoded['Booking']['BasicDetails']['BookingNo'] ?? 'UNKNOWN';

    //     try {
    //         $recordId = (string) Str::uuid();

    //         DB::table('API_Integration_Stagging')->insert([
    //             'Id'                => $recordId,
    //             'Reference_id'      => $bookingNo,
    //             'original_filename' => 'booking_import.json',
    //             'Module'            => 'Booking',
    //             'InboundJson'       => $bookingJson,
    //             'Status'            => 'Received',
    //             'Description'       => 'Booking imported from Dukqa',
    //             'CreatedOn'         => now(),
    //             'LastModifiedOn'    => now(),
    //             'UploadedOn'        => now(),
    //         ]);

    //         // SP Call
    //         $result = DB::select("
    //         SET NOCOUNT ON;
    //         DECLARE @OutputJson NVARCHAR(MAX);
    //         EXEC [dbo].[sp_API_CreateBookingJson]
    //             @JsonData = ?,
    //             @OutputJson = @OutputJson OUTPUT;
    //         SELECT @OutputJson AS OutputJson;
    //     ", [$bookingJson]);

    //         $outputJson = $result[0]->OutputJson ?? '{}';
    //         $spResult = json_decode($outputJson, true) ?? [];

    //         $bookingRefeID = $spResult['BookingRefID'] ?? $spResult['BookingRefeID'] ?? '';
    //         $spStatus      = $spResult['Status'] ?? '';
    //         $spRemark      = $spResult['Remark'] ?? null;

    //         Log::info("SP sp_API_CreateBookingJson executed - FULL RESULT", [
    //             'request_id'     => $requestId,
    //             'booking_no'     => $bookingNo,
    //             'record_id'      => $recordId,
    //             'sp_raw_output'  => $outputJson,
    //             'sp_status'      => $spStatus,
    //             'BookingRefeID'  => $bookingRefeID,
    //             'sp_remarks'     => $spRemark,
    //         ]);

    //         // ==================== ERROR CHECK ====================
    //         $errorMsg = '';

    //         if ($spStatus === 'Failed' || str_contains(strtolower($spStatus), 'fail')) {
    //             $errorMsg = is_array($spRemark)
    //                 ? collect($spRemark)->pluck('Remark')->implode(', ')
    //                 : ($spRemark ?? 'Booking creation failed');
    //         } elseif (!empty($spRemark) && is_array($spRemark)) {
    //             $firstRemark = $spRemark[0]['Remark'] ?? '';
    //             if (
    //                 str_contains(strtolower($firstRemark), 'cannot') ||
    //                 str_contains(strtolower($firstRemark), 'does not exist') ||
    //                 str_contains(strtolower($firstRemark), 'already exists')
    //             ) {
    //                 $errorMsg = $firstRemark;
    //             }
    //         }

    //         if ($errorMsg !== '') {
    //             Log::warning("Booking creation failed from SP", [
    //                 'request_id' => $requestId,
    //                 'booking_no' => $bookingNo,
    //                 'error_msg'  => $errorMsg,
    //             ]);

    //             return response()->json([
    //                 'success'       => false,
    //                 'message'       => $errorMsg,
    //                 'booking_no'    => $bookingNo,
    //                 'BookingRefeID' => $bookingRefeID
    //             ], 422);
    //         }

    //         // ==================== SUCCESS ====================
    //         Log::info("=== DUKQA BOOKING IMPORT SUCCESS ===", [
    //             'request_id'    => $requestId,
    //             'booking_no'    => $bookingNo,
    //             'BookingRefeID' => $bookingRefeID,
    //             // 'record_id'     => $recordId,
    //         ]);

    //         return response()->json([
    //             'success'       => true,
    //             'message'       => 'Booking created successfully',
    //             'booking_no'    => $bookingNo,
    //             'BookingRefeID' => $bookingRefeID,
    //             //  'record_id'     => $recordId
    //         ], 200);
    //     } catch (\Exception $e) {
    //         Log::error("BOOKING IMPORT FAILED", [
    //             'request_id' => $requestId,
    //             'booking_no' => $bookingNo,
    //             'error'      => $e->getMessage(),
    //         ]);

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to process booking data',
    //             'error'   => $e->getMessage()
    //         ], 500);
    //     }
    // }
    public function importBooking(Request $request)
    {
        $requestId = uniqid('booking_');

        $bookingJson = $request->getContent();

        $authResult = $this->authenticate($request);

        if (!$authResult['valid']) {
            Log::warning("BOOKING IMPORT AUTH FAILED", ['request_id' => $requestId]);
            return response()->json([
                'success' => false,
                'message' => $authResult['message']
            ], 401);
        }

        if (empty($bookingJson)) {
            return response()->json([
                'success' => false,
                'message' => 'No JSON payload received'
            ], 400);
        }

        $decoded = json_decode($bookingJson, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid JSON format'
            ], 422);
        }

        $bookingNo = $decoded['Booking']['BasicDetails']['BookingNo'] ?? 'UNKNOWN';

        try {
            $result = DB::select("
            SET NOCOUNT ON;
            DECLARE @OutputJson NVARCHAR(MAX);
            EXEC [dbo].[sp_API_CreateBookingJson]
                @JsonData = ?,
                @OutputJson = @OutputJson OUTPUT;
            SELECT @OutputJson AS OutputJson;
        ", [$bookingJson]);

            $outputJson = $result[0]->OutputJson ?? '{}';
            $spResult = json_decode($outputJson, true) ?? [];

            $bookingRefeID = $spResult['BookingRefID'] ?? $spResult['BookingRefeID'] ?? '';
            $spStatus      = $spResult['Status'] ?? '';
            $spRemark      = $spResult['Remark'] ?? null;

            Log::info("sp_API_CreateBookingJson result", [
                'request_id'     => $requestId,
                'booking_no'     => $bookingNo,
                'sp_raw_output'  => $outputJson,
                'sp_status'      => $spStatus,
                'BookingRefeID'  => $bookingRefeID,
                'sp_remarks'     => $spRemark,
            ]);

            $errorMsg = '';

            if ($spStatus === 'Failed' || str_contains(strtolower($spStatus), 'fail')) {
                $errorMsg = is_array($spRemark)
                    ? collect($spRemark)->pluck('Remark')->implode(', ')
                    : ($spRemark ?? 'Booking creation failed');
            } elseif (!empty($spRemark) && is_array($spRemark)) {
                $firstRemark = $spRemark[0]['Remark'] ?? '';
                if (
                    str_contains(strtolower($firstRemark), 'cannot') ||
                    str_contains(strtolower($firstRemark), 'does not exist') ||
                    str_contains(strtolower($firstRemark), 'already exists')
                ) {
                    $errorMsg = $firstRemark;
                }
            }

            if ($errorMsg !== '') {
                Log::warning("Booking creation failed from SP", [
                    'request_id' => $requestId,
                    'booking_no' => $bookingNo,
                    'error_msg'  => $errorMsg,
                ]);

                return response()->json([
                    'success'       => false,
                    'message'       => $errorMsg,
                    'booking_no'    => $bookingNo,
                    'BookingRefeID' => $bookingRefeID
                ], 422);
            }

            return response()->json([
                'success'       => true,
                'message'       => 'Booking created successfully',
                'booking_no'    => $bookingNo,
                'BookingRefeID' => $bookingRefeID,
            ], 200);
        } catch (\Exception $e) {
            Log::error("BOOKING IMPORT FAILED", [
                'request_id' => $requestId,
                'booking_no' => $bookingNo,
                'error'      => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to process booking data',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
