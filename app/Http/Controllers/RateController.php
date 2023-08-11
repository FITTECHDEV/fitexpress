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
        $rate = DB::select("Select FC.ID, FC.RevenueOrCost,FC.ContractNo,FC.ContractType,FC.JobType,Cast(FC.EffectiveFrom as date) as FromDate, Cast(FC.EffectiveTo as Date) as ToDate,IsNull(CS.Description,'') as ServiceClass,
        Case When FC.JobType = 'Local' Then Isnull( (Select CL.Name from [OPSUAT].dbo.Cust_Location CL With (Nolock) Where CL.Code = FC.PlaceofReciept),'') Else
        Isnull( (Select CL.Name from [OPSUAT].dbo.Cust_Country CL With (Nolock) Where CL.Code = FC.CountryOrigin),'') End as OriginLocation,
        Isnull(FC.Rate, 0) AS FSCRate,FC.Currency,Isnull(CP.Name,'') as ServiceProvider
        from FIT_ExpressContract FC With (Nolock)
        Left Join [OPSUAT].dbo.Cust_ServiceClass CS With (nolock) on CS.Code = FC.ServiceClass
        Left Join Cust_ServiceProvider CP With (Nolock) on CP.Code = FC.ServiceProviderCode
        Where FC.IsEnabled =1 and FC.IsActive =1 and FC.IsDeleted = 0 and FC.ChargeCode = 'FS' and FC.ID = ?", [$rate_id]);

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

        $date = DB::select("Select Max(FC.EffectiveTo) + 1 as minDate
        from FIT_ExpressContract FC With (Nolock)
        Where FC.ChargeCode = 'FS' and
        FC.RevenueOrCost = ?
        and FC.ServiceType + ' ' + FC.JobType = ?
        and FC.ServiceProviderCode = ?", [$costorrevenue, $serviceAndProcess, $code]);

        // dd($costorrevenue, $serviceAndProcess, $code, $date[0]->minDate);
        $df = Carbon::parse($date[0]->minDate)->format('Y-m-d');
        $dt = Carbon::parse($date[0]->minDate)->addDay()->format('Y-m-d');

        return response()->json(['minFromDate' => $df, 'minToDate' => $dt]);
    }

    public function modelData()
    {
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
     * @param  \Illuminate\Http\Request  $request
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
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
