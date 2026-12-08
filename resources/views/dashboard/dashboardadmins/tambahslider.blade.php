<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Slider - Shandzalea Farm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/tambahslider.css') }}">
</head>
<body>

<div class="wrapper">
    <!-- SIDEBAR -->
    <nav id="sidebar" class="p-3">
        <div class="sidebar-header mb-4">
            <h4 class="mb-0">Shandzalea Farm</h4>
            <small class="text-secondary">Dashboard Owner</small>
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
    <div id="content">
        <div class="container-fluid px-4">
            <h1 class="mt-4">Tambah Slider Baru</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="{{ route('dashboard.sliders.index') }}">Slider</a></li>
                <li class="breadcrumb-item active">Tambah Data</li>
            </ol>

            <div class="card mb-4 shadow-sm">
                <div class="card-header">
                    <i class="fas fa-plus-circle me-1"></i> Form Tambah Slider (Batas 2 - 4 Gambar)
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Periksa kembali inputan Anda:</strong>
                            <ul class="mb-0 mt-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="sliderCreateForm" action="{{ route('dashboard.sliders.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="badge" class="form-label">Badge / Label</label>
                                <input type="text"
                                       class="form-control @error('badge') is-invalid @enderror"
                                       id="badge"
                                       name="badge"
                                       value="{{ old('badge') }}"
                                       placeholder="Contoh: Program Pelatihan">
                                @error('badge')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-8 mb-3">
                                <label for="title" class="form-label">Judul (Title) <span class="text-danger">*</span></label>
                                <input type="text"
                                       class="form-control @error('title') is-invalid @enderror"
                                       id="title"
                                       name="title"
                                       value="{{ old('title') }}"
                                       placeholder="Masukkan judul slider"
                                       required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="caption" class="form-label">Caption</label>
                            <textarea class="form-control @error('caption') is-invalid @enderror"
                                      id="caption"
                                      name="caption"
                                      rows="3"
                                      placeholder="Masukkan deskripsi singkat slider...">{{ old('caption') }}</textarea>
                            @error('caption')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="button_text" class="form-label">Teks Tombol (Button Text)</label>
                                <input type="text"
                                       class="form-control @error('button_text') is-invalid @enderror"
                                       id="button_text"
                                       name="button_text"
                                       value="{{ old('button_text') }}"
                                       placeholder="Contoh: Daftar Pelatihan Sekarang">
                                @error('button_text')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="button_url" class="form-label">URL Tombol (Button URL)</label>
                                <input type="text"
                                       class="form-control @error('button_url') is-invalid @enderror"
                                       id="button_url"
                                       name="button_url"
                                       value="{{ old('button_url') }}"
                                       placeholder="Contoh: /pelatihan atau https://...">
                                @error('button_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row align-items-center">
                            <div class="col-md-6 mb-3">
                                <label for="order" class="form-label">Urutan Tampil (Order) <span class="text-danger">*</span></label>
                                <input type="number"
                                       class="form-control @error('order') is-invalid @enderror"
                                       id="order"
                                       name="order"
                                       value="{{ old('order', 1) }}"
                                       min="1"
                                       required>
                                @error('order')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label d-block">Status Slider</label>
                                <div class="form-check form-switch mt-2">
                                    <input type="hidden" name="is_active" value="0">
                                    <input class="form-check-input @error('is_active') is-invalid @enderror"
                                           type="checkbox"
                                           role="switch"
                                           id="is_active"
                                           name="is_active"
                                           value="1"
                                           {{ old('is_active', 1) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active" id="activeStatusText">
                                        {{ old('is_active', 1) ? 'Aktif' : 'Nonaktif' }}
                                    </label>
                                </div>
                                @error('is_active')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="image" class="form-label">File Gambar (Max: 2MB, Format: JPG, PNG, WEBP) <span class="text-danger">*</span></label>
                            <input type="file"
                                   class="form-control @error('image') is-invalid @enderror"
                                   id="image"
                                   name="image"
                                   accept=".jpg,.jpeg,.png,.webp,image/*"
                                   required>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="mt-3 preview-box" id="previewWrapper" style="display: none;">
                                <small class="text-muted d-block mb-1">Preview Gambar:</small>
                                <img id="img-preview" class="img-fluid rounded slider-preview-img" alt="Preview Gambar Slider">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('dashboard.sliders.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-save me-1"></i> Simpan Slider
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/tambahslider.js') }}"></script>
</body>
</html>