<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda Berhasil Logout.');

    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email',
            'password' => 'required|min-6|confirmed',
        ]);
        $data['role'] = 'customer';
        $user = User::create($data);
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('home')->with('success', 'Registrasi Berhasil, Selamat berbelanja!');
    }

    public function login(request $request)
    {
        $credentials = $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))){
            return back()
            ->withErrors(['email' => 'Email atau Password Salah'])
            ->onlyInput('email');
        }
        $request->session()->regenerate();

        if (Auth::isAdmin()) {
            return redirect()->intended(route('home'));
        }
    }
}
