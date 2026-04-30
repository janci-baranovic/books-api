<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => ['required', 'confirmed', Password::min(8)->numbers()]
        ]);

        $user = User::create($validated);

        $token = $user->createToken('auth_token');

        return ['user' => $user, 'token' => $token->plainTextToken];
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if(Auth::attempt($credentials)) {
            $user = Auth::user();
            $token = $user->createToken('auth_token');
            return ['user' => $user, 'token' => $token->plainTextToken];
        }

        return response()->json(['error' => 'Wrong email or password'], 401);
    }

    public function getUser(Request $request)
    {
        return Auth::user();
    }
}
