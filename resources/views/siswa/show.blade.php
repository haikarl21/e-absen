@extends('layouts.app')

@section('title', 'Detail Siswa')
@section('page-title', 'Detail Siswa')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h5>Detail Siswa</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <p class="text-muted mb-0">NIS</p>
                        <h6>{{ $siswa->nis }}</h6>
                    </div>
                    <div class="col-md-3">
                        <p class="text-muted mb-0">Nama</p>
                        <h6>{{ $siswa->nama }}</h6>
                    </div>
                    <div class="col-md-3">
                        <p class="text-muted mb-0">Jenis Kelamin</p>
                        <h6>{{ $siswa->jenis_kelamin }}</h6>
                    </div>
                    <div class="col-md-3">
                        <p class="text-muted mb-0">Kelas</p>
                        <h6>{{ $siswa->kelas->nama_kelas }}</h6>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-12">
                        <p class="text-muted mb-0">Alamat</p>
                        <h6>{{ $siswa->alamat }}</h6>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
