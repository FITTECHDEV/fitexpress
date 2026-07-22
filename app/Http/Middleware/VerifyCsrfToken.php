<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;
use Illuminate\Support\Facades\Auth;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array
     */
    protected $except = [
        'logout',
        'v1/*',                    // ← Excludes all v1 endpoints
        'v1/Auth_token',
        'v1/Shipment',
        'v1/CorrespondenceOut',
        'v1/GetQuote',
        'v1/CorrespondenceIn',
        'whatsapp/webhook',
        'whatsapp/webhook/status',
    ];


    public function handle($request, Closure $next)
    {
        if(!Auth::check() && $request->route()->named('logout')) {

            $this->except[] = route('logout');

        }

        return parent::handle($request, $next);
    }
}
