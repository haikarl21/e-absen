@extends('layouts.app')

@section('title', 'Hasil Laporan Absensi')
@section('page-title', 'Hasil Laporan Absensi')

@section('content')
<div class="row mb-3">
    <div class="col-md-12">
        <a href="{{ route('laporan.absensi') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <button class="btn btn-success" onclick="window.print()">
            <i class="bi bi-printer"></i> Cetak
        </button>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>Laporan Absensi Siswa</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Guru</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporan as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->siswa->nis }}</td>
                        <td>{{ $item->siswa->nama }}</td>
                        <td>{{ $item->kelas->nama_kelas }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge" style="background-color: {{ $item->status == 'Hadir' ? '#10b981' : ($item->status == 'Izin' ? '#3b82f6' : ($item->status == 'Sakit' ? '#f59e0b' : '#ef4444')) }}">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td>{{ $item->guru->name }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-3">
                            <p class="text-muted">Tidak ada data yang sesuai dengan filter</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($laporan->count() > 0)
        <div class="mt-4 pt-3 border-top">
            <div class="row">
                <div class="col-md-3">
                    <strong>Ringkasan:</strong><br>
                    Total: {{ $laporan->count() }} data
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<style media="print">
    .btn, .navbar-top, .sidebar { display: none; }
    .card { box-shadow: none; }
</style>
@endsection
