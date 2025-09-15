<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PelangganAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!Session::has('pelanggan')) {
            return redirect()->route('loginpelanggan');
        }
        return $next($request);
    }
}
