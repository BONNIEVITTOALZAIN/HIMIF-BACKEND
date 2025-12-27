<?php

namespace App\Http\Controllers;

use App\Models\ProfilOrganisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilOrganisasiController extends Controller
{
    /**
     * GET /profil-organisasi
     * Ambil profil organisasi
     */
    public function index()
    {
        $profil = ProfilOrganisasi::first();

        return response()->json([
            'success' => true,
            'message' => 'Profil organisasi berhasil diambil',
            'data' => $profil
        ], 200);
    }

    /**
     * POST /profil-organisasi
     * Simpan profil organisasi
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sejarah' => 'required|string',
            'visi'    => 'required|string',
            'misi'    => 'required|string',
            'tujuan'  => 'required|string',
            'logo'    => 'nullable|image|mimes:jpg,png|max:2048',
            'ad_art'  => 'nullable|file|mimes:pdf|max:5120',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('logo', 'public');
        }

        if ($request->hasFile('ad_art')) {
            $validated['ad_art'] = $request->file('ad_art')->store('ad_art', 'public');
        }

        $profil = ProfilOrganisasi::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Profil organisasi berhasil ditambahkan',
            'data' => $profil
        ], 201);
    }

    /**
     * PUT /profil-organisasi/{id}
     * Update profil organisasi
     */
    public function update(Request $request, $id)
    {
        $profil = ProfilOrganisasi::findOrFail($id);

        $validated = $request->validate([
            'sejarah' => 'sometimes|required|string',
            'visi'    => 'sometimes|required|string',
            'misi'    => 'sometimes|required|string',
            'tujuan'  => 'sometimes|required|string',
            'logo'    => 'nullable|image|mimes:jpg,png|max:2048',
            'ad_art'  => 'nullable|file|mimes:pdf|max:5120',
        ]);

        if ($request->hasFile('logo')) {
            if ($profil->logo) {
                Storage::disk('public')->delete($profil->logo);
            }
            $validated['logo'] = $request->file('logo')->store('logo', 'public');
        }

        if ($request->hasFile('ad_art')) {
            if ($profil->ad_art) {
                Storage::disk('public')->delete($profil->ad_art);
            }
            $validated['ad_art'] = $request->file('ad_art')->store('ad_art', 'public');
        }

        $profil->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Profil organisasi berhasil diperbarui',
            'data' => $profil
        ], 200);
    }

    /**
     * DELETE /profil-organisasi/{id}
     * Hapus profil organisasi
     */
    public function destroy($id)
    {
        $profil = ProfilOrganisasi::findOrFail($id);

        Storage::disk('public')->delete([
            $profil->logo,
            $profil->ad_art
        ]);

        $profil->delete();

        return response()->json([
            'success' => true,
            'message' => 'Profil organisasi berhasil dihapus',
            'data' => null
        ], 200);
    }
}
