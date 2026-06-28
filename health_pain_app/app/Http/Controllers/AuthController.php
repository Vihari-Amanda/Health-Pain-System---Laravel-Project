<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ----------------
    // Registration
    // ----------------
    public function registerForm()
    {
        if (auth()->check()) {
            return redirect()->route('home'); // logged-in user see home
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        Auth::login($user);

        // redirect logged-in user to home
        return redirect()->route('home');
    }

    // ----------------
    // Login
    // ----------------
    public function loginForm()
    {
        if (auth()->check()) {
            return redirect()->route('home'); // logged-in user see home
        }
        return view('auth.login');
    }

    public function login(Request $request)
            {
            $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            ]);


            if (Auth::attempt($credentials)) {
            $request->session()->regenerate();


            // ✅ SUCCESS → dashboard
            return redirect()->route('home');
            }
            }

    // ----------------
    // Logout
    // ----------------
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // After logout, redirect guest to dashboard
        return redirect()->route('dashboard');
    }
}
