<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthMerchant
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('merchant_id')) {
            return redirect()->route('merchant.login')->with('error', 'Silakan login terlebih dahulu.');
        }
        return $next($request);
    }
}
