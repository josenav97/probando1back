<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class GoogleLoginController extends Controller
{
    public function loginOrRegister(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'name' => 'nullable|string',
            'lastname' => 'nullable|string',
            'google_id' => 'required|string',
            'avatar' => 'nullable|url'
        ]);

        // Buscar usuario por email
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            // Si no existe, lo registramos
            $user = User::create([
                'name' => $request->name,
                'lastname' => $request->lastname,
                'email' => $request->email,
                'password' => Hash::make($request->google_id), // clave basada en Google ID
                'avatar' => $request->avatar ?? null,
            ]);
        }

        // Autenticar al usuario
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'data' => $user,
        ]);
    }
}
