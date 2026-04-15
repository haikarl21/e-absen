@extends('layouts.app')

@section('title', 'Data Mata Pelajaran')
@section('page-title', 'Data Mata Pelajaran')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('mapel.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Mapel
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>Daftar Mata Pelajaran</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nama Mata Pelajaran</th>
                        <th>Guru Pengampu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mapels as $mapel)
                    <tr>
                        <td><strong>{{ $mapel->nama_mapel }}</strong></td>
                        <td>{{ $mapel->guru->nama }}</td>
                        <td>
                            <a href="{{ route('mapel.edit', $mapel->id) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('mapel.destroy', $mapel->id) }}" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center py-4">
                            <p class="text-muted">Tidak ada data mata pelajaran</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
