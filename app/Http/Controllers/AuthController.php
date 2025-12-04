<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function loginForm(){
        $data = [
            'title' => 'Login Page'
        ];
        return view('auth.login', $data);
    }

    public function login(Request $request){
        $request->validate([
            'username'     => 'required',
            'password'  => 'required'
        ]);
        if(Auth::attempt($request->only('username','password'))){
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('login')->with([
                'alert'   => 'Username and Password wrong!',
                'icon'    => 'warning'
            ]);
        }
    }
    public function logout(Request $request){
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // arahkan kembali ke route '/'
    return redirect()->route('dashboard');
}
}
