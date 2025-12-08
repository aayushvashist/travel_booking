<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserAuthController extends Controller
{
    public function login() {
        return view('user-auth.login');
    }

    public function loginPost(Request $request) {
        $credentials = $request->only('email', 'password');

        if(Auth::attempt($credentials)) {
            return redirect()->intended('/')->with('success', 'Logged in successfully!');
        }

        return back()->with('error', 'Invalid login details');
    }

    public function register() {
        return view('user-auth.register');
    }

    public function registerPost(Request $request) {
        
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed|min:6'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('user.login')->with('success', 'Registration successful, please login.');
    }

    public function logout() {
        Auth::logout();
        return redirect('/')->with('success', 'Logged out successfully!');
    }
}
