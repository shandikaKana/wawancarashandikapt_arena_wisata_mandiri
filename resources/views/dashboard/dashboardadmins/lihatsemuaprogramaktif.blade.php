<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Semua Program Aktif — ShandikaEdu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --bg-page: #f4f6f9;
            --bg-card: #ffffff;
            --ink-primary: #0f2544;
            --ink-secondary: #5c6b7c;
            --accent-blue: #1557c0;
            --accent-blue-hover: #0d4399;
            --border-soft: #e3e8ef;
        }

        body {
            background-color: var(--bg-page);
            color: var(--ink-primary);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        .page-wrap {
            padding: 2rem 0 3.5rem;
        }

        .page-title {
            font-size: clamp(1.45rem, 3.5vw, 2.05rem);
            font-weight: 700;
            color: var(--ink-primary);
        }

        /* Panel filter bergaya bersih seperti kartu referensi */
        .filter-box {
            background: var(--bg-card);
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(15, 37, 68, 0.04);
        }

        .form-control, .form-control:focus {
            background-color: #f9fbfd;
            color: var(--ink-primary);
            border-color: #d5dde7;
            box-shadow: none;
        }
        .form-control:focus {
            border-color: var(--accent-blue);
            background-color: #ffffff;
        }
        .form-control::placeholder {
            color: #8795a6;
        }

        .btn-filter-tipe {
            border-color: #cbd5e1;
            color: var(--ink-primary);
            background: #ffffff;
            font-weight: 600;
        }
        .btn-filter-tipe:hover,
        .btn-filter-tipe.active {
            background-color: var(--accent-blue);
            border-color: var(--accent-blue);
            color: #ffffff;
        }

        /* Kartu program bergaya terang & terstruktur */
        .program-card {
            background: var(--bg-card);
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(15, 37, 68, 0.05);
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }
        .program-card:hover {
            transform: translateY(-3px);
            border-color: #93bbf4;
            box-shadow: 0 10px 24px rgba(21, 87, 192, 0.10);
        }

        .program-card .card-body {
            padding: 1.2rem;
        }

        .program-judul {
            font-size: clamp(1.02rem, 2.2vw, 1.18rem);
            font-weight: 700;
            color: var(--ink-primary);
            line-height: 1.35;
            word-break: break-word;
        }

        .badge-tipe {
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .4px;
            padding: .42em .78em;
            border-radius: 999px;
        }

        .badge-k3 {
            background-color: #eef4ff;
            color: var(--accent-blue);
            border: 1px solid #cfe0fc;
            font-size: .75rem;
            font-weight: 600;
            padding: .35em .7em;
            border-radius: 8px;
        }

        .meta-list li {
            color: var(--ink-secondary);
            font-size: .88rem;
            display: flex;
            align-items: flex-start;
            gap: .5rem;
            margin-bottom: .45rem;
        }
        .meta-list i {
            color: var(--accent-blue);
            margin-top: .2rem;
            width: 1rem;
            text-align: center;
            flex-shrink: 0;
        }

        .link-preview {
            background: #f4f7fb;
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
            padding: .45rem .65rem;
            font-size: .74rem;
            color: #475569;
            word-break: break-all;
        }

        .btn-daftar {
            background-color: var(--accent-blue);
            border-color: var(--accent-blue);
            color: #ffffff;
            font-weight: 600;
            border-radius: 8px;
            padding: .62rem 1rem;
        }
        .btn-daftar:hover,
        .btn-daftar:focus {
            background-color: var(--accent-blue-hover);
            border-color: var(--accent-blue-hover);
            color: #ffffff;
        }

        @media (max-width: 400px) {
            .page-wrap { padding: 1.25rem 0 2.2rem; }
            .program-card .card-body { padding: .95rem; }
            .btn-daftar { font-size: .88rem; padding: .58rem .85rem; }
            .filter-tipe { flex: 1; }
        }
    </style>
</head>
<body>

@php
    use Illuminate\Support\Carbon;

    // Helper pembentuk URL otomatis sesuai format:
    // https://shandikaedu/<Judul Program Pelatihan>/<Tempat dan Lokasi Pelatihan>/<tanggal_pelatihan>/<Kelompok Program>.my.id
    $buatLinkPendaftaran = function ($item) {
        $judul = trim((string) ($item->judul ?? 'Program-Pelatihan'));
        $tempat = trim((string) ($item->tempat ?? 'Lokasi-Pelatihan'));

        $rawTanggal = $item->tanggal_pelatihan ?? now();
        $tanggalStr = $rawTanggal instanceof Carbon
            ? $rawTanggal->format('Y-m-d')
            : Carbon::parse($rawTanggal)->format('Y-m-d');

        $kelompok = trim((string) ($item->kelompok_program ?? 'Umum'));

        // Bersihkan karakter slash agar segmen path tetap rapi, lalu encode tiap segmen
        $segJudul    = rawurlencode(str_replace('/', '-', $judul));
        $segTempat   = rawurlencode(str_replace('/', '-', $tempat));
        $segTanggal  = rawurlencode($tanggalStr);
        $segKelompok = rawurlencode(str_replace('/', '-', $kelompok));

        return "https://shandikaedu/{$segJudul}/{$segTempat}/{$segTanggal}/{$segKelompok}.my.id";
    };
@endphp

<div class="container page-wrap">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ url('/') }}" class="btn btn-sm btn-outline-secondary bg-white">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
        <span class="small text-secondary">
            <i class="fas fa-shield-halved me-1 text-primary"></i> Manajemen Keselamatan & K3
        </span>
    </div>

    <div class="text-center mb-4">
        <h1 class="page-title mb-1">Semua Program Aktif</h1>
        <p class="text-secondary mb-0">
            Program Pelatihan Manajemen Keselamatan (K3 & Lainnya) — pilih kota, jadwal, lalu daftar langsung.
        </p>
    </div>

    {{-- Filter Kota & Tipe --}}
    <div class="filter-box p-3 mb-4">
        <div class="row g-2 align-items-center justify-content-center">
            <div class="col-12 col-md-7 col-lg-6">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-primary" style="border-color:#d5dde7;">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="search"
                           id="cariKota"
                           class="form-control border-start-0"
                           list="daftarKota"
                           placeholder="Cari nama kota di seluruh Indonesia (contoh: Jakarta, Surabaya, Bandung)..."
                           autocomplete="off">
                </div>
                <datalist id="daftarKota"></datalist>
            </div>

            <div class="col-12 col-md-auto d-flex gap-2 justify-content-center">
                <button type="button" class="btn btn-sm btn-filter-tipe filter-tipe active" data-tipe="semua">
                    Semua
                </button>
                <button type="button" class="btn btn-sm btn-filter-tipe filter-tipe" data-tipe="online">
                    <i class="fas fa-wifi me-1"></i>Online
                </button>
                <button type="button" class="btn btn-sm btn-filter-tipe filter-tipe" data-tipe="offline">
                    <i class="fas fa-location-dot me-1"></i>Offline
                </button>
            </div>
        </div>
    </div>

    {{-- Daftar Program Aktif --}}
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
        @forelse($programAktifs as $item)
            @php
                $tipe = strtolower((string) ($item->tipe ?? 'offline'));
                $isOnline = $tipe === 'online';
                $tanggalCarbon = $item->tanggal_pelatihan instanceof Carbon
                    ? $item->tanggal_pelatihan
                    : Carbon::parse($item->tanggal_pelatihan);
                $linkOtomatis = $buatLinkPendaftaran($item);
            @endphp

            <div class="col program-item"
                 data-tipe="{{ $tipe }}"
                 data-kota="{{ strtolower((string) ($item->kota ?? '')) }}">
                <div class="card h-100 program-card">
                    <div class="card-body d-flex flex-column">

                        {{-- Badge Online / Offline + Kelompok K3 --}}
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                            <span class="badge badge-tipe text-uppercase {{ $isOnline ? 'bg-success' : 'bg-danger' }}">
                                <i class="fas {{ $isOnline ? 'fa-wifi' : 'fa-location-dot' }} me-1"></i>
                                {{ $isOnline ? 'Online' : 'Offline' }}
                            </span>

                            <span class="badge-k3">
                                <i class="fas fa-shield-alt me-1"></i>
                                {{ $item->kelompok_program ?: 'Manajemen Keselamatan (K3)' }}
                            </span>
                        </div>

                        {{-- Judul Pelatihan --}}
                        <h5 class="program-judul mb-3">{{ $item->judul }}</h5>

                        {{-- Tempat, Kota, Tanggal Pelatihan --}}
                        <ul class="list-unstyled meta-list mb-3">
                            <li>
                                <i class="fas fa-building"></i>
                                <span><strong>Tempat:</strong> {{ $item->tempat }}</span>
                            </li>
                            @if(!empty($item->kota))
                                <li>
                                    <i class="fas fa-city"></i>
                                    <span><strong>Kota:</strong> {{ $item->kota }}</span>
                                </li>
                            @endif
                            <li>
                                <i class="fas fa-calendar-alt"></i>
                                <span>
                                    <strong>Tanggal Pelatihan:</strong>
                                    {{ $tanggalCarbon->locale('id')->translatedFormat('d F Y') }}
                                </span>
                            </li>
                        </ul>

                        {{-- Preview Link Pendaftaran Otomatis --}}
                        <div class="mt-auto pt-2">
                            <div class="link-preview mb-2" title="{{ $linkOtomatis }}">
                                <i class="fas fa-link me-1 text-primary"></i>{{ $linkOtomatis }}
                            </div>

                            <a href="{{ $linkOtomatis }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn btn-daftar w-100">
                                <i class="fas fa-arrow-up-right-from-square me-1"></i>
                                Daftar pelatihan sekarang
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="filter-box text-center text-secondary py-5">
                    <i class="fas fa-folder-open fa-2x mb-2 text-primary"></i>
                    <p class="mb-0">Belum ada program aktif saat ini.</p>
                </div>
            </div>
        @endforelse
    </div>

    <p id="programKosong" class="text-center text-secondary mt-4 d-none">
        Tidak ada program yang cocok dengan pencarian kota atau tipe pelatihan kamu.
    </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// 1. Muat seluruh kabupaten/kota di Indonesia untuk autocomplete pencarian
(async function () {
    const dl = document.getElementById('daftarKota');
    const toTitle = s => s.toLowerCase().replace(/\b\w/g, c => c.toUpperCase());
    let list = null;

    try { list = JSON.parse(localStorage.getItem('kotaIndonesia_v1')); } catch (e) {}

    if (!Array.isArray(list) || list.length === 0) {
        try {
            const base = 'https://emsifa.github.io/api-wilayah-indonesia/api';
            const provinces = await (await fetch(base + '/provinces.json')).json();
            const results = await Promise.all(
                provinces.map(p => fetch(`${base}/regencies/${p.id}.json`).then(r => r.json()))
            );
            list = [...new Set(results.flat().map(r => toTitle(r.name)))].sort();
            try { localStorage.setItem('kotaIndonesia_v1', JSON.stringify(list)); } catch (e) {}
        } catch (e) {
            list = [];
        }
    }

    dl.innerHTML = list.map(n => `<option value="${n}">`).join('');
})();

// 2. Filter kartu berdasarkan nama kota dan tipe (Semua / Online / Offline)
(function () {
    const input  = document.getElementById('cariKota');
    const items  = document.querySelectorAll('.program-item');
    const empty  = document.getElementById('programKosong');
    const tombol = document.querySelectorAll('.filter-tipe');
    let tipeAktif = 'semua';

    function terapkan() {
        const q = input.value.trim().toLowerCase();
        let tampil = 0;

        items.forEach(el => {
            const cocokKota = !q || (el.dataset.kota || '').includes(q);
            const cocokTipe = tipeAktif === 'semua' || el.dataset.tipe === tipeAktif;
            const show = cocokKota && cocokTipe;
            el.classList.toggle('d-none', !show);
            if (show) tampil++;
        });

        empty.classList.toggle('d-none', tampil > 0 || items.length === 0);
    }

    input.addEventListener('input', terapkan);

    tombol.forEach(btn => btn.addEventListener('click', function () {
        tombol.forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        tipeAktif = this.dataset.tipe;
        terapkan();
    }));
})();
</script>

</body>
</html>