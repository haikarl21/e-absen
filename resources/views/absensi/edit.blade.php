@extends('layouts.app')

@section('title', 'Edit Absensi')
@section('page-title', 'Edit Absensi')

@section('content')
<div class="row">
    <div class="col-md-6 offset-md-3">
        <div class="card">
            <div class="card-header">
                <h5>Edit Absensi</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Siswa</label>
                    <p class="form-control-plaintext"><strong>{{ $absensi->siswa->nama }}</strong> ({{ $absensi->siswa->nis }})</p>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kelas</label>
                    <p class="form-control-plaintext">{{ $absensi->kelas->nama_kelas }}</p>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <p class="form-control-plaintext">{{ \Carbon\Carbon::parse($absensi->tanggal)->format('d/m/Y') }}</p>
                </div>

                <form method="POST" action="{{ route('absensi.update', $absensi->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Status Kehadiran</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="Hadir" {{ $absensi->status == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                            <option value="Izin" {{ $absensi->status == 'Izin' ? 'selected' : '' }}>Izin</option>
                            <option value="Sakit" {{ $absensi->status == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                            <option value="Alpha" {{ $absensi->status == 'Alpha' ? 'selected' : '' }}>Alpha</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" 
                                  rows="3">{{ old('keterangan', $absensi->keterangan) }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Update
                        </button>
                        <a href="{{ route('absensi.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-lg"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
