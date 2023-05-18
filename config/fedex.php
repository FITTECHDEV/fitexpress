<?php

return [

    'token_url' => env('FEDEX_TOKEN_URL', 'https://apis-sandbox.fedex.com/oauth/token'),
    'client_id' => env('FEDEX_CLIENT_ID', 'l7bd24fd4c35cd4042ab6049dd41d1c421'),
    'client_secret' => env('FEDEX_CLIENT_SECRET', '0608065b1e6f4326ab4ee110baabef88'),
    'shipping_account' => env('FEDEX_SHIPPING_ACCOUNT', '740561073'),
    'validate_shipment_url' => env('FEDEX_VALIDATE_SHIPMENT_URL','https://apis-sandbox.fedex.com/ship/v1/shipments/packages/validate'),
    'shipping_url' => env('FEDEX_SHIPPING_URL', 'https://apis-sandbox.fedex.com/ship/v1/shipments'),
    'cancel_url' => env('FEDEX_CANCEL_URL', 'https://apis-sandbox.fedex.com/ship/v1/shipments/cancel'),
    'tracking_multipiece_url'=> env('FEDEX_TRACKING_MULTIPIECE_URL', 'https://apis-sandbox.fedex.com/ship/v1/shipments/cancel'),
];
