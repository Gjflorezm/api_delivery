<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'rol' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6',
           
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'rol' => $request->rol,
        ]);

        $res = $user->createToken('API Token')->plainTextToken;
        $parttoken = explode("|", $res);
        $token = $parttoken[1];

        return response()->json(['token' => $token], 201);
    }

    public function login(Request $request)
    {
       

       $request->validate([
        'email' => 'required|email',
        'password' => 'required',
       
    ]);
 
    $user = User::where('email', $request->email)->first();
 
    if (! $user || ! Hash::check($request->password, $user->password)) {
        throw ValidationException::withMessages([
            'email' => ['The provided credentials are incorrect.'],
        ]);
    }
 
    $res = $user->createToken('API Token')->plainTextToken;
    $parttoken = explode("|", $res);
        $token = $parttoken[1];

            return response()->json(['token' => $token, 'user' => $user], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out'], 200);
    }
}