<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function daftar(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:100',
            'email'                 => 'required|email|unique:users',
            'password'              => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken('anjun-tokoku-token')->plainTextToken;

        return response()->json([
            'pesan' => 'Registrasi berhasil',
            'token' => $token,
            'user'  => $user,
        ], 201);
    }

    public function masuk(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['pesan' => 'Email atau password salah'], 401);
        }

        $token = $user->createToken('anjun-tokoku-token')->plainTextToken;

        return response()->json([
            'pesan' => 'Login berhasil',
            'token' => $token,
            'user'  => $user,
        ]);
    }

    public function keluar(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['pesan' => 'Logout berhasil']);
    }
}