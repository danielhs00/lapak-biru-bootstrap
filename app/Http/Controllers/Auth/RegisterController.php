<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required','string','max:255'],
            'username' => ['required','string','max:50','unique:users,username'],
            'email' => ['required','email','unique:users,email'],
            'password' => ['required','confirmed','min:6'],
            'vendor_name' => ['required','string','max:255'],
        ]);

        // Buat vendor dulu
        $vendor = Vendor::create([
            'name' => $request->vendor_name,
            'slug' => Str::slug($request->vendor_name),
            'status' => 'active',
        ]);

        // Buat user vendor owner
        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => $request->password, // otomatis hash
            'role' => 'vendor_owner',
            'vendor_id' => $vendor->id,
            'is_active' => true,
        ]);

        Auth::login($user);

        return redirect('/vendor/dashboard');
    }
}