<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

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

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
           return response()->json([
    'status' => 'success',
    'message' => 'Ты залогинился'
]);
        }

        return response()->json([
    'status' => 'error',
    'message' => 'Неверный email или пароль'
], 422);
    }

    public function register(Request $request)
    {
         $data = $request->validate([
        'username' => 'required|min:3|max:20|unique:users',
        'email'    => 'required|email|unique:users',
        'password' => 'required|min:6|confirmed',
        'role'     => 'required|in:user,artist',
    ]);

    $user = User::create([
        'username' => $data['username'],
        'email'    => $data['email'],
        'role'     => $data['role'],
        'password' => Hash::make($data['password']),
    ]);

    Auth::login($user);
    if ($user->role === 'artist') {
        \App\Models\Artist::create([
            'user_id' => $user->id
        ]);
    }

    return redirect('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}