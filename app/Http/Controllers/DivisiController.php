<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use Illuminate\Http\Request;

class DivisiController extends Controller
{
    /**
     * GET /divisi
     * List semua divisi
     */
    public function index()
    {
        $data = Divisi::all();

        return response()->json([
            'success' => true,
            'message' => 'Daftar divisi berhasil diambil',
            'data' => $data
        ], 200);
    }

    /**
     * POST /divisi
     * Tambah divisi
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_divisi' => 'required|string|max:100|unique:divisis,nama_divisi',
            'deskripsi'  => 'nullable|string',
        ]);

        $divisi = Divisi::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Divisi berhasil ditambahkan',
            'data' => $divisi
        ], 201);
    }

    /**
     * PUT /divisi/{id}
     * Update divisi
     */
    public function update(Request $request, $id)
    {
        $divisi = Divisi::findOrFail($id);

        $validated = $request->validate([
            'nama_divisi' => 'sometimes|required|string|max:100|unique:divisis,nama_divisi ,' . $divisi->id,
            'deskripsi'  => 'nullable|string',
        ]);

        $divisi->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Divisi berhasil diperbarui',
            'data' => $divisi
        ], 200);
    }

    /**
     * DELETE /divisi/{id}
     * Hapus divisi
     */
    public function destroy($id)
    {
        $divisi = Divisi::findOrFail($id);
        $divisi->delete();

        return response()->json([
            'success' => true,
            'message' => 'Divisi berhasil dihapus',
            'data' => null
        ], 200);
    }
}
