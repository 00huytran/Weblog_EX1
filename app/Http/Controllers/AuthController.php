<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
   public function register(Request $request){
     //validation
    $fields=$request->validate([
        'username' => ['required' ,'max:255'],
        'email' => ['required' ,'max:255','email','unique:users'],
        'password' => ['required' ,'min:3','confirmed']
    ]);
    // ['username' => '']
     //register
    $user =  User::create($fields);

    //login
    Auth::login($user);
    //Redirect
    return redirect()->route('home');
   }

   public function login(Request $request){
    $fields=$request->validate([
        'email' => ['required' ,'max:255','email'],
        'password' => ['required']
    ]);

    if(Auth::attempt($fields,$request->remember)){
        return redirect()->intended('dashboard');
    }else{
        return back()->withError([
            'failed' =>'The provided credentials do not match our records.'
        ]);
    };

   }
//    logout
   public function logout(Request $request){
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
   }
}
