<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DynamicReportExport;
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

        // Stored procedure parameters
        $params = [
            $request->input('ShipmentNumber') ?? '',
            $request->input('FromDate'),
            $request->input('ToDate'),
            $request->input('ServiceType') ?? '',
            $request->input('DocumentType') ?? '',
            $request->input('Shipper') ?? '',
            $request->input('Consignee') ?? '',
            $request->input('Origin') ?? '',
            $request->input('Destination') ?? '',
            $request->input('ServiceProvider') ?? '',
            $request->input('ChargeableWeight') ?? '',
            $request->input('Status') ?? '',
            $request->input('GoodsDescription') ?? ''
        ];

        try {
            // Execute the stored procedure
            $reportData = DB::select('SET NOCOUNT ON; EXEC sp_FITExpressReport ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?', $params);

            // Check if the stored procedure returned an error
            if (isset($reportData[0]->ErrorMessage)) {
                return back()->with('error', $reportData[0]->ErrorMessage);
            }

            // Generate and download Excel file
            return Excel::download(new DynamicReportExport($reportData), 'FITExpressReport.xlsx');
        } catch (\Exception $e) {
            // Handle unexpected errors
            return back()->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }


}
