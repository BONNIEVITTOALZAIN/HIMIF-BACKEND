<?php

namespace App\Http\Controllers;

use App\Models\MediaKegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaKegiatanController extends Controller
{
    /**
     * GET /media-kegiatan
     * List media kegiatan
     */
    public function index()
    {
        $data = MediaKegiatan::with('kegiatan')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar media kegiatan berhasil diambil',
            'data' => $data
        ], 200);
    }

    /**
     * POST /media-kegiatan
     * Upload media kegiatan
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kegiatan_id' => 'required|exists:kegiatans,id',
            'file'        => 'required|file|mimes:jpg,png,mp4|max:5120',
            'tipe'        => 'required|in:gambar,video',
        ]);

        $path = $request->file('file')
            ->store('media_kegiatan', 'public');

        $media = MediaKegiatan::create([
            'kegiatan_id' => $validated['kegiatan_id'],
            'file'        => $path,
            'tipe'        => $validated['tipe'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Media kegiatan berhasil diunggah',
            'data' => $media
        ], 201);
    }

    /**
     * PUT /media-kegiatan/{id}
     * Update media kegiatan
     */
    public function update(Request $request, $id)
    {
        $media = MediaKegiatan::findOrFail($id);

        $validated = $request->validate([
            'file' => 'required|file|mimes:jpg,png,mp4|max:5120',
            'tipe' => 'required|in:gambar,video',
        ]);

        if ($media->file) {
            Storage::disk('public')->delete($media->file);
        }

        $path = $request->file('file')
            ->store('media_kegiatan', 'public');

        $media->update([
            'file' => $path,
            'tipe' => $validated['tipe'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Media kegiatan berhasil diperbarui',
            'data' => $media
        ], 200);
    }

    /**
     * DELETE /media-kegiatan/{id}
     * Hapus media kegiatan
     */
    public function destroy($id)
    {
        $media = MediaKegiatan::findOrFail($id);

        if ($media->file) {
            Storage::disk('public')->delete($media->file);
        }

        $media->delete();

        return response()->json([
            'success' => true,
            'message' => 'Media kegiatan berhasil dihapus',
            'data' => null
        ], 200);
    }
}
