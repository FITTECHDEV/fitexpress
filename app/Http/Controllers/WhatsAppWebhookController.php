<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Twilio\Rest\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Models\Agent;
use App\Models\Milestone;
use App\Jobs\UploadMilestonePhotoToAzure;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class WhatsAppWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $from    = null;
        $rawBody = null;

        try {
            Log::info('=== TWILIO FULL WEBHOOK PAYLOAD ===', [
                'all_inputs' => $request->all(),
            ]);

            $from       = $request->input('From');
            $rawBody    = trim($request->input('Body', ''));
            $body       = trim(strtolower($rawBody));
            $mediaUrl   = $request->input('MediaUrl0');
            $numMedia   = (int)$request->input('NumMedia', 0);
            $messageSid = $request->input('MessageSid');

            Log::info('INBOUND MESSAGE SUMMARY', [
                'from'        => $from,
                'body'        => $rawBody,
                'has_media'   => $numMedia > 0,
                'media_url'   => $mediaUrl,
                'message_sid' => $messageSid,
            ]);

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
            Log::error('Webhook Error: ' . $e->getMessage());
            if ($from) {
                $this->reply($from, "❌ Error occurred. Send RESET to restart.");
            }
        }

        return response('OK', 200);
    }

    private function handleConversation($from, $agent, $body, $rawBody, $mediaUrl, $request)
    {
        $phone    = str_replace('whatsapp:', '', $from);
        $cacheKey = "wa_conv_{$phone}";
        $conv     = Cache::get($cacheKey, ['step' => 'start']);

        Log::info('CONVERSATION STATE (before)', [
            'phone' => $phone,
            'state' => $conv,
            'has_media' => !empty($mediaUrl),
        ]);

        // ── RESET ─────────────────────────────────────────────────────
        if (in_array($body, ['help', 'menu', 'hi', 'hello', 'start', 'reset'])) {
            Log::info('RESET triggered', ['by' => $body]);
            Cache::forget($cacheKey);
            $this->showMainMenu($from, $agent);
            return;
        }

        // ── STEP 1: Job Number (can come with photo) ────────────────
        if ($conv['step'] === 'start') {
            $jobNumber = strtoupper(trim(str_ireplace('job', '', $rawBody)));

            if (empty($jobNumber)) {
                $this->reply($from, "Please send a job number.\nExample: JOB KE-OI-26-00004");
                return;
            }

            Log::info('STEP start: fetching job from SP', ['job' => $jobNumber]);

            $inputJson = json_encode([
                'From'        => $request->input('From'),
                'Body'        => $jobNumber,
                'To'          => $request->input('To'),
                'ProfileName' => $request->input('ProfileName'),
                'WaId'        => $request->input('WaId'),
                'NumMedia'    => $request->input('NumMedia', '0'),
                'MessageSid'  => $request->input('MessageSid'),
                'SmsStatus'   => $request->input('SmsStatus'),
                'ApiVersion'  => $request->input('ApiVersion'),
                'AccountSid'  => $request->input('AccountSid'),
            ]);

            $result = $this->callSP('sp_API_WhatupMilestoneRequest', $inputJson);

            if (!$result || $result['Status'] !== 'Success') {
                $remark = $result['Remark'] ?? 'Could not retrieve shipment details.';
                Log::warning('FETCH SP failed', ['remark' => $remark, 'job' => $jobNumber]);
                $this->reply($from, "❌ {$remark}");
                return;
            }

            $shipment   = $result['ShipmentDetails'][0] ?? null;
            $milestones = $result['MilestonesDetails']  ?? [];

            if (!$shipment || empty($milestones)) {
                $this->reply($from, "❌ No shipment or milestone data found for {$jobNumber}.");
                return;
            }

            // Extract milestone code
            $milestones = array_map(function ($m) {
                preg_match('/\[([^\]]+)\]/', $m['Milestone and Status'], $matches);
                $m['code'] = isset($matches[1]) ? trim($matches[1]) : null;
                return $m;
            }, $milestones);

            Log::info('FETCH SP success', [
                'job'             => $jobNumber,
                'milestone_count' => count($milestones),
            ]);

            $conv = [
                'step'         => 'menu',
                'job_number'   => $jobNumber,
                'shipment'     => $shipment,
                'milestones'   => $milestones,
                'from'         => $request->input('From'),
                'to'           => $request->input('To'),
                'profile_name' => $request->input('ProfileName'),
                'wa_id'        => $request->input('WaId'),
                'account_sid'  => $request->input('AccountSid'),
                'api_version'  => $request->input('ApiVersion'),
                'photo'        => $mediaUrl,   // Save photo if sent with job number
            ];
            Cache::put($cacheKey, $conv, now()->addMinutes(30));

            $msg  = "📦 *Job: {$shipment['Job No']}*\n";
            $msg .= "────────────────────\n";
            $msg .= "Shipper  : {$shipment['Shipper']}\n";
            $msg .= "Consignee: {$shipment['Consignee']}\n";
            $msg .= "Service  : {$shipment['Service']}\n";
            $msg .= "Origin   : {$shipment['Country Of Origin']}\n";
            $msg .= "Dest     : {$shipment['Country Of Destination']}\n";
            if (!empty($shipment['Container Details'])) {
                $msg .= "Equipment: {$shipment['Container Details']}\n";
            }
            $msg .= "────────────────────\n\n";
            $msg .= "*Select milestone to update:*\n\n";

            foreach ($milestones as $index => $m) {
                $num  = $index + 1;
                $msg .= "{$num}. {$m['Milestone and Status']}\n";
            }

            $msg .= "\nReply with the number (e.g. 1)";

            $this->reply($from, $msg);
            return;
        }

        // ── STEP 2: Agent picks milestone → update SP → notify customer ─
        if ($conv['step'] === 'menu') {
            $milestones = $conv['milestones'];
            $choice     = trim($rawBody);
            $index      = (int)$choice - 1;

            if (!is_numeric($choice) || $index < 0 || $index >= count($milestones)) {
                $max = count($milestones);
                Log::warning('STEP menu: invalid choice', ['received' => $rawBody, 'max' => $max]);
                $this->reply($from, "❌ Reply with a number between 1 and {$max}.");
                return;
            }

            $selectedMilestone = $milestones[$index];
            $milestoneCode     = $selectedMilestone['code'];
            $jobNumber         = $conv['job_number'];

            Log::info('STEP menu: milestone selected, calling update SP', [
                'job'       => $jobNumber,
                'milestone' => $selectedMilestone,
            ]);

            $updateInputJson = json_encode([
                'From'        => $conv['from'],
                'Body'        => "({$jobNumber}) [{$milestoneCode}]",
                'To'          => $conv['to'],
                'ProfileName' => $conv['profile_name'],
                'WaId'        => $conv['wa_id'],
                'NumMedia'    => '0',
                'MessageSid'  => '',
                'SmsStatus'   => 'received',
                'ApiVersion'  => $conv['api_version'],
                'AccountSid'  => $conv['account_sid'],
            ]);

            $updateResult = $this->callSP('sp_API_WhatupMilestoneUpdate', $updateInputJson);

            Log::info('UPDATE SP RESULT', ['result' => $updateResult]);

            if (!$updateResult || $updateResult['Status'] !== 'Success') {
                $remark = $updateResult['Remark'] ?? 'Unknown error';
                Log::warning('UPDATE SP failed', ['remark' => $remark]);
                $this->reply($from, "❌ Failed to update milestone:\n{$remark}");
                Cache::forget($cacheKey);
                return;
            }

         // Generate a local reference ID (no dedicated milestones table anymore —
     // SQL Server is the source of truth for milestone status via the SP calls above)
     $milestoneId = (string) Str::uuid();

        // Save photo locally, stage a record, and queue the Azure upload
        $photoToSave = $mediaUrl ?? $conv['photo'] ?? null;

        if ($photoToSave) {
     $localSaveResult = $this->saveProofPhotoLocally($photoToSave, $milestoneId);

        if ($localSaveResult) {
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

        UploadMilestonePhotoToAzure::dispatch([
            'record_id'    => $stagingId,
            'local_path'   => $localSaveResult['local_path'],
            'milestone_id' => $milestoneId,
            'job_number'   => $jobNumber,
            'agent_id'     => $agent->id,
            'file_id'      => $stagingId,
        ]);

        Log::info('Milestone photo staged and queued for Azure upload', [
            'staging_id'   => $stagingId,
            'milestone_id' => $milestoneId,
            'job_number'   => $jobNumber,
        ]);
    }
}

            // Confirm to agent
            $this->reply(
                $from,
                "✅ *Milestone Updated!*\n" .
                    "────────────────────\n" .
                    "Job       : {$jobNumber}\n" .
                    "Agent     : {$agent['name']}\n" .
                    "Milestone : {$selectedMilestone['Milestone and Status']}\n" .
                    "────────────────────\n" .
                    "Send JOB [number] to log another."
            );

            // Notify customer
            $this->notifyCustomer(
                $jobNumber,
                $selectedMilestone['Milestone and Status'],
                $agent['name']
            );

            Cache::forget($cacheKey);
            return;
        }

        // ── FALLBACK ──────────────────────────────────────────────────
        Log::warning('FALLBACK HIT', ['phone' => $phone, 'state' => $conv, 'body' => $rawBody]);
        Cache::forget($cacheKey);
        $this->showMainMenu($from, $agent);
    }

    // ── SHARED SP CALLER ──────────────────────────────────────────────
    private function callSP(string $spName, string $inputJson): ?array
    {
        try {
            $pdo  = DB::connection('sqlsrv')->getPdo();
            $stmt = $pdo->prepare(
                "DECLARE @out NVARCHAR(MAX);
                 EXEC dbo.{$spName} @InputJson = ?, @OutputJson = @out OUTPUT;
                 SELECT @out AS OutputJson;"
            );
            $stmt->execute([$inputJson]);

            $row = null;
            do {
                try {
                    $current = $stmt->fetch(\PDO::FETCH_ASSOC);
                    if ($current && array_key_exists('OutputJson', $current)) {
                        $row = $current;
                        break;
                    }
                } catch (\Exception $fetchEx) {
                    Log::info("{$spName} skipping empty result set: " . $fetchEx->getMessage());
                }
            } while ($stmt->nextRowset());

            Log::info("{$spName} RAW OUTPUT", ['row' => $row]);

            if (!$row || empty($row['OutputJson'])) {
                Log::error("{$spName} returned empty OutputJson");
                return null;
            }

            return json_decode($row['OutputJson'], true);
        } catch (\Exception $e) {
            Log::error("{$spName} CALL FAILED", [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);
            return null;
        }
    }

    private function notifyCustomer($jobNumber, $milestone, $agentName)
    {
        $customer = $this->customers[$jobNumber] ?? null;

        if (!$customer) {
            Log::warning("No customer found for job", ['job' => $jobNumber]);
            return;
        }

        $message  = "Dear {$customer['name']},\n\n";
        $message .= "📦 Update on your shipment *{$jobNumber}*:\n";
        $message .= "Milestone : {$milestone}\n\n";
        $message .= "Thank you for choosing FIT Express!";

        try {
            $twilio = new Client(env('TWILIO_SID'), env('TWILIO_AUTH_TOKEN'));
            $result = $twilio->messages->create($customer['phone'], [
                'from' => env('TWILIO_WHATSAPP_NUMBER'),
                'body' => $message,
            ]);

            Log::info('CUSTOMER NOTIFICATION SENT', [
                'job'            => $jobNumber,
                'customer_phone' => $customer['phone'],
                'message_sid'    => $result->sid ?? 'N/A',
            ]);
        } catch (\Exception $e) {
            Log::error('CUSTOMER NOTIFICATION FAILED', [
                'job'            => $jobNumber,
                'customer_phone' => $customer['phone'],
                'error'          => $e->getMessage(),
            ]);
        }
    }

    private function showMainMenu($from, $agent)
    {
        $this->reply(
            $from,
            "👋 Hello *{$agent['name']}*!\n\n" .
                "Send: A Job No like (KE-OI-26-00004) to start\n" .
                "Send: RESET to restart anytime"
        );
    }

private function reply(string $to, string $message): void
{
    Log::info('SENDING REPLY', [
        'to' => $to,
        'message_preview' => substr($message, 0, 150) . (strlen($message) > 150 ? '...' : '')
    ]);

    try {
        $twilio = new Client(env('TWILIO_SID'), env('TWILIO_AUTH_TOKEN'));

        $result = $twilio->messages->create($to, [
            'from' => env('TWILIO_WHATSAPP_NUMBER'),
            'body' => $message,
        ]);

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

        

    } catch (\Exception $e) {
        Log::error('TWILIO OUTBOUND FAILED', [
            'to'      => $to,
            'error'   => $e->getMessage(),
            'trace'   => $e->getTraceAsString()
        ]);
    }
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
}
