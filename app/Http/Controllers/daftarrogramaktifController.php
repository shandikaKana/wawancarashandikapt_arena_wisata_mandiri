<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Daftarprogramaktif;

class daftarrogramaktifController extends Controller
{
    public function index(Request $request)
    {
        $query = Daftarprogramaktif::query();

        if ($request->filled('kota')) {
            $query->where('tempat_pelatihan', 'like', '%' . $request->kota . '%');
        }

        if ($request->filled('tipe') && in_array($request->tipe, ['Online', 'Offline'])) {
            $query->where('tipe', $request->tipe);
        }

        $programs = $query->orderBy('tanggal_pelatihan', 'asc')->get();

        // Daftar kota & kabupaten umum di Indonesia untuk autocomplete/filter cepat
        $kotaIndonesia = [
            'Ambon',
            'Balikpapan',
            'Banda Aceh',
            'Bandar Lampung',
            'Bandung',
            'Banjarbaru',
            'Banjarmasin',
            'Batam',
            'Batu',
            'Bekasi',
            'Bengkulu',
            'Bima',
            'Binjai',
            'Bitung',
            'Blitar',
            'Bogor',
            'Bontang',
            'Bukittinggi',
            'Cilegon',
            'Cimahi',
            'Cirebon',
            'Denpasar',
            'Depok',
            'Dumai',
            'Gorontalo',
            'Gunungsitoli',
            'Jakarta Barat',
            'Jakarta Pusat',
            'Jakarta Selatan',
            'Jakarta Timur',
            'Jakarta Utara',
            'Jambi',
            'Jayapura',
            'Kediri',
            'Kendari',
            'Kotamobagu',
            'Kupang',
            'Langsa',
            'Lhokseumawe',
            'Lubuklinggau',
            'Madiun',
            'Magelang',
            'Makassar',
            'Malang',
            'Manado',
            'Mataram',
            'Medan',
            'Metro',
            'Mojokerto',
            'Padang',
            'Padang Panjang',
            'Padangsidimpuan',
            'Pagar Alam',
            'Palangka Raya',
            'Palembang',
            'Palopo',
            'Palu',
            'Pangkalpinang',
            'Parepare',
            'Pariaman',
            'Pasuruan',
            'Payakumbuh',
            'Pekalongan',
            'Pekanbaru',
            'Pematangsiantar',
            'Pontianak',
            'Prabumulih',
            'Probolinggo',
            'Sabang',
            'Salatiga',
            'Samarinda',
            'Sawahlunto',
            'Semarang',
            'Serang',
            'Sibolga',
            'Singkawang',
            'Solok',
            'Sorong',
            'Subulussalam',
            'Sukabumi',
            'Sungai Penuh',
            'Surabaya',
            'Surakarta',
            'Tangerang',
            'Tangerang Selatan',
            'Tanjungbalai',
            'Tanjungpinang',
            'Tarakan',
            'Tasikmalaya',
            'Tebing Tinggi',
            'Tegal',
            'Ternate',
            'Tidore Kepulauan',
            'Tomohon',
            'Tual',
            'Yogyakarta'
        ];

        return view('dashboard.dashboardadmins.daftarprogramaktif', compact('programs', 'kotaIndonesia'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_program' => 'required|string|max:255',
            'tempat_pelatihan' => 'required|string|max:255',
            'tanggal_pelatihan' => 'required|date',
            'kelompok_program' => 'required|string|max:255',
            'tipe' => 'required|in:Online,Offline',
        ]);

        Daftarprogramaktif::create($validated);

        return redirect()
            ->route('admin.daftar-program-aktif.index')
            ->with('success', 'Program aktif berhasil ditambahkan.');
    }

    public function lihatSemua()
    {
        $programAktifs = Daftarprogramaktif::orderBy('tanggal_pelatihan')->get();

        return view('dashboard.dashboardadmins.lihatsemuaprogramaktif', compact('programAktifs'));
    }
}
