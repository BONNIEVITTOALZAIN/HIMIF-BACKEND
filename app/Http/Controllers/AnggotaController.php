<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    /**
     * GET /anggota
     * List semua anggota
     */
    public function index()
    {
        $data = Anggota::with('user')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar anggota berhasil diambil',
            'data' => $data
        ], 200);
    }

    /**
     * POST /anggota
     * Tambah anggota
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'        => 'required|exists:users,id',
            'angkatan'       => 'required|string|max:10',
            'program_studi'  => 'required|string|max:100',
        ]);

        $anggota = Anggota::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data anggota berhasil ditambahkan',
            'data' => $anggota
        ], 201);
    }

    /**
     * GET /anggota/{id}
     * Detail anggota
     */
    public function show($id)
    {
        $anggota = Anggota::with('user')->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail anggota berhasil diambil',
            'data' => $anggota
        ], 200);
    }

    /**
     * PUT /anggota/{id}
     * Update anggota
     */
    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);

        $validated = $request->validate([
            'angkatan'      => 'sometimes|required|string|max:10',
            'program_studi' => 'sometimes|required|string|max:100',
        ]);

        $anggota->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data anggota berhasil diperbarui',
            'data' => $anggota
        ], 200);
    }

    /**
     * DELETE /anggota/{id}
     * Hapus anggota
     */
    public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data anggota berhasil dihapus',
            'data' => null
        ], 200);
    }
}
