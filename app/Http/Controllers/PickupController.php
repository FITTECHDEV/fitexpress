<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class PickupController extends Controller
{
    /**
     * Display the pickup index page
     */
    public function index()
    {
        return view('pickups.index');
    }

    /**
     * Display the pickup dashboard with hardcoded stats
     */
    public function dashboard()
    {
        // Hardcoded stats for testing
        $stats = (object) [
            'Requested' => 15,
            'Allocated' => 8,
            'Picked' => 12,
            'Delivered' => 25,
            'Total' => 60
        ];

        return view('pickups.dashboard', compact('stats'));
    }

    /**
     * Show step 1 of pickup creation
     */
    // public function createStep1()
    // {
    //     return view('pickups.create_step1');
    // }

    // /**
    //  * Store step 1 data and redirect to step 2
    //  */
    // public function storeStep1(Request $request)
    // {
    //     $validated = $request->validate([
    //         'client_code' => 'required|string|max:255',
    //         'name' => 'required|string|max:255',
    //         'address' => 'required|string|max:500',
    //     ]);

    //     $request->session()->put('pickup_step1', $validated);

    //     return redirect()->route('pickups.create.step2');
    // }

    // /**
    //  * Show step 2 of pickup creation
    //  */
    // public function createStep2()
    // {
    //     if (!session('pickup_step1')) {
    //         return redirect()->route('pickups.create.step1')->with('error', 'Please complete step 1 first.');
    //     }

    //     return view('pickups.create_step2');
    // }

    // /**
    //  * Store step 2 data and complete pickup creation
    //  */
    // public function storeStep2(Request $request)
    // {
    //     $validated = $request->validate([
    //         'product_type' => 'required|string|in:Electronics,Clothing,Perishables,Other',
    //         'weight' => 'required|numeric|min:0.1',
    //         'pickup_date' => 'required|date|after_or_equal:today',
    //         'pickup_time' => 'required',
    //     ]);

    //     // Combine step 1 and step 2 data
    //     $step1Data = session('pickup_step1', []);
    //     $pickupData = array_merge($step1Data, $validated);

    //     // In production, save to database (e.g., Pickup::create($pickupData))
    //     // For now, simulate success
    //     $request->session()->forget('pickup_step1');

    //     return redirect()->route('pickups.index')->with('success', 'Pickup request submitted successfully.');
    // }

    /**
     * Get pickups data for DataTable
     */
    public function getPickups($filter = 'all')
    {
        // Hardcoded pickup data for testing
        $allPickups = [
            [
                'id' => 1,
                'client_code' => 'CLI001',
                'name' => 'John Doe Electronics',
                'address' => '123 Westlands Ave, Nairobi',
                'product_type' => 'Electronics',
                'weight' => 15.5,
                'pickup_date' => '2025-10-15',
                'pickup_time' => '09:00 AM',
                'request_date' => '2025-10-13',
                'status' => 'Request',
                'phone' => '+254712345678',
                'driver_name' => null,
                'vehicle' => null,
                'notes' => 'Handle with care - fragile items'
            ],
            [
                'id' => 2,
                'client_code' => 'CLI002',
                'name' => 'Jane Smith Traders',
                'address' => '456 Kilimani Rd, Nairobi',
                'product_type' => 'Documents',
                'weight' => 2.0,
                'pickup_date' => '2025-10-14',
                'pickup_time' => '10:30 AM',
                'request_date' => '2025-10-12',
                'status' => 'Allocated',
                'phone' => '+254723456789',
                'driver_name' => 'Mike Johnson',
                'vehicle' => 'KCC 789Z',
                'notes' => 'Urgent delivery required'
            ],
            [
                'id' => 3,
                'client_code' => 'CLI003',
                'name' => 'ABC Manufacturing Ltd',
                'address' => '789 Industrial Area, Nairobi',
                'product_type' => 'Machinery Parts',
                'weight' => 125.0,
                'pickup_date' => '2025-10-13',
                'pickup_time' => '08:00 AM',
                'request_date' => '2025-10-10',
                'status' => 'Picked',
                'phone' => '+254734567890',
                'driver_name' => 'John Doe',
                'vehicle' => 'KAA 123X',
                'notes' => 'Heavy load - use forklift'
            ],
            [
                'id' => 4,
                'client_code' => 'CLI004',
                'name' => 'Fresh Foods Suppliers',
                'address' => '321 Parklands, Nairobi',
                'product_type' => 'Perishables',
                'weight' => 45.5,
                'pickup_date' => '2025-10-12',
                'pickup_time' => '06:00 AM',
                'request_date' => '2025-10-11',
                'status' => 'Delivered',
                'phone' => '+254745678901',
                'driver_name' => 'Jane Smith',
                'vehicle' => 'KBB 456Y',
                'notes' => 'Temperature controlled delivery'
            ],
            [
                'id' => 5,
                'client_code' => 'CLI005',
                'name' => 'Tech Solutions Kenya',
                'address' => '567 Upper Hill, Nairobi',
                'product_type' => 'IT Equipment',
                'weight' => 22.3,
                'pickup_date' => '2025-10-15',
                'pickup_time' => '02:00 PM',
                'request_date' => '2025-10-13',
                'status' => 'Request',
                'phone' => '+254756789012',
                'driver_name' => null,
                'vehicle' => null,
                'notes' => 'Security clearance required'
            ],
            [
                'id' => 6,
                'client_code' => 'CLI006',
                'name' => 'Mega Supermarket',
                'address' => '890 Ngong Road, Nairobi',
                'product_type' => 'Groceries',
                'weight' => 78.0,
                'pickup_date' => '2025-10-14',
                'pickup_time' => '11:00 AM',
                'request_date' => '2025-10-13',
                'status' => 'Allocated',
                'phone' => '+254767890123',
                'driver_name' => 'Mike Johnson',
                'vehicle' => 'KCC 789Z',
                'notes' => 'Multiple packages'
            ],
            [
                'id' => 7,
                'client_code' => 'CLI007',
                'name' => 'Fashion Hub Ltd',
                'address' => '234 Mombasa Road, Nairobi',
                'product_type' => 'Apparel',
                'weight' => 18.5,
                'pickup_date' => '2025-10-13',
                'pickup_time' => '03:30 PM',
                'request_date' => '2025-10-12',
                'status' => 'Picked',
                'phone' => '+254778901234',
                'driver_name' => 'John Doe',
                'vehicle' => 'KAA 123X',
                'notes' => 'Keep dry'
            ],
            [
                'id' => 8,
                'client_code' => 'CLI008',
                'name' => 'Pharma Distributors',
                'address' => '456 Thika Road, Nairobi',
                'product_type' => 'Medical Supplies',
                'weight' => 12.8,
                'pickup_date' => '2025-10-12',
                'pickup_time' => '07:00 AM',
                'request_date' => '2025-10-11',
                'status' => 'Delivered',
                'phone' => '+254789012345',
                'driver_name' => 'Jane Smith',
                'vehicle' => 'KBB 456Y',
                'notes' => 'Temperature sensitive'
            ],
            [
                'id' => 9,
                'client_code' => 'CLI009',
                'name' => 'Building Materials Co.',
                'address' => '678 Outering Road, Nairobi',
                'product_type' => 'Construction Materials',
                'weight' => 250.0,
                'pickup_date' => '2025-10-15',
                'pickup_time' => '08:30 AM',
                'request_date' => '2025-10-13',
                'status' => 'Request',
                'phone' => '+254790123456',
                'driver_name' => null,
                'vehicle' => null,
                'notes' => 'Requires truck with crane'
            ],
            [
                'id' => 10,
                'client_code' => 'CLI010',
                'name' => 'Office Supplies Plus',
                'address' => '901 Riverside Drive, Nairobi',
                'product_type' => 'Office Equipment',
                'weight' => 35.2,
                'pickup_date' => '2025-10-14',
                'pickup_time' => '01:00 PM',
                'request_date' => '2025-10-13',
                'status' => 'Allocated',
                'phone' => '+254701234567',
                'driver_name' => 'Mike Johnson',
                'vehicle' => 'KCC 789Z',
                'notes' => 'Signature required on delivery'
            ],
            [
                'id' => 11,
                'client_code' => 'CLI011',
                'name' => 'Automotive Parts Ltd',
                'address' => '123 Enterprise Road, Nairobi',
                'product_type' => 'Auto Parts',
                'weight' => 68.5,
                'pickup_date' => '2025-10-11',
                'pickup_time' => '09:30 AM',
                'request_date' => '2025-10-10',
                'status' => 'Cancelled',
                'phone' => '+254712345679',
                'driver_name' => null,
                'vehicle' => null,
                'notes' => 'Cancelled by customer'
            ],
            [
                'id' => 12,
                'client_code' => 'CLI012',
                'name' => 'Green Farms Produce',
                'address' => '345 Waiyaki Way, Nairobi',
                'product_type' => 'Agricultural Products',
                'weight' => 95.0,
                'pickup_date' => '2025-10-13',
                'pickup_time' => '05:30 AM',
                'request_date' => '2025-10-12',
                'status' => 'Picked',
                'phone' => '+254723456780',
                'driver_name' => 'John Doe',
                'vehicle' => 'KAA 123X',
                'notes' => 'Early morning pickup required'
            ]
        ];

        // Filter data based on status
        $filteredPickups = $this->filterPickups($allPickups, $filter);

        return response()->json([
            'data' => array_values($filteredPickups) // Ensure array is indexed for DataTables
        ]);
    }

    /**
     * Filter pickups based on status
     */
    private function filterPickups($pickups, $filter)
    {
        switch (strtolower($filter)) {
            case 'requested':
                return array_filter($pickups, function ($pickup) {
                    return $pickup['status'] === 'Request';
                });
            case 'allocated':
                return array_filter($pickups, function ($pickup) {
                    return $pickup['status'] === 'Allocated';
                });
            case 'picked':
                return array_filter($pickups, function ($pickup) {
                    return $pickup['status'] === 'Picked';
                });
            case 'delivered':
                return array_filter($pickups, function ($pickup) {
                    return $pickup['status'] === 'Delivered';
                });
            case 'all':
            default:
                return $pickups;
        }
    }

    /**
     * Cancel a pickup
     */
    public function cancel(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:500'
        ]);

        // Find pickup in hardcoded data (for testing)
        $allPickups = $this->getPickups('all')->getData()->data;
        $pickup = array_filter($allPickups, function ($p) use ($id) {
            return $p['id'] == $id;
        });

        if (empty($pickup)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pickup not found'
            ], 404);
        }

        // Simulate updating status and reason
        $pickup = array_shift($pickup);
        $pickup['status'] = 'Cancelled';
        $pickup['notes'] = $request->reason;

        return response()->json([
            'status' => 'success',
            'message' => 'Pickup cancelled successfully',
            'data' => [
                'pickup_id' => $id,
                'reason' => $request->reason,
                'cancelled_at' => now()->toDateTimeString()
            ]
        ]);
    }

    /**
     * Allocate a driver to a pickup
     */
    public function allocate(Request $request, $id)
    {
        $request->validate([
            'driver' => 'required',
            'vehicle' => 'required'
        ]);

        // Find pickup in hardcoded data (for testing)
        $allPickups = $this->getPickups('all')->getData()->data;
        $pickup = array_filter($allPickups, function ($p) use ($id) {
            return $p['id'] == $id;
        });

        if (empty($pickup)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pickup not found'
            ], 404);
        }

        // Simulate updating driver and vehicle
        $pickup = array_shift($pickup);
        $pickup['status'] = 'Allocated';
        $pickup['driver_name'] = $request->driver;
        $pickup['vehicle'] = $request->vehicle;

        return response()->json([
            'status' => 'success',
            'message' => 'Pickup allocated successfully',
            'data' => [
                'pickup_id' => $id,
                'driver_id' => $request->driver,
                'vehicle' => $request->vehicle,
                'scheduled_time' => $pickup['pickup_date'] . ' ' . $pickup['pickup_time']
            ]
        ]);
    }
    /**
     * Get office ID from session (matching your existing implementation)
     */
    private function getOfficeId()
    {
        // Get from session first (primary source)
        $officeId = Session::get('CountryId', '');
        $officeCode = Session::get('SysCountryCode', 'UPS');

        // Validate office ID format (GUID)
        $isValidGuid = preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $officeId);

        // Fallback to default UPS office if invalid
        if (!$officeId || !$isValidGuid) {
            $officeId = '3392D0A1-6882-4060-8F3E-AB4400A46C57'; // Default UPS Office ID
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
