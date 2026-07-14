<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AfricasTalkingService
{
    protected $username;
    protected $apiKey;
    protected $from;

    public function __construct()
    {
        $this->username = env('AT_USERNAME');
        $this->apiKey   = env('AT_API_KEY');
        $this->from     = env('AT_WHATSAPP_FROM');
    }

    public function sendWhatsApp(string $to, string $message)
    {
        $url = "https://api.africastalking.com/version1/messaging";

        $data = [
            'username'    => $this->username,
            'to'          => $to,
            'message'     => $message,
            'from'        => $this->from,           // Your approved WhatsApp number
            'enqueue'     => '1'
        ];

        try {
            $response = Http::withHeaders([
                'Accept'        => 'application/json',
                'Content-Type'  => 'application/x-www-form-urlencoded',
                'ApiKey'        => $this->apiKey,
            ])->asForm()->post($url, $data);

            Log::info('AT WhatsApp Sent', [
                'to' => $to,
                'status' => $response->status(),
                'body' => $response->json()
            ]);

            return $response->successful();

        } catch (\Exception $e) {
            Log::error('AT Send Failed', ['error' => $e->getMessage()]);
            return false;
        }
    }
}
