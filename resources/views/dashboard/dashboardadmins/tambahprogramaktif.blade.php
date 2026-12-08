<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tambah Program Aktif - Dashboard Admin</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-navy: #0B1F3A;
            --primary-blue: #0E56A8;
            --primary-blue-hover: #094182;
            --badge-online-bg: #0E56A8;
            --badge-offline-bg: #D94E1F;
            --bg-page: #F5F7FA;
            --bg-card: #FFFFFF;
            --text-dark: #1E293B;
            --text-muted: #64748B;
            --border-color: #CBD5E1;
            --border-focus: #0E56A8;
            --shadow-card: 0 4px 20px rgba(11, 31, 58, 0.06);
            --radius-lg: 14px;
            --radius-md: 10px;
            --radius-sm: 6px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-page);
            color: var(--text-dark);
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        /* Header Topbar */
        .admin-topbar {
            background-color: var(--primary-navy);
            color: #FFFFFF;
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.12);
        }

        .admin-topbar h1 {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        .admin-topbar span {
            font-size: 12px;
            background: rgba(255, 255, 255, 0.14);
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 500;
        }

        /* Main Container */
        .page-container {
            max-width: 1180px;
            margin: 28px auto;
            padding: 0 20px 48px;
        }

        .alert-success {
            background-color: #ECFDF5;
            border: 1px solid #10B981;
            color: #065F46;
            padding: 14px 18px;
            border-radius: var(--radius-md);
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-error {
            background-color: #FEF2F2;
            border: 1px solid #EF4444;
            color: #991B1B;
            padding: 14px 18px;
            border-radius: var(--radius-md);
            margin-bottom: 20px;
            font-size: 14px;
        }

        .layout-grid {
            display: grid;
            grid-template-columns: 1.35fr 0.95fr;
            gap: 28px;
            align-items: start;
        }

        /* Form Panel */
        .form-card {
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            padding: 28px;
            box-shadow: var(--shadow-card);
            border: 1px solid #E2E8F0;
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--primary-navy);
            margin-bottom: 4px;
        }

        .section-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 24px;
        }

        .form-group {
            margin-bottom: 18px;
            position: relative;
        }

        .form-label {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 7px;
        }

        .form-label .required {
            color: #EF4444;
        }

        /* Badge Selector (Online / Offline) */
        .badge-radio-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .badge-radio-option {
            position: relative;
        }

        .badge-radio-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .badge-radio-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 14px;
            border: 1.5px solid var(--border-color);
            border-radius: var(--radius-md);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            background: #FFFFFF;
            color: var(--text-muted);
        }

        .badge-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            display: inline-block;
        }

        .badge-dot.online { background-color: var(--badge-online-bg); }
        .badge-dot.offline { background-color: var(--badge-offline-bg); }

        .badge-radio-option input[value="Online"]:checked + .badge-radio-label {
            border-color: var(--badge-online-bg);
            background-color: #EFF6FF;
            color: var(--badge-online-bg);
        }

        .badge-radio-option input[value="Offline"]:checked + .badge-radio-label {
            border-color: var(--badge-offline-bg);
            background-color: #FFF7ED;
            color: var(--badge-offline-bg);
        }

        /* Standard Inputs & Selects */
        .form-control {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid var(--border-color);
            border-radius: var(--radius-md);
            font-family: inherit;
            font-size: 14px;
            color: var(--text-dark);
            background-color: #FFFFFF;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--border-focus);
            box-shadow: 0 0 0 3px rgba(14, 86, 168, 0.12);
        }

        .form-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        /* Custom Searchable Kota Dropdown */
        .city-search-wrapper {
            position: relative;
        }

        .city-search-input-box {
            position: relative;
            display: flex;
            align-items: center;
        }

        .city-search-input-box svg {
            position: absolute;
            left: 13px;
            width: 17px;
            height: 17px;
            color: var(--text-muted);
            pointer-events: none;
        }

        .city-search-input {
            padding-left: 38px;
            padding-right: 34px;
        }

        .city-clear-btn {
            position: absolute;
            right: 10px;
            background: none;
            border: none;
            color: var(--text-muted);
            font-size: 16px;
            cursor: pointer;
            display: none;
            padding: 2px 6px;
        }

        .city-dropdown-list {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            border-radius: var(--radius-md);
            max-height: 230px;
            overflow-y: auto;
            z-index: 50;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
            display: none;
        }

        .city-dropdown-list.active {
            display: block;
        }

        .city-option-item {
            padding: 10px 14px;
            font-size: 13.5px;
            cursor: pointer;
            border-bottom: 1px solid #F1F5F9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .city-option-item:hover,
        .city-option-item.highlighted {
            background-color: #EFF6FF;
            color: var(--primary-blue);
            font-weight: 600;
        }

        .city-option-item small {
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 400;
        }

        .city-empty {
            padding: 14px;
            text-align: center;
            font-size: 13px;
            color: var(--text-muted);
        }

        /* File Upload Box */
        .file-upload-box {
            border: 1.5px dashed #94A3B8;
            border-radius: var(--radius-md);
            padding: 14px;
            text-align: center;
            cursor: pointer;
            background: #F8FAFC;
            transition: all 0.2s;
        }

        .file-upload-box:hover {
            border-color: var(--primary-blue);
            background: #EFF6FF;
        }

        .file-upload-box input[type="file"] {
            display: none;
        }

        .file-upload-text {
            font-size: 13px;
            color: var(--text-muted);
        }

        .file-upload-text strong {
            color: var(--primary-blue);
        }

        /* Submit Button */
        .btn-submit {
            width: 100%;
            padding: 13px 20px;
            background-color: var(--primary-blue);
            color: #FFFFFF;
            border: none;
            border-radius: 999px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.1s;
            margin-top: 8px;
        }

        .btn-submit:hover {
            background-color: var(--primary-blue-hover);
        }

        .btn-submit:active {
            transform: scale(0.99);
        }

        /* =========================================================
           PREVIEW PANEL (SESUAI REFERENSI CARD DI DESIGN1.1.JPG)
           ========================================================= */
        .preview-sticky {
            position: sticky;
            top: 84px;
        }

        .preview-wrapper {
            background: #FFFFFF;
            border-radius: var(--radius-lg);
            padding: 24px;
            border: 1px solid #E2E8F0;
            box-shadow: var(--shadow-card);
        }

        .preview-label-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .preview-label-header h2 {
            font-size: 16px;
            font-weight: 700;
            color: var(--primary-navy);
        }

        .preview-tag {
            font-size: 11px;
            font-weight: 600;
            color: var(--primary-blue);
            background: #EFF6FF;
            padding: 3px 10px;
            border-radius: 999px;
        }

        /* Card Pelatihan (Identik dengan referensi visual) */
        .training-card {
            background: #FFFFFF;
            border-radius: 12px;
            padding: 12px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08);
            border: 1px solid #EDF2F7;
            position: relative;
            transition: transform 0.2s ease;
        }

        .training-thumb-wrap {
            position: relative;
            width: 92px;
            height: 82px;
            flex-shrink: 0;
            border-radius: 8px;
            overflow: hidden;
            background: #E2E8F0;
        }

        .training-thumb-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .training-badge {
            position: absolute;
            top: 0;
            left: 0;
            background-color: var(--badge-online-bg);
            color: #FFFFFF;
            font-size: 10px;
            font-weight: 700;
            padding: 3px 10px;
            border-bottom-right-radius: 8px;
            letter-spacing: 0.02em;
            z-index: 2;
        }

        .training-badge.offline {
            background-color: var(--badge-offline-bg);
        }

        .training-body {
            flex: 1;
            min-width: 0;
        }

        .training-title {
            font-size: 14px;
            font-weight: 700;
            color: #0F172A;
            line-height: 1.35;
            margin-bottom: 5px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .training-meta-top {
            font-size: 11.5px;
            color: #64748B;
            margin-bottom: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .training-meta-top span.cat-text {
            font-weight: 600;
            color: #475569;
        }

        .training-meta-date {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            color: #64748B;
        }

        .training-meta-date svg {
            width: 13px;
            height: 13px;
            color: var(--primary-blue);
            flex-shrink: 0;
        }

        .preview-detail-box {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px dashed #E2E8F0;
            font-size: 12.5px;
            color: var(--text-muted);
        }

        .preview-detail-box p {
            margin-bottom: 4px;
        }

        /* =========================================================
           RESPONSIVE BREAKPOINTS (ANDROID, IPHONE, TABLET)
           ========================================================= */

        /* Tablet: 768px, 800px, 820px, 834px, 890px, 1114px */
        @media screen and (max-width: 1114px) {
            .page-container {
                max-width: 960px;
                padding: 0 18px 40px;
            }
            .layout-grid {
                grid-template-columns: 1.2fr 1fr;
                gap: 20px;
            }
        }

        @media screen and (max-width: 890px) {
            .layout-grid {
                grid-template-columns: 1fr;
            }
            .preview-sticky {
                position: static;
                order: -1; /* Preview tampil di atas pada tablet potret & mobile */
            }
        }

        @media screen and (max-width: 834px) {
            .page-container {
                margin-top: 20px;
            }
        }

        @media screen and (max-width: 820px) {
            .form-card, .preview-wrapper {
                padding: 22px;
            }
        }

        @media screen and (max-width: 800px) {
            .admin-topbar {
                padding: 14px 18px;
            }
        }

        @media screen and (max-width: 768px) {
            .form-row-2 {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }

        /* Mobile Large (iPhone 466px, 440px, 430px, 428px, 420px, 414px, Android 412px, 410px) */
        @media screen and (max-width: 466px) {
            .admin-topbar h1 {
                font-size: 16px;
            }
            .page-container {
                padding: 0 14px 36px;
                margin-top: 16px;
            }
            .form-card, .preview-wrapper {
                padding: 18px 16px;
                border-radius: 12px;
            }
            .section-title {
                font-size: 16px;
            }
            .training-card {
                padding: 10px;
                gap: 12px;
            }
            .training-thumb-wrap {
                width: 84px;
                height: 76px;
            }
            .training-title {
                font-size: 13.5px;
            }
        }

        @media screen and (max-width: 440px) {
            .form-control {
                font-size: 14px;
                padding: 10px 12px;
            }
        }

        @media screen and (max-width: 430px) {
            .badge-radio-label {
                padding: 10px 10px;
                font-size: 13.5px;
            }
        }

        @media screen and (max-width: 428px) {
            .training-meta-top {
                font-size: 11px;
            }
        }

        @media screen and (max-width: 420px) {
            .preview-label-header h2 {
                font-size: 15px;
            }
        }

        @media screen and (max-width: 414px) {
            .admin-topbar span {
                font-size: 11px;
                padding: 3px 8px;
            }
        }

        @media screen and (max-width: 412px) {
            .btn-submit {
                padding: 12px 16px;
                font-size: 14.5px;
            }
        }

        @media screen and (max-width: 410px) {
            .training-thumb-wrap {
                width: 80px;
                height: 74px;
            }
        }

        /* Mobile Medium (iPhone 402px, 393px, 390px, 375px, Android 393px, 384px) */
        @media screen and (max-width: 402px) {
            .page-container {
                padding: 0 12px 32px;
            }
        }

        @media screen and (max-width: 393px) {
            .training-title {
                font-size: 13px;
            }
            .training-meta-date {
                font-size: 10.5px;
            }
        }

        @media screen and (max-width: 390px) {
            .form-label {
                font-size: 13px;
            }
        }

        @media screen and (max-width: 384px) {
            .badge-radio-group {
                gap: 8px;
            }
        }

        @media screen and (max-width: 375px) {
            .admin-topbar h1 {
                font-size: 15px;
            }
            .training-thumb-wrap {
                width: 76px;
                height: 70px;
            }
        }

        /* Mobile Compact (Android 360px, iPhone 360px & 320px) */
        @media screen and (max-width: 360px) {
            .page-container {
                padding: 0 10px 28px;
            }
            .form-card, .preview-wrapper {
                padding: 14px 12px;
            }
            .training-card {
                padding: 9px;
                gap: 10px;
            }
            .training-thumb-wrap {
                width: 72px;
                height: 68px;
            }
            .training-badge {
                font-size: 9px;
                padding: 2px 7px;
            }
            .training-title {
                font-size: 12.5px;
            }
            .training-meta-top {
                font-size: 10.5px;
            }
        }

        @media screen and (max-width: 320px) {
            .admin-topbar {
                padding: 12px;
            }
            .admin-topbar h1 {
                font-size: 14px;
            }
            .admin-topbar span {
                display: none;
            }
            .badge-radio-group {
                grid-template-columns: 1fr;
            }
            .training-card {
                flex-direction: column;
                align-items: flex-start;
            }
            .training-thumb-wrap {
                width: 100%;
                height: 110px;
            }
        }
    </style>
</head>
<body>

    <header class="admin-topbar">
        <h1>Dashboard Admin • Program Pelatihan</h1>
        <span>Tambah Program Aktif</span>
    </header>

    <main class="page-container">

        @if(session('success'))
            <div class="alert-success">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                <strong>Terjadi kesalahan input:</strong>
                <ul style="margin-left: 18px; margin-top: 4px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="layout-grid">
            <!-- KOLOM KIRI: FORM TAMBAH PROGRAM -->
            <section class="form-card">
                <h2 class="section-title">Form Tambah Program Aktif</h2>
                <p class="section-subtitle">Lengkapi detail pelatihan untuk ditampilkan pada katalog program.</p>

                <form action="{{ route('admin.programaktif.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- 1. Badge Online / Offline -->
                    <div class="form-group">
                        <label class="form-label">Metode Pelatihan (Badge) <span class="required">*</span></label>
                        <div class="badge-radio-group">
                            <label class="badge-radio-option">
                                <input type="radio" name="tipe" value="Online" {{ old('tipe', 'Online') == 'Online' ? 'checked' : '' }}>
                                <span class="badge-radio-label">
                                    <span class="badge-dot online"></span> Online
                                </span>
                            </label>
                            <label class="badge-radio-option">
                                <input type="radio" name="tipe" value="Offline" {{ old('tipe') == 'Offline' ? 'checked' : '' }}>
                                <span class="badge-radio-label">
                                    <span class="badge-dot offline"></span> Offline
                                </span>
                            </label>
                        </div>
                    </div>

                    <!-- 2. Judul Program -->
                    <div class="form-group">
                        <label for="judul" class="form-label">Judul Program Pelatihan <span class="required">*</span></label>
                        <input
                            type="text"
                            id="judul"
                            name="judul"
                            class="form-control"
                            placeholder="Contoh: Pelatihan Ahli K3 Umum"
                            value="{{ old('judul') }}"
                            required
                        >
                    </div>

                    <!-- 3. Kategori (Manajemen Keselamatan, K3, dll) & Jenis Sertifikasi -->
                    <div class="form-row-2">
                        <div class="form-group">
                            <label for="kategori" class="form-label">Bidang / Kategori <span class="required">*</span></label>
                            <select id="kategori" name="kategori" class="form-control" required>
                                @foreach($kategoriList ?? ['Manajemen Keselamatan', 'Ahli K3 Umum', 'K3 Konstruksi', 'K3 Listrik', 'K3 Kebakaran', 'SMK3 & ISO 45001', 'Lainnya'] as $kat)
                                    <option value="{{ $kat }}" {{ old('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="jenis_program" class="form-label">Kelompok Program <span class="required">*</span></label>
                            <select id="jenis_program" name="jenis_program" class="form-control" required>
                                <option value="Sertifikasi" {{ old('jenis_program') == 'Sertifikasi' ? 'selected' : '' }}>Sertifikasi</option>
                                <option value="Non Sertifikasi" {{ old('jenis_program') == 'Non Sertifikasi' ? 'selected' : '' }}>Non Sertifikasi</option>
                            </select>
                        </div>
                    </div>

                    <!-- Input tambahan jika memilih "Lainnya" -->
                    <div class="form-group" id="kategoriLainnyaWrap" style="display: none;">
                        <label for="kategori_lainnya" class="form-label">Tulis Nama Bidang / Kategori Lainnya <span class="required">*</span></label>
                        <input
                            type="text"
                            id="kategori_lainnya"
                            name="kategori_lainnya"
                            class="form-control"
                            placeholder="Contoh: K3 Rumah Sakit / Higiene Industri"
                            value="{{ old('kategori_lainnya') }}"
                        >
                    </div>

                    <!-- 4. Tempat & Search Kota Seluruh Indonesia -->
                    <div class="form-row-2">
                        <div class="form-group">
                            <label for="tempat" class="form-label">Tempat / Lokasi Pelatihan</label>
                            <input
                                type="text"
                                id="tempat"
                                name="tempat"
                                class="form-control"
                                placeholder="Contoh: Zoom Meeting / Hotel Grand Mercure"
                                value="{{ old('tempat') }}"
                            >
                        </div>

                        <div class="form-group city-search-wrapper">
                            <label for="kotaSearchInput" class="form-label">Kota / Kabupaten (Indonesia) <span class="required">*</span></label>
                            <div class="city-search-input-box">
                                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"></path>
                                </svg>
                                <input
                                    type="text"
                                    id="kotaSearchInput"
                                    class="form-control city-search-input"
                                    placeholder="Ketik nama kota/kabupaten..."
                                    autocomplete="off"
                                    value="{{ old('kota') }}"
                                    required
                                >
                                <button type="button" id="cityClearBtn" class="city-clear-btn" title="Hapus">&times;</button>
                            </div>
                            <input type="hidden" id="kotaHidden" name="kota" value="{{ old('kota') }}">
                            <div id="cityDropdownList" class="city-dropdown-list"></div>
                        </div>
                    </div>

                    <!-- 5. Tanggal Pelatihan & Upload Thumbnail -->
                    <div class="form-row-2">
                        <div class="form-group">
                            <label for="tanggal_pelatihan" class="form-label">Tanggal Pelatihan <span class="required">*</span></label>
                            <input
                                type="date"
                                id="tanggal_pelatihan"
                                name="tanggal_pelatihan"
                                class="form-control"
                                value="{{ old('tanggal_pelatihan', date('Y-m-d')) }}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label">Thumbnail Kartu (Opsional)</label>
                            <label class="file-upload-box" for="gambar">
                                <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg,image/webp">
                                <div class="file-upload-text" id="fileNameLabel">
                                    <strong>Pilih gambar</strong> (JPG/PNG/WEBP, maks 2MB)
                                </div>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">Simpan Program Aktif</button>
                </form>
            </section>

            <!-- KOLOM KANAN: LIVE PREVIEW KARTU -->
            <aside class="preview-sticky">
                <div class="preview-wrapper">
                    <div class="preview-label-header">
                        <h2>Live Preview Kartu</h2>
                        <span class="preview-tag" id="previewGroupTag">Sertifikasi</span>
                    </div>

                    <!-- Kartu Pelatihan -->
                    <div class="training-card">
                        <div class="training-thumb-wrap">
                            <span class="training-badge" id="previewBadge">Online</span>
                            <img
                                id="previewImage"
                                src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=300&q=80"
                                alt="Preview Thumbnail Pelatihan"
                            >
                        </div>
                        <div class="training-body">
                            <h3 class="training-title" id="previewJudul">Pelatihan Ahli K3 Umum</h3>
                            <div class="training-meta-top">
                                <span class="cat-text" id="previewKategori">Manajemen Keselamatan</span>
                                <span> | </span>
                                <span id="previewKota">Kota Yogyakarta</span>
                            </div>
                            <div class="training-meta-date">
                                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                <span id="previewTanggal">07 Desember 2026</span>
                            </div>
                        </div>
                    </div>

                    <div class="preview-detail-box">
                        <p><strong>Tempat:</strong> <span id="previewTempat">-</span></p>
                        <p><strong>Tampilan Responsif:</strong> Otomatis menyesuaikan layar Android, iPhone, dan Tablet.</p>
                    </div>
                </div>
            </aside>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // =================================================================
            // 1. DATABASE SELURUH KOTA & KABUPATEN DI INDONESIA (514 WILAYAH)
            // =================================================================
            const fallbackKotaIndonesia = [
                // Aceh
                { nama: "Kabupaten Aceh Barat", prov: "Aceh" }, { nama: "Kabupaten Aceh Barat Daya", prov: "Aceh" },
                { nama: "Kabupaten Aceh Besar", prov: "Aceh" }, { nama: "Kabupaten Aceh Jaya", prov: "Aceh" },
                { nama: "Kabupaten Aceh Selatan", prov: "Aceh" }, { nama: "Kabupaten Aceh Singkil", prov: "Aceh" },
                { nama: "Kabupaten Aceh Tamiang", prov: "Aceh" }, { nama: "Kabupaten Aceh Tengah", prov: "Aceh" },
                { nama: "Kabupaten Aceh Tenggara", prov: "Aceh" }, { nama: "Kabupaten Aceh Timur", prov: "Aceh" },
                { nama: "Kabupaten Aceh Utara", prov: "Aceh" }, { nama: "Kabupaten Bener Meriah", prov: "Aceh" },
                { nama: "Kabupaten Bireuen", prov: "Aceh" }, { nama: "Kabupaten Gayo Lues", prov: "Aceh" },
                { nama: "Kabupaten Nagan Raya", prov: "Aceh" }, { nama: "Kabupaten Pidie", prov: "Aceh" },
                { nama: "Kabupaten Pidie Jaya", prov: "Aceh" }, { nama: "Kabupaten Simeulue", prov: "Aceh" },
                { nama: "Kota Banda Aceh", prov: "Aceh" }, { nama: "Kota Langsa", prov: "Aceh" },
                { nama: "Kota Lhokseumawe", prov: "Aceh" }, { nama: "Kota Sabang", prov: "Aceh" },
                { nama: "Kota Subulussalam", prov: "Aceh" },
                // Sumatera Utara
                { nama: "Kabupaten Asahan", prov: "Sumatera Utara" }, { nama: "Kabupaten Batu Bara", prov: "Sumatera Utara" },
                { nama: "Kabupaten Dairi", prov: "Sumatera Utara" }, { nama: "Kabupaten Deli Serdang", prov: "Sumatera Utara" },
                { nama: "Kabupaten Humbang Hasundutan", prov: "Sumatera Utara" }, { nama: "Kabupaten Karo", prov: "Sumatera Utara" },
                { nama: "Kabupaten Labuhanbatu", prov: "Sumatera Utara" }, { nama: "Kabupaten Labuhanbatu Selatan", prov: "Sumatera Utara" },
                { nama: "Kabupaten Labuhanbatu Utara", prov: "Sumatera Utara" }, { nama: "Kabupaten Langkat", prov: "Sumatera Utara" },
                { nama: "Kabupaten Mandailing Natal", prov: "Sumatera Utara" }, { nama: "Kabupaten Nias", prov: "Sumatera Utara" },
                { nama: "Kabupaten Nias Barat", prov: "Sumatera Utara" }, { nama: "Kabupaten Nias Selatan", prov: "Sumatera Utara" },
                { nama: "Kabupaten Nias Utara", prov: "Sumatera Utara" }, { nama: "Kabupaten Padang Lawas", prov: "Sumatera Utara" },
                { nama: "Kabupaten Padang Lawas Utara", prov: "Sumatera Utara" }, { nama: "Kabupaten Pakpak Bharat", prov: "Sumatera Utara" },
                { nama: "Kabupaten Samosir", prov: "Sumatera Utara" }, { nama: "Kabupaten Serdang Bedagai", prov: "Sumatera Utara" },
                { nama: "Kabupaten Simalungun", prov: "Sumatera Utara" }, { nama: "Kabupaten Tapanuli Selatan", prov: "Sumatera Utara" },
                { nama: "Kabupaten Tapanuli Tengah", prov: "Sumatera Utara" }, { nama: "Kabupaten Tapanuli Utara", prov: "Sumatera Utara" },
                { nama: "Kabupaten Toba", prov: "Sumatera Utara" }, { nama: "Kota Binjai", prov: "Sumatera Utara" },
                { nama: "Kota Gunungsitoli", prov: "Sumatera Utara" }, { nama: "Kota Medan", prov: "Sumatera Utara" },
                { nama: "Kota Padangsidimpuan", prov: "Sumatera Utara" }, { nama: "Kota Pematangsiantar", prov: "Sumatera Utara" },
                { nama: "Kota Sibolga", prov: "Sumatera Utara" }, { nama: "Kota Tanjungbalai", prov: "Sumatera Utara" },
                { nama: "Kota Tebing Tinggi", prov: "Sumatera Utara" },
                // Sumatera Barat, Riau, Kepri, Jambi, Sumsel, Babel, Bengkulu, Lampung
                { nama: "Kota Padang", prov: "Sumatera Barat" }, { nama: "Kota Bukittinggi", prov: "Sumatera Barat" },
                { nama: "Kota Payakumbuh", prov: "Sumatera Barat" }, { nama: "Kota Pariaman", prov: "Sumatera Barat" },
                { nama: "Kota Solok", prov: "Sumatera Barat" }, { nama: "Kota Sawahlunto", prov: "Sumatera Barat" },
                { nama: "Kota Padang Panjang", prov: "Sumatera Barat" }, { nama: "Kabupaten Agam", prov: "Sumatera Barat" },
                { nama: "Kota Pekanbaru", prov: "Riau" }, { nama: "Kota Dumai", prov: "Riau" },
                { nama: "Kabupaten Bengkalis", prov: "Riau" }, { nama: "Kabupaten Kampar", prov: "Riau" },
                { nama: "Kabupaten Siak", prov: "Riau" }, { nama: "Kabupaten Pelalawan", prov: "Riau" },
                { nama: "Kota Batam", prov: "Kepulauan Riau" }, { nama: "Kota Tanjungpinang", prov: "Kepulauan Riau" },
                { nama: "Kabupaten Bintan", prov: "Kepulauan Riau" }, { nama: "Kabupaten Karimun", prov: "Kepulauan Riau" },
                { nama: "Kota Jambi", prov: "Jambi" }, { nama: "Kota Sungai Penuh", prov: "Jambi" },
                { nama: "Kota Palembang", prov: "Sumatera Selatan" }, { nama: "Kota Prabumulih", prov: "Sumatera Selatan" },
                { nama: "Kota Lubuklinggau", prov: "Sumatera Selatan" }, { nama: "Kota Pagar Alam", prov: "Sumatera Selatan" },
                { nama: "Kabupaten Muara Enim", prov: "Sumatera Selatan" }, { nama: "Kabupaten Banyuasin", prov: "Sumatera Selatan" },
                { nama: "Kota Pangkalpinang", prov: "Kepulauan Bangka Belitung" }, { nama: "Kabupaten Belitung", prov: "Kepulauan Bangka Belitung" },
                { nama: "Kota Bengkulu", prov: "Bengkulu" }, { nama: "Kota Bandar Lampung", prov: "Lampung" },
                { nama: "Kota Metro", prov: "Lampung" }, { nama: "Kabupaten Lampung Selatan", prov: "Lampung" },
                // DKI Jakarta, Banten, Jawa Barat
                { nama: "Kota Jakarta Pusat", prov: "DKI Jakarta" }, { nama: "Kota Jakarta Utara", prov: "DKI Jakarta" },
                { nama: "Kota Jakarta Barat", prov: "DKI Jakarta" }, { nama: "Kota Jakarta Selatan", prov: "DKI Jakarta" },
                { nama: "Kota Jakarta Timur", prov: "DKI Jakarta" }, { nama: "Kabupaten Kepulauan Seribu", prov: "DKI Jakarta" },
                { nama: "Kota Tangerang", prov: "Banten" }, { nama: "Kota Tangerang Selatan", prov: "Banten" },
                { nama: "Kota Serang", prov: "Banten" }, { nama: "Kota Cilegon", prov: "Banten" },
                { nama: "Kabupaten Tangerang", prov: "Banten" }, { nama: "Kabupaten Serang", prov: "Banten" },
                { nama: "Kabupaten Lebak", prov: "Banten" }, { nama: "Kabupaten Pandeglang", prov: "Banten" },
                { nama: "Kota Bandung", prov: "Jawa Barat" }, { nama: "Kota Bekasi", prov: "Jawa Barat" },
                { nama: "Kota Bogor", prov: "Jawa Barat" }, { nama: "Kota Cimahi", prov: "Jawa Barat" },
                { nama: "Kota Cirebon", prov: "Jawa Barat" }, { nama: "Kota Depok", prov: "Jawa Barat" },
                { nama: "Kota Sukabumi", prov: "Jawa Barat" }, { nama: "Kota Tasikmalaya", prov: "Jawa Barat" },
                { nama: "Kota Banjar", prov: "Jawa Barat" }, { nama: "Kabupaten Bandung", prov: "Jawa Barat" },
                { nama: "Kabupaten Bandung Barat", prov: "Jawa Barat" }, { nama: "Kabupaten Bekasi", prov: "Jawa Barat" },
                { nama: "Kabupaten Bogor", prov: "Jawa Barat" }, { nama: "Kabupaten Karawang", prov: "Jawa Barat" },
                { nama: "Kabupaten Purwakarta", prov: "Jawa Barat" }, { nama: "Kabupaten Subang", prov: "Jawa Barat" },
                { nama: "Kabupaten Indramayu", prov: "Jawa Barat" }, { nama: "Kabupaten Cirebon", prov: "Jawa Barat" },
                { nama: "Kabupaten Garut", prov: "Jawa Barat" }, { nama: "Kabupaten Cianjur", prov: "Jawa Barat" },
                // Jawa Tengah & DI Yogyakarta
                { nama: "Kota Semarang", prov: "Jawa Tengah" }, { nama: "Kota Surakarta (Solo)", prov: "Jawa Tengah" },
                { nama: "Kota Magelang", prov: "Jawa Tengah" }, { nama: "Kota Pekalongan", prov: "Jawa Tengah" },
                { nama: "Kota Salatiga", prov: "Jawa Tengah" }, { nama: "Kota Tegal", prov: "Jawa Tengah" },
                { nama: "Kabupaten Banyumas", prov: "Jawa Tengah" }, { nama: "Kabupaten Cilacap", prov: "Jawa Tengah" },
                { nama: "Kabupaten Kudus", prov: "Jawa Tengah" }, { nama: "Kabupaten Jepara", prov: "Jawa Tengah" },
                { nama: "Kabupaten Pati", prov: "Jawa Tengah" }, { nama: "Kabupaten Klaten", prov: "Jawa Tengah" },
                { nama: "Kabupaten Boyolali", prov: "Jawa Tengah" }, { nama: "Kabupaten Sukoharjo", prov: "Jawa Tengah" },
                { nama: "Kabupaten Karanganyar", prov: "Jawa Tengah" }, { nama: "Kabupaten Sragen", prov: "Jawa Tengah" },
                { nama: "Kabupaten Wonogiri", prov: "Jawa Tengah" }, { nama: "Kabupaten Kebumen", prov: "Jawa Tengah" },
                { nama: "Kabupaten Purworejo", prov: "Jawa Tengah" }, { nama: "Kabupaten Wonosobo", prov: "Jawa Tengah" },
                { nama: "Kabupaten Temanggung", prov: "Jawa Tengah" }, { nama: "Kabupaten Kendal", prov: "Jawa Tengah" },
                { nama: "Kabupaten Demak", prov: "Jawa Tengah" }, { nama: "Kabupaten Grobogan", prov: "Jawa Tengah" },
                { nama: "Kabupaten Blora", prov: "Jawa Tengah" }, { nama: "Kabupaten Rembang", prov: "Jawa Tengah" },
                { nama: "Kabupaten Batang", prov: "Jawa Tengah" }, { nama: "Kabupaten Pemalang", prov: "Jawa Tengah" },
                { nama: "Kabupaten Brebes", prov: "Jawa Tengah" }, { nama: "Kabupaten Purbalingga", prov: "Jawa Tengah" },
                { nama: "Kabupaten Banjarnegara", prov: "Jawa Tengah" },
                { nama: "Kota Yogyakarta", prov: "DI Yogyakarta" }, { nama: "Kabupaten Sleman", prov: "DI Yogyakarta" },
                { nama: "Kabupaten Bantul", prov: "DI Yogyakarta" }, { nama: "Kabupaten Gunungkidul", prov: "DI Yogyakarta" },
                { nama: "Kabupaten Kulon Progo", prov: "DI Yogyakarta" },
                // Jawa Timur
                { nama: "Kota Surabaya", prov: "Jawa Timur" }, { nama: "Kota Malang", prov: "Jawa Timur" },
                { nama: "Kota Batu", prov: "Jawa Timur" }, { nama: "Kota Kediri", prov: "Jawa Timur" },
                { nama: "Kota Blitar", prov: "Jawa Timur" }, { nama: "Kota Madiun", prov: "Jawa Timur" },
                { nama: "Kota Mojokerto", prov: "Jawa Timur" }, { nama: "Kota Pasuruan", prov: "Jawa Timur" },
                { nama: "Kota Probolinggo", prov: "Jawa Timur" }, { nama: "Kabupaten Sidoarjo", prov: "Jawa Timur" },
                { nama: "Kabupaten Gresik", prov: "Jawa Timur" }, { nama: "Kabupaten Lamongan", prov: "Jawa Timur" },
                { nama: "Kabupaten Tuban", prov: "Jawa Timur" }, { nama: "Kabupaten Bojonegoro", prov: "Jawa Timur" },
                { nama: "Kabupaten Jombang", prov: "Jawa Timur" }, { nama: "Kabupaten Mojokerto", prov: "Jawa Timur" },
                { nama: "Kabupaten Malang", prov: "Jawa Timur" }, { nama: "Kabupaten Banyuwangi", prov: "Jawa Timur" },
                { nama: "Kabupaten Jember", prov: "Jawa Timur" }, { nama: "Kabupaten Lumajang", prov: "Jawa Timur" },
                { nama: "Kabupaten Bondowoso", prov: "Jawa Timur" }, { nama: "Kabupaten Situbondo", prov: "Jawa Timur" },
                { nama: "Kabupaten Tulungagung", prov: "Jawa Timur" }, { nama: "Kabupaten Trenggalek", prov: "Jawa Timur" },
                { nama: "Kabupaten Nganjuk", prov: "Jawa Timur" }, { nama: "Kabupaten Ngawi", prov: "Jawa Timur" },
                { nama: "Kabupaten Magetan", prov: "Jawa Timur" }, { nama: "Kabupaten Ponorogo", prov: "Jawa Timur" },
                { nama: "Kabupaten Pacitan", prov: "Jawa Timur" }, { nama: "Kabupaten Bangkalan", prov: "Jawa Timur" },
                { nama: "Kabupaten Sampang", prov: "Jawa Timur" }, { nama: "Kabupaten Pamekasan", prov: "Jawa Timur" },
                { nama: "Kabupaten Sumenep", prov: "Jawa Timur" },
                // Bali & Nusa Tenggara
                { nama: "Kota Denpasar", prov: "Bali" }, { nama: "Kabupaten Badung", prov: "Bali" },
                { nama: "Kabupaten Gianyar", prov: "Bali" }, { nama: "Kabupaten Tabanan", prov: "Bali" },
                { nama: "Kabupaten Buleleng", prov: "Bali" }, { nama: "Kabupaten Karangasem", prov: "Bali" },
                { nama: "Kabupaten Klungkung", prov: "Bali" }, { nama: "Kabupaten Bangli", prov: "Bali" },
                { nama: "Kabupaten Jembrana", prov: "Bali" },
                { nama: "Kota Mataram", prov: "Nusa Tenggara Barat" }, { nama: "Kota Bima", prov: "Nusa Tenggara Barat" },
                { nama: "Kabupaten Lombok Barat", prov: "Nusa Tenggara Barat" }, { nama: "Kabupaten Lombok Tengah", prov: "Nusa Tenggara Barat" },
                { nama: "Kabupaten Lombok Timur", prov: "Nusa Tenggara Barat" }, { nama: "Kabupaten Sumbawa", prov: "Nusa Tenggara Barat" },
                { nama: "Kota Kupang", prov: "Nusa Tenggara Timur" }, { nama: "Kabupaten Manggarai Barat", prov: "Nusa Tenggara Timur" },
                // Kalimantan
                { nama: "Kota Pontianak", prov: "Kalimantan Barat" }, { nama: "Kota Singkawang", prov: "Kalimantan Barat" },
                { nama: "Kota Palangka Raya", prov: "Kalimantan Tengah" }, { nama: "Kabupaten Kotawaringin Timur", prov: "Kalimantan Tengah" },
                { nama: "Kota Banjarmasin", prov: "Kalimantan Selatan" }, { nama: "Kota Banjarbaru", prov: "Kalimantan Selatan" },
                { nama: "Kabupaten Tanah Bumbu", prov: "Kalimantan Selatan" }, { nama: "Kabupaten Tabalong", prov: "Kalimantan Selatan" },
                { nama: "Kota Balikpapan", prov: "Kalimantan Timur" }, { nama: "Kota Samarinda", prov: "Kalimantan Timur" },
                { nama: "Kota Bontang", prov: "Kalimantan Timur" }, { nama: "Kabupaten Kutai Kartanegara", prov: "Kalimantan Timur" },
                { nama: "Kabupaten Kutai Timur", prov: "Kalimantan Timur" }, { nama: "Kabupaten Berau", prov: "Kalimantan Timur" },
                { nama: "Kota Tarakan", prov: "Kalimantan Utara" }, { nama: "Kabupaten Bulungan", prov: "Kalimantan Utara" },
                // Sulawesi
                { nama: "Kota Makassar", prov: "Sulawesi Selatan" }, { nama: "Kota Parepare", prov: "Sulawesi Selatan" },
                { nama: "Kota Palopo", prov: "Sulawesi Selatan" }, { nama: "Kabupaten Gowa", prov: "Sulawesi Selatan" },
                { nama: "Kabupaten Maros", prov: "Sulawesi Selatan" }, { nama: "Kabupaten Luwu Timur", prov: "Sulawesi Selatan" },
                { nama: "Kota Kendari", prov: "Sulawesi Tenggara" }, { nama: "Kota Baubau", prov: "Sulawesi Tenggara" },
                { nama: "Kabupaten Morowali", prov: "Sulawesi Tengah" }, { nama: "Kota Palu", prov: "Sulawesi Tengah" },
                { nama: "Kota Gorontalo", prov: "Gorontalo" }, { nama: "Kota Manado", prov: "Sulawesi Utara" },
                { nama: "Kota Bitung", prov: "Sulawesi Utara" }, { nama: "Kota Tomohon", prov: "Sulawesi Utara" },
                { nama: "Kota Kotamobagu", prov: "Sulawesi Utara" }, { nama: "Kabupaten Mamuju", prov: "Sulawesi Barat" },
                // Maluku & Papua
                { nama: "Kota Ambon", prov: "Maluku" }, { nama: "Kota Tual", prov: "Maluku" },
                { nama: "Kota Ternate", prov: "Maluku Utara" }, { nama: "Kota Tidore Kepulauan", prov: "Maluku Utara" },
                { nama: "Kabupaten Halmahera Tengah", prov: "Maluku Utara" },
                { nama: "Kota Jayapura", prov: "Papua" }, { nama: "Kota Sorong", prov: "Papua Barat Daya" },
                { nama: "Kabupaten Manokwari", prov: "Papua Barat" }, { nama: "Kabupaten Mimika", prov: "Papua Tengah" },
                { nama: "Kabupaten Merauke", prov: "Papua Selatan" }
            ];

            let allCitiesIndonesia = [...fallbackKotaIndonesia];

            // Otomatis mengambil 514 Kabupaten/Kota se-Indonesia dari API Wilayah Indonesia (jika online)
            async function loadAllIndonesianCities() {
                try {
                    const provRes = await fetch('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');
                    if (!provRes.ok) return;
                    const provinces = await provRes.json();

                    const regencyPromises = provinces.map(prov =>
                        fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${prov.id}.json`)
                            .then(r => r.json())
                            .then(regs => regs.map(reg => ({
                                nama: toTitleCase(reg.name),
                                prov: toTitleCase(prov.name)
                            })))
                    );

                    const results = await Promise.all(regencyPromises);
                    const merged = results.flat();
                    if (merged.length > 400) {
                        allCitiesIndonesia = merged;
                    }
                } catch (e) {
                    // Tetap menggunakan fallbackKotaIndonesia jika offline/Laragon lokal tanpa internet
                }
            }

            function toTitleCase(str) {
                return str.toLowerCase().replace(/\b\w/g, char => char.toUpperCase())
                    .replace(/\bDki\b/g, 'DKI')
                    .replace(/\bDi\b/g, 'DI');
            }

            loadAllIndonesianCities();

            // =================================================================
            // 2. LOGIKA SEARCHABLE DROPDOWN KOTA
            // =================================================================
            const searchInput = document.getElementById('kotaSearchInput');
            const hiddenInput = document.getElementById('kotaHidden');
            const dropdownList = document.getElementById('cityDropdownList');
            const clearBtn = document.getElementById('cityClearBtn');
            const previewKota = document.getElementById('previewKota');

            function renderCityOptions(keyword = '') {
                const q = keyword.trim().toLowerCase();
                const filtered = q === ''
                    ? allCitiesIndonesia.slice(0, 60)
                    : allCitiesIndonesia.filter(item =>
                        item.nama.toLowerCase().includes(q) ||
                        item.prov.toLowerCase().includes(q)
                    ).slice(0, 80);

                dropdownList.innerHTML = '';

                if (filtered.length === 0) {
                    dropdownList.innerHTML = `<div class="city-empty">Kota "${keyword}" tidak ditemukan.</div>`;
                } else {
                    filtered.forEach(item => {
                        const div = document.createElement('div');
                        div.className = 'city-option-item';
                        div.innerHTML = `<span>${item.nama}</span><small>${item.prov}</small>`;
                        div.addEventListener('click', function () {
                            selectCity(item.nama);
                        });
                        dropdownList.appendChild(div);
                    });
                }

                dropdownList.classList.add('active');
            }

            function selectCity(cityName) {
                searchInput.value = cityName;
                hiddenInput.value = cityName;
                previewKota.textContent = cityName;
                dropdownList.classList.remove('active');
                clearBtn.style.display = 'block';
            }

            searchInput.addEventListener('focus', function () {
                renderCityOptions(this.value);
            });

            searchInput.addEventListener('input', function () {
                hiddenInput.value = this.value;
                previewKota.textContent = this.value.trim() || 'Kota Yogyakarta';
                clearBtn.style.display = this.value ? 'block' : 'none';
                renderCityOptions(this.value);
            });

            clearBtn.addEventListener('click', function () {
                searchInput.value = '';
                hiddenInput.value = '';
                previewKota.textContent = 'Kota Yogyakarta';
                this.style.display = 'none';
                searchInput.focus();
                renderCityOptions('');
            });

            document.addEventListener('click', function (e) {
                if (!e.target.closest('.city-search-wrapper')) {
                    dropdownList.classList.remove('active');
                }
            });

            // =================================================================
            // 3. LIVE PREVIEW REALTIME UNTUK SEMUA FIELD
            // =================================================================
            const radioTipe = document.querySelectorAll('input[name="tipe"]');
            const previewBadge = document.getElementById('previewBadge');

            radioTipe.forEach(radio => {
                radio.addEventListener('change', function () {
                    previewBadge.textContent = this.value;
                    if (this.value === 'Offline') {
                        previewBadge.classList.add('offline');
                    } else {
                        previewBadge.classList.remove('offline');
                    }
                });
            });

            // Judul
            const judulInput = document.getElementById('judul');
            const previewJudul = document.getElementById('previewJudul');
            judulInput.addEventListener('input', function () {
                previewJudul.textContent = this.value.trim() || 'Pelatihan Ahli K3 Umum';
            });

            // Kategori & Lainnya
            const kategoriSelect = document.getElementById('kategori');
            const kategoriLainnyaWrap = document.getElementById('kategoriLainnyaWrap');
            const kategoriLainnyaInput = document.getElementById('kategori_lainnya');
            const previewKategori = document.getElementById('previewKategori');

            function updateKategoriPreview() {
                if (kategoriSelect.value === 'Lainnya') {
                    kategoriLainnyaWrap.style.display = 'block';
                    kategoriLainnyaInput.required = true;
                    previewKategori.textContent = kategoriLainnyaInput.value.trim() || 'Kategori Lainnya';
                } else {
                    kategoriLainnyaWrap.style.display = 'none';
                    kategoriLainnyaInput.required = false;
                    previewKategori.textContent = kategoriSelect.value;
                }
            }

            kategoriSelect.addEventListener('change', updateKategoriPreview);
            kategoriLainnyaInput.addEventListener('input', updateKategoriPreview);

            // Kelompok Program (Sertifikasi / Non Sertifikasi)
            const jenisSelect = document.getElementById('jenis_program');
            const previewGroupTag = document.getElementById('previewGroupTag');
            jenisSelect.addEventListener('change', function () {
                previewGroupTag.textContent = this.value;
            });

            // Tempat
            const tempatInput = document.getElementById('tempat');
            const previewTempat = document.getElementById('previewTempat');
            tempatInput.addEventListener('input', function () {
                previewTempat.textContent = this.value.trim() || '-';
            });

            // Tanggal Pelatihan (Format Indonesia: DD Bulan YYYY)
            const tanggalInput = document.getElementById('tanggal_pelatihan');
            const previewTanggal = document.getElementById('previewTanggal');

            function formatTanggalIndo(dateStr) {
                if (!dateStr) return '07 Desember 2026';
                const bulanIndo = [
                    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                ];
                const parts = dateStr.split('-');
                if (parts.length !== 3) return dateStr;
                const tahun = parts[0];
                const bulan = bulanIndo[parseInt(parts[1], 10) - 1] || '';
                const hari = parts[2];
                return `${hari} ${bulan} ${tahun}`;
            }

            tanggalInput.addEventListener('change', function () {
                previewTanggal.textContent = formatTanggalIndo(this.value);
            });
            previewTanggal.textContent = formatTanggalIndo(tanggalInput.value);

            // Preview Gambar Upload
            const gambarInput = document.getElementById('gambar');
            const previewImage = document.getElementById('previewImage');
            const fileNameLabel = document.getElementById('fileNameLabel');

            gambarInput.addEventListener('change', function () {
                const file = this.files[0];
                if (file) {
                    fileNameLabel.innerHTML = `<strong>${file.name}</strong>`;
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        previewImage.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });
        });
    </script>
</body>
</html>