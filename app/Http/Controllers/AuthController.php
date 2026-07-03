<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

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

        // Asignar rol según correo
        $admins = [
            'admin@admin.com',
            'tucorreo@gmail.com', // cambia por tu correo
        ];

        if (in_array($request->email, $admins)) {
            $user->assignRole('admin');
        } else {
            $user->assignRole('user');
        }

        Auth::login($user);

        if (auth()->user()->hasRole('admin')) {
            return redirect('/admin/dashboard');
        } else {
            return redirect('/user/dashboard');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}