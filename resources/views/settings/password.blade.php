@extends('layouts.app')

@section('title', 'Pengaturan Password')
@section('page-title', 'Pengaturan Password')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h5>Ubah Password</h5>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('settings.update-password') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Password Lama</label>
                        <input type="password" name="password_lama" class="form-control @error('password_lama') is-invalid @enderror" required>
                        @error('password_lama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Masukkan password Anda saat ini</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="password_baru" class="form-control @error('password_baru') is-invalid @enderror" required>
                        @error('password_baru')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Minimal 6 karakter</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" name="password_konfirmasi" class="form-control @error('password_konfirmasi') is-invalid @enderror" required>
                        @error('password_konfirmasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Pastikan sama dengan password baru</small>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Simpan Password Baru
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                            <i class="bi bi-x-lg"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Info Keamanan -->
        <div class="card mt-4">
            <div class="card-header bg-light">
                <h5>Tips Keamanan</h5>
            </div>
            <div class="card-body">
                <ul>
                    <li>Gunakan password yang kuat dengan kombinasi huruf besar, huruf kecil, angka, dan simbol</li>
                    <li>Jangan gunakan password yang mudah ditebak atau nama pribadi Anda</li>
                    <li>Ganti password secara berkala untuk keamanan akun</li>
                    <li>Jangan pernah bagikan password Anda kepada siapa pun</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
