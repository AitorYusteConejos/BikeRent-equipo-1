<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarEdad
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Si no hay usuario autenticado o aún no tiene fecha de nacimiento registrada
        if (!$user || !$user->fecha_nacimiento) {
            return redirect()->route('acceso-denegado');
        }

        // Calcula los años completos transcurridos entre su fecha de nacimiento y hoy
        $edad = Carbon::parse($user->fecha_nacimiento)->age;

        if ($edad < 18) {
            return redirect()->route('acceso-denegado');
        }

        return $next($request);
    }
}