<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SuperAdminMiddleware
{
    /**
     * Solo permite acceso al usuario global (role = 'superadmin').
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = User::find(Session::get('user_id'));

        if (!$user || $user->role !== 'superadmin') {
            return redirect()->route('home')->with('error', 'Solo el usuario global puede acceder a la gestión de usuarios.');
        }

        return $next($request);
    }
}
