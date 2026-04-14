<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    public function loginForm()
    {
        return view('pages.login');
    }


    public function login(Request $request)
    {

        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);


        $credentials = $request->only('email', 'password');


        if (Auth::attempt($credentials)) {


            $request->session()->regenerate();


            if (auth()->user()->hasRole('admin')) {
                return redirect()->route('dashboard');
            }


            Auth::logout();
            return back()->with('error', 'Bukan admin!');
        }

        return back()->with('error', 'Email atau password salah');
    }

    // 🔹 Logout
    public function logout(Request $request)
    {
        Auth::logout();


        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/mitraad')->with('success', 'Berhasil logout!');
    }
}
