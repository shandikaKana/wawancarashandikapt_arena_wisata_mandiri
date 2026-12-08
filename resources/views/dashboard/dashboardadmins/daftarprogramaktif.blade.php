<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Program Aktif</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f4f6f9;
            color: #1e293b;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .header-section h1 {
            font-size: 1.75rem;
            color: #0f172a;
        }

        .alert-success {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 0.9rem;
        }

        /* Form Tambah Program Aktif */
        .add-program-card {
            background: #ffffff;
            padding: 18px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            border: 1px solid #e2e8f0;
        }

        .add-program-card h2 {
            font-size: 1.05rem;
            margin-bottom: 14px;
            color: #1e293b;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 12px;
            align-items: end;
        }

        .form-group label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 5px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.9rem;
            background: #fff;
        }

        .btn-submit {
            background-color: #0f172a;
            color: #fff;
            border: none;
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-submit:hover {
            background-color: #1e293b;
        }

        /* Filter & Search Kota */
        .filter-card {
            background: #ffffff;
            padding: 16px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            margin-bottom: 24px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            border: 1px solid #e2e8f0;
        }

        .search-box {
            flex: 1;
            min-width: 240px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 10px 14px 10px 38px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.95rem;
            outline: none;
        }

        .search-box input:focus {
            border-color: #2563eb;
        }

        .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .filter-select {
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.9rem;
            background: #fff;
            min-width: 150px;
        }

        /* Grid Program */
        .program-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .program-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border: 1px solid #e2e8f0;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .program-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.09);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
        }

        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .badge-online {
            background-color: #dcfce7;
            color: #15803d;
        }

        .badge-offline {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        .kelompok-tag {
            font-size: 0.8rem;
            color: #64748b;
            font-weight: 600;
        }

        .card-title {
            font-size: 1.12rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 12px;
            line-height: 1.4;
        }

        .card-info {
            display: flex;
            flex-direction: column;
            gap: 8px;
            font-size: 0.9rem;
            color: #475569;
            margin-bottom: 16px;
        }

        .card-info div {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-info i {
            color: #2563eb;
            width: 16px;
        }

        .link-container {
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px solid #f1f5f9;
        }

        .link-container label {
            font-size: 0.75rem;
            color: #64748b;
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .link-input-group {
            display: flex;
            gap: 6px;
        }

        .link-input-group input {
            flex: 1;
            padding: 8px 10px;
            font-size: 0.8rem;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background-color: #f8fafc;
            color: #334155;
            outline: none;
        }

        .btn-copy {
            background-color: #2563eb;
            color: #fff;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.8rem;
            font-weight: 600;
            transition: background 0.2s;
        }

        .btn-copy:hover {
            background-color: #1d4ed8;
        }

        .empty-state {
            grid-column: 1 / -1;
            background: #fff;
            padding: 32px;
            border-radius: 12px;
            text-align: center;
            color: #64748b;
            border: 1px dashed #cbd5e1;
        }

        /* Responsive HP (Android & iPhone: 320px - 480px) */
        @media screen and (max-width: 480px) {
            body {
                padding: 12px;
            }

            .header-section h1 {
                font-size: 1.35rem;
            }

            .program-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .link-input-group {
                flex-direction: column;
            }

            .btn-copy,
            .btn-submit {
                width: 100%;
            }
        }

        /* Responsive Tablet (481px - 1114px) */
        @media screen and (min-width: 481px) and (max-width: 1114px) {
            .program-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 18px;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header-section">
        <h1>Daftar Program Aktif</h1>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <!-- Tambah Program Aktif -->
    <div class="add-program-card">
        <h2>Tambah Program Aktif</h2>
        <form action="{{ route('admin.daftar-program-aktif.store') }}" method="POST" class="form-grid">
            @csrf
            <div class="form-group">
                <label for="judul_program">Judul Program Pelatihan</label>
                <input type="text" id="judul_program" name="judul_program" placeholder="Contoh: Ahli K3 Umum" required>
            </div>
            <div class="form-group">
                <label for="tempat_pelatihan">Tempat / Kota di Indonesia</label>
                <input type="text" id="tempat_pelatihan" name="tempat_pelatihan" list="list-kota-indonesia" placeholder="Ketik nama kota..." required>
            </div>
            <div class="form-group">
                <label for="tanggal_pelatihan">Tanggal Pelatihan</label>
                <input type="date" id="tanggal_pelatihan" name="tanggal_pelatihan" required>
            </div>
            <div class="form-group">
                <label for="kelompok_program">Kelompok Program</label>
                <input type="text" id="kelompok_program" name="kelompok_program" value="Manajemen Keselamatan" required>
            </div>
            <div class="form-group">
                <label for="tipe">Tipe Pelaksanaan</label>
                <select id="tipe" name="tipe" required>
                    <option value="Offline">Offline</option>
                    <option value="Online">Online</option>
                </select>
            </div>
            <div class="form-group">
                <button type="submit" class="btn-submit">Simpan Program</button>
            </div>
        </form>
    </div>

    <!-- Filter & Search Nama Kota se-Indonesia -->
    <div class="filter-card">
        <div class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input
                type="text"
                id="searchCity"
                list="list-kota-indonesia"
                placeholder="Cari nama kota di Indonesia..."
                oninput="filterPrograms()"
            >
        </div>
        <select id="filterTipe" class="filter-select" onchange="filterPrograms()">
            <option value="">Semua Tipe</option>
            <option value="Online">Online</option>
            <option value="Offline">Offline</option>
        </select>
    </div>

    <datalist id="list-kota-indonesia">
        @foreach($kotaIndonesia as $kota)
            <option value="{{ $kota }}">
        @endforeach
    </datalist>

    <!-- Daftar Program Aktif -->
    <div class="program-grid" id="programGrid">
        @forelse($programs as $program)
            @php
                $tanggalFormatted = optional($program->tanggal_pelatihan)->format('Y-m-d') ?? now()->format('Y-m-d');
            @endphp
            <div
                class="program-card"
                data-city="{{ strtolower($program->tempat_pelatihan) }}"
                data-tipe="{{ $program->tipe }}"
            >
                <div>
                    <div class="card-header">
                        <span class="kelompok-tag" data-field="kelompok">{{ $program->kelompok_program }}</span>
                        <span class="badge {{ $program->tipe === 'Online' ? 'badge-online' : 'badge-offline' }}">
                            {{ $program->tipe }}
                        </span>
                    </div>
                    <h2 class="card-title" data-field="judul">{{ $program->judul_program }}</h2>
                    <div class="card-info">
                        <div>
                            <i class="fa-solid fa-location-dot"></i>
                            <span data-field="tempat">{{ $program->tempat_pelatihan }}</span>
                        </div>
                        <div>
                            <i class="fa-solid fa-calendar-days"></i>
                            <span data-field="tanggal">{{ $tanggalFormatted }}</span>
                        </div>
                    </div>
                </div>
                <div class="link-container">
                    <label>Link Pendaftaran Otomatis:</label>
                    <div class="link-input-group">
                        <input
                            type="text"
                            class="generated-link"
                            value="{{ $program->link_pendaftaran }}"
                            readonly
                        >
                        <button type="button" class="btn-copy" onclick="copyLink(this)">Copy</button>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state">Belum ada data Program Aktif.</div>
        @endforelse
    </div>
</div>

<script>
    function slugify(text) {
        return text
            .toString()
            .toLowerCase()
            .trim()
            .replace(/\s+/g, '-')
            .replace(/[^\w\-]+/g, '')
            .replace(/\-\-+/g, '-');
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.program-card').forEach(card => {
            const judul = card.querySelector('[data-field="judul"]')?.innerText || '';
            const tempat = card.querySelector('[data-field="tempat"]')?.innerText || '';
            const tanggal = card.querySelector('[data-field="tanggal"]')?.innerText || '';
            const kelompok = card.querySelector('[data-field="kelompok"]')?.innerText || '';
            const input = card.querySelector('.generated-link');

            if (input && !input.value) {
                input.value = `https://shandikaedu/${slugify(judul)}/${slugify(tempat)}/${tanggal}/${slugify(kelompok)}.my.id`;
            }
        });
    });

    function filterPrograms() {
        const cityQuery = document.getElementById('searchCity').value.toLowerCase().trim();
        const selectedTipe = document.getElementById('filterTipe').value;
        const cards = document.querySelectorAll('.program-card');

        cards.forEach(card => {
            const city = (card.getAttribute('data-city') || '').toLowerCase();
            const tipe = card.getAttribute('data-tipe') || '';

            const matchCity = !cityQuery || city.includes(cityQuery);
            const matchTipe = !selectedTipe || tipe === selectedTipe;

            card.style.display = (matchCity && matchTipe) ? '' : 'none';
        });
    }

    function copyLink(button) {
        const input = button.parentElement.querySelector('input.generated-link');
        if (!input) return;

        input.select();
        input.setSelectionRange(0, 99999);

        navigator.clipboard.writeText(input.value).then(() => {
            const originalText = button.innerText;
            button.innerText = 'Copied!';
            button.style.backgroundColor = '#16a34a';

            setTimeout(() => {
                button.innerText = originalText;
                button.style.backgroundColor = '#2563eb';
            }, 2000);
        });
    }
</script>
</body>
</html>