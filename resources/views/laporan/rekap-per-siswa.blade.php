@extends('layouts.app')

@section('title', 'Rekap Absensi per Siswa')
@section('page-title', 'Rekap Absensi per Siswa')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h5>Filter Rekap</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('laporan.per-siswa') }}" class="row">
            <div class="col-md-4">
                <label class="form-label">Kelas</label>
                <select name="kelas_id" class="form-select">
                    <option value="">-- Semua Kelas --</option>
                    @foreach(\App\Models\Kelas::all() as $k)
                        <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Bulan</label>
                <select name="bulan" class="form-select">
                    <option value="">-- Semua Bulan --</option>
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ request('bulan') == $i ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::createFromFormat('m', $i)->format('F') }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="col-md-4" style="padding-top: 30px;">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Cari
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>Rekap Absensi per Siswa</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th rowspan="2">No</th>
                        <th rowspan="2">Nama Siswa</th>
                        <th rowspan="2">Kelas</th>
                        <th colspan="4" class="text-center">Status</th>
                        <th rowspan="2">Total</th>
                    </tr>
                    <tr>
                        <th>Hadir</th>
                        <th>Izin</th>
                        <th>Sakit</th>
                        <th>Alpha</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekap as $siswaId => $absensis)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $absensis->first()->siswa->nama }}</strong></td>
                        <td>{{ $absensis->first()->siswa->kelas->nama_kelas }}</td>
                        <td class="text-center">{{ $absensis->where('status', 'Hadir')->sum('total') }}</td>
                        <td class="text-center">{{ $absensis->where('status', 'Izin')->sum('total') }}</td>
                        <td class="text-center">{{ $absensis->where('status', 'Sakit')->sum('total') }}</td>
                        <td class="text-center">{{ $absensis->where('status', 'Alpha')->sum('total') }}</td>
                        <td class="text-center"><strong>{{ $absensis->sum('total') }}</strong></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-3">
                            <p class="text-muted">Tidak ada data rekap</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
