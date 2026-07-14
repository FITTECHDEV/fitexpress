<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Services\AfricasTalkingService;

class WhatsAppATWebhookController extends Controller
{
    private array $agents = [
        '+254702830901' => ['id' => 4, 'name' => 'Brian Munene'],
        '+254715142830' => ['id' => 5, 'name' => 'Amay Kothari'],
    ];

    private array $customers = [
        'KE-OI-26-00004' => [
            'name'  => 'Toto Nash',
            'phone' => '+254748495724',
        ],
    ];

    private AfricasTalkingService $at;

    public function __construct()
    {
        $this->at = new AfricasTalkingService();
    }

    public function handle(Request $request)
    {
        $from    = null;
        $rawBody = null;

        try {
            Log::info('=== AFRICASTALKING WHATSAPP FULL WEBHOOK PAYLOAD ===', [
                'all_inputs' => $request->all(),
            ]);

            $payload    = $request->all();
            $from       = $payload['from'] ?? null;                    // e.g. +2547xxxxxxxx
            $rawBody    = trim($payload['text'] ?? $payload['message'] ?? '');
            $body       = trim(strtolower($rawBody));
            $mediaUrl   = $payload['media'] ?? null;
            $messageId  = $payload['id'] ?? null;

            Log::info('INBOUND MESSAGE SUMMARY', [
                'from'        => $from,
                'body'        => $rawBody,
                'has_media'   => !empty($mediaUrl),
                'media_url'   => $mediaUrl,
                'message_id'  => $messageId,
            ]);

            $agent = $this->agents[$from] ?? null;

            if (!$agent) {
                $this->reply($from, "❌ You are not registered.\nNumber: {$from}");
                return response('OK', 200);
            }

            $this->handleConversation($from, $agent, $body, $rawBody, $payload);

        } catch (\Exception $e) {
            Log::error('AT Webhook Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            if ($from) {
                $this->reply($from, "❌ Error occurred. Send RESET to restart.");
            }
        }

        return response('OK', 200);
    }

    private function handleConversation($from, $agent, $body, $rawBody, $payload)
    {
        $phone    = $from; // Already in +254... format
        $cacheKey = "wa_conv_{$phone}";
        $conv     = Cache::get($cacheKey, ['step' => 'start']);

        Log::info('CONVERSATION STATE (before)', [
            'phone' => $phone,
            'state' => $conv,
        ]);

        // ── RESET ─────────────────────────────────────────────────────
        if (in_array($body, ['help', 'menu', 'hi', 'hello', 'start', 'reset'])) {
            Log::info('RESET triggered', ['by' => $body]);
            Cache::forget($cacheKey);
            $this->showMainMenu($from, $agent);
            return;
        }

        // ── STEP 1: Receive job number → call fetch SP ────────────────
        if ($conv['step'] === 'start') {
            $jobNumber = strtoupper(trim(str_ireplace('job', '', $rawBody)));

            if (empty($jobNumber)) {
                $this->reply($from, "Please send a job number.\nExample: JOB KE-OI-26-00004");
                return;
            }

            Log::info('STEP start: fetching job from SP', ['job' => $jobNumber]);

            $inputJson = json_encode([
                'From'        => $from,
                'Body'        => $jobNumber,
                'To'          => $payload['to'] ?? '',
                'ProfileName' => $payload['profileName'] ?? $payload['from'] ?? '',
                'WaId'        => $from,
                'NumMedia'    => !empty($payload['media']) ? '1' : '0',
                'MessageSid'  => $payload['id'] ?? '',
                'SmsStatus'   => 'received',
                'ApiVersion'  => '1',
                'AccountSid'  => '',
            ]);

            $result = $this->callSP('sp_API_WhatupMilestoneRequest', $inputJson);

            if (!$result || $result['Status'] !== 'Success') {
                $remark = $result['Remark'] ?? 'Could not retrieve shipment details.';
                Log::warning('FETCH SP failed', ['remark' => $remark, 'job' => $jobNumber]);
                $this->reply($from, "❌ {$remark}");
                return;
            }

            $shipment   = $result['ShipmentDetails'][0] ?? null;
            $milestones = $result['MilestonesDetails'] ?? [];

            if (!$shipment || empty($milestones)) {
                $this->reply($from, "❌ No shipment or milestone data found for {$jobNumber}.");
                return;
            }

            // Extract milestone code from brackets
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
                'from'         => $from,
                'to'           => $payload['to'] ?? '',
                'profile_name' => $payload['profileName'] ?? '',
                'wa_id'        => $from,
                'account_sid'  => '',
                'api_version'  => '1',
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

            if (!$updateResult || $updateResult['Status'] !== 'Success') {
                $remark = $updateResult['Remark'] ?? 'Unknown error';
                $this->reply($from, "❌ Failed to update milestone:\n{$remark}");
                Cache::forget($cacheKey);
                return;
            }

            // Confirm to agent
            $this->reply($from,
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
                    Log::info("{$spName} skipping empty result set");
                }
            } while ($stmt->nextRowset());

            if (!$row || empty($row['OutputJson'])) {
                return null;
            }

            return json_decode($row['OutputJson'], true);

        } catch (\Exception $e) {
            Log::error("{$spName} CALL FAILED", ['message' => $e->getMessage()]);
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

        $this->at->sendWhatsApp($customer['phone'], $message);
    }

    private function showMainMenu($from, $agent)
    {
        $this->reply($from,
            "👋 Hello *{$agent['name']}*!\n\n" .
            "Send: A Job No like (KE-OI-26-00004) to start\n" .
            "Send: RESET to restart anytime"
        );
    }

    private function reply(string $to, string $message): void
    {
        Log::info('SENDING REPLY via AT', ['to' => $to, 'message' => $message]);
        $this->at->sendWhatsApp($to, $message);
    }
}
