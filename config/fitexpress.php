<?php
return [

    'ups_access_key' => env('UPS_ACCESS_KEY', 'CDA76E412E375CD1'),
    'ups_user_id' => env('UPS_USER_ID', 'Shop2shopapi'),
    'ups_password' => env('UPS_PASSWORD', 'Fit@2021'),
    'ups_debug' => env('UPS_SANDBOX', true),
    'ups_shipper_number' => env('SHIPPER_NUMBER', '9W376F'),
    'ups_shipper_account_number' => env('SHIPPER_ACCOUNT_NUMBER', '9W376F'),

    'ups_cancel_shipment_debug' => env('CANCEL_SHIPMENT_SANDBOX', true), // true to use test cancelling
    'ups_void_prod_url' => env('UPS_PRODUCTION_URL', 'https://onlinetools.ups.com/ups.app/xml/Void'),
    'ups_void_test_url' => env('UPS_TEST_URL', 'https://wwwcie.ups.com/ups.app/xml/Void'),

];
