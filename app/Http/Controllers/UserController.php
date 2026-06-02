<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        return response()->json(User::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:8',
        ]);

        $data['password'] = Hash::make($data['password']);

        return response()->json(User::create($data), 201);
    }

    public function show(User $pengguna)
    {
        return response()->json($pengguna);
    }

    public function update(Request $request, User $pengguna)
    {
        $pengguna->update($request->only('name', 'email'));
        return response()->json([
            'pesan' => 'Pengguna diperbarui',
            'data'  => $pengguna,
        ]);
    }

    public function destroy(User $pengguna)
    {
        $pengguna->delete();
        return response()->json(['pesan' => 'Pengguna berhasil dihapus']);
    }
}