<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tentang Kami</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f4f6f9;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 700px;
            background: #ffffff;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
            font-size: 1.5rem;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-size: 0.9rem;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-size: 0.9rem;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #444;
            font-size: 0.95rem;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s;
        }

        input[type="text"]:focus,
        textarea:focus {
            border-color: #007bff;
        }

        textarea {
            resize: vertical;
            min-height: 140px;
        }

        .counter-info {
            display: flex;
            justify-content: space-between;
            margin-top: 6px;
            font-size: 0.85rem;
            color: #666;
        }

        .counter-info.warning {
            color: #d9534f;
            font-weight: bold;
        }

        .btn-submit {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 12px 20px;
            font-size: 1rem;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            transition: background 0.2s;
        }

        .btn-submit:hover {
            background-color: #0056b3;
        }

        .btn-submit:disabled {
            background-color: #cccccc;
            cursor: not-allowed;
        }

        /* Responsive Media Queries */
        /* iPhone Extra Small & Small: 320px - 390px */
        @media screen and (max-width: 390px) {
            body {
                padding: 10px;
            }
            .container {
                padding: 16px;
            }
            h2 {
                font-size: 1.25rem;
            }
            input[type="text"], textarea {
                font-size: 0.85rem;
            }
        }

        /* Android & iPhone Standard: 391px - 466px */
        @media screen and (min-width: 391px) and (max-width: 466px) {
            .container {
                padding: 20px;
            }
            h2 {
                font-size: 1.35rem;
            }
        }

        /* Tablet & Landscape Devices: 768px - 1114px */
        @media screen and (min-width: 768px) and (max-width: 1114px) {
            .container {
                max-width: 90%;
                padding: 32px;
            }
            h2 {
                font-size: 1.75rem;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Tambah Tentang Kami</h2>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tentangkami.store') }}" method="POST" id="tentangKamiForm">
        @csrf
        <div class="form-group">
            <label for="judul">Judul</label>
            <input type="text" id="judul" name="judul" value="{{ old('judul') }}" placeholder="Masukkan judul..." required>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi (Maksimal 250 kata)</label>
            <textarea id="deskripsi" name="deskripsi" placeholder="Tuliskan deskripsi tentang kami di sini..." required>{{ old('deskripsi') }}</textarea>
            <div class="counter-info" id="counterInfo">
                <span>Jumlah kata: <b id="wordCount">0</b> / 250</span>
                <span id="warningMsg"></span>
            </div>
        </div>

        <button type="submit" class="btn-submit" id="btnSubmit">Simpan Data</button>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deskripsiInput = document.getElementById('deskripsi');
        const wordCountDisplay = document.getElementById('wordCount');
        const counterInfo = document.getElementById('counterInfo');
        const warningMsg = document.getElementById('warningMsg');
        const btnSubmit = document.getElementById('btnSubmit');

        const MAX_WORDS = 250;

        function checkWordCount() {
            const text = deskripsiInput.value.trim();
            const words = text ? text.split(/\s+/).filter(word => word.length > 0) : [];
            const count = words.length;

            wordCountDisplay.textContent = count;

            if (count > MAX_WORDS) {
                counterInfo.classList.add('warning');
                warningMsg.textContent = 'Batas kata terlampaui!';
                btnSubmit.disabled = true;
            } else {
                counterInfo.classList.remove('warning');
                warningMsg.textContent = '';
                btnSubmit.disabled = false;
            }
        }

        deskripsiInput.addEventListener('input', checkWordCount);
        checkWordCount();
    });
</script>

</body>
</html>