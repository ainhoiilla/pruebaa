<?php

namespace App\Http\Controllers;

use App\Models\LoginAttempt;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // Mostrar formulario de login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Procesar login
    public function login(Request $request)
    {
        // Validar entrada
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $email = $request->email;
        $ipAddress = $request->ip();

        // Comprobar si la IP está bloqueada para este email
        if (LoginAttempt::isBlocked($email, $ipAddress)) {
            return redirect()->back()
                ->with('blocked', true)
                ->with('error', 'Tu dirección IP ha sido bloqueada por demasiados intentos fallidos. Contacta con el administrador.')
                ->withInput();
        }

        // Buscar usuario por email
        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            // Registrar intento fallido (bloquea tras 4 intentos)
            $attempt = LoginAttempt::registerFailedAttempt($email, $ipAddress, 4);

            if ($attempt->blocked) {
                return redirect()->back()
                    ->with('blocked', true)
                    ->with('error', 'Tu dirección IP ha sido bloqueada por demasiados intentos fallidos. Contacta con el administrador.')
                    ->withInput();
            }

            $remaining = 4 - $attempt->attempts;
            return redirect()->back()
                ->with('error', "Credenciales incorrectas.")
                ->withInput();
        }

        // Login exitoso: resetear intentos fallidos
        LoginAttempt::resetAttempts($email, $ipAddress);

        // Iniciar sesión: almacenar en session
        Session::put('user_id', $user->id);
        Session::put('user_name', $user->name);
        Session::put('user_email', $user->email);
        Session::put('user_role', $user->role);

        // Regenerar session ID para seguridad
        Session::regenerate();

        return redirect('/')->with('success', 'Bienvenido, ' . $user->name . '!');
    }

    // Logout
    public function logout(Request $request)
    {
        // Limpiar session
        Session::flush();

        // Regenerar session ID
        Session::regenerate();

        return redirect('/login')->with('success', 'Sesión cerrada correctamente.');
    }

    // Mostrar formulario de edición de cuenta
    public function showEditForm()
    {
        $user = User::find(Session::get('user_id'));
        if ($user && $user->role === 'superadmin') {
            return redirect()->route('remesas.index')
                ->with('error', 'La cuenta del superadmin no se puede modificar.');
        }
        return view('auth.edit', compact('user'));
    }

    // Procesar edición de cuenta
    public function edit(Request $request)
    {
        $user = User::find(Session::get('user_id'));
        if ($user && $user->role === 'superadmin') {
            return redirect()->route('remesas.index')
                ->with('error', 'La cuenta del superadmin no se puede modificar.');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Actualizar datos
        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        // Actualizar session si cambió el nombre o email
        Session::put('user_name', $user->name);
        Session::put('user_email', $user->email);

        return redirect()->back()->with('success', 'Cuenta actualizada correctamente.');
    }
}