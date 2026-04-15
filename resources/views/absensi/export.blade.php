@extends('layouts.app')

@section('title', 'Export Absensi ke PDF')
@section('page-title', 'Export Absensi')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-file-earmark-pdf"></i> Export Absensi ke PDF
                </h5>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error!</strong>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('absensi.export-pdf') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="bi bi-door-closed"></i> Pilih Kelas
                        </label>
                        <select name="kelas_id" class="form-select" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-calendar3"></i> Tanggal Mulai
                                </label>
                                <input type="date" name="tanggal_mulai" class="form-control" 
                                       value="{{ old('tanggal_mulai', \Carbon\Carbon::now()->startOfMonth()->toDateString()) }}" 
                                       required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-calendar3"></i> Tanggal Akhir
                                </label>
                                <input type="date" name="tanggal_akhir" class="form-control" 
                                       value="{{ old('tanggal_akhir', \Carbon\Carbon::now()->toDateString()) }}" 
                                       required>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-file-earmark-pdf"></i> Preview & Export PDF
                        </button>
                        <a href="{{ route('absensi.index') }}" class="btn btn-secondary btn-lg">
                            <i class="bi bi-x-lg"></i> Batal
                        </a>
                    </div>
                </form>

                <hr class="my-4">

                <div class="alert alert-info">
                    <h6>
                        <i class="bi bi-info-circle"></i> Informasi
                    </h6>
                    <ul class="mb-0">
                        <li>Pilih kelas dan periode tanggal untuk export laporan absensi</li>
                        <li>Laporan akan ditampilkan dalam format PDF yang bisa di-print atau di-download</li>
                        <li>Format: Laporan Absensi per Siswa dalam periode yang dipilih</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
