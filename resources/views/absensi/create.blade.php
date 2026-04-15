@extends('layouts.app')

@section('title', 'Input Absensi')
@section('page-title', 'Input Absensi')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square"></i> Input Absensi Siswa
                </h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('absensi.siswa') }}" id="formAbsensi">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-0">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-person-badge"></i> Nama Guru
                                </label>
                                <input type="text" class="form-control form-control-lg" value="{{ auth()->user()->name }}" disabled readonly>
                                <small class="text-muted">Guru yang melakukan input absensi</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-0">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-door-closed"></i> Pilih Kelas
                                </label>
                                <select name="kelas_id" class="form-select form-select-lg" id="kelasSelect" required onchange="loadSiswa()">
                                    <option value="">-- Pilih Kelas --</option>
                                    @foreach($kelas as $k)
                                        <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-0">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-calendar3"></i> Pilih Tanggal
                                </label>
                                <input type="date" name="tanggal" class="form-control form-control-lg" id="tanggalInput" required onchange="loadSiswa()">
                            </div>
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="button" class="btn btn-outline-secondary w-100" onclick="resetForm()">
                                <i class="bi bi-arrow-counterclockwise"></i> Reset
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Area untuk menampilkan daftar siswa -->
<div id="siswaContainer" style="display: none;">
    <div id="siswaContent"></div>
</div>

<style>
    .status-badge {
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
    }
    .status-hadir {
        background-color: #d4edda;
        color: #155724;
    }
    .status-izin {
        background-color: #d1ecf1;
        color: #0c5460;
    }
    .status-sakit {
        background-color: #fff3cd;
        color: #856404;
    }
    .status-alpha {
        background-color: #f8d7da;
        color: #721c24;
    }
</style>

@section('script')
<script>
function loadSiswa() {
    const kelasId = document.getElementById('kelasSelect').value;
    const tanggal = document.getElementById('tanggalInput').value;

    if (kelasId && tanggal) {
        fetch(`{{ route('absensi.siswa') }}?kelas_id=${kelasId}&tanggal=${tanggal}`)
            .then(response => response.text())
            .then(html => {
                document.getElementById('siswaContent').innerHTML = html;
                document.getElementById('siswaContainer').style.display = 'block';
                window.scrollTo({ top: document.getElementById('siswaContainer').offsetTop - 100, behavior: 'smooth' });
            })
            .catch(error => console.error('Error:', error));
    }
}

function resetForm() {
    document.getElementById('kelasSelect').value = '';
    document.getElementById('tanggalInput').value = '';
    document.getElementById('siswaContainer').style.display = 'none';
}

// Set tanggal default ke hari ini
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('tanggalInput').value = today;
});
</script>
@endsection
@endsection
