<?php

namespace App\Http\Controllers;

use App\Models\PembayaranKas;
use App\Models\VerifikasiKas;
use Illuminate\Http\Request;

class VerifikasiKasController extends Controller
{
    /**
     * GET /verifikasi-kas
     * List pembayaran kas yang menunggu verifikasi
     */
    public function index()
    {
        $data = PembayaranKas::with('anggota.user', 'bukti')
            ->where('status', 'menunggu')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar pembayaran kas menunggu verifikasi',
            'data' => $data
        ], 200);
    }

    /**
     * POST /verifikasi-kas/{id}
     * Verifikasi pembayaran kas
     */
    public function store(Request $request, $id)
    {
        $validated = $request->validate([
            'status'   => 'required|in:disetujui,ditolak',
            'catatan' => 'nullable|string',
        ]);

        $pembayaran = PembayaranKas::findOrFail($id);

        $verifikasi = VerifikasiKas::create([
            'pembayaran_kas_id' => $pembayaran->id,
            'diverifikasi_oleh' => auth()->id(),
            'status'            => $validated['status'],
            'catatan'           => $validated['catatan'] ?? null,
            'tanggal_verifikasi' => now(),
        ]);

        $pembayaran->update([
            'status' => $validated['status']
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran kas berhasil diverifikasi',
            'data' => $verifikasi
        ], 201);
    }

    /**
     * PUT /verifikasi-kas/{id}
     * Update data verifikasi kas
     */
    public function update(Request $request, $id)
    {
        $verifikasi = VerifikasiKas::with('pembayaranKas')->findOrFail($id);

        $validated = $request->validate([
            'status'   => 'sometimes|required|in:disetujui,ditolak',
            'catatan' => 'nullable|string',
        ]);

        $verifikasi->update($validated);

        if (isset($validated['status'])) {
            $verifikasi->pembayaranKas->update([
                'status' => $validated['status']
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data verifikasi kas berhasil diperbarui',
            'data' => $verifikasi
        ], 200);
    }

    /**
     * DELETE /verifikasi-kas/{id}
     * Hapus data verifikasi
     */
    public function destroy($id)
    {
        $verifikasi = VerifikasiKas::findOrFail($id);
        $verifikasi->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data verifikasi kas berhasil dihapus',
            'data' => null
        ], 200);
    }
}
