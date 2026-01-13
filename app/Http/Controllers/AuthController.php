<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
class AuthController extends Controller
{
    //
    function login(Request $req){
        //print_r($req->input());
       $email = $req->input('email');
       $password = $req->input('password');
        $check = Auth::attempt(['email' => $email, 'password' => $password]);
        if($check){
            $req->session()->regenerate();
        }else{
            $req->session()->flush();
        }
        return redirect('/');
        //exit();
    }
    function logout(Request $req) {
        $req->session()->flush();
         return redirect('/');
    }
    function register(Request $req){
        $user = new User;
        $user->name = $req->input('name');
        $user->email = $req->input('email');
        $user->password = Hash::make($req->input('password'));
        $user->save();
        return redirect('/login');
    }
}
