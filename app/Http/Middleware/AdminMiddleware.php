<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Solo permite acceso a usuarios con role 'admin'.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = User::find(Session::get('user_id'));

        if (!$user || !$user->isAdmin()) {
            return redirect()->route('home')->with('error', 'No tienes permisos de administrador para acceder a esa sección.');
        }

        return $next($request);
    }
}
