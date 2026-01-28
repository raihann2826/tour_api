<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function register(Request $r)
    {
        $r->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:4'
        ]);

        $u = User::create([
            'name'=>$r->name,
            'email'=>$r->email,
            'password'=>Hash::make($r->password),
        ]);

        $token = $u->createToken("api")->plainTextToken;
        return response()->json(['user'=>$u, 'token'=>$token]);
    }

    public function login(Request $r)
    {
        $r->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

        $u = User::where('email',$r->email)->first();
        if(!$u || !Hash::check($r->password, $u->password)){
            return response()->json(['message'=>'Email/password salah'], 401);
        }

        $token = $u->createToken("api")->plainTextToken;
        return response()->json(['user'=>$u, 'token'=>$token]);
    }

    public function me(Request $r)
    {
        return response()->json($r->user());
    }

    public function logout(Request $r)
    {
        $r->user()->tokens()->delete();
        return response()->json(['ok'=>true]);
    }
}
