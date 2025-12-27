<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    /**
     * GET /kegiatan
     * List semua kegiatan
     */
    public function index()
    {
        $data = Kegiatan::with('programKerja')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar kegiatan berhasil diambil',
            'data' => $data
        ], 200);
    }

    /**
     * POST /kegiatan
     * Tambah kegiatan
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'program_kerja_id' => 'required|exists:program_kerjas,id',
            'judul' => 'required|string|max:150',
            'deskripsi' => 'required|string',
            'tanggal_kegiatan' => 'required|date',
        ]);

        $kegiatan = Kegiatan::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kegiatan berhasil ditambahkan',
            'data' => $kegiatan
        ], 201);
    }

    /**
     * GET /kegiatan/{id}
     * Detail kegiatan
     */
    public function show($id)
    {
        $kegiatan = Kegiatan::with('programKerja')->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail kegiatan berhasil diambil',
            'data' => $kegiatan
        ], 200);
    }

    /**
     * PUT /kegiatan/{id}
     * Update kegiatan
     */
    public function update(Request $request, $id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'sometimes|required|string|max:150',
            'deskripsi' => 'sometimes|required|string',
            'tanggal_kegiatan' => 'sometimes|required|date',
        ]);

        $kegiatan->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kegiatan berhasil diperbarui',
            'data' => $kegiatan
        ], 200);
    }

    /**
     * DELETE /kegiatan/{id}
     * Hapus kegiatan
     */
    public function destroy($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
        $kegiatan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kegiatan berhasil dihapus',
            'data' => null
        ], 200);
    }
}
