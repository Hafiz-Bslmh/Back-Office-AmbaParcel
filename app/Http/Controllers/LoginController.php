<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function login(Request $request){
    $request->validate([
        'username' => 'required',
        'password' => 'required',
    ]);

    if ($request->username === 'admin' && $request->password === 'admin123') {
        $request->session()->regenerate();
        $request->session()->put('is_admin', true);
        return redirect()->route('admin.dashboard');
    }

    return back()
        ->withInput($request->only('username'))
        ->with('error', 'Username atau password salah!');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}