<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manajemen Slider - Shandzalea Farm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .slider-img {
            width: 90px;
            height: 55px;
            object-fit: cover;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="wrapper d-flex">
        <!-- SIDEBAR -->
        <nav id="sidebar" class="p-3 bg-dark text-white" style="width: 250px; min-height: 100vh;">
            <div class="sidebar-header mb-4">
                <h4>Shandzalea Farm</h4>
                <small class="text-muted">Dashboard Owner</small>
            </div>
            <ul class="list-unstyled components">
                <li class="mb-2">
                    <a href="{{ route('dashboard.sliders.index') }}" class="text-white text-decoration-none d-block p-2 rounded bg-primary">
                        <i class="fas fa-images me-2"></i> Slider
                    </a>
                </li>
            </ul>
        </nav>

        <!-- PAGE CONTENT -->
        <div id="content" class="flex-grow-1">
            <div class="container-fluid px-4">
                <h1 class="mt-4">Manajemen Image Slide</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Slider</li>
                </ol>

                <!-- Alert Notifikasi -->
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-table me-1"></i> Data Slider
                            <span class="badge bg-secondary ms-2">{{ $sliders->count() }} / 4 Gambar</span>
                        </div>
                        <div>
                            @if($sliders->count() < 4)
                                <a href="{{ route('dashboard.sliders.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> Tambah Slider
                                </a>
                            @else
                                <button class="btn btn-secondary btn-sm" disabled title="Maksimal 4 slider tercapai">
                                    <i class="fas fa-plus"></i> Maksimal Tercapai (4)
                                </button>
                            @endif
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- Info Aturan Batasan -->
                        <div class="alert alert-info py-2 mb-3">
                            <small><i class="fas fa-info-circle me-1"></i> Aturan sistem: Minimal 2 gambar slider dan maksimal 4 gambar slider.</small>
                        </div>

                        <!-- Input Filter / Pencarian Tabel -->
                        <div class="row mb-3">
                            <div class="col-md-4 ms-auto">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                                    <input type="text" id="searchInput" class="form-control" placeholder="Cari badge, judul, caption, atau tombol...">
                                </div>
                            </div>
                        </div>

                        <!-- Tabel Slider -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle" id="sliderTable">
                                <thead class="table-dark">
                                    <tr class="text-center">
                                        <th width="5%">No</th>
                                        <th width="12%">Gambar</th>
                                        <th width="22%">Judul & Badge</th>
                                        <th width="25%">Caption</th>
                                        <th width="14%">Tombol CTA</th>
                                        <th width="10%">Status Aktif</th>
                                        <th width="7%">Urutan</th>
                                        <th width="10%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($sliders as $index => $slider)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td class="text-center">
                                            <img src="{{ asset('storage/' . $slider->image) }}" alt="{{ $slider->title }}" class="slider-img shadow-sm">
                                        </td>
                                        <td>
                                            @if($slider->badge)
                                                <span class="badge bg-primary mb-1">{{ $slider->badge }}</span><br>
                                            @endif
                                            <strong>{{ $slider->title }}</strong>
                                        </td>
                                        <td>{{ $slider->caption ?? '-' }}</td>
                                        <td>
                                            @if($slider->button_text)
                                                <div class="fw-semibold small">{{ $slider->button_text }}</div>
                                                <small class="text-muted text-break">{{ $slider->button_url ?? '-' }}</small>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <!-- Toggle Switch Status Aktif (is_active) -->
                                            <div class="form-check form-switch d-flex justify-content-center">
                                                <input class="form-check-input toggle-status" type="checkbox" role="switch"
                                                    id="activeSwitch_{{ $slider->id }}"
                                                    data-id="{{ $slider->id }}"
                                                    data-field="is_active"
                                                    {{ $slider->is_active ? 'checked' : '' }}>
                                            </div>
                                            <small class="status-label text-muted">{{ $slider->is_active ? 'Aktif' : 'Nonaktif' }}</small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-info text-dark">Urutan {{ $slider->order }}</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('dashboard.sliders.edit', $slider->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                @if($sliders->count() > 2)
                                                <form action="{{ route('dashboard.sliders.destroy', $slider->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus slider ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm rounded-0 rounded-end" title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                                @else
                                                <button type="button" class="btn btn-secondary btn-sm rounded-0 rounded-end" disabled title="Minimal harus ada 2 slider!">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">Belum ada data slider. Minimal harus menambahkan 2 slider.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JavaScript untuk AJAX Toggle Switch & Live Search -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggles = document.querySelectorAll('.toggle-status');

        toggles.forEach(toggle => {
            toggle.addEventListener('change', function () {
                const sliderId = this.getAttribute('data-id');
                const field = this.getAttribute('data-field');
                const value = this.checked ? 1 : 0;
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const label = this.closest('td').querySelector('.status-label');

                if (label) {
                    label.textContent = this.checked ? 'Aktif' : 'Nonaktif';
                }

                fetch(`{{ url('dashboard/sliders') }}/${sliderId}/toggle`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ field: field, value: value })
                })
                .then(response => {
                    if (!response.ok) throw new Error('HTTP status ' + response.status);
                    return response.json();
                })
                .then(data => {
                    if (!data.success) {
                        alert(data.message || 'Gagal memperbarui status.');
                        this.checked = !this.checked;
                        if (label) label.textContent = this.checked ? 'Aktif' : 'Nonaktif';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat memperbarui status slider.');
                    this.checked = !this.checked;
                    if (label) label.textContent = this.checked ? 'Aktif' : 'Nonaktif';
                });
            });
        });

        // Fitur Filter / Search Tabel
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('keyup', function () {
                const filter = this.value.toLowerCase();
                const rows = document.querySelectorAll('#sliderTable tbody tr');

                rows.forEach(row => {
                    if (row.querySelector('td[colspan]')) return;
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(filter) ? '' : 'none';
                });
            });
        }
    });
    </script>
</body>
</html>