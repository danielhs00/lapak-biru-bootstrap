<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login'); // blade login kamu
    }

    public function store(Request $request)
{
    $request->validate([
        'email' => ['required','email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt([
        'email' => $request->email,
        'password' => $request->password,
    ], $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended('/vendor/dashboard');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.'
    ])->onlyInput('email');
    }
}