<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class WargaMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            if (Auth::user()->role == 'warga') {
                return $next($request);
            } else {
               abort(403, 'Akses dibatasi. Halaman ini hanya untuk Warga.');
            }
        } else {
            return redirect('/login');
       }
    }
}