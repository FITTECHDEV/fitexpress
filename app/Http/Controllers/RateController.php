<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class RateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $stats = DB::select("Select
        Count(Case When  DATEDIFF(DAY,cast(Getdate() as date),Cast(FC.EffectiveTO as Date)) >= 0 and FC.RevenueOrCost = 'Revenue' Then FC.id End) as RevenueActive,
        Count(Case When  DATEDIFF(DAY,cast(Getdate() as date),Cast(FC.EffectiveTO as Date)) < 0 and FC.RevenueOrCost = 'Revenue' Then FC.id End) as RevenueInActive,
        Count(Case When  DATEDIFF(DAY,cast(Getdate() as date),Cast(FC.EffectiveTO as Date)) >= 0 and FC.RevenueOrCost = 'Cost' Then FC.id End) as CostActive,
        Count(Case When  DATEDIFF(DAY,cast(Getdate() as date),Cast(FC.EffectiveTO as Date)) < 0 and FC.RevenueOrCost = 'Cost' Then FC.id End) as CostInActive,
        Count(Id) as Total from FIT_ExpressContract FC With (Nolock)
            Where FC.IsEnabled =1 and FC.IsActive =1 and FC.IsDeleted = 0 and FC.ChargeCode = 'FS'")[0];

        return view('settings.shipmentRates', compact('stats'));
    }

    public function getRate($rate_id)
    {
        $rate = DB::select("SET NOCOUNT ON; Exec sp_FITExpress_FSC_ViewDetails @FSCID = ?", [$rate_id]);
        $currencies = DB::select('SET NOCOUNT ON;
                    Declare
                    @OfficeID as Uniqueidentifier,
                    @Filter as Varchar(50)
                        Exec [dbo].[sp_CurrencyList]
                    @OfficeID = ?,
                    @Filter = ?', [auth()->user()->OfficeID, '']);


        return response()->json(['rate' => $rate[0], 'currencies' => $currencies]);
    }


    public function getFSCRates($filter = null, $variant = 1)
    {
        $rate = DB::select(
            'SET NOCOUNT ON;
                Declare @ContractType as VarChar(30),
                    @Status as bit = 1
                    Exec [dbo].[sp_FITExpress_FSC_RateList]
                @ContractType = ?,
                @Status = ?',
            [$filter, $variant]
        );


        return response()->json(['data' => $rate]);
    }

    // public function getMinDate(Request $request)
    // {
    //     $costorrevenue = $request->costorrevenue;
    //     $serviceAndProcess = trim($request->serviceAndProcess);
    //     $code = $request->code;
    //     $ServiceClass = $request->ServiceClass;
    //     $OriginCountry = $request->OriginCountry ?? 'KE'; // ✅ must be provided or defaulted

    //     $query = "
    //     SET NOCOUNT ON;

    //     DECLARE
    //         @Status VARCHAR(10),
    //         @Remark VARCHAR(100),
    //         @FromDate DATE,
    //         @ToDate DATE;

    //     EXEC dbo.sp_FITExpress_FSC_GetFromandToDate
    //         @RevenueORCost = ?,
    //         @ServiceRequest = ?,
    //         @ServiceProviderCode = ?,
    //         @ServiceClass = ?,
    //         @OriginCountry = ?,
    //         @Status = @Status OUTPUT,
    //         @Remark = @Remark OUTPUT,
    //         @FromDate = @FromDate OUTPUT,
    //         @ToDate = @ToDate OUTPUT;

    //     SELECT
    //         @Status AS Status,
    //         @Remark AS Remark,
    //         @FromDate AS FromDate,
    //         @ToDate AS ToDate;
    //  ";

    //     $result = DB::select($query, [
    //         $costorrevenue,
    //         $serviceAndProcess,
    //         $code,
    //         $ServiceClass,
    //         $OriginCountry
    //     ]);

    //     if (empty($result)) {
    //         return response()->json(['status' => 'Failed', 'remarks' => 'No result returned from stored procedure.'], 500);
    //     }

    //     $res = $result[0];
    //     return response()->json([
    //         'status' => $res->Status,
    //         'remarks' => $res->Remark,
    //         'fromDate' => $res->FromDate,
    //         'toDate' => $res->ToDate
    //     ]);
    // }

    public function getMinDate(Request $request)
    {
        // ✅ Retrieve input parameters
        $costorrevenue = $request->costorrevenue;
        $serviceAndProcess = trim($request->serviceAndProcess);
        $code = $request->code;
        $ServiceClass = $request->ServiceClass;
        $OriginCountry = $request->OriginCountry;

        // ✅ Validate required fields
        $validator = Validator::make($request->all(), [
            'costorrevenue'     => 'required|string',
            'serviceAndProcess' => 'required|string',
            'code'              => 'required|string',
            'ServiceClass'      => 'nullable|string', // Allow null since SP accepts empty class
            'OriginCountry'     => 'required|string|size:2', // 2-letter country code
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'Failed',
                'remarks' => $validator->errors()->first()
            ], 400);
        }

        // ✅ Log inputs for debugging
        Log::info('getMinDate parameters:', [
            'costorrevenue'     => $costorrevenue,
            'serviceAndProcess' => $serviceAndProcess,
            'code'              => $code,
            'ServiceClass'      => $ServiceClass,
            'OriginCountry'     => $OriginCountry
        ]);

        // ✅ Define the SQL query
        $query = "
        SET NOCOUNT ON;

        DECLARE
            @Status VARCHAR(10),
            @Remark VARCHAR(100),
            @FromDate DATE,
            @ToDate DATE;

        EXEC dbo.sp_FITExpress_FSC_GetFromandToDate
            @RevenueORCost      = ?,
            @ServiceRequest     = ?,
            @ServiceProviderCode = ?,
            @ServiceClass       = ?,
            @OriginCountry      = ?,
            @Status             = @Status OUTPUT,
            @Remark             = @Remark OUTPUT,
            @FromDate           = @FromDate OUTPUT,
            @ToDate             = @ToDate OUTPUT;

        SELECT
            @Status AS Status,
            @Remark AS Remark,
            @FromDate AS FromDate,
            @ToDate AS ToDate;
    ";

        try {
            // ✅ Execute stored procedure
            $result = DB::select($query, [
                $costorrevenue,
                $serviceAndProcess,
                $code,
                $ServiceClass,
                $OriginCountry
            ]);

            // ✅ Handle empty response
            if (empty($result)) {
                Log::error('No result from stored procedure', [
                    'parameters' => compact('costorrevenue', 'serviceAndProcess', 'code', 'ServiceClass', 'OriginCountry')
                ]);

                return response()->json([
                    'status'  => 'Failed',
                    'remarks' => 'No result returned from stored procedure.'
                ], 500);
            }

            // ✅ Return result
            $res = $result[0];
            return response()->json([
                'status'   => $res->Status,
                'remarks'  => $res->Remark,
                'fromDate' => $res->FromDate,
                'toDate'   => $res->ToDate
            ]);
        } catch (\Exception $e) {
            // ✅ Log and handle exceptions
            Log::error('Error executing getMinDate: ' . $e->getMessage(), [
                'parameters' => compact('costorrevenue', 'serviceAndProcess', 'code', 'ServiceClass', 'OriginCountry')
            ]);

            return response()->json([
                'status'  => 'Failed',
                'remarks' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }



    public function modelData(Request $request)
    {
        if ($request->has('filter') && $request->filter != 'null') {

            $serviceType = $request->filter;

            $serviceProviders = DB::select(DB::raw("Select * from Cust_ServiceProvider as CS where charindex(:serviceType, ServiceType) > 0"), ['serviceType' => $serviceType]);

            return response()->json([
                'serviceProviders' => $serviceProviders,
            ]);
        }
        // service and process sp
        $serviceProcesses = DB::table('sys_ServiceProcess')->get();
        // contract type sp
        $contractTypes = ['Revenue', 'Cost'];
        // service class sp
        $serviceClasses = DB::select('EXEC sp_ServiceClass');
        // origin sp
        $countries = Cache::rememberForever('countries', function () {
            return DB::select(
                'SET NOCOUNT ON;
                                DECLARE @Filter AS Varchar(50);
                                EXEC sp_CountryList @Filter = ?',
                ['']
            );
        });

        // service provider sp
        $serviceProviders = DB::table('Cust_ServiceProvider')->get();

        // currency sp
        $currencies = DB::select('SET NOCOUNT ON;
                Declare
                @OfficeID as Uniqueidentifier,
                @Filter as Varchar(50)
                    Exec [dbo].[sp_CurrencyList]
                @OfficeID = ?,
                @Filter = ?', [auth()->user()->OfficeID, '']);

        // $currency = DB::select('SET NOCOUNT ON;
        //         Declare
        //         @OfficeID as Uniqueidentifier = Null
        //         @Filter as Varchar(50)
        //             Exec [dbo].[sp_BaseOfficeCurrency]
        //         @OfficeID = ?,
        //         @Filter = ?', [auth()->user()->OfficeID, '']);

        // From date query
        $fromdate = Carbon::now()->format('Y-m-d');

        return response()->json([
            'data' => [
                'serviceProcesses' => $serviceProcesses,
                'contractTypes' => $contractTypes,
                'serviceClasses' => $serviceClasses,
                'countries' => $countries,
                'serviceProviders' => $serviceProviders,
                'currencies' => $currencies,
                'From' => $fromdate
            ]
        ]);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    // public function store(Request $request): \Illuminate\Http\JsonResponse
    // {
    //     if ($request->ProcedureType == 'Update') {
    //         $dd = [
    //             "ProcedureType" => $request->ProcedureType, // Add / Update
    //             "FSCRowId" => $request->FSCRowId,
    //             "ServiceAndProcess" => "",
    //             "ContractType" => "",
    //             "ServiceClass" => "",
    //             "ServiceProvider" => "", //code
    //             "serviceProviderID" => null,
    //             "From" => "",
    //             "To" => $request->To,
    //             "FSCRate" => $request->FSCRate, // rate
    //             "Currency" => $request->Currency,
    //             // "Origin" => "",
    //         ];

    //         $values = array_values($dd);
    //         dd($request, $values);
    //     } else {
    //         // dd($request);
    //         $validated = $request->validate(
    //             [
    //                 "ProcedureType" => "", // Add / Update
    //                 "FSCRowId" => "",
    //                 "ServiceAndProcess" => "",
    //                 "ContractType" => "",
    //                 "ServiceClass" => "",
    //                 "ServiceProvider" => "", //code
    //                 "serviceProviderID" => "",
    //                 "From" => "",
    //                 "To" => "",
    //                 "FSCRate" => "", // rate
    //                 "Currency" => "",
    //                 // "Origin" => "",
    //             ]
    //         );

    //         $values = array_values($validated);
    //     }


    //     $response = DB::select("
    //  SET NOCOUNT ON;
    //  DECLARE
    //     @ProcedureType AS VARCHAR(10),
    //     @FSCRowId AS UNIQUEIDENTIFIER,
    //     @ServiceProcessType AS VARCHAR(30),
    //     @RevenueCost AS VARCHAR(10),
    //     @ServiceClass AS VARCHAR(20),
    //     @ServiceProvideCode AS VARCHAR(10),
    //     @ServiceProvideID AS UNIQUEIDENTIFIER,
    //     @EffectiveFrom AS DATE,
    //     @EffectiveTo AS DATE,
    //     @OriginCountry AS VARCHAR(3),   -- ✅ ADD THIS
    //     @Rate AS DECIMAL(18,6),
    //     @RateCurr AS VARCHAR(3),
    //     @Status AS VARCHAR(30),
    //     @Remark AS VARCHAR(1000)

    //  EXEC sp_FITExpress_FSC_AddorUpdate
    //     @ProcedureType = ?,
    //     @FSCRowId = ?,
    //     @ServiceProcessType = ?,
    //     @RevenueCost = ?,
    //     @ServiceClass = ?,
    //     @ServiceProvideCode = ?,
    //     @ServiceProvideID = ?,
    //     @EffectiveFrom = ?,
    //     @EffectiveTo = ?,
    //     @OriginCountry = ?,   -- ✅ ADD THIS TOO
    //     @Rate = ?,
    //     @RateCurr = ?,
    //     @Status = @Status OUTPUT,
    //     @Remark = @Remark OUTPUT;

    //     SELECT @Status AS Status, @Remark AS Remark;
    //     ", [
    //         $request->ProcedureType,
    //         $request->FSCRowId,
    //         $request->ServiceAndProcess,
    //         $request->ContractType,
    //         $request->ServiceClass,
    //         $request->ServiceProvider,
    //         $request->serviceProviderID,
    //         $request->From,
    //         $request->To,
    //         $request->Origin,       // ✅ include this (KE)
    //         $request->FSCRate,
    //         $request->Currency,
    //     ]);


    //     return response()->json($response);
    // }

    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        // Validation rules
        $rules = [
            "ProcedureType" => "required|string|in:Add,Update",
            "FSCRowId" => "nullable|string",
            "ServiceAndProcess" => "required|string",
            "ContractType" => "required|string",
            "ServiceClass" => "nullable|string",
            "ServiceProvider" => "required|string",
            "serviceProviderID" => "nullable|string",
            "From" => "required|date",
            "To" => "nullable|date",
            "FSCRate" => "required|numeric",
            "Currency" => "required|string|max:3",
            "Origin" => "required|string|max:3",
        ];

        // Validate the request
        $validated = $request->validate($rules);

        try {
            // Execute the stored procedure
            $response = DB::select("
            SET NOCOUNT ON;
            DECLARE
                @ProcedureType AS VARCHAR(10),
                @FSCRowId AS UNIQUEIDENTIFIER,
                @ServiceProcessType AS VARCHAR(30),
                @RevenueCost AS VARCHAR(10),
                @ServiceClass AS VARCHAR(20),
                @ServiceProvideCode AS VARCHAR(10),
                @ServiceProvideID AS UNIQUEIDENTIFIER,
                @EffectiveFrom AS DATE,
                @EffectiveTo AS DATE,
                @OriginCountry AS VARCHAR(3),
                @Rate AS DECIMAL(18,6),
                @RateCurr AS VARCHAR(3),
                @Status AS VARCHAR(30),
                @Remark AS VARCHAR(1000)

            EXEC sp_FITExpress_FSC_AddorUpdate
                @ProcedureType = ?,
                @FSCRowId = ?,
                @ServiceProcessType = ?,
                @RevenueCost = ?,
                @ServiceClass = ?,
                @ServiceProvideCode = ?,
                @ServiceProvideID = ?,
                @EffectiveFrom = ?,
                @EffectiveTo = ?,
                @OriginCountry = ?,
                @Rate = ?,
                @RateCurr = ?,
                @Status = @Status OUTPUT,
                @Remark = @Remark OUTPUT;

            SELECT @Status AS Status, @Remark AS Remark;
        ", [
                $validated['ProcedureType'],
                $validated['FSCRowId'],
                $validated['ServiceAndProcess'],
                $validated['ContractType'],
                $validated['ServiceClass'],
                $validated['ServiceProvider'],
                $validated['serviceProviderID'],
                $validated['From'],
                $validated['To'],
                $validated['Origin'],
                $validated['FSCRate'],
                $validated['Currency'],
            ]);

            return response()->json($response);
        } catch (\Exception $e) {
            return response()->json([
                [
                    'Status' => 'Failed',
                    'Remark' => 'An error occurred: ' . $e->getMessage()
                ]
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
