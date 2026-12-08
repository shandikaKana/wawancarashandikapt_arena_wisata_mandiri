<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitles['dashboard_owner_title'] ?? 'Dashboard Admin - Shandzalea Edu' }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('faviconshandzalea/apple-icon-57x57.png') }}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('faviconshandzalea/apple-icon-60x60.png') }}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('faviconshandzalea/apple-icon-72x72.png') }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('faviconshandzalea/apple-icon-76x76.png') }}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('faviconshandzalea/apple-icon-114x114.png') }}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('faviconshandzalea/apple-icon-120x120.png') }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('faviconshandzalea/apple-icon-144x144.png') }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('faviconshandzalea/apple-icon-152x152.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('faviconshandzalea/apple-icon-180x180.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('faviconshandzalea/android-icon-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('faviconshandzalea/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('faviconshandzalea/favicon-96x96.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('faviconshandzalea/favicon-16x16.png') }}">
    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap Icons CDN (Diperlukan untuk icon sidebar) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- CSS Sidebar -->
    <link rel="stylesheet" href="{{ asset('css/navbaradmin.css') }}">
    <!-- CSS Navbar -->
    <link rel="stylesheet" href="{{ asset('css/sidebaradmin.css') }}">
</head>

<body>
    @include('layouts.navbar.navbaradmin')
    @include('layouts.sidebar.sidebaradmin')

    <div class="content">
        @yield('content')
    </div>

    <!-- JS Sidebar -->
    <script src="{{ asset('js/navbaradmin.js') }}"></script>
    <!-- JS navbar -->
    <script src="{{ asset('js/sidebaradmin.js') }}"></script>
</body>

</html>