<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Events\Logout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class ActiveUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        //check if user is active else log them out
        if (($request->user()->IsActive == 0) || ($request->user()->userProfile->Status ?? 0) == 0) {
           Auth::Logout();
           return redirect('/login')->with('IsActiveError','Account is inactive. Please contact admin.');
        }
        return $next($request);
    }
}
