@extends('layouts.owner') {{-- Sesuaikan dengan layout dashboard owner Anda --}}

@section('content')
<div class="container py-4">
    <h3 class="mb-4">Pengaturan Judul Halaman</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('owner.setting.update') }}" method="POST">
        @csrf

        <div class="card p-4 shadow-sm mb-3">
            <div class="mb-3">
                <label class="form-label fw-bold">Title Login Peternak</label>
                <input type="text" name="login_peternak_title" class="form-control" value="{{ $titles['login_peternak_title'] ?? '' }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Title Login Owner</label>
                <input type="text" name="login_owner_title" class="form-control" value="{{ $titles['login_owner_title'] ?? '' }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Title Dashboard Owner</label>
                <input type="text" name="dashboard_owner_title" class="form-control" value="{{ $titles['dashboard_owner_title'] ?? '' }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Title Dashboard Peternak</label>
                <input type="text" name="dashboard_peternak_title" class="form-control" value="{{ $titles['dashboard_peternak_title'] ?? '' }}" required>
            </div>

            <div>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </div>
    </form>
</div>
@endsection