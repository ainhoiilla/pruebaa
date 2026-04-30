<?php

namespace App\Http\Middleware;

use App\Models\LoginAttempt;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckBlockedIp
{
    /**
     * Comprueba si la IP del usuario está bloqueada.
     * Si lo está, devuelve una página 403 bloqueando el acceso completo al sitio.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $ipAddress = $request->ip();

        if (LoginAttempt::isIpBlocked($ipAddress)) {
            return response(view('errors.blocked'), 403);
        }

        return $next($request);
    }
}
