<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    /**
     * GET /berita
     * List berita
     */
    public function index()
    {
        $data = Berita::latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar berita berhasil diambil',
            'data' => $data
        ], 200);
    }

    /**
     * POST /berita
     * Tambah berita
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'judul'   => 'required|string|max:200',
            'isi'     => 'required|string',
            'kategori'=> 'required|string|max:100',
            'status'  => 'required|in:draft,dipublikasikan',
        ]);

        $validated['slug'] = Str::slug($validated['judul']);
        $validated['tanggal_publikasi'] = $validated['status'] === 'dipublikasikan'
            ? now()
            : null;

        $berita = Berita::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil ditambahkan',
            'data' => $berita
        ], 201);
    }

    /**
     * GET /berita/{id}
     * Detail berita
     */
    public function show($id)
    {
        $berita = Berita::findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail berita berhasil diambil',
            'data' => $berita
        ], 200);
    }

    /**
     * PUT /berita/{id}
     * Update berita
     */
    public function update(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);

        $validated = $request->validate([
            'judul'    => 'sometimes|required|string|max:200',
            'isi'      => 'sometimes|required|string',
            'kategori' => 'sometimes|required|string|max:100',
            'status'   => 'sometimes|required|in:draft,dipublikasikan',
        ]);

        if (isset($validated['judul'])) {
            $validated['slug'] = Str::slug($validated['judul']);
        }

        if (
            isset($validated['status']) &&
            $validated['status'] === 'dipublikasikan' &&
            !$berita->tanggal_publikasi
        ) {
            $validated['tanggal_publikasi'] = now();
        }

        $berita->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil diperbarui',
            'data' => $berita
        ], 200);
    }

    /**
     * DELETE /berita/{id}
     * Hapus berita
     */
    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);
        $berita->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil dihapus',
            'data' => null
        ], 200);
    }
}
