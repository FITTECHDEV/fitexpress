<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\DukqaDocumentService;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class DukqaDocumentController extends Controller
{
    protected $documentService;

    public function __construct(DukqaDocumentService $documentService)
    {
        $this->documentService = $documentService;
    }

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

        // Validate incoming request
        $validator = Validator::make($request->all(), [
            'documents'     => 'required|array|min:1|max:10',
            'documents.*'   => 'file|mimes:pdf,doc,docx,jpg,jpeg,png,xlsx,xls|max:10240',
            'reference_id'  => 'nullable|string|max:255',
            'metadata'      => 'nullable|array',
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

        try {
            // Process and queue documents
            $result = $this->documentService->processDocuments(
                $request->file('documents'),
                $request->input('metadata', []),
                $request->input('reference_id'),
                $requestId
            );

            // Mark token as used (single-use enforcement)
            DB::table('API_Integration_tokens')
                ->where('id', $authResult['token_id'])
                ->update([
                    'is_used' => true,
                    'used_at' => now(),
                ]);

            Log::info("=== DUKQA UPLOAD REQUEST SUCCESS ===", [
                'request_id'      => $requestId,
                'processed_count' => count($result),
                'reference_id'    => $request->input('reference_id'),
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
public function getDocuments(Request $request)
{
    $requestId = uniqid('doc_get_');

    Log::info("=== DUKQA DOCUMENT RETRIEVAL START ===", [
        'request_id' => $requestId,
    ]);

    // Reuse existing token authentication (same as upload)
    $authResult = $this->authenticate($request);

    if (!$authResult['valid']) {
        Log::warning("DOCUMENT RETRIEVAL AUTH FAILED", [
            'request_id' => $requestId,
            'reason'     => $authResult['reason'],
        ]);

        return response()->json([
            'success' => false,
            'message' => $authResult['message']
        ], 401);
    }

    Log::info("Document retrieval authenticated", ['request_id' => $requestId]);

    // Validate query parameters
    $validator = Validator::make($request->query(), [
        'shipment_number' => 'required|string|max:100',
        'document_type'   => 'nullable|string|in:EPOD,INVOICE,POD,CONFIRMATION,ALL', // add your types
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
        // Query documents (adjust table/column names to your schema)
        $documents = DB::table('API_Integration_Stagging')
            ->where('Reference_id', $shipmentNumber)
            ->when($docType !== 'ALL', function ($q) use ($docType) {
                $q->where('Module', $docType); // or use a document_type column if you add one
            })
            ->where('Status', 'success')
            ->whereNotNull('azure_path')
            ->select('id', 'original_filename', 'azure_path', 'UploadedOn', 'Module')
            ->get();

        if ($documents->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No documents found for this shipment'
            ], 404);
        }

        $results = [];

        foreach ($documents as $doc) {
            // Generate fresh signed URL (valid for 7 days – adjust as needed)
            $signedUrl = Storage::disk('azure')->temporaryUrl(
                $doc->azure_path,
                now()->addDays(7),
                [
                    'response-content-disposition' => 'attachment; filename="' . urlencode($doc->original_filename) . '"'
                ]
            );

            $results[] = [
                'uploadId'       => $doc->id,
                'filename'       => $doc->original_filename,
                'document_type'  => $doc->Module ?? 'Unknown',
                'uploaded_on'    => $doc->UploadedOn,
                'download_url'   => $signedUrl,
                'expires_at'     => now()->addDays(7)->toIso8601String(),
            ];
        }

        Log::info("Documents retrieved successfully", [
            'request_id'      => $requestId,
            'shipment_number' => $shipmentNumber,
            'count'           => count($results),
        ]);

        return response()->json([
            'success'         => true,
            'message'         => 'Documents retrieved successfully',
            'shipment_number' => $shipmentNumber,
            'documents'       => $results
        ], 200);

    } catch (\Exception $e) {
        Log::error("DOCUMENT RETRIEVAL FAILED", [
            'request_id' => $requestId,
            'error'      => $e->getMessage(),
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Failed to retrieve documents',
            'error'   => $e->getMessage()
        ], 500);
    }
}


}
