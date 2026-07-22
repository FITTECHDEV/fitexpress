<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DynamicReportExport;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function getReports()
    {
        Log::info('Report index page accessed', [
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);

        return view('reports.index');
    }

    public function generateReport(Request $request)
    {
        // Log request start
        Log::info('Report generation started', [
            'request_data' => $request->all(),
            'ip' => $request->ip(),
            'user_id' => auth()->id() ?? 'guest'
        ]);

        // Validate input
        $validator = $request->validate([
            'ReportType' => 'required|in:Standard,Manifest',
            'FromDate' => 'required|date',
            'ToDate' => 'required|date|after_or_equal:FromDate',
            'ShipmentNumber' => 'nullable|string|max:100',
            'ServiceType' => 'nullable|string|max:50',
            'DocumentType' => 'nullable|string|max:100',
            'Shipper' => 'nullable|string|max:100',
            'Consignee' => 'nullable|string|max:100',
            'Origin' => 'nullable|string|max:100',
            'Destination' => 'nullable|string|max:100',
            'ServiceProvider' => 'nullable|string|max:100',
            'ChargeableWeight' => 'nullable|numeric',
            'Status' => 'nullable|string|max:30',
            'GoodsDescription' => 'nullable|string|max:100',
        ]);

        Log::info('Report validation passed', [
            'report_type' => $request->input('ReportType'),
            'date_range' => $request->input('FromDate') . ' to ' . $request->input('ToDate')
        ]);

        // Prepare stored procedure parameters with logging
        $params = [
            'ShipmentNumber' => $request->input('ShipmentNumber') ?? null,
            'FromDate' => $request->input('FromDate'),
            'ToDate' => $request->input('ToDate'),
            'ServiceType' => $request->input('ServiceType') ?? null,
            'DocumentType' => $request->input('DocumentType') ?? null,
            'Shipper' => $request->input('Shipper') ?? null,
            'Consignee' => $request->input('Consignee') ?? null,
            'Origin' => $request->input('Origin') ?? null,
            'Destination' => $request->input('Destination') ?? null,
            'ServiceProvider' => $request->input('ServiceProvider') ?? null,
            'ChargeableWeight' => $request->input('ChargeableWeight') ?? null,
            'Status' => $request->input('Status') ?? null,
            'GoodsDescription' => $request->input('GoodsDescription') ?? null,
        ];

        // Log prepared parameters (excluding nulls for cleaner log)
        $nonNullParams = array_filter($params, function($value) {
            return !is_null($value) && $value !== '';
        });

        Log::info('Stored procedure parameters prepared', [
            'total_parameters' => count($params),
            'non_null_parameters' => $nonNullParams
        ]);

        try {
            // Select stored procedure based on ReportType
            $reportType = $request->input('ReportType');
            $storedProcedure = $reportType === 'Manifest'
                ? '[dbo].[sp_FITExpressManifestReport]'
                : '[dbo].[sp_FITExpressReport]';

            Log::info('Executing stored procedure', [
                'report_type' => $reportType,
                'stored_procedure' => $storedProcedure,
                'parameters' => $params,
                'execution_time' => Carbon::now()->toDateTimeString()
            ]);

            // Start timing the query execution
            $queryStartTime = microtime(true);

            // Execute the stored procedure
            $reportData = DB::select("SET NOCOUNT ON; EXEC $storedProcedure ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?", array_values($params));

            // Calculate query execution time
            $queryExecutionTime = microtime(true) - $queryStartTime;

            Log::info('Stored procedure executed successfully', [
                'stored_procedure' => $storedProcedure,
                'rows_returned' => count($reportData),
                'execution_time_seconds' => round($queryExecutionTime, 4),
                'report_type' => $reportType
            ]);

            // Check if the stored procedure returned an error or empty result
            if (empty($reportData)) {
                Log::warning('No data returned from stored procedure', [
                    'report_type' => $reportType,
                    'stored_procedure' => $storedProcedure,
                    'parameters' => $params,
                    'date_range' => $params['FromDate'] . ' to ' . $params['ToDate']
                ]);
                return back()->with('error', 'No data available for the provided criteria.');
            }

            // Check for error message in first row
            if (isset($reportData[0]->ErrorMessage)) {
                Log::error('Stored procedure returned error message', [
                    'report_type' => $reportType,
                    'stored_procedure' => $storedProcedure,
                    'error_message' => $reportData[0]->ErrorMessage,
                    'parameters' => $params,
                    'rows_returned' => count($reportData)
                ]);
                return back()->with('error', $reportData[0]->ErrorMessage);
            }

            // Log first row for debugging (optional, can be commented out in production)
            if (count($reportData) > 0) {
                Log::debug('Sample row from result', [
                    'first_row' => json_encode($reportData[0], JSON_PARTIAL_OUTPUT_ON_ERROR)
                ]);
            }

            // Generate filename based on ReportType
            $reportName = $reportType === 'Manifest'
                ? 'FITExpressManifestReport'
                : 'FITExpressReport';
            $filename = $reportName . '_' . Carbon::now()->format('Y-m-d_H-i-s') . '.xlsx';

            Log::info('Preparing Excel download', [
                'filename' => $filename,
                'rows_count' => count($reportData),
                'report_type' => $reportType
            ]);

            // Generate and download Excel file
            Log::info('Report generation completed successfully', [
                'filename' => $filename,
                'rows_count' => count($reportData),
                'report_type' => $reportType,
                'total_time_seconds' => round(microtime(true) - $queryStartTime, 4)
            ]);

            return Excel::download(new DynamicReportExport($reportData), $filename);

        } catch (\Illuminate\Database\QueryException $e) {
            // Log database specific errors
            Log::error('Database query exception during report generation', [
                'report_type' => $request->input('ReportType'),
                'stored_procedure' => $storedProcedure ?? 'N/A',
                'parameters' => $params,
                'error_code' => $e->errorInfo[0] ?? 'N/A',
                'sql_state' => $e->errorInfo[1] ?? 'N/A',
                'error_message' => $e->errorInfo[2] ?? $e->getMessage(),
                'exception' => $e->getTraceAsString(),
            ]);

            return back()->with('error', 'Database error occurred: ' . ($e->errorInfo[2] ?? $e->getMessage()));

        } catch (\Maatwebsite\Excel\Exceptions\NoTypeDetectedException $e) {
            // Log Excel specific errors
            Log::error('Excel export exception during report generation', [
                'report_type' => $request->input('ReportType'),
                'error_message' => $e->getMessage(),
                'data_count' => count($reportData ?? []),
                'exception' => $e->getTraceAsString(),
            ]);

            return back()->with('error', 'Failed to generate Excel file: ' . $e->getMessage());

        } catch (\Exception $e) {
            // Log all other unexpected errors
            Log::critical('Unexpected exception during report generation', [
                'report_type' => $request->input('ReportType'),
                'stored_procedure' => $storedProcedure ?? 'N/A',
                'parameters' => $params,
                'error_message' => $e->getMessage(),
                'error_code' => $e->getCode(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'exception_trace' => $e->getTraceAsString(),
            ]);

            // Handle unexpected errors
            return back()->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }
}
