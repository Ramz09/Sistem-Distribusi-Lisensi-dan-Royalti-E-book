<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PembacaAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!Session::has('pembaca')) {
            return redirect()->route('loginpembaca');
        }

        return $next($request);
    }
}
