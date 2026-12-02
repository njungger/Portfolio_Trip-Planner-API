<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'=>'string|required|max:255',
            'email'=>'email|required|unique:users,email',
            'password'=>'string|required|min:8|confirmed'
        ]);
        $validated['password'] = Hash::make($validated['password']);
        $user = User::create($validated);
        $token = $user->createToken('api-token')->plainTextToken;
        return response()->json([
            'token'=>$token,
            'user'=>$user
        ],200);
    }
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email'=>'email|required',
            'password'=>'string|required'
        ]);        
        $user = User::where('email',$validated['email'])->first();
        if(! $user || ! Hash::check($validated['password'],$user->password)){
            return response()->json([
                'message'=>'Email atau sandi salah!'
            ],403);
        }
        $token = $user->createToken('api-token')->plainTextToken;
        return response()->json([
            'token'=>$token,
            'user'=>$user
        ],200);   
    }
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(null,204);
    }
}
