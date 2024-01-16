<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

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
        $rate = DB::select("SET NOCOUNT ON; Exec sp_FSCViewDetails @FSCID = ?", [$rate_id]);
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
                    Exec [dbo].[sp_FSCRateList]
                @ContractType = ?,
                @Status = ?',
            [$filter, $variant]
        );


        return response()->json(['data' => $rate]);
    }

    public function getMinDate(Request $request)
    {

        $costorrevenue = $request->costorrevenue;
        $serviceAndProcess = trim($request->serviceAndProcess);
        $code = $request->code;
        $ServiceClass = $request->ServiceClass;

    //        dd($costorrevenue, $serviceAndProcess, $code, $ServiceClass);

        $date = DB::select('SET NOCOUNT ON;
                                Declare
                                @RevenueORCost as varchar(10),
                                @ServiceRequest as Varchar(20),
                                @ServiceProviderCode as Varchar(10),
                                @ServiceClass as Varchar(10),
                                @Status as varchar(10),
                                @Remark as Varchar(100),
                                @FromDate as Date,
                                @ToDate as Date
                                 Exec dbo.sp_GetFromandToDate
                                @RevenueORCost = ?,
                                @ServiceRequest = ?,
                                @ServiceProviderCode = ?,
                                @ServiceClass = ?,
								@Status = @Status Output,
								@Remark = @Remark Output,
								@FromDate =@FromDate Output,
								@ToDate =@ToDate output
								Select @Status as Status, @Remark as Remark, @FromDate as FromDate, @ToDate  as ToDate ',
            [$costorrevenue, $serviceAndProcess, $code, $ServiceClass]);

        $res = $date[0];
        return response()->json(['status' => $res->Status, 'remarks' => $res->Remark, 'fromDate' => $res->FromDate, 'toDate' => $res->ToDate]);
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
    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        if ($request->ProcedureType == 'Update') {
            $dd = [
                "ProcedureType" => $request->ProcedureType, // Add / Update
                "FSCRowId" => $request->FSCRowId,
                "ServiceAndProcess" => "",
                "ContractType" => "",
                "ServiceClass" => "",
                "ServiceProvider" => "", //code
                "serviceProviderID" => null,
                "From" => "",
                "To" => $request->To,
                "FSCRate" => $request->FSCRate, // rate
                "Currency" => $request->Currency,
                // "Origin" => "",
            ];

            $values = array_values($dd);
            dd($request, $values);
        } else {
            // dd($request);
            $validated = $request->validate(
                [
                    "ProcedureType" => "", // Add / Update
                    "FSCRowId" => "",
                    "ServiceAndProcess" => "",
                    "ContractType" => "",
                    "ServiceClass" => "",
                    "ServiceProvider" => "", //code
                    "serviceProviderID" => "",
                    "From" => "",
                    "To" => "",
                    "FSCRate" => "", // rate
                    "Currency" => "",
                    // "Origin" => "",
                ]
            );

            $values = array_values($validated);
        }


        $response = DB::select("SET NOCOUNT ON;
                Declare
                @ProcedureType as Varchar(10),
                @FSCRowId as Uniqueidentifier,
                @ServiceProcessType as Varchar(30),
                @RevenueCost as Varchar(10),
                @ServiceClass as Varchar(20),
                @ServiceProvideCode as Varchar(10),
                @ServiceProvideID as Uniqueidentifier,
                @EffectiveFrom as Date,
                @EffectiveTo as Date,
                @Rate as decimal(18,6),
                @RateCurr as Varchar(3),
                @Status as Varchar(30),
                @Remark as Varchar(1000)
                    Exec sp_FSCAddOrUpdate
                @ProcedureType = ?,
                @FSCRowId = ?,
                @ServiceProcessType = ?,
                @RevenueCost = ?,
                @ServiceClass = ?,
                @ServiceProvideCode = ?,
                @ServiceProvideID = ?,
                @EffectiveFrom = ?,
                @EffectiveTo = ?,
                @Rate = ?,
                @RateCurr = ?,
                @Status = @Status OUTPUT,
                @Remark = @Remark OUTPUT
                Select @Status as Status, @Remark as Remark", $values);

        return response()->json($response);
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
