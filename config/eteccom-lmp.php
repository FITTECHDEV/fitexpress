<?php

return [
    'base_url'          => env('ETECOM_LMP_BASE_URL', 'https://ngenecomtest.cargoflash.com/api'),
    'subscription_key'  => env('ETECOM_SUBSCRIPTION_KEY', 'ngen-dtd-test'),
    'tenant_key'        => env('ETECOM_TENANT_KEY', '68b7ec79-c7e0-4901-89ba-97b9b11a2108'),
    'partner_code'      => env('ETECOM_PARTNER_CODE', 'ARA240000093'), // your partner code

    'timeout'           => 30,
    'retry_times'       => 3,
    'retry_sleep'       => 100, // ms
];
