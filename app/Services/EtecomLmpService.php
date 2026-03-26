<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use RuntimeException;

class EtecomLmpService
{
    protected string $baseUrl;
    protected string $subscriptionKey;
    protected string $tenantKey;
    protected string $partnerCode;
    protected string $token;

    public function __construct()
    {
        $this->baseUrl         = config('eteccom-lmp.base_url');
        $this->subscriptionKey = config('eteccom-lmp.subscription_key');
        $this->tenantKey       = config('eteccom-lmp.tenant_key');
        $this->partnerCode     = config('eteccom-lmp.partner_code');

        $this->token = $this->getOrRefreshToken();
    }

    protected function getOrRefreshToken(): string
    {
        return Cache::remember('eteccom_lmp_token', now()->addMinutes(50), function () {
            $response = Http::timeout(config('eteccom-lmp.timeout', 30))
                ->get("{$this->baseUrl}/Token", [
                    'subscriptionKey' => $this->subscriptionKey,
                    'tenantKey'       => $this->tenantKey,
                ]);

            if ($response->failed()) {
                throw new RuntimeException('Failed to get LMP token: ' . $response->body());
            }

            $token = trim($response->body(), '"');

            if (empty($token)) {
                throw new RuntimeException('Empty token received from LMP');
            }

            return $token;
        });
    }

    protected function request(string $method, string $endpoint, array $data = [], array $query = []): Response
    {
        return Http::withToken($this->token)
            ->withHeaders([
                'Cache-Control' => 'no-cache',
                'Content-Type'  => 'application/json',
            ])
            ->timeout(config('eteccom-lmp.timeout', 30))
            ->retry(config('eteccom-lmp.retry_times', 3), config('eteccom-lmp.retry_sleep', 100))
            ->baseUrl($this->baseUrl)
            ->$method($endpoint, $data, $query);
    }

    // ── Core Methods ─────────────────────────────────────────────────────────────

    public function getLastMileLoadInfo(): array
    {
        $response = $this->request('get', '/LastMile/LastMileLoadInfo', query: [
            'PartnerCode' => $this->partnerCode,
        ]);

        return $response->throw()->json();
    }

    public function scanLoad(string $entityId, string $scanValue): array
    {
        $response = $this->request('post', '/LastMile/ScanLoad', [
            'partnerCode' => $this->partnerCode,
            'entityID'    => $entityId,
            'scanValue'   => $scanValue,
        ]);

        return $response->throw()->json();
    }

    public function acceptLoad(array $connotes = [], array $bags = [], string $locationCode, string $timestamp, string $userName): array
    {
        $payload = [
            'partnerCode'   => $this->partnerCode,
            'connoteNoList' => array_map(fn($c) => ['conNoteNo' => $c], $connotes),
            'bagNoList'     => array_map(fn($b) => ['bagNo' => $b], $bags),
            'locationCode'  => $locationCode,
            'timestamp'     => $timestamp, // ISO 8601 e.g. "2025-09-23T10:00:00"
            'userName'      => $userName,
        ];

        $response = $this->request('post', '/LastMile/LastMileAcceptance', $payload);

        return $response->throw()->json();
    }

    public function debag(string $bagNumber): array
    {
        $response = $this->request('post', '/LastMile/Debagging', [
            'partnerCode' => $this->partnerCode,
            'bagNo'       => $bagNumber,   // note: doc says bagNumber, Postman uses bagNo
        ]);

        return $response->throw()->json();
    }

    public function outForDelivery(array $connotes, string $driverName, string $driverContact, string $vehicleType): array
    {
        $payload = [
            'partnerCode'   => $this->partnerCode,
            'connoteNoList' => array_map(fn($c) => ['conNoteNo' => $c], $connotes),
            'driverName'    => $driverName,
            'driverContactNo' => $driverContact,
            'vehicleType'   => $vehicleType,
        ];

        $response = $this->request('post', '/LastMile/OutForDelivery', $payload);

        return $response->throw()->json();
    }

    public function submitConsentCode(array $connotes, string $consentCode): array
    {
        $payload = [
            'partnerCode'   => $this->partnerCode,
            'connoteNoList' => array_map(fn($c) => ['conNoteNo' => $c], $connotes),
            'consentCode'   => $consentCode,
        ];

        $response = $this->request('post', '/LastMile/ConsigneeConsentCode', $payload);

        return $response->throw()->json();
    }

    public function updateConnoteStatus(
        array $connotes,
        bool $delivered,
        string $recipientName,
        string $deliveryDate,     // dd/MM/yyyy
        string $deliveryTime,     // HH:mm
        string $undeliveredReason = '',
        ?int $consentCode = null
        ): array {
        $payload = [
            'partnerCode'     => $this->partnerCode,
            'connoteNoList'   => array_map(fn($c) => ['conNoteNo' => $c], $connotes),
            'deliveryStatus'  => $delivered,
            'recipientName'   => $recipientName,
            'deliveryDate'    => $deliveryDate,
            'deliveryTime'    => $deliveryTime,
            'undeliveredReason' => $undeliveredReason,
        ];

        if ($consentCode !== null) {
            $payload['consentCode'] = $consentCode;
        }

        $response = $this->request('post', '/LastMile/ConnoteStatus', $payload);

        return $response->throw()->json();
    }

    // Add more methods as needed (e.g. error handling wrapper, logging)
}
