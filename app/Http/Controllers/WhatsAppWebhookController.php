<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Twilio\Rest\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Jobs\UploadMilestonePhotoToAzure;
use App\Models\Agent;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\WhatsappMilestonesExport;

class WhatsAppWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $from = null;

        try {
            Log::info('=== TWILIO FULL WEBHOOK PAYLOAD ===', ['all_inputs' => $request->all()]);

            $from       = $request->input('From');
            $rawBody    = trim($request->input('Body', ''));
            $body       = trim(strtolower($rawBody));
            $mediaUrl   = $request->input('MediaUrl0');
            $numMedia   = (int)$request->input('NumMedia', 0);
            $messageSid = $request->input('MessageSid');

            $agentPhone = str_replace('whatsapp:', '', $from);

            $agent = Agent::where('phone', $agentPhone)
                ->where('is_active', true)
                ->first();

            if (!$agent) {
                $this->reply($from, "❌ You are not registered.\nNumber: {$agentPhone}");
                return response('OK', 200);
            }

            $this->handleConversation($from, $agent, $body, $rawBody, $mediaUrl, $request);
        } catch (\Exception $e) {
            Log::error('Webhook Error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            if ($from) {
                $this->reply($from, "❌ Error occurred. Send RESET to restart.");
            }
        }

        return response('OK', 200);
    }

public function statusCallback(Request $request)
{
    $payload = $request->all();

    $normalized = [
        'sid'          => $payload['MessageSid'] ?? $payload['SmsSid'] ?? null,
        'status'       => $payload['MessageStatus'] ?? $payload['SmsStatus'] ?? null,
        'from'         => $payload['From'] ?? null,
        'to'           => $payload['To'] ?? null,
        'errorCode'    => $payload['ErrorCode'] ?? null,
        'errorMessage' => $payload['ErrorMessage'] ?? null,
        'dateUpdated'  => now()->toIso8601String(),
    ];

    Log::info('=== TWILIO STATUS CALLBACK ===', [
        'sid'    => $normalized['sid'],
        'status' => $normalized['status'],
        'to'     => $normalized['to'],
        'raw'    => $payload,
    ]);

    if (empty($normalized['sid'])) {
        return response('OK', 200);
    }

    // Cache-only — no SP call here. sp_API_WhatupMilestone_CallBack is now
    // populated from reply()'s synchronous Twilio create() response instead.
    $cacheKey = "wa_msg_status_{$normalized['sid']}";
    $existing = Cache::get($cacheKey, []);

    $tracked = array_merge($existing, [
        'sid'           => $normalized['sid'],
        'to'            => $normalized['to'],
        'latest_status' => $normalized['status'],
        'error_code'    => $normalized['errorCode'],
        'error_message' => $normalized['errorMessage'],
        'updated_at'    => $normalized['dateUpdated'],
        'history'       => array_merge($existing['history'] ?? [], [$normalized['status']]),
    ]);

    Cache::put($cacheKey, $tracked, now()->addDay());

    if (in_array($normalized['status'], ['failed', 'undelivered'])) {
        Log::warning('WHATSAPP MESSAGE DELIVERY FAILED', $normalized);
    }

    return response('OK', 200);
}

    private function handleConversation($from, $agent, $body, $rawBody, $mediaUrl, $request)
    {
        $phone    = str_replace('whatsapp:', '', $from);
        $cacheKey = "wa_conv_{$phone}";
        $conv     = Cache::get($cacheKey, ['step' => 'start']);

        if (in_array($body, ['help', 'menu', 'hi', 'hello', 'start', 'reset'])) {
            Cache::forget($cacheKey);
            $this->showMainMenu($from, $agent);
            return;
        }

        // ── STEP 1: Job Number ─────────────────────
        if ($conv['step'] === 'start') {
            $jobNumber = strtoupper(trim(str_ireplace('job', '', $rawBody)));

            if (empty($jobNumber)) {
                $this->reply($from, "Please send a job number.\nExample: JOB KE-OI-26-00004");
                return;
            }

            // If media is sent with job number → Direct POD flow
            if ($mediaUrl) {
                Log::info('Direct POD flow detected (Job + Photo)', ['job' => $jobNumber]);

                $milestoneCode = 'POD'; // Default POD milestone - change if needed

                $this->processPodWithPhoto($from, $agent, $jobNumber, $milestoneCode, $mediaUrl, $request);
                Cache::forget($cacheKey);
                return;
            }

            // Normal flow - no photo → show menu
            $inputJson = $this->buildInputJson($request, $jobNumber, null, null);
            $result = $this->callSP('sp_API_WhatupMilestone_Processing', $inputJson);

            if (!$result || $result['Status'] !== 'Success') {
                $remark = $result['Remark'] ?? 'Could not retrieve shipment details.';
                $this->reply($from, "❌ {$remark}");
                return;
            }

            // ... existing code to show menu (unchanged)
            $shipment   = $result['ShipmentDetails'][0] ?? null;
            $milestones = $result['MilestonesDetails'] ?? [];

            $milestones = array_map(function ($m) {
                preg_match('/\[([^\]]+)\]/', $m['Milestone and Status'] ?? '', $matches);
                $m['code'] = $matches[1] ?? null;
                return $m;
            }, $milestones);

            $conv = [
                'step'         => 'menu',
                'job_number'   => $jobNumber,
                'shipment'     => $shipment,
                'milestones'   => $milestones,
            ];

            Cache::put($cacheKey, $conv, now()->addMinutes(30));
            $this->sendMilestoneMenu($from, $shipment, $milestones);
            return;
        }

        // ── STEP 2: Milestone Selection + Update ─────────────
        if ($conv['step'] === 'menu') {
            $milestones = $conv['milestones'] ?? [];

            // Supports "5" (plain milestone) or "5|E9876|E9877" (equipment-specific
            // milestone update — container/equipment numbers appended with '|',
            // matching how sp_API_WhatupMilestone_Processing parses @Body).
            $rawChoice  = trim($rawBody);
            $parts      = explode('|', $rawChoice);
            $choice     = trim($parts[0]);
            $containers = array_values(array_filter(
                array_map('trim', array_slice($parts, 1)),
                fn($c) => $c !== ''
            ));

            $index = (int)$choice - 1;

            if (!is_numeric($choice) || $index < 0 || $index >= count($milestones)) {
                $this->reply(
                    $from,
                    "❌ Reply with a number between 1 and " . count($milestones) . "\n" .
                    "For equipment-specific updates: <number>|<container no>\n" .
                    "Example: 5|TCLU1234567"
                );
                return;
            }

            $selected      = $milestones[$index];
            $milestoneCode = $selected['code'] ?? null;
            $jobNumber     = $conv['job_number'];

            if (!$milestoneCode) {
                $this->reply($from, "❌ Invalid milestone code.");
                return;
            }

            Log::info('Milestone Update Requested', [
                'job' => $jobNumber,
                'milestone_code' => $milestoneCode,
                'containers' => $containers,
            ]);

            // ===================== PHOTO ATTACHED → DEFER SP CALL =====================
            // Do NOT call the SP here. Stage the photo, dispatch the Azure job, and let
            // the job call the SP exactly once, with AzurePath included. This avoids the
            // double SP call (one now without AzurePath, one later from the job with it).
            //
            // NOTE: sp_API_WhatupMilestone_Processing's POD branch fires whenever
            // AzurePath is present, regardless of #ContainerDetails — it does not
            // apply the equipment-specific update in that case. So if the agent sent
            // both a photo AND container numbers, the container numbers are dropped
            // here and the SP will process it as a standard (non-equipment) POD update.
            if ($mediaUrl) {
                if (!empty($containers)) {
                    Log::warning('Equipment numbers supplied alongside a photo — SP ignores containers once AzurePath is set; processing as standard POD update.', [
                        'job' => $jobNumber,
                        'containers' => $containers,
                    ]);
                }

                $milestoneId     = (string) Str::uuid();
                $localSaveResult = $this->saveProofPhotoLocally($mediaUrl, $milestoneId);

                if (!$localSaveResult) {
                    $this->reply($from, "❌ Failed to process photo. Please try again.");
                    Cache::forget($cacheKey);
                    return;
                }

                $stagingId = (string) Str::uuid();

                DB::table('API_Integration_Stagging')->insert([
                    'Id'          => $stagingId,
                    'ReferenceID' => $jobNumber,
                    'Filename'    => $localSaveResult['filename'],
                    'Module'      => 'WhatsAppMilestone',
                    'StagedPath'  => $localSaveResult['local_path'],
                    'FileType'    => $localSaveResult['content_type'],
                    'Status'      => 'pending',
                    'ReceivedOn'  => now(),
                ]);

                // Capture the exact all_inputs a direct SP call would have used.
                // The job will only add AzurePath to this before calling the SP.
                $allInputs = $this->buildAllInputs($request, $jobNumber, $milestoneCode, $mediaUrl, $containers);

                \App\Jobs\UploadMilestonePhotoToAzure::dispatch([
                    'record_id'      => $stagingId,
                    'local_path'     => $localSaveResult['local_path'],
                    'milestone_id'   => $milestoneId,
                    'job_number'     => $jobNumber,
                    'agent_id'       => $agent->id,
                    'milestone_code' => $milestoneCode,
                    'all_inputs'     => $allInputs,
                ]);

                Log::info('Photo staged and job dispatched successfully (SP call deferred to job)', [
                    'staging_id' => $stagingId,
                ]);

                $this->reply(
                    $from,
                    "✅ Photo received for Job *{$jobNumber}*.\n" .
                    "Milestone : {$selected['Milestone and Status']}\n" .
                    "It is being processed and will be attached to POD."
                );

                Cache::forget($cacheKey);
                return;
            }

            // ===================== NO PHOTO → CALL SP IMMEDIATELY (unchanged) =====================
            $inputJson = $this->buildInputJson($request, $jobNumber, $milestoneCode, null, $containers);

            $result = $this->callSP('sp_API_WhatupMilestone_Processing', $inputJson);

            if (!$result || $result['Status'] !== 'Success') {
                $remark = $result['Remark'] ?? 'Unknown error';
                Log::warning('Milestone Update Failed', ['remark' => $remark]);
                $this->reply($from, "❌ Failed to update milestone:\n{$remark}");
                Cache::forget($cacheKey);
                return;
            }

            // Success message
            $equipmentLine = !empty($containers)
                ? "Equipment : " . implode(', ', $containers) . "\n"
                : '';

            $this->reply(
                $from,
                "✅ *Milestone Updated!*\n" .
                "────────────────────\n" .
                "Job       : {$jobNumber}\n" .
                "Agent     : {$agent->name}\n" .
                "Milestone : {$selected['Milestone and Status']}\n" .
                $equipmentLine .
                "────────────────────\n" .
                "Send another JOB number to continue."
            );

            Cache::forget($cacheKey);
            return;
        }

        // Fallback
        Cache::forget($cacheKey);
        $this->showMainMenu($from, $agent);
    }

    /**
     * Builds the raw all_inputs array exactly as it would be sent to the SP.
     * Shared by every caller (direct controller calls AND the Azure job) so the
     * payload sent to sp_API_WhatupMilestone_Processing is identical apart from
     * the AzurePath key the job adds after upload.
     */
    /**
     * @param array<int, string>|null $containers  Equipment/container numbers to
     *        append to Body as pipe-delimited segments, e.g. "(JOB) [CODE]|E9876|E9877".
     *        The SP splits @Body on '|' and treats any segment NOT starting with '('
     *        as a container number (see #ContainerDetails population), so this must
     *        stay pipe-delimited with no extra whitespace inside each segment.
     */
    private function buildAllInputs(Request $request, string $jobNumber, ?string $milestoneCode = null, ?string $mediaUrl = null, ?array $containers = null): array
    {
        $body = $milestoneCode
            ? "({$jobNumber}) [{$milestoneCode}]"
            : $jobNumber;

        if (!empty($containers)) {
            $body .= '|' . implode('|', $containers);
        }

        $allInputs = $request->all();          // Everything Twilio sent
        $allInputs['Body'] = $body;             // Override Body with clean version

        if ($mediaUrl) {
            $allInputs['MediaUrl0'] = $mediaUrl;
        }

        return $allInputs;
    }

    private function buildInputJson(Request $request, string $jobNumber, ?string $milestoneCode = null, ?string $mediaUrl = null, ?array $containers = null): string
    {
        $allInputs = $this->buildAllInputs($request, $jobNumber, $milestoneCode, $mediaUrl, $containers);

        Log::info('SP Input Built', [
            'body' => $allInputs['Body'],
            'has_media' => !empty($mediaUrl),
            'containers' => $containers,
        ]);

        return json_encode(['all_inputs' => $allInputs]);
    }

    public function callSP(string $spName, string $inputJson): ?array
{
    try {
        $pdo = DB::connection('sqlsrv')->getPdo();
        $stmt = $pdo->prepare("
            SET NOCOUNT ON;

            DECLARE @out NVARCHAR(MAX);
            EXEC dbo.{$spName}
            @InputJson= ?,
            @OutputJson= @out OUTPUT;
            SELECT @out AS OutputJson;
        ");

        $stmt->execute([$inputJson]);

        $row = null;
        do {
            $current = $stmt->fetch(\PDO::FETCH_ASSOC);
            if ($current && !empty($current['OutputJson'])) {
                $row = $current;
                break;
            }
        } while ($stmt->nextRowset());

        if (!$row || empty($row['OutputJson'])) {
            Log::error("SP returned empty OutputJson", ['sp' => $spName]);
            return null;
        }

        $result = json_decode($row['OutputJson'], true);

        Log::info("SP Call Success", [
            'sp' => $spName,
            'status' => $result['Status'] ?? 'unknown'
        ]);

        return $result;
    } catch (\Exception $e) {
        Log::error("SP Execution Failed", [
            'sp' => $spName,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return null;
    }
}

    private function sendMilestoneMenu($from, $shipment, $milestones)
    {
        $msg = "📦 *Job: {$shipment['Job No']}*\n";
        $msg .= "────────────────────\n";
        $msg .= "Shipper  : {$shipment['Shipper']}\n";
        $msg .= "Consignee: {$shipment['Consignee']}\n";
        $msg .= "Service  : {$shipment['Service']}\n";
        $msg .= "Origin   : {$shipment['Country Of Origin']}\n";
        $msg .= "Dest     : {$shipment['Country Of Destination']}\n";

        if (!empty($shipment['Container Details'])) {
            $msg .= "Equipment: {$shipment['Container Details']}\n";
        }

        $msg .= "────────────────────\n\n*Select milestone:*\n\n";

        foreach ($milestones as $i => $m) {
            $msg .= ($i + 1) . ". " . ($m['Milestone and Status'] ?? 'Unknown') . "\n";
        }

        $msg .= "\nReply with the number (e.g. 1)";

        $this->reply($from, $msg);
    }

    private function showMainMenu($from, $agent)
    {
        $this->reply(
            $from,
            "👋 Hello *{$agent->name}*!\n\n" .
            "Send a Job No (e.g. KE-OI-26-00004) to start\n" .
            "Send RESET anytime"
        );
    }

   /**
 * @param string $to
 * @param string $message
 * @param array  $context Optional correlation info (e.g. job_number) stored
 *                         against the message SID for later status lookups.
 */
private function reply(string $to, string $message, array $context = []): void
{
    Log::info('SENDING REPLY', [
        'to' => $to,
        'message_preview' => substr($message, 0, 150) . (strlen($message) > 150 ? '...' : '')
    ]);

    try {
        $twilio = new Client(env('TWILIO_SID'), env('TWILIO_AUTH_TOKEN'));

        $result = $twilio->messages->create($to, [
            'from'           => env('TWILIO_WHATSAPP_NUMBER'),
            'body'           => $message,
            'statusCallback' => $this->statusCallbackUrl(),
        ]);

        if ($result->sid ?? null) {
            Cache::put("wa_msg_status_{$result->sid}", array_merge($context, [
                'sid'           => $result->sid,
                'to'            => $to,
                'latest_status' => $result->status ?? 'queued',
                'updated_at'    => now()->toIso8601String(),
                'history'       => [$result->status ?? 'queued'],
            ]), now()->addDay());
        }

        // === SAFE FULL OUTBOUND LOGGING ===
        Log::info('=== TWILIO OUTBOUND RESPONSE ===', [
            'message_sid'   => $result->sid ?? null,
            'status'        => $result->status ?? null,
            'from'          => $result->from ?? null,
            'to'            => $result->to ?? null,
            'price'         => $result->price ?? null,
            'num_segments'  => $result->num_segments ?? null,
            'direction'     => $result->direction ?? null,
            'error_code'    => $result->error_code ?? null,
            'error_message' => $result->error_message ?? null,
            'body_preview'  => substr($message, 0, 100) . '...',
            // Full object as array (safest)
            'full_response' => $result ? $result->toArray() : null,
        ]);

        // === PUSH TO CALLBACK SP (full Twilio response, plus the two keys the SP needs) ===
        if ($result->sid ?? null) {
            $raw = $result->toArray();

            // sp_API_WhatupMilestone_CallBack's OPENJSON only reads a subset of these
            // (sid, status, Body, to, from, AccountSid, direction, price, priceUnit,
            // errorCode, errorMessage, dateCreated, dateUpdated) and ignores the rest —
            // sending everything anyway so the full response is preserved in
            // CorespondenseInboundJson for audit purposes.
            $allInputs = $raw;
            $allInputs['Body']       = $raw['body'] ?? null;        // SP expects capital B
            $allInputs['AccountSid'] = $raw['accountSid'] ?? null;  // SP expects capital A

            $callbackInputJson = json_encode(['all_inputs' => $allInputs]);

            $this->callSP('sp_API_WhatupMilestone_CallBack', $callbackInputJson);
        }
    } catch (\Exception $e) {
        Log::error('TWILIO OUTBOUND FAILED', [
            'to'      => $to,
            'error'   => $e->getMessage(),
            'trace'   => $e->getTraceAsString()
        ]);
    }
}

    private function processPodWithPhoto($from, $agent, string $jobNumber, string $milestoneCode, string $mediaUrl, Request $request)
    {
        $milestoneId = (string) Str::uuid();
        $localSave   = $this->saveProofPhotoLocally($mediaUrl, $milestoneId);

        if (!$localSave) {
            $this->reply($from, "❌ Failed to process photo.");
            return;
        }

        $stagingId = (string) Str::uuid();

        DB::table('API_Integration_Stagging')->insert([
            'Id'          => $stagingId,
            'ReferenceID' => $jobNumber,
            'Filename'    => $localSave['filename'],
            'Module'      => 'WhatsAppMilestone',
            'StagedPath'  => $localSave['local_path'],
            'FileType'    => $localSave['content_type'],
            'Status'      => 'pending',
            'ReceivedOn'  => now(),
        ]);

        // Capture the exact all_inputs a direct SP call would have used.
        // The job will only add AzurePath to this before calling the SP.
        $allInputs = $this->buildAllInputs($request, $jobNumber, $milestoneCode, $mediaUrl);

        UploadMilestonePhotoToAzure::dispatch([
            'record_id'      => $stagingId,
            'local_path'     => $localSave['local_path'],
            'milestone_id'   => $milestoneId,
            'job_number'     => $jobNumber,
            'agent_id'       => $agent->id,
            'milestone_code' => $milestoneCode,
            'all_inputs'     => $allInputs,
        ]);

        $this->reply($from, "✅ Photo received for Job *{$jobNumber}*.\nIt is being processed and will be attached to POD.");
    }

    /**
     * Builds the absolute URL Twilio should POST status updates to.
     * Uses TWILIO_STATUS_CALLBACK_URL if set (useful behind ngrok/staging),
     * otherwise falls back to the app URL + route path.
     */
    private function statusCallbackUrl(): string
    {
        return env('TWILIO_STATUS_CALLBACK_URL', rtrim(env('APP_URL'), '/') . '/webhooks/whatsapp/status');
    }

    private function saveProofPhotoLocally($mediaUrl, $milestoneId): ?array
    {
        if (empty($mediaUrl)) {
            return null;
        }

        try {
            $twilio = new Client(env('TWILIO_SID'), env('TWILIO_AUTH_TOKEN'));

            if (!preg_match('#/Messages/([A-Za-z0-9]+)/Media/([A-Za-z0-9]+)#', $mediaUrl, $matches)) {
                throw new \Exception("Could not parse media URL: {$mediaUrl}");
            }

            $messageSid = $matches[1];
            $mediaSid   = $matches[2];

            $media = $twilio->messages($messageSid)->media($mediaSid)->fetch();

            $contentPath = preg_replace('/\.json$/', '', $media->uri);
            $downloadUrl = 'https://api.twilio.com' . $contentPath;

            $response = \Illuminate\Support\Facades\Http::withBasicAuth(
                env('TWILIO_SID'),
                env('TWILIO_AUTH_TOKEN')
            )->get($downloadUrl);

            if (!$response->successful()) {
                throw new \Exception("Media download failed with status {$response->status()}");
            }

            $contents    = $response->body();
            $contentType = $media->contentType ?? 'image/jpeg';
            $extension   = $this->extensionFromContentType($contentType);
            $filename    = 'milestone_' . $milestoneId . '_' . time() . '.' . $extension;
            $localPath   = 'milestone-staging/' . $filename;

            Storage::disk('local')->put($localPath, $contents);

            Log::info('Photo saved to local staging', [
                'local_path'   => $localPath,
                'milestone_id' => $milestoneId,
                'content_type' => $contentType,
            ]);

            return [
                'local_path'   => $localPath,
                'filename'     => $filename,
                'content_type' => $contentType,
            ];
        } catch (\Exception $e) {
            Log::error('Failed to save photo locally', ['error' => $e->getMessage(), 'url' => $mediaUrl]);
            return null;
        }
    }

    /**
     * Map a Twilio media content-type to a safe file extension.
     * Falls back to 'jpg' if the type is missing or unrecognized.
     */
    private function extensionFromContentType(?string $contentType): string
    {
        $map = [
            'image/jpeg' => 'jpg',
            'image/jpg'  => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            'image/gif'  => 'gif',
            'video/mp4'  => 'mp4',
            'audio/ogg'  => 'ogg',
            'audio/mpeg' => 'mp3',
            'application/pdf' => 'pdf',
        ];

        if (!$contentType) {
            return 'jpg';
        }

        // Strip any charset/parameters, e.g. "image/jpeg; charset=..."
        $contentType = strtolower(trim(explode(';', $contentType)[0]));

        return $map[$contentType] ?? 'jpg';
    }


    /**
 * Milestone process types this dashboard covers.
 */
private const MILESTONE_PROCESS_TYPES = [
    'Milestone Update',
    'Equipment based Milestone Update',
    'POD Milestone Update',
];

/**
 * Show the milestone updates dashboard.
 */
public function milestoneUpdates()
{
    return view('whatsapp-milestones.index');
}

/**
 * Server-side DataTables feed for milestone updates.
 */
// public function milestoneUpdatesData(Request $request)
// {
//     $query = DB::table('dbo.API_Whatsapp_Communication')
//         ->select([
//             'Id',
//             'ProcessType',
//             'ProfileName',
//             'MessageType',
//             'SmsStatus',
//             'Body',
//             'To',
//             'From',
//             'errorCode',
//             'errorMessage',
//             'direction',
//             'JobNo',
//             'JobID',
//             'ActivityName',
//             'ActivityCode',
//             'CreatedOn',
//         ])
//         ->whereIn('ProcessType', self::MILESTONE_PROCESS_TYPES);

//     if ($request->filled('job_no')) {
//         $query->where('JobNo', 'like', '%' . $request->job_no . '%');
//     }

//     if ($request->filled('status')) {
//         $query->where('SmsStatus', $request->status);
//     }

//     if ($request->filled('process_type')) {
//         $query->where('ProcessType', $request->process_type);
//     }

//     if ($request->filled('date_from')) {
//         $query->whereDate('CreatedOn', '>=', $request->date_from);
//     }

//     if ($request->filled('date_to')) {
//         $query->whereDate('CreatedOn', '<=', $request->date_to);
//     }

//     return DataTables::of($query)
//         ->addColumn('status_badge', function ($row) {
//             $class = match ($row->SmsStatus) {
//                 'received' => 'badge-info',
//                 'delivered' => 'badge-success',
//                 'sent' => 'badge-primary',
//                 'failed', 'undelivered' => 'badge-danger',
//                 default => 'badge-secondary',
//             };

//             return '<span class="badge ' . $class . '">' . strtoupper($row->SmsStatus ?? '-') . '</span>';
//         })
//         ->addColumn('body_short', function ($row) {
//             return Str::limit($row->Body, 60);
//         })
//         ->addColumn('actions', function ($row) {
//             return '<button class="btn btn-xs btn-outline-primary view-details" data-id="' . $row->Id . '">View</button>';
//         })
//         ->rawColumns(['status_badge', 'actions'])
//         ->make(true);
// }

/**
 * Return raw inbound/outbound correspondence JSON for a row,
 * used by the "View" modal.
 */
public function milestoneUpdateDetails(string $id)
{
    $record = DB::table('dbo.API_Whatsapp_Communication')
        ->where('Id', $id)
        ->first();

    if (! $record) {
        return response()->json(['message' => 'Not found'], 404);
    }

    return response()->json([
        'errorCode' => $record->errorCode,
        'errorMessage' => $record->errorMessage,
        'inbound' => json_decode($record->CorespondenseInboundJson, true),
        'outbound' => json_decode($record->CorespondenseOutboundJson, true),
    ]);
}
/**
 * Shared filtered query used by both the DataTable feed and the export.
 */
private function buildMilestoneQuery(Request $request)
{
    $query = DB::table('dbo.API_Whatsapp_Communication')
        ->select([
            'Id',
            'ProcessType',
            'ProfileName',
            'MessageType',
            'SmsStatus',
            'Body',
            'To',
            'From',
            'errorCode',
            'errorMessage',
            'direction',
            'JobNo',
            'JobID',
            'ActivityName',
            'ActivityCode',
            'CreatedOn',
        ])
        ->whereIn('ProcessType', self::MILESTONE_PROCESS_TYPES);

    if ($request->filled('job_no')) {
        $query->where('JobNo', 'like', '%' . $request->job_no . '%');
    }

    if ($request->filled('status')) {
        $query->where('SmsStatus', $request->status);
    }

    if ($request->filled('process_type')) {
        $query->where('ProcessType', $request->process_type);
    }

    if ($request->filled('date_from')) {
        $query->whereDate('CreatedOn', '>=', $request->date_from);
    }

    if ($request->filled('date_to')) {
        $query->whereDate('CreatedOn', '<=', $request->date_to);
    }

    // no orderBy here — DataTables applies its own ORDER BY
    // after wrapping this in a subquery for the count() call
    return $query;
}

public function milestoneUpdatesData(Request $request)
{
    $query = $this->buildMilestoneQuery($request);

    return DataTables::of($query)
        ->addColumn('status_badge', function ($row) {
            $class = match ($row->SmsStatus) {
                'received' => 'badge-info',
                'delivered' => 'badge-success',
                'sent' => 'badge-primary',
                'failed', 'undelivered' => 'badge-danger',
            };

            return '<span class="badge ' . $class . '">' . strtoupper($row->SmsStatus ?? '-') . '</span>';
        })
        ->addColumn('body_short', function ($row) {
            return Str::limit($row->Body, 60);
        })
        ->addColumn('actions', function ($row) {
            return '<button class="btn btn-xs btn-outline-primary view-details" data-id="' . $row->Id . '">View</button>';
        })
        ->rawColumns(['status_badge', 'actions'])
        ->make(true);
}

public function milestoneUpdatesExport(Request $request)
{
    // export runs as a single direct SELECT, not wrapped in a count subquery,
    // so ordering here is safe
    $query = $this->buildMilestoneQuery($request)->orderByDesc('CreatedOn');

    $filename = 'whatsapp-milestones-' . now()->format('Y-m-d_His') . '.xlsx';

    return Excel::download(new WhatsappMilestonesExport($query), $filename);
}
}
