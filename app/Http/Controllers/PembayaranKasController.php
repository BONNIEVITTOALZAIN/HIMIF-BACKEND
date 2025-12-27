<?php

namespace App\Http\Controllers;

use App\Models\BuktiPembayaran;
use App\Models\PembayaranKas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PembayaranKasController extends Controller
{
    /**
     * GET /pembayaran-kas
     * List semua pembayaran kas
     */
    public function index()
    {
        $data = PembayaranKas::with('anggota.user', 'bukti')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar pembayaran kas berhasil diambil',
            'data' => $data
        ], 200);
    }

    /**
     * POST /pembayaran-kas
     * Anggota mengirim pembayaran kas
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'periode' => 'required|string|max:20',
            'jumlah' => 'required|numeric|min:0',
            'metode_pembayaran' => 'required|in:transfer,tunai',
            'file_bukti' => 'required|file|mimes:jpg,png,pdf|max:2048',
        ]);

        $pembayaran = PembayaranKas::create([
            'anggota_id' => $validated['anggota_id'],
            'periode' => $validated['periode'],
            'jumlah' => $validated['jumlah'],
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'status' => 'menunggu'
        ]);

        $filePath = $request->file('file_bukti')
            ->store('bukti_kas', 'public');

        BuktiPembayaran::create([
            'pembayaran_kas_id' => $pembayaran->id,
            'file_bukti' => $filePath,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran kas berhasil dikirim',
            'data' => $pembayaran->load('anggota.user', 'bukti')
        ], 201);
    }

    /**
     * GET /pembayaran-kas/{id}
     * Detail pembayaran kas
     */
    public function show($id)
    {
        $data = PembayaranKas::with('anggota.user', 'bukti')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail pembayaran kas berhasil diambil',
            'data' => $data
        ], 200);
    }

    /**
     * PUT /pembayaran-kas/{id}
     * Update pembayaran kas (sebelum diverifikasi)
     */
    public function update(Request $request, $id)
    {
        $pembayaran = PembayaranKas::findOrFail($id);

        $validated = $request->validate([
            'periode' => 'sometimes|required|string|max:20',
            'jumlah' => 'sometimes|required|numeric|min:0',
        ]);

        $pembayaran->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran kas berhasil diperbarui',
            'data' => $pembayaran
        ], 200);
    }

    /**
     * DELETE /pembayaran-kas/{id}
     * Hapus pembayaran kas
     */
    public function destroy($id)
    {
        $pembayaran = PembayaranKas::with('bukti')->findOrFail($id);

        if ($pembayaran->bukti) {
            Storage::disk('public')->delete($pembayaran->bukti->file_bukti);
            $pembayaran->bukti->delete();
        }

        $pembayaran->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran kas berhasil dihapus',
            'data' => null
        ], 200);
    }
}
