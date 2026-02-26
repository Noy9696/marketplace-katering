<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthCustomer
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('customer_id')) {
            return redirect()->route('customer.login')->with('error', 'Silakan login terlebih dahulu.');
        }
        return $next($request);
    }
}
