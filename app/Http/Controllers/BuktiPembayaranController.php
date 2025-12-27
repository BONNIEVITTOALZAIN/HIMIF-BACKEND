<?php

namespace App\Http\Controllers;

use App\Models\BuktiPembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BuktiPembayaranController extends Controller
{
    /**
     * GET /bukti-pembayaran
     * List semua bukti pembayaran
     */
    public function index()
    {
        $data = BuktiPembayaran::with('pembayaranKas')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar bukti pembayaran berhasil diambil',
            'data' => $data
        ], 200);
    }

    /**
     * POST /bukti-pembayaran
     * Upload bukti pembayaran
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pembayaran_kas_id' => 'required|exists:pembayaran_kas,id',
            'file_bukti' => 'required|file|mimes:jpg,png,pdf|max:2048',
        ]);

        $path = $request->file('file_bukti')
            ->store('bukti_kas', 'public');

        $bukti = BuktiPembayaran::create([
            'pembayaran_kas_id' => $validated['pembayaran_kas_id'],
            'file_bukti' => $path,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Bukti pembayaran berhasil diunggah',
            'data' => $bukti
        ], 201);
    }

    /**
     * PUT /bukti-pembayaran/{id}
     * Update bukti pembayaran
     */
    public function update(Request $request, $id)
    {
        $bukti = BuktiPembayaran::findOrFail($id);

        $validated = $request->validate([
            'file_bukti' => 'required|file|mimes:jpg,png,pdf|max:2048',
        ]);

        if ($bukti->file_bukti) {
            Storage::disk('public')->delete($bukti->file_bukti);
        }

        $path = $request->file('file_bukti')
            ->store('bukti_kas', 'public');

        $bukti->update([
            'file_bukti' => $path
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Bukti pembayaran berhasil diperbarui',
            'data' => $bukti
        ], 200);
    }

    /**
     * DELETE /bukti-pembayaran/{id}
     * Hapus bukti pembayaran
     */
    public function destroy($id)
    {
        $bukti = BuktiPembayaran::findOrFail($id);

        if ($bukti->file_bukti) {
            Storage::disk('public')->delete($bukti->file_bukti);
        }

        $bukti->delete();

        return response()->json([
            'success' => true,
            'message' => 'Bukti pembayaran berhasil dihapus',
            'data' => null
        ], 200);
    }
}
