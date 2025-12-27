<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * GET /users
     * List semua user
     */
    public function index()
    {
        $users = User::orderBy('id')->get();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil data user',
            'data' => $users
        ], 200);
    }

    /**
     * POST /users
     * Tambah user baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'nim' => 'nullable|string|max:8',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,bendahara,pengurus,anggota',
            'status' => 'sometimes|in:aktif,nonaktif',
        ]);

        $user = User::create([
            'nama' => $validated['nama'],
            'nim' => $validated['nim'] ?? null,
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status' => $validated['status'] ?? 'aktif',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'User berhasil ditambahkan',
            'data' => $user
        ], 201);
    }

    /**
     * GET /users/{id}
     * Detail user
     */
    public function show($id)
    {
        $user = User::select('id', 'nama', 'nim', 'email', 'role', 'status', 'created_at')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail user berhasil diambil',
            'data' => $user
        ], 200);
    }

    /**
     * PUT /users/{id}
     * Update user
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'sometimes|required|string|max:100',
            'nim' => 'nullable|string|max:8',
            'email' => [
                'sometimes',
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id)
            ],
            'password' => 'nullable|string|min:6',
            'role' => 'sometimes|required|in:admin,bendahara,pengurus,anggota',
            'status' => 'sometimes|required|in:aktif,nonaktif',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'User berhasil diperbarui',
            'data' => $user
        ], 200);
    }

    /**
     * DELETE /users/{id}
     * Hapus user
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dihapus',
            'data' => null
        ], 200);
    }
}
