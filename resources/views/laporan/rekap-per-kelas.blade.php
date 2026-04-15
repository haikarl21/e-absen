@extends('layouts.app')

@section('title', 'Rekap Absensi per Kelas')
@section('page-title', 'Rekap Absensi per Kelas')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h5>Filter Rekap</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('laporan.per-kelas') }}" class="row">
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
        <h5>Rekap Absensi per Kelas</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kelas</th>
                        <th>Total Siswa</th>
                        <th class="text-center">Hadir</th>
                        <th class="text-center">Izin</th>
                        <th class="text-center">Sakit</th>
                        <th class="text-center">Alpha</th>
                        <th class="text-center">Total Absensi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekapKelas as $id => $rekap)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $rekap['nama_kelas'] }}</strong></td>
                        <td class="text-center">{{ $rekap['total_siswa'] }}</td>
                        <td class="text-center">{{ $rekap['hadir'] }}</td>
                        <td class="text-center">{{ $rekap['izin'] }}</td>
                        <td class="text-center">{{ $rekap['sakit'] }}</td>
                        <td class="text-center">{{ $rekap['alpha'] }}</td>
                        <td class="text-center"><strong>{{ $rekap['hadir'] + $rekap['izin'] + $rekap['sakit'] + $rekap['alpha'] }}</strong></td>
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
