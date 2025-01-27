<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DynamicReportExport;
use Carbon\Carbon;
class ReportController extends Controller
{
    public function getReports()
    {
        return view('reports.index');
    }

    public function generateReport(Request $request)
    {
        // Validate input
        $request->validate([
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

        // Prepare stored procedure parameters
        $params = [
            $request->input('ShipmentNumber') ?? null,  // Pass NULL for empty values
            $request->input('FromDate'),
            $request->input('ToDate'),
            $request->input('ServiceType') ?? null,
            $request->input('DocumentType') ?? null,
            $request->input('Shipper') ?? null,
            $request->input('Consignee') ?? null,
            $request->input('Origin') ?? null,
            $request->input('Destination') ?? null,
            $request->input('ServiceProvider') ?? null,
            $request->input('ChargeableWeight') ?? null,
            $request->input('Status') ?? null,
            $request->input('GoodsDescription') ?? null,
        ];

        try {
            // Execute the stored procedure
            $reportData = DB::select('SET NOCOUNT ON; EXEC sp_FITExpressReport ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?', $params);

            // Check if the stored procedure returned an error or empty result
            if (empty($reportData)) {
                return back()->with('error', 'No data available for the provided criteria.');
            }

            if (isset($reportData[0]->ErrorMessage)) {
                return back()->with('error', $reportData[0]->ErrorMessage);
            }

            // Generate and download Excel file
            return Excel::download(new DynamicReportExport($reportData), 'FITExpressReport_' . Carbon::now()->format('Y-m-d_H-i-s') . '.xlsx');
        } catch (\Exception $e) {
            // Log the error for debugging (optional)
            \Log::error('Report generation failed: ' . $e->getMessage());

            // Handle unexpected errors
            return back()->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }


}
