<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LoginController extends Controller

    {
    // Show the Login Form
    public function showLoginForm() {
        return view('auth.login');
    }

    // Validate login credentials before granting access
    public function login(Request $request) {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            // Success: Create session and redirect
            $request->session()->regenerate();
            return redirect('/rices');
        }

        // Failure: Send back with error
        return back()->withErrors(['email' => 'The provided credentials do not match our records.']);
    }

    // Log out securely
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
