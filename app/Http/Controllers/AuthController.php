<?php

namespace App\Http\Controllers;

use App\Mail\UsuarioRegistradoMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('IniciarSeccion');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();

            if (auth()->user()->hasRole('admin')) {
                return redirect('/admin/dashboard');
            } else {
                return redirect('/user/dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'El correo o la contraseña son incorrectos.',
        ])->withInput();
    }

    public function showRegister()
    {
        return view('Registrarse');
        }
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'genero'   => 'required|in:hombre,mujer',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'genero'   => $request->genero,
            'password' => Hash::make($request->password),
        ]);

    
        $user->assignRole('user');

        try {
            Mail::to($user->email)->send(new UsuarioRegistradoMail($user));
        } catch (\Throwable $e) {
            Log::warning('No se pudo enviar el correo de bienvenida', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
        }

        Auth::login($user);

        return redirect('/user/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}