@extends('layouts.app')

@section('title', 'Rekap Absensi')
@section('page-title', 'Rekap Absensi')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Rekap per Siswa</h5>
            </div>
            <div class="card-body">
                <p class="text-muted">Lihat rekapitulasi absensi untuk setiap siswa dengan status kehadiran mereka.</p>
                <a href="{{ route('laporan.per-siswa') }}" class="btn btn-primary w-100">
                    <i class="bi bi-bar-chart"></i> Lihat Rekap per Siswa
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Rekap per Kelas</h5>
            </div>
            <div class="card-body">
                <p class="text-muted">Lihat pengabülansensi per kelas dengan ringkasan status kehadiran setiap kelas.</p>
                <a href="{{ route('laporan.per-kelas') }}" class="btn btn-primary w-100">
                    <i class="bi bi-bar-chart"></i> Lihat Rekap per Kelas
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
