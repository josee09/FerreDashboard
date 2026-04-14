<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SoloAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->esAdmin()) {
            return redirect()->route('productos.index')
                             ->with('error', 'No tienes permiso para realizar esta acción.');
        }

        return $next($request);
    }
}