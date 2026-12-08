<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Programaktif;
use Illuminate\Support\Facades\Storage;

class ProgramaktifController extends Controller
{
    public function create()
    {
        $kategoriList = [
            'Manajemen Keselamatan',
            'Ahli K3 Umum',
            'K3 Konstruksi',
            'K3 Listrik',
            'K3 Kebakaran',
            'K3 Kimia & Lingkungan',
            'K3 Migas & Pertambangan',
            'SMK3 & ISO 45001',
            'Pertolongan Pertama (P3K)',
            'Lainnya',
        ];

        return view('dashboard.dashboardadmins.tambahprogramaktif', compact('kategoriList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipe'              => 'required|in:Online,Offline',
            'judul'             => 'required|string|max:255',
            'kategori'          => 'required|string|max:150',
            'kategori_lainnya'  => 'nullable|string|max:150',
            'jenis_program'     => 'required|in:Sertifikasi,Non Sertifikasi',
            'tempat'            => 'nullable|string|max:255',
            'kota'              => 'required|string|max:150',
            'tanggal_pelatihan' => 'required|date',
            'gambar'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Jika memilih "Lainnya", gunakan input teks kustom
        if ($validated['kategori'] === 'Lainnya' && !empty($validated['kategori_lainnya'])) {
            $validated['kategori'] = $validated['kategori_lainnya'];
        }

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('program-aktif', 'public');
        }

        unset($validated['kategori_lainnya']);

        Programaktif::create($validated);

        return redirect()
            ->route('admin.programaktif.create')
            ->with('success', 'Program aktif berhasil ditambahkan!');
    }
}
