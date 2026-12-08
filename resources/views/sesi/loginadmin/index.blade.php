<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <!-- Font Awesome untuk ikon mata (show/hide password) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- CSS Custom -->
    <link rel="stylesheet" href="{{ asset('css/loginpageadmin.css') }}">
</head>
<body>

    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>Portal Admin</h2>
                <p>Silakan masuk menggunakan akun admin Anda</p>
            </div>

            <!-- Alert Error dari Validasi Laravel -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Alert jika login gagal (opsional jika menggunakan withErrors) -->
            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ url('sesi/loginadmin') }}" method="POST" id="loginForm">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-envelope input-icon"></i>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="{{ old('email') }}" 
                            placeholder="Masukkan email admin: freshconsultant@yahoo.com"
                            autocomplete="email"
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Masukkan password: adminfreshconsultant21"
                        >
                        <button type="button" class="toggle-password" id="togglePassword" aria-label="Tampilkan Password">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-submit" id="btnSubmit">
                    <span class="btn-text">Masuk</span>
                    <span class="btn-loader" style="display: none;">
                        <i class="fa-solid fa-circle-notch fa-spin"></i> Memproses...
                    </span>
                </button>
            </form>
        </div>
    </div>

    <!-- JS Custom -->
    <script src="{{ asset('js/loginpageadmin.js') }}"></script>
</body>
</html>