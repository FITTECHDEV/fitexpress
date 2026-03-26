<?php

namespace App\Http\Controllers;

use App\Services\EtecomLmpService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Throwable;

class LmpOperationsController extends Controller
{
    public function __construct(protected EtecomLmpService $lmp) {}

    public function index()
    {
        return view('etlmp.dashboard');
    }

    public function loadInfo(): JsonResponse
    {
        try {
            $data = $this->lmp->getLastMileLoadInfo();
            return response()->json($data);
        } catch (Throwable $e) {
            return $this->error($e);
        }
    }

    public function scan(Request $request): JsonResponse
    {
        $request->validate([
            'entity_id'  => 'required|string',
            'scan_value' => 'required|string',
        ]);

        try {
            $data = $this->lmp->scanLoad($request->entity_id, $request->scan_value);
            return response()->json($data);
        } catch (Throwable $e) {
            return $this->error($e);
        }
    }

    public function accept(Request $request): JsonResponse
    {
        $request->validate([
            'connotes'      => 'array',
            'bags'          => 'array',
            'location_code' => 'required|string',
            'timestamp'     => 'required|string',
            'user_name'     => 'required|string',
        ]);

        try {
            $data = $this->lmp->acceptLoad(
                connotes:     $request->connotes ?? [],
                bags:         $request->bags ?? [],
                locationCode: $request->location_code,
                timestamp:    $request->timestamp,
                userName:     $request->user_name,
            );
            return response()->json($data);
        } catch (Throwable $e) {
            return $this->error($e);
        }
    }

    public function debag(Request $request): JsonResponse
    {
        $request->validate(['bag_number' => 'required|string']);

        try {
            $data = $this->lmp->debag($request->bag_number);
            return response()->json($data);
        } catch (Throwable $e) {
            return $this->error($e);
        }
    }

    public function outForDelivery(Request $request): JsonResponse
    {
        $request->validate([
            'connotes'       => 'required|array|min:1',
            'driver_name'    => 'required|string',
            'driver_contact' => 'required|string',
            'vehicle_type'   => 'required|string',
        ]);

        try {
            $data = $this->lmp->outForDelivery(
                connotes:      $request->connotes,
                driverName:    $request->driver_name,
                driverContact: $request->driver_contact,
                vehicleType:   $request->vehicle_type,
            );
            return response()->json($data);
        } catch (Throwable $e) {
            return $this->error($e);
        }
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function error(Throwable $e): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
        ], 422);
    }
}
