<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Authenticate extends Controller
{
    //
    public function loginForm()
    {
        return view('admin.auth.login');
    }
    public function registerForm()
    {
        return view('admin.auth.register');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if (Auth::guard('admin')->attempt($credentials)) {
            // Authentication passed
            return redirect()->intended('/admin/dashboard');
        }

        // Authentication failed
        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        return back();
    }
    public function superLoginForm()
    {
        return view('super_admin.auth.login');
    }
    public function superRegisterForm()
    {
        return view('super_admin.auth.register');
    }

    public function superLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if (Auth::guard('super_admin')->attempt($credentials)) {
            // Authentication passed
            return redirect()->intended('super/admin/dashboard');
        }

        // Authentication failed
        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function superLogout()
    {
        Auth::guard('super_admin')->logout();
        return back();
    }
}
