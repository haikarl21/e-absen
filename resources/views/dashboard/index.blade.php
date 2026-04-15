@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row">
    <!-- Stat Cards -->
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="icon icon-siswa">
                <i class="bi bi-people-fill"></i>
            </div>
            <h4>{{ $totalSiswa }}</h4>
            <p>Total Siswa</p>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="icon icon-guru">
                <i class="bi bi-person-workspace"></i>
            </div>
            <h4>{{ $totalGuru }}</h4>
            <p>Total Guru</p>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="icon icon-kelas">
                <i class="bi bi-door-closed"></i>
            </div>
            <h4>{{ $totalKelas }}</h4>
            <p>Total Kelas</p>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="icon icon-absensi">
                <i class="bi bi-calendar-check"></i>
            </div>
            <h4>{{ $absensiHariIni }}</h4>
            <p>Absensi Hari Ini</p>
        </div>
    </div>
</div>

<!-- Chart Section -->
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Statistik Kehadiran Bulan Ini</h5>
            </div>
            <div class="card-body">
                <div style="padding: 20px; text-align: center;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th>Total</th>
                                <th>Persentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($statistikKehadiran as $stat)
                            <tr>
                                <td>
                                    <span class="badge" style="background-color: {{ $stat->status == 'Hadir' ? '#10b981' : ($stat->status == 'Izin' ? '#3b82f6' : ($stat->status == 'Sakit' ? '#f59e0b' : '#ef4444')) }}">
                                        {{ $stat->status }}
                                    </span>
                                </td>
                                <td><strong>{{ $stat->total }}</strong></td>
                                <td>{{ number_format(($stat->total / $statistikKehadiran->sum('total')) * 100, 1) }}%</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Menu Cepat</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('absensi.create') }}" class="btn btn-primary">
                        <i class="bi bi-pencil-square"></i> Input Absensi
                    </a>
                    <a href="{{ route('siswa.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-people"></i> Data Siswa
                    </a>
                    <a href="{{ route('guru.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-person-workspace"></i> Data Guru
                    </a>
                    <a href="{{ route('laporan.absensi') }}" class="btn btn-outline-primary">
                        <i class="bi bi-printer"></i> Cetak Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
