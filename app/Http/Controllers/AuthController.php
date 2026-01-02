<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password'=> 'required'
        ]);

        // $user = \App\Models\User::where('email', $request->email)->first();
        // dd($user, $request->password, \Illuminate\Support\Facades\Hash::check($request->password, $user->password));

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard.login');
        }

        return back()->with('error', 'Email atau password salah');
    }
    
    public function formLogin()
    {
        return view('login'); // pastikan file resources/views/login.blade.php ada
    }

}

