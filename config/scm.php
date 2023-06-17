<?php

return [
    'token_url' => env('SCM_TOKEN_URL', 'http://hhtuat.freightintime.com/token'),
    'booking_url' => env('SCM_BOOKING_URL', 'http://hhtuat.freightintime.com/api/v1/Booking/ProcessBooking'),
    'auth_string' => env('SCM_AUTH_STRING', '')
];
