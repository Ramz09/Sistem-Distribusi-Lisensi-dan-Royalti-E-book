<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;


class PenulisAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!Session::has('id_penulis')) {
            return redirect()->route('loginpenulis')->with('error', 'Silakan login terlebih dahulu');
        }
        return $next($request);
    }
}