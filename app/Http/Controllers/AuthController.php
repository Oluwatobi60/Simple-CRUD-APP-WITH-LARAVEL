<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function showLogin()
    {
        return view('auth.login');
    }


    public function register(Request $request)
    {
        // Validate registration data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Create user logic here (e.g., User::create(...))

        $user = User::create($validatedData);

        Auth::login($user);

        return redirect()->route('login')->with('success', 'Registration successful! Please log in.');
    }


    public function login(Request $request)
    {
        // Validate login data
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        // Authentication logic here (e.g., Auth::attempt(...))

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('staff')->with('success', 'Login successful!');
        }

        
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
        
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logged out successfully!');
    }
}
