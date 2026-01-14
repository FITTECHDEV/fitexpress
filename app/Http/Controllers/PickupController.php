<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use App\Models\FIT_ExpressPickupRequest;
use Illuminate\Support\Facades\DB;
use App\Models\FIT_ExpressPickupAllocation;
use Ramsey\Uuid\Uuid;
use PDO;
use Carbon\Carbon;
use App\Models\UserProfile;
use Illuminate\Support\Facades\Validator;


class PickupController extends Controller
{


    /**
     * Display the pickup dashboard with stats
     */
    public function dashboard()
    {
        // Base query that applies customer filter if user is a customer
        $baseQuery = function () {
            $query = FIT_ExpressPickupRequest::where('IsActive', true)
                ->where('IsDeleted', false);

            // If user is a customer, only show their pickups
            $customerCode = $this->getCustomerCode();
            if ($customerCode) {
                $query->where('CustomerCode', $customerCode);
            }

            return $query;
        };

       $stats = (object) [
        'requests' => $baseQuery()->where('Status', 'Request')->count(),
        'pending_pickup' => $baseQuery()->where('Status', 'Pending Pickup')->count(),
        'allocated' => $baseQuery()->where('Status', 'Allocated')->count(),

        // ➕ NEW: Add the 'arrived' status count
        'arrived' => $baseQuery()->where('Status', 'Arrived')->count(),

        'picked' => $baseQuery()->where('Status', 'Picked')->count(),
        'delivered' => $baseQuery()->whereIn('Status', ['Received At Hub', 'Delivered'])->count(),
        'cancelled' => $baseQuery()->where('Status', 'Cancelled')->count(),

        'overdue' => $baseQuery()
            // 📝 UPDATED: Added 'Arrived' to the list of statuses to exclude
            ->whereNotIn('Status', ['Arrived', 'Picked', 'Delivered', 'Cancelled', 'Received At Hub'])
            ->whereRaw("RequestedPickupDate < DATEADD(HOUR, 3, GETDATE())")
            ->count(),

        'total' => $baseQuery()->count(),
    ];

        // Determine if user is admin
        $isAdmin = false;
        $user = Auth::user();
        if ($user) {
            $profile = UserProfile::where('UserID', $user->ID)->first();
            $isAdmin = $profile && $profile->IsAdmin == 1;
        }

        return view('pickups.dashboard', compact('stats', 'isAdmin'));
    }


    /**
     * Get pickups data for DataTable
     */
    public function getPickups($filter = 'all')
    {
        try {
            $query = FIT_ExpressPickupRequest::with('allocation')
                ->where('IsActive', true)
                ->where('IsDeleted', false);

            // Apply customer filter if user is a customer (not admin)
            $customerCode = $this->getCustomerCode();
            if ($customerCode) {
                $query->where('CustomerCode', $customerCode);
            }

            switch (strtolower($filter)) {
                case 'requests':
                    $query->where('Status', 'Request');
                    break;
                case 'pending_pickup':
                    $query->where('Status', 'Pending Pickup');
                    break;
                case 'allocated':
                    $query->where('Status', 'Allocated');
                    break;
                case 'arrived':
                    $query->where('Status', 'Arrived');
                    break;
                case 'picked':
                    $query->where('Status', 'Picked'); // ✅ This will now work
                    break;
                case 'delivered':
                    $query->whereIn('Status', ['Received At Hub', 'Delivered']); // ✅ Fixed
                    break;
                case 'cancelled':
                    $query->where('Status', 'Cancelled');
                    break;
                case 'overdue':
                    $query->whereNotIn('Status', ['Picked', 'Delivered', 'Cancelled', 'Received At Hub']) // ✅ Added 'Received At Hub'
                        ->whereRaw("RequestedPickupDate < DATEADD(HOUR, 3, GETDATE())");
                    break;
                case 'all':
                default:
                    break;
            }

            // Sort by pickup number - handles both KE and KEP prefixes
            $query->orderByRaw("
            CASE
                WHEN PickupRequestNo LIKE 'KEP%' THEN CAST(SUBSTRING(PickupRequestNo, 4, LEN(PickupRequestNo) - 3) AS BIGINT)
                WHEN PickupRequestNo LIKE 'KE%' THEN CAST(SUBSTRING(PickupRequestNo, 3, LEN(PickupRequestNo) - 2) AS BIGINT)
                ELSE 0
            END DESC
        ");

            $pickups = $query->get()->map(function ($pickup) {
                // ... rest of your existing code
                $allocation = $pickup->allocation;

                $requestDate = 'N/A';
                if ($pickup->CreatedOn) {
                    try {
                        $requestDate = \Carbon\Carbon::parse($pickup->CreatedOn)->format('Y-m-d');
                    } catch (\Exception $e) {
                        Log::warning('Invalid CreatedOn in list', ['id' => $pickup->Id, 'raw' => $pickup->CreatedOn]);
                    }
                }

                $pickupDateFormatted = 'Not scheduled';
                if ($pickup->RequestedPickupDate && strlen($pickup->RequestedPickupDate) >= 14) {
                    $clean = substr(preg_replace('/\D/', '', $pickup->RequestedPickupDate), 0, 14);
                    if (strlen($clean) === 14) {
                        try {
                            $carbonDate = \Carbon\Carbon::createFromFormat('YmdHis', $clean);
                            if ($carbonDate) {
                                $pickupDateFormatted = $carbonDate->format('Y-m-d H:i');
                            }
                        } catch (\Exception $e) {
                            Log::warning('Failed to parse RequestedPickupDate in list', [
                                'id' => $pickup->Id,
                                'raw' => $pickup->RequestedPickupDate,
                                'cleaned' => $clean
                            ]);
                        }
                    }
                }

                $finalPickupDate = ($allocation && $allocation->AllocatedOn)
                    ? \Carbon\Carbon::parse($allocation->AllocatedOn)->format('Y-m-d H:i')
                    : $pickupDateFormatted;

                return [
                    'id' => $pickup->Id,
                    'pickup_no' => $pickup->PickupRequestNo ?? 'N/A',
                    'customer_name' => $pickup->CompanyName,
                    'DT_RowId' => 'row_' . $pickup->Id,
                    'DT_RowData' => ['pickup_id' => $pickup->Id],
                    'address' => trim($pickup->AddressLine1 . ' ' . ($pickup->AddressLine2 ?? '')),
                    'request_date' => $requestDate,
                    'pickup_date' => $finalPickupDate,
                    'status' => $pickup->Status ?? 'Request',
                    'driver_name' => $allocation ? ($allocation->AllocatedTo ?? 'Not assigned') : 'Not assigned',
                    'driver_phone' => $pickup->allocation->AllocatedToPhoneNo ?? null,
                    'vehicle' => $allocation ? ($allocation->VehicleNo ?? 'N/A') : 'N/A',
                    'phone' => ($pickup->ContactPhoneNoCode ?? '') . ' ' . ($pickup->ContactPhoneNo ?? ''),
                    'notes' => $pickup->ShipmentInstruction ?? ($allocation ? ($allocation->AllocationRemark ?? 'No notes') : 'No notes')
                ];
            });

            return response()->json([
                'data' => $pickups
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching pickups', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error fetching pickups: ' . $e->getMessage()
            ], 500);
        }
    }

    //----------------
    /**
     * Store a new pickup request using stored procedure
     */
    /**
     * Store a new pickup request using stored procedure
     */
    public function store(Request $request)
    {
        try {
            Log::info('Pickup creation request data', [
                'input' => $request->all(),
                'user'  => Auth::user() ? Auth::user()->name : 'Guest'
            ]);

            $validated = $request->validate([
                'shippersAccountNumber'   => 'required|string|max:50',
                'shipFromName'            => 'required|string|max:100',
                'shipFromAttentionName'   => 'nullable|string|max:100',
                'shipFromAddressLineOne'  => 'required|string|max:200',
                'shipFromAddressLineTwo'  => 'nullable|string|max:200',
                'shipFromCity'            => 'required|string|max:100',
                'shipFromProvinceState'   => 'nullable|string|max:50',
                'shipFromPostalZipCode'   => 'nullable|string|max:20',
                'shipFromEmail'           => 'nullable|email|max:100',
                'shipFromPhoneNumberCode' => 'nullable|string|max:20',
                'shipFromPhoneNumber'     => 'required|string|max:50',
                'packageType'             => 'required|string|max:50',
                'packageQuantity'         => 'required|integer|min:1',
                'pickupDate'              => 'required|date|after_or_equal:today',
                'pickupTime'              => 'required|string',
            ]);

            $user          = Auth::user()->name ?? 'System';
            $officeCode    = Session::get('SysCountryCode', 'UPS');
            $countryCode   = Session::get('CountryCode', 'KE');
            $provinceCode  = $request->input('provinceCode', '');

            $pickupDateTime      = \Carbon\Carbon::parse("{$validated['pickupDate']} {$validated['pickupTime']}");
            $submittedDatetime   = now()->format('YmdHis');
            $requestedPickupDate = $pickupDateTime->format('YmdHis');

            $inputJson = json_encode([
                'OperationType'       => 'PickupRequest',
                'SubmittedDatetime'   => $submittedDatetime,
                'SubmittedBy'         => $user,
                'Action'              => 'Add',
                'OfficeCode'          => $officeCode,
                'CustomerCode'        => $validated['shippersAccountNumber'],
                'CompanyName'         => $validated['shipFromName'],
                'AttentionName'       => $validated['shipFromAttentionName'] ?? '',
                'AddressLine1'        => $validated['shipFromAddressLineOne'],
                'AddressLine2'        => $validated['shipFromAddressLineTwo'] ?? '',
                'City'                => $validated['shipFromCity'],
                'ProvinceName'        => $validated['shipFromProvinceState'] ?? '',
                'ProvinceCode'        => $provinceCode,
                'PinCode'             => $validated['shipFromPostalZipCode'] ?? '',
                'CountryCode'         => $countryCode,
                'ContactPhoneNoCode'  => $validated['shipFromPhoneNumberCode'] ?? '+254',
                'ContactPhoneNo'      => $validated['shipFromPhoneNumber'],
                'ContractEmailID'     => $validated['shipFromEmail'] ?? '',
                'ShipmentInstruction' => $validated['shipFromAttentionName']
                    ? 'Contact: ' . $validated['shipFromAttentionName']
                    : 'Pickup Request',
                'TotalPackage'        => $validated['packageQuantity'],
                'PackageType'         => $validated['packageType'],
                'RequestedPickupDate' => $requestedPickupDate,
            ], JSON_UNESCAPED_SLASHES);

            Log::info('SP Input JSON', ['json' => $inputJson]);

            // Execute SP
            $pdo = DB::connection()->getPdo();
            $sql = "
             SET NOCOUNT ON;

            DECLARE @OutputJson VARCHAR(MAX);
            EXEC sp_FIT_ExpressPickupRequest @InputJson = :inputJson, @OutputJson = @OutputJson OUTPUT;
            SELECT @OutputJson AS OutputJson;
            ";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':inputJson', $inputJson, \PDO::PARAM_STR);
            $stmt->execute();

            $result = $stmt->fetch(\PDO::FETCH_ASSOC);
            $outputJson = $result['OutputJson'] ?? null;

            Log::info('SP Raw Output', ['output' => $outputJson]);

            // Handle output
            if ($outputJson === null) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pickup request created successfully',
                    'remarks' => []
                ]);
            }

            $response = json_decode($outputJson, true);

            if (!is_array($response) || !isset($response['Status'])) {
                Log::error('Invalid SP Output JSON', ['output' => $outputJson]);
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid response from stored procedure',
                    'raw' => $outputJson
                ], 500);
            }

            $isSuccess = false;
            $remarks = [];

            if (isset($response['Status']) && $response['Status'] === 'Success') {
                $isSuccess = true;
            }

            if (isset($response['Remarks']) && is_array($response['Remarks'])) {
                foreach ($response['Remarks'] as $r) {
                    if (isset($r['Remark'])) {
                        $remark = trim($r['Remark']);
                        $remarks[] = $remark;
                        if (strcasecmp($remark, 'Success') === 0) {
                            $isSuccess = true;
                        }
                    }
                }
            }

            if ($isSuccess) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pickup request created successfully',
                    'remarks' => $remarks
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to create pickup request',
                'errors' => $remarks
            ], 422);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed', ['errors' => $e->errors()]);
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Unexpected error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get a specific pickup by ID
     */
    public function show($id)
{
    try {
        $query = FIT_ExpressPickupRequest::with('allocation')
            ->where('Id', $id)
            ->where('IsActive', true)
            ->where('IsDeleted', false);

        // Apply customer filter if user is a customer
        $customerCode = $this->getCustomerCode();
        if ($customerCode) {
            $query->where('CustomerCode', $customerCode);
        }

        $pickup = $query->first();

        if (!$pickup) {
            return response()->json([
                'success' => false,
                'message' => 'Pickup not found'
            ], 404);
        }

        $data = [
            'id' => $pickup->Id,
            'pickup_request_no' => $pickup->PickupRequestNo,
            'customer_name' => $pickup->CompanyName,
            'phone' => $pickup->ContactPhoneNoCode . $pickup->ContactPhoneNo,
            'address' => trim($pickup->AddressLine1 . ' ' . $pickup->AddressLine2 . ', ' . $pickup->City),
            'status' => $pickup->Status,
            'request_date' => $pickup->CreatedOn ? Carbon::parse($pickup->CreatedOn)->format('Y-m-d H:i') : 'N/A',
            'pickup_date' => $pickup->RequestedPickupDate ? Carbon::parse($pickup->RequestedPickupDate)->format('Y-m-d H:i') : 'N/A',
            'notes' => $pickup->ShipmentInstruction,
            'driver_name' => $pickup->allocation->AllocatedTo ?? null,
            'driver_phone' => $pickup->allocation->AllocatedToPhoneNo ?? null,
            'vehicle' => $pickup->allocation->VehicleNo ?? null,
            'vehicle_type' => $pickup->allocation->VehicleType ?? null,

            // ✅ MILESTONE DATES - These are the important additions:
            'allocated_date' => $pickup->allocation && $pickup->allocation->AllocatedOn
                ? Carbon::parse($pickup->allocation->AllocatedOn)->format('Y-m-d H:i')
                : null,
            'arrived_date' => $pickup->allocation && $pickup->allocation->ArrivalAtLocation
                ? Carbon::parse($pickup->allocation->ArrivalAtLocation)->format('Y-m-d H:i')
                : null,
            'picked_date' => $pickup->allocation && $pickup->allocation->DepartureFromLocation
                ? Carbon::parse($pickup->allocation->DepartureFromLocation)->format('Y-m-d H:i')
                : null,
            'received_date' => $pickup->allocation && $pickup->allocation->ReceivedAtHub
                ? Carbon::parse($pickup->allocation->ReceivedAtHub)->format('Y-m-d H:i')
                : null,
            'picked_remark' => $pickup->allocation->PickupRemark ?? null,

            'cancelled_by' => $pickup->CancelledBy ?? null,
            'cancelled_on' => $pickup->CancelledOn ? Carbon::parse($pickup->CancelledOn)->format('Y-m-d H:i') : null,
            'cancel_reason' => $pickup->CancelledRemark ?? null,
        ];

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    } catch (\Exception $e) {
        Log::error('Error fetching pickup details', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Error fetching pickup details: ' . $e->getMessage()
        ], 500);
    }
}

    /**
     * Allocate a driver to a pickup
     */

    public function allocate(Request $request)
    {
        try {
            $validated = $request->validate([
                'pickupId' => 'required|string',
                'driverName' => 'required|string|max:100',
                'driverPhone' => 'required|string|max:50',
                'vehicleNo' => 'required|string|max:50',
                'vehicleType' => 'required|string|max:50',
                'notes' => 'nullable|string|max:200'
            ]);

            // Get the pickup request using GUID
            $query = FIT_ExpressPickupRequest::where('Id', $validated['pickupId'])
                ->where('IsActive', true)
                ->where('IsDeleted', false);

            $customerCode = $this->getCustomerCode();
            if ($customerCode) {
                $query->where('CustomerCode', $customerCode);
            }

            $pickup = $query->first();

            if (!$pickup) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pickup not found or you do not have permission to allocate it'
                ], 404);
            }

            // CRITICAL: SP needs these
            $pickupRequestNo = $pickup->PickupRequestNo;
            $officeCode = $pickup->OfficeCode;

            if (empty($pickupRequestNo) || empty($officeCode)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid pickup data: missing request number or office code'
                ], 400);
            }

            $user = Auth::user()->name ?? 'System';

            // EXACT 14-digit format: YYYYMMDDHHMMSS
            $now = now();
            $submittedDatetime = $now->format('YmdHis'); // e.g., 20251104171533

            // BUILD JSON EXACTLY AS SP EXPECTS
            $inputJson = json_encode([
                'OperationType' => 'PickupAllocation',
                'SubmittedDatetime' => $submittedDatetime,
                'SubmittedBy' => $user,
                'Action' => 'Add',
                'OfficeCode' => $officeCode,
                'PickupRequestNo' => $pickupRequestNo,
                'AllocatedTo' => $validated['driverName'],
                'AllocatedToPhoneNo' => $validated['driverPhone'],
                'AllocationRemark' => $validated['notes'] ?? '',
                'VehicleNo' => $validated['vehicleNo'],
                'VehicleType' => $validated['vehicleType']
            ], JSON_UNESCAPED_SLASHES);

            Log::info('SP Input JSON', [
                'pickup_no' => $pickupRequestNo,
                'office_code' => $officeCode,
                'input_json' => $inputJson
            ]);

            // Execute SP
            $pdo = DB::connection()->getPdo();
            $sql = "
            SET NOCOUNT ON;
            DECLARE @OutputJson NVARCHAR(MAX);
            EXEC sp_FIT_ExpressPickupAllocation_Add
                @InputJson = :inputJson,
                @OutputJson = @OutputJson OUTPUT;
            SELECT @OutputJson AS OutputJson;
        ";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':inputJson', $inputJson, PDO::PARAM_STR);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $outputJson = $result['OutputJson'] ?? null;

            Log::info('SP Output', ['output' => $outputJson]);

            if (!$outputJson) {
                return response()->json([
                    'success' => false,
                    'message' => 'No response from stored procedure'
                ], 500);
            }

            $response = json_decode($outputJson, true);

            if (!is_array($response) || !isset($response['Status'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid SP response format',
                    'raw' => $outputJson
                ], 500);
            }

            $remarks = $response['Remarks'] ?? [];
            $remarkTexts = array_column($remarks, 'Remark');

            $isSuccess = ($response['Status'] === 'Success') ||
                in_array(true, array_map(fn($r) => stripos($r, 'sucessfully') !== false, $remarkTexts));

            if ($isSuccess) {
                return response()->json([
                    'success' => true,
                    'message' => 'Driver allocated successfully',
                    'remarks' => $remarkTexts
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to allocate driver',
                'errors' => $remarkTexts
            ], 422);
        } catch (\Exception $e) {
            Log::error('Allocation Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel a pickup request
     */
    /**
     * Cancel a pickup request using stored procedure
     */
    public function cancel(Request $request)
    {
        try {
            $validated = $request->validate([
                'pickupId' => 'required|string',
                'reason' => 'required|string'
            ]);

            // Get the pickup to retrieve the PickupRequestNo
            $query = FIT_ExpressPickupRequest::where('Id', $validated['pickupId'])
                ->where('IsActive', true)
                ->where('IsDeleted', false);

            // Apply customer filter if user is a customer
            $customerCode = $this->getCustomerCode();
            if ($customerCode) {
                $query->where('CustomerCode', $customerCode);
            }

            $pickup = $query->first();

            if (!$pickup) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pickup not found or you do not have permission to cancel it'
                ], 404);
            }

            $user = Auth::user()->name ?? 'System';
            $officeCode = Session::get('SysCountryCode', 'UPS');
            $submittedDatetime = now()->format('YmdHis');

            // Prepare JSON input for stored procedure
            $inputJson = json_encode([
                'OperationType' => 'PickupRequest',
                'SubmittedDatetime' => $submittedDatetime,
                'SubmittedBy' => $user,
                'Action' => 'Cancel',
                'OfficeCode' => $officeCode,
                'PickupRequestNo' => $pickup->PickupRequestNo,
                'CancelledRemark' => $validated['reason']
            ], JSON_UNESCAPED_SLASHES);

            Log::info('Cancelling pickup request', [
                'pickup_no' => $pickup->PickupRequestNo,
                'user' => $user,
                'input_json' => $inputJson
            ]);

            // Execute stored procedure
            $pdo = DB::connection()->getPdo();
            $sql = "
            SET NOCOUNT ON;
            DECLARE @OutputJson VARCHAR(MAX);
            EXEC sp_FIT_ExpressPickupRequest @InputJson = :inputJson, @OutputJson = @OutputJson OUTPUT;
            SELECT @OutputJson AS OutputJson;
        ";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':inputJson', $inputJson, \PDO::PARAM_STR);
            $stmt->execute();

            $result = $stmt->fetch(\PDO::FETCH_ASSOC);
            $outputJson = $result['OutputJson'] ?? null;

            Log::info('SP Cancel Output', ['output' => $outputJson]);

            // Handle output
            if ($outputJson === null) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pickup cancelled successfully'
                ]);
            }

            $response = json_decode($outputJson, true);

            if (!is_array($response) || !isset($response['Status'])) {
                Log::error('Invalid SP Output JSON', ['output' => $outputJson]);
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid response from stored procedure'
                ], 500);
            }

            $isSuccess = false;
            $remarks = [];

            if (isset($response['Status']) && $response['Status'] === 'Success') {
                $isSuccess = true;
            }

            if (isset($response['Remarks']) && is_array($response['Remarks'])) {
                foreach ($response['Remarks'] as $r) {
                    if (isset($r['Remark'])) {
                        $remark = trim($r['Remark']);
                        $remarks[] = $remark;
                        if (stripos($remark, 'sucessfully') !== false) {
                            $isSuccess = true;
                        }
                    }
                }
            }

            if ($isSuccess) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pickup cancelled successfully',
                    'remarks' => $remarks
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel pickup',
                'errors' => $remarks
            ], 422);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error cancelling pickup', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error cancelling pickup: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get drivers for allocation (hardcoded)
     */
    public function getDrivers()
    {
        try {
            $drivers = [
                ['id' => '1', 'name' => 'John Doe', 'vehicle' => 'KAA 123X', 'label' => 'John Doe - Vehicle: KAA 123X'],
                ['id' => '2', 'name' => 'Jane Smith', 'vehicle' => 'KBB 456Y', 'label' => 'Jane Smith - Vehicle: KBB 456Y'],
                ['id' => '3', 'name' => 'Mike Johnson', 'vehicle' => 'KCC 789Z', 'label' => 'Mike Johnson - Vehicle: KCC 789Z']
            ];

            return response()->json([
                'success' => true,
                'data' => $drivers
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching drivers', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error fetching drivers: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get office ID from session
     */
    private function getOfficeId()
    {
        $officeId = Session::get('CountryId', '');
        $officeCode = Session::get('SysCountryCode', 'UPS');

        $isValidGuid = preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $officeId);

        if (!$officeId || !$isValidGuid) {
            $officeId = '3392D0A1-6882-4060-8F3E-AB4400A46C57';
            $officeCode = 'UPS';
            Log::warning('Invalid or missing OfficeID, falling back to UPS', [
                'session_office_id' => Session::get('CountryId'),
                'fallback_office_id' => $officeId
            ]);
        }

        Log::info('getOfficeId', [
            'officeId' => $officeId,
            'officeCode' => $officeCode
        ]);

        return $officeId;
    }

    /**
     * Get shipper details from stored procedure
     */
    public function getShipperDetails($shipperCode)
    {
        try {
            $officeId = $this->getOfficeId();

            if (!$officeId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Office ID not found in session. Please refresh the page.'
                ], 400);
            }

            Log::info('Fetching shipper details', [
                'officeId' => $officeId,
                'shipperCode' => $shipperCode
            ]);

            // Execute stored procedure
            $results = DB::select('SET NOCOUNT ON; EXEC sp_UPSClientList @office = ?, @Filter = ?', [
                $officeId,
                $shipperCode
            ]);

            if (empty($results)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No shipper found with code: ' . $shipperCode
                ], 404);
            }

            $shipper = $results[0];

            // Format the response for the modal
            $response = [
                'success' => true,
                'data' => [
                    'shippersAccountNumber' => $shipper->Code ?? '',
                    'shipFromName' => $shipper->Name ?? '',
                    'shipFromAttentionName' => trim(($shipper->FirstName ?? '') . ' ' . ($shipper->LastName ?? '')),
                    'shipFromAddressLineOne' => $shipper->Address_Line1 ?? '',
                    'shipFromAddressLineTwo' => $shipper->Address_Line2 ?? '',
                    'shipFromCity' => $shipper->Address_City ?? '',
                    'shipFromProvinceState' => $shipper->State_Name ?? '',
                    'shipFromPostalZipCode' => $shipper->Address_Pin ?? '',
                    'shipFromEmail' => $shipper->Email ?? '',
                    'shipFromPhoneNumber' => $shipper->PhoneNo ?? '',
                    'shipFromCountryOrTerritory' => $shipper->Country_Name ?? '',
                    'countryCode' => $shipper->Country_Code ?? '',
                    'stateCode' => $shipper->State_Code ?? '',
                    'provinceCode' => $shipper->State_Code ?? '',
                    'portName' => $shipper->PortName ?? '',
                    'portCode' => $shipper->PortCode ?? ''
                ]
            ];

            return response()->json($response);
        } catch (\Exception $e) {
            Log::error('Error fetching shipper details', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error fetching shipper details: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get list of shippers for autocomplete
     */
    public function getShippers(Request $request)
    {
        try {
            $search = $request->get('search', '');
            $officeId = $this->getOfficeId();

            if (!$officeId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Office ID not found in session'
                ], 400);
            }

            Log::info('Searching shippers', [
                'officeId' => $officeId,
                'search' => $search
            ]);

            // Execute stored procedure with search filter
            $results = DB::select('SET NOCOUNT ON; EXEC sp_UPSClientList @office = ?, @Filter = ?', [
                $officeId,
                $search
            ]);

            $shippers = collect($results)->map(function ($shipper) {
                return [
                    'id' => $shipper->Id,
                    'code' => $shipper->Code,
                    'name' => $shipper->Name,
                    'label' => $shipper->Code . ' - ' . $shipper->Name
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $shippers
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching shippers', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error fetching shippers: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get the customer/shipper code for the current user
     * Returns null if user is admin or has no profile (should see all pickups)
     */
    private function getCustomerCode()
    {
        $user = Auth::user();

        if (!$user) {
            Log::warning('No authenticated user found');
            return null;
        }

        // Load user profile if not already loaded
        if (!$user->relationLoaded('profile')) {
            $user->load('profile');
        }

        $profile = $user->profile;

        // If no profile exists, treat as admin (can see all pickups)
        if (!$profile) {
            Log::info('User has no profile, treating as admin', [
                'user_id' => $user->ID,
                'user_name' => $user->FirstName
            ]);
            return null;
        }

        // If user is admin (IsAdmin = 1), return null (they see all pickups)
        if ($profile->IsAdmin == 1) {
            Log::info('Admin user accessing pickups', [
                'user_id' => $user->ID,
                'client_code' => $profile->ClientCode
            ]);
            return null;
        }

        // Return the ClientCode (shipper account number) for customer users
        Log::info('Customer user accessing pickups', [
            'user_id' => $user->ID,
            'client_code' => $profile->ClientCode
        ]);

        return $profile->ClientCode;
    }

    /**
     * Check if current user is a customer (not admin)
     */
    private function isCustomerUser()
    {
        $user = Auth::user();

        if (!$user) {
            return false;
        }

        if (!$user->relationLoaded('profile')) {
            $user->load('profile');
        }

        $profile = $user->profile;

        // No profile = not a customer (probably internal staff/admin)
        if (!$profile) {
            return false;
        }

        // Customer if IsAdmin is 0
        return $profile->IsAdmin == 0;
    }
    /**
     * Get the current user's client code if they are a customer
     */
    public function getUserClientCode()
    {
        try {
            $customerCode = $this->getCustomerCode();

            if ($customerCode) {
                return response()->json([
                    'success' => true,
                    'clientCode' => $customerCode,
                    'isCustomer' => true
                ]);
            }

            return response()->json([
                'success' => true,
                'clientCode' => null,
                'isCustomer' => false
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting user client code', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error getting user information'
            ], 500);
        }
    }
    /**
     * Update pickup milestone (arrival/pickup confirmation)
     */
    public function updateMilestone(Request $request)
    {
        try {
            // Validate the request
            $validated = $request->validate([
                'pickupId' => 'required|uuid',
                'arrivalTime' => 'nullable|date',
                'pickupTime' => 'nullable|date',
                'receivedTime' => 'nullable|date',
                'pickupRemark' => 'nullable|string|max:200',
            ]);

            // Get the pickup request details
            $query = FIT_ExpressPickupRequest::where('Id', $validated['pickupId'])
                ->where('IsActive', true)
                ->where('IsDeleted', false);

            // Apply customer filter if user is a customer
            $customerCode = $this->getCustomerCode();
            if ($customerCode) {
                $query->where('CustomerCode', $customerCode);
            }

            $pickup = $query->first();

            if (!$pickup) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pickup request not found or you do not have permission to update it'
                ], 404);
            }

            // Check if pickup is in a valid status for milestone updates
            $validStatuses = ['Allocated', 'Arrived', 'Picked'];
            if (!in_array($pickup->Status, $validStatuses)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pickup status does not allow milestone updates. Current status: ' . $pickup->Status
                ], 400);
            }

            $user = Auth::user()->name ?? 'System';
            $officeCode = Session::get('SysCountryCode', 'UPS');
            $submittedDatetime = now()->format('YmdHis');

            // Prepare the JSON input for the stored procedure
            $inputData = [
                'OperationType' => 'PickupMilestoneUpdate',
                'SubmittedDatetime' => $submittedDatetime,
                'SubmittedBy' => $user,
                'Action' => 'Add',
                'OfficeCode' => $officeCode,
                'PickupRequestNo' => $pickup->PickupRequestNo,
            ];

            // Add arrival time if provided (First milestone)
            if ($request->filled('arrivalTime')) {
                $arrivalTime = Carbon::parse($request->arrivalTime);
                $inputData['ArrivalAtLocation'] = $arrivalTime->format('YmdHis');
            }

            // Add departure/pickup time if provided (Second milestone)
            if ($request->filled('pickupTime')) {
                $pickupTime = Carbon::parse($request->pickupTime);
                $inputData['DepartureFromLocation'] = $pickupTime->format('YmdHis');

                // Pickup remark is required when setting pickup time
                if ($request->filled('pickupRemark')) {
                    $inputData['PickupRemark'] = $request->pickupRemark;
                }
            }

            // Add received at hub time if provided (Third milestone)
            if ($request->filled('receivedTime')) {
                $receivedTime = Carbon::parse($request->receivedTime);
                $inputData['ReceivedAtHub'] = $receivedTime->format('YmdHis');
            }

            // Convert to JSON string
            $inputJson = json_encode($inputData, JSON_UNESCAPED_SLASHES);

            // ============================================================
            // COMPREHENSIVE LOGGING FOR SSMS TESTING
            // ============================================================
            Log::info('=== MILESTONE UPDATE - FULL DETAILS ===');
            Log::info('Request Data:', [
                'pickup_id' => $validated['pickupId'],
                'arrival_time_raw' => $request->arrivalTime ?? 'NULL',
                'pickup_time_raw' => $request->pickupTime ?? 'NULL',
                'received_time_raw' => $request->receivedTime ?? 'NULL',
                'pickup_remark' => $request->pickupRemark ?? 'NULL'
            ]);

            Log::info('Pickup Details:', [
                'pickup_no' => $pickup->PickupRequestNo,
                'current_status' => $pickup->Status,
                'office_code' => $officeCode,
                'customer_code' => $pickup->CustomerCode ?? 'NULL'
            ]);

            Log::info('User Info:', [
                'user' => $user,
                'submitted_datetime' => $submittedDatetime
            ]);

            // LOG THE EXACT JSON FOR SSMS TESTING
            Log::info('JSON Input (Raw):', ['json' => $inputJson]);

            // LOG FORMATTED JSON FOR EASY COPY-PASTE TO SSMS
            Log::info('JSON Input (Formatted for SSMS):');
            Log::info('DECLARE @InputJson VARCHAR(MAX) = \'' . str_replace("'", "''", $inputJson) . '\'');
            Log::info('DECLARE @OutputJson VARCHAR(MAX)');
            Log::info('EXEC sp_FIT_ExpressPickupRequest @InputJson = @InputJson, @OutputJson = @OutputJson OUTPUT');
            Log::info('SELECT @OutputJson AS OutputJson');

            // LOG ARRAY STRUCTURE
            Log::info('Input Data Array:', $inputData);

            Log::info('===========================================');

            // Execute stored procedure
            $pdo = DB::connection()->getPdo();
            $sql = "
            SET NOCOUNT ON;
            DECLARE @OutputJson VARCHAR(MAX);
            EXEC sp_FIT_ExpressPickupRequest @InputJson = :inputJson, @OutputJson = @OutputJson OUTPUT;
            SELECT @OutputJson AS OutputJson;
        ";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':inputJson', $inputJson, \PDO::PARAM_STR);
            $stmt->execute();

            $result = $stmt->fetch(\PDO::FETCH_ASSOC);
            $outputJson = $result['OutputJson'] ?? null;

            // LOG THE SP OUTPUT
            Log::info('SP Output (Raw):', ['output' => $outputJson]);

            if ($outputJson) {
                $outputDecoded = json_decode($outputJson, true);
                Log::info('SP Output (Decoded):', $outputDecoded ?? ['error' => 'Failed to decode JSON']);
            }

            // Handle output
            if ($outputJson === null) {
                return response()->json([
                    'success' => true,
                    'message' => 'Milestone updated successfully'
                ]);
            }

            $response = json_decode($outputJson, true);

            if (!is_array($response) || !isset($response['Status'])) {
                Log::error('Invalid SP Output JSON', ['output' => $outputJson]);
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid response from stored procedure'
                ], 500);
            }

            $isSuccess = false;
            $remarks = [];

            if (isset($response['Status']) && $response['Status'] === 'Success') {
                $isSuccess = true;
            }

            if (isset($response['Remarks']) && is_array($response['Remarks'])) {
                foreach ($response['Remarks'] as $r) {
                    if (isset($r['Remark'])) {
                        $remark = trim($r['Remark']);
                        $remarks[] = $remark;
                        // Check for success indicators in remarks
                        if (
                            stripos($remark, 'sucessfully') !== false ||
                            stripos($remark, 'successfully') !== false ||
                            stripos($remark, 'updated') !== false
                        ) {
                            $isSuccess = true;
                        }
                    }
                }
            }

            if ($isSuccess) {
                Log::info('Milestone Update SUCCESS', ['remarks' => $remarks]);
                return response()->json([
                    'success' => true,
                    'message' => 'Milestone updated successfully',
                    'remarks' => $remarks
                ]);
            }

            Log::warning('Milestone Update FAILED', ['errors' => $remarks]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to update milestone',
                'errors' => $remarks
            ], 422);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error:', ['errors' => $e->errors()]);
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Exception in Milestone Update:', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'pickup_id' => $request->pickupId ?? 'unknown'
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error updating milestone: ' . $e->getMessage()
            ], 500);
        }
    }
    /**
     * Debug endpoint to check session values
     */
    public function debugSession()
    {
        return response()->json([
            'CountryId' => Session::get('CountryId'),
            'SysCountryCode' => Session::get('SysCountryCode'),
            'all_session' => Session::all()
        ]);
    }
}
