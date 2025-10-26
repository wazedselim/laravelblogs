<?php

namespace App\Http\Controllers;

use View;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController
{
    public function login(){
        return view("auth.login");
    }

    public function register(){
        return view("auth.register");
    }

    public function registerUser(Request $request){

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:4'],
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json([
            'status'   => 'success',
            'message'  => 'Register Successful',
            'redirect_url' => route('login'),
        ], 200);
    }

    public function loginUser(Request $request){

        $user = User::where('email', $request->input('email'))->first();

        if(!$user || !Hash::check($request->input('password'), $user->password)){
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid Username or Password '
            ], 200);
        }

        Auth::login($user, $request->filled('remember'));
        $request->session()->regenerate();

        $redirect = $user->role === 'admin'
                    ? route('admin.dashboard')
                    : route('user.dashboard');

        return response()->json([
            'status'   => 'success',
            'message'  => 'Login successful',
            'redirect_url' => $redirect,
        ], 200);
    }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Logged out.');
    }
}
