<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tambah List Program Aktif</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --danger: #dc2626;
            --success: #16a34a;
            --bg: #f1f5f9;
            --card: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;
            --radius: 14px;
            --shadow: 0 6px 24px rgba(15, 23, 42, .08);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 24px 16px 48px;
        }

        /* ===== Header ===== */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 20px;
        }
        .page-header h1 {
            font-size: clamp(1.1rem, 4.5vw, 1.6rem);
            font-weight: 700;
            line-height: 1.3;
        }
        .page-header p {
            font-size: .85rem;
            color: var(--muted);
            margin-top: 2px;
        }
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 14px;
            border-radius: 10px;
            background: var(--card);
            border: 1px solid var(--border);
            color: var(--text);
            text-decoration: none;
            font-size: .85rem;
            white-space: nowrap;
            transition: .2s;
        }
        .btn-back:hover { background: #e2e8f0; }

        /* ===== Layout ===== */
        .grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .card {
            background: var(--card);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 20px;
        }
        .card-title {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border);
        }

        /* ===== Alert ===== */
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: .88rem;
            margin-bottom: 16px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            animation: slideDown .3s ease;
        }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-error   { background: #fee2e2; color: #991b1b; }
        .alert ul { padding-left: 18px; }
        .alert-close {
            background: none; border: none; font-size: 1.2rem;
            cursor: pointer; color: inherit; line-height: 1;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ===== Form ===== */
        .form-group { margin-bottom: 18px; }
        .form-group label {
            display: block;
            font-size: .88rem;
            font-weight: 500;
            margin-bottom: 8px;
        }
        .form-group label span { color: var(--danger); }

        .input {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: .92rem;
            font-family: inherit;
            transition: .2s;
            background: #fff;
        }
        .input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .15);
        }
        .input.is-invalid { border-color: var(--danger); }

        .char-count {
            text-align: right;
            font-size: .75rem;
            color: var(--muted);
            margin-top: 4px;
        }
        .error-text {
            font-size: .78rem;
            color: var(--danger);
            margin-top: 6px;
        }

        /* Upload area */
        .upload-area {
            position: relative;
            border: 2px dashed var(--border);
            border-radius: 12px;
            padding: 24px 16px;
            text-align: center;
            cursor: pointer;
            transition: .2s;
            background: #f8fafc;
        }
        .upload-area:hover,
        .upload-area.dragover {
            border-color: var(--primary);
            background: #eff6ff;
        }
        .upload-area.is-invalid { border-color: var(--danger); }
        .upload-area input[type="file"] { display: none; }
        .upload-icon {
            width: 48px; height: 48px;
            margin: 0 auto 10px;
            color: var(--primary);
        }
        .upload-text { font-size: .88rem; font-weight: 500; }
        .upload-hint { font-size: .75rem; color: var(--muted); margin-top: 4px; }

        .preview {
            display: none;
            align-items: center;
            gap: 14px;
            margin-top: 14px;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 12px;
        }
        .preview.show { display: flex; }
        .preview img {
            width: 64px; height: 64px;
            object-fit: contain;
            border-radius: 10px;
            background: #f1f5f9;
            flex-shrink: 0;
        }
        .preview-info { flex: 1; min-width: 0; }
        .preview-name {
            font-size: .85rem;
            font-weight: 500;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .preview-size { font-size: .75rem; color: var(--muted); }
        .btn-remove {
            background: #fee2e2;
            color: var(--danger);
            border: none;
            width: 34px; height: 34px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 8px;
        }
        .btn {
            flex: 1;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 10px;
            border: none;
            font-family: inherit;
            font-size: .92rem;
            font-weight: 500;
            cursor: pointer;
            transition: .2s;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-primary:disabled { opacity: .7; cursor: not-allowed; }
        .btn-light { background: #f1f5f9; color: var(--text); }
        .btn-light:hover { background: #e2e8f0; }

        .spinner {
            width: 16px; height: 16px;
            border: 2px solid rgba(255,255,255,.4);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin .7s linear infinite;
            display: none;
        }
        .btn.loading .spinner { display: inline-block; }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* ===== List ===== */
        .search {
            margin-bottom: 14px;
        }
        .program-list {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }
        .program-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 12px;
            transition: .2s;
        }
        .program-item:hover { box-shadow: var(--shadow); }
        .program-icon {
            width: 52px; height: 52px;
            border-radius: 12px;
            background: #eff6ff;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
        }
        .program-icon img { width: 100%; height: 100%; object-fit: contain; }
        .program-icon .placeholder { font-weight: 700; color: var(--primary); font-size: 1.2rem; }
        .program-info { flex: 1; min-width: 0; }
        .program-title {
            font-size: .9rem;
            font-weight: 600;
            word-break: break-word;
        }
        .program-date { font-size: .72rem; color: var(--muted); margin-top: 2px; }
        .btn-delete {
            background: #fee2e2;
            color: var(--danger);
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: .78rem;
            font-family: inherit;
            cursor: pointer;
            flex-shrink: 0;
        }
        .btn-delete:hover { background: #fecaca; }

        .empty {
            text-align: center;
            padding: 30px 10px;
            color: var(--muted);
            font-size: .88rem;
        }

        /* ===== Modal konfirmasi hapus ===== */
        .modal {
            position: fixed; inset: 0;
            background: rgba(15, 23, 42, .5);
            display: none;
            align-items: center; justify-content: center;
            padding: 16px;
            z-index: 100;
        }
        .modal.show { display: flex; }
        .modal-box {
            background: #fff;
            border-radius: var(--radius);
            padding: 22px;
            width: 100%;
            max-width: 380px;
            text-align: center;
            animation: slideDown .2s ease;
        }
        .modal-box h3 { font-size: 1.05rem; margin-bottom: 8px; }
        .modal-box p { font-size: .85rem; color: var(--muted); margin-bottom: 18px; }
        .btn-danger { background: var(--danger); color: #fff; }

        /* =====================================================
           RESPONSIVE
           ===================================================== */

        /* iPhone SE / layar sangat kecil: 320px */
        @media (max-width: 359px) {
            .container { padding: 16px 12px 40px; }
            .card { padding: 14px; }
            .page-header { flex-direction: column; align-items: flex-start; }
            .btn-back { align-self: flex-start; }
            .btn-group { flex-direction: column; }
            .program-item { flex-wrap: wrap; }
            .program-icon { width: 44px; height: 44px; }
            .btn-delete { width: 100%; margin-top: 4px; }
            .upload-area { padding: 18px 10px; }
            .upload-icon { width: 40px; height: 40px; }
        }

        /* Android & iPhone umum: 360px – 479px
           (360, 375, 384, 390, 393, 402, 410, 412, 414, 420, 428, 430, 440, 466) */
        @media (min-width: 360px) and (max-width: 479px) {
            .container { padding: 18px 14px 44px; }
            .card { padding: 16px; }
        }

        /* Layar besar ponsel / lipat: 480px – 767px */
        @media (min-width: 480px) and (max-width: 767px) {
            .program-list { grid-template-columns: repeat(2, 1fr); }
        }

        /* Tablet potret & iPhone landscape: 768px – 1023px
           (768, 800, 820, 834, 890) */
        @media (min-width: 768px) and (max-width: 1023px) {
            .container { padding: 28px 24px 56px; }
            .card { padding: 24px; }
            .program-list { grid-template-columns: repeat(2, 1fr); }
        }

        /* Tablet landscape / desktop: 1024px ke atas (1114px dst.) */
        @media (min-width: 1024px) {
            .container { padding: 32px 28px 60px; }
            .grid {
                grid-template-columns: 380px 1fr;
                align-items: start;
            }
            .grid > .card:first-child {
                position: sticky;
                top: 24px;
            }
            .card { padding: 26px; }
            .program-list { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>

<div class="container">

    <div class="page-header">
        <div>
            <h1>Tambah List Program Aktif</h1>
            <p>Kelola program yang sedang aktif</p>
        </div>
        <a href="{{ url()->previous() }}" class="btn-back">&larr; Kembali</a>
    </div>

    {{-- Alert sukses --}}
    @if (session('success'))
        <div class="alert alert-success" id="alertBox">
            <span>{{ session('success') }}</span>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()">&times;</button>
        </div>
    @endif

    {{-- Alert error validasi --}}
    @if ($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()">&times;</button>
        </div>
    @endif

    <div class="grid">

        {{-- ===== FORM ===== --}}
        <div class="card">
            <div class="card-title">Form Program</div>

            <form action="{{ route('admin.listprogramaktif.store') }}" method="POST">
                @csrf

                {{-- Icon --}}
                <div class="form-group">
                    <label>Icon <span>*</span></label>
                    <div class="upload-area @error('icon') is-invalid @enderror" id="uploadArea">
                        <input type="file" name="icon" id="iconInput"
                               accept=".jpg,.jpeg,.png,.webp,.svg">
                        <svg class="upload-icon" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 7.5L12 3m0 0L7.5 7.5M12 3v13.5"/>
                        </svg>
                        <div class="upload-text">Klik atau seret gambar ke sini</div>
                        <div class="upload-hint">JPG, PNG, WEBP, SVG &middot; Maks. 2MB</div>
                    </div>

                    <div class="preview" id="preview">
                        <img src="" alt="Preview icon" id="previewImg">
                        <div class="preview-info">
                            <div class="preview-name" id="previewName"></div>
                            <div class="preview-size" id="previewSize"></div>
                        </div>
                        <button type="button" class="btn-remove" id="btnRemove" title="Hapus">&times;</button>
                    </div>

                    <div class="error-text" id="iconError">@error('icon'){{ $message }}@enderror</div>
                </div>

                {{-- Judul --}}
                <div class="form-group">
                    <label for="judul">Judul <span>*</span></label>
                    <input type="text" name="judul" id="judul" maxlength="150"
                           class="input @error('judul') is-invalid @enderror"
                           placeholder="Contoh: Program Beasiswa Prestasi"
                           value="{{ old('judul') }}">
                    <div class="char-count"><span id="charCount">0</span>/150</div>
                    <div class="error-text" id="judulError">@error('judul'){{ $message }}@enderror</div>
                </div>

                <div class="btn-group">
                    <button type="reset" class="btn btn-light" id="btnReset">Reset</button>
                    <button type="submit" class="btn btn-primary" id="btnSubmit">
                        <span class="spinner"></span>
                        <span class="btn-label">Simpan</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- ===== DAFTAR ===== --}}
        <div class="card">
           <div class="card-title">Daftar Program Aktif ({{ $programs->count() }})</div>

            <input type="text" class="input search" id="searchInput" placeholder="Cari judul program...">

            <div class="program-list" id="programList">
                @forelse ($programs as $program)
                    <div class="program-item" data-judul="{{ strtolower($program->judul) }}">
                        <div class="program-icon">
                            @if ($program->icon)
                                <img src="{{ asset($program->icon) }}" alt="{{ $program->judul }}">
                            @else
                                <span class="placeholder">{{ strtoupper(substr($program->judul, 0, 1)) }}</span>
                            @endif
                        </div>
                        <div class="program-info">
                            <div class="program-title">{{ $program->judul }}</div>
                            <div class="program-date">{{ $program->created_at?->format('d M Y') }}</div>
                        </div>
                        <button type="button" class="btn-delete"
                                data-action="{{ route('admin.listprogramaktif.destroy', $program->id) }}"
                                data-judul="{{ $program->judul }}">
                            Hapus
                        </button>
                    </div>
                @empty
                    <div class="empty">Belum ada program aktif.</div>
                @endforelse
            </div>

            <div class="empty" id="notFound" style="display:none;">Program tidak ditemukan.</div>
        </div>
    </div>
</div>

{{-- Modal konfirmasi hapus --}}
<div class="modal" id="deleteModal">
    <div class="modal-box">
        <h3>Hapus Program?</h3>
        <p id="deleteText">Data yang dihapus tidak dapat dikembalikan.</p>
        <form method="POST" id="deleteForm">
            @csrf
            @method('DELETE')
            <div class="btn-group">
                <button type="button" class="btn btn-light" id="btnCancel">Batal</button>
                <button type="submit" class="btn btn-danger">Hapus</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const MAX_SIZE   = 2 * 1024 * 1024;
    const ALLOWED    = ['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'];

    const uploadArea = document.getElementById('uploadArea');
    const iconInput  = document.getElementById('iconInput');
    const preview    = document.getElementById('preview');
    const previewImg = document.getElementById('previewImg');
    const previewName= document.getElementById('previewName');
    const previewSize= document.getElementById('previewSize');
    const btnRemove  = document.getElementById('btnRemove');
    const iconError  = document.getElementById('iconError');

    const judul      = document.getElementById('judul');
    const charCount  = document.getElementById('charCount');
    const judulError = document.getElementById('judulError');

    const form       = document.getElementById('formProgram');
    const btnSubmit  = document.getElementById('btnSubmit');

    /* ---------- Upload icon ---------- */
    uploadArea.addEventListener('click', () => iconInput.click());

    ['dragenter', 'dragover'].forEach(evt =>
        uploadArea.addEventListener(evt, e => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        })
    );
    ['dragleave', 'drop'].forEach(evt =>
        uploadArea.addEventListener(evt, e => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
        })
    );
    uploadArea.addEventListener('drop', e => {
        if (e.dataTransfer.files.length) {
            iconInput.files = e.dataTransfer.files;
            handleFile(iconInput.files[0]);
        }
    });

    iconInput.addEventListener('change', () => {
        if (iconInput.files.length) handleFile(iconInput.files[0]);
    });

    function handleFile(file) {
        iconError.textContent = '';
        uploadArea.classList.remove('is-invalid');

        if (!ALLOWED.includes(file.type)) {
            return setIconError('Format icon harus jpg, jpeg, png, webp, atau svg.');
        }
        if (file.size > MAX_SIZE) {
            return setIconError('Ukuran icon maksimal 2MB.');
        }

        const reader = new FileReader();
        reader.onload = e => {
            previewImg.src = e.target.result;
            previewName.textContent = file.name;
            previewSize.textContent = formatSize(file.size);
            preview.classList.add('show');
            uploadArea.style.display = 'none';
        };
        reader.readAsDataURL(file);
    }

    function setIconError(msg) {
        iconError.textContent = msg;
        uploadArea.classList.add('is-invalid');
        clearIcon();
    }

    function clearIcon() {
        iconInput.value = '';
        previewImg.src = '';
        preview.classList.remove('show');
        uploadArea.style.display = '';
    }

    btnRemove.addEventListener('click', clearIcon);

    function formatSize(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / 1048576).toFixed(2) + ' MB';
    }

    /* ---------- Judul ---------- */
    const updateCount = () => charCount.textContent = judul.value.length;
    updateCount();
    judul.addEventListener('input', () => {
        updateCount();
        if (judul.value.trim()) {
            judul.classList.remove('is-invalid');
            judulError.textContent = '';
        }
    });

    /* ---------- Reset ---------- */
    document.getElementById('btnReset').addEventListener('click', () => {
        clearIcon();
        iconError.textContent = '';
        judulError.textContent = '';
        uploadArea.classList.remove('is-invalid');
        judul.classList.remove('is-invalid');
        setTimeout(updateCount, 0);
    });

    /* ---------- Validasi submit ---------- */
    form.addEventListener('submit', e => {
        let valid = true;

        if (!iconInput.files.length) {
            iconError.textContent = 'Icon wajib diunggah.';
            uploadArea.classList.add('is-invalid');
            valid = false;
        }
        if (!judul.value.trim()) {
            judulError.textContent = 'Judul wajib diisi.';
            judul.classList.add('is-invalid');
            valid = false;
        }

        if (!valid) {
            e.preventDefault();
            return;
        }

        btnSubmit.disabled = true;
        btnSubmit.classList.add('loading');
        btnSubmit.querySelector('.btn-label').textContent = 'Menyimpan...';
    });

    /* ---------- Pencarian ---------- */
    const searchInput = document.getElementById('searchInput');
    const notFound    = document.getElementById('notFound');
    const items       = document.querySelectorAll('.program-item');

    searchInput.addEventListener('input', () => {
        const q = searchInput.value.toLowerCase().trim();
        let visible = 0;
        items.forEach(item => {
            const match = item.dataset.judul.includes(q);
            item.style.display = match ? '' : 'none';
            if (match) visible++;
        });
        notFound.style.display = (items.length && visible === 0) ? 'block' : 'none';
    });

    /* ---------- Modal hapus ---------- */
    const modal      = document.getElementById('deleteModal');
    const deleteForm = document.getElementById('deleteForm');
    const deleteText = document.getElementById('deleteText');

    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', () => {
            deleteForm.action = btn.dataset.action;
            deleteText.textContent = `Program "${btn.dataset.judul}" akan dihapus permanen.`;
            modal.classList.add('show');
        });
    });

    const closeModal = () => modal.classList.remove('show');
    document.getElementById('btnCancel').addEventListener('click', closeModal);
    modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

    /* ---------- Auto-hide alert sukses ---------- */
    const alertBox = document.getElementById('alertBox');
    if (alertBox) setTimeout(() => alertBox.remove(), 4000);
});
</script>

</body>
</html>