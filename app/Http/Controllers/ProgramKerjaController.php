<?php

namespace App\Http\Controllers;

use App\Models\ProgramKerja;
use Illuminate\Http\Request;

class ProgramKerjaController extends Controller
{
    /**
     * GET /program-kerja
     * List semua program kerja
     */
    public function index()
    {
        $data = ProgramKerja::with('divisi')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar program kerja berhasil diambil',
            'data' => $data
        ], 200);
    }

    /**
     * POST /program-kerja
     * Tambah program kerja
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'divisi_id' => 'required|exists:divisis,id',
            'nama_program' => 'required|string|max:150',
            'deskripsi' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'penanggung_jawab' => 'required|string|max:100',
            'status' => 'required|in:direncanakan,berjalan,selesai',
        ]);

        $program = ProgramKerja::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Program kerja berhasil ditambahkan',
            'data' => $program
        ], 201);
    }

    /**
     * GET /program-kerja/{id}
     * Detail program kerja
     */
    public function show($id)
    {
        $program = ProgramKerja::with('divisi')->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail program kerja berhasil diambil',
            'data' => $program
        ], 200);
    }

    /**
     * PUT /program-kerja/{id}
     * Update program kerja
     */
    public function update(Request $request, $id)
    {
        $program = ProgramKerja::findOrFail($id);

        $validated = $request->validate([
            'nama_program' => 'sometimes|required|string|max:150',
            'deskripsi' => 'sometimes|required|string',
            'tanggal_mulai' => 'sometimes|required|date',
            'tanggal_selesai' => 'sometimes|required|date|after_or_equal:tanggal_mulai',
            'penanggung_jawab' => 'sometimes|required|string|max:100',
            'status' => 'sometimes|required|in:direncanakan,berjalan,selesai',
        ]);

        $program->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Program kerja berhasil diperbarui',
            'data' => $program
        ], 200);
    }

    /**
     * DELETE /program-kerja/{id}
     * Hapus program kerja
     */
    public function destroy($id)
    {
        $program = ProgramKerja::findOrFail($id);
        $program->delete();

        return response()->json([
            'success' => true,
            'message' => 'Program kerja berhasil dihapus',
            'data' => null
        ], 200);
    }
}
