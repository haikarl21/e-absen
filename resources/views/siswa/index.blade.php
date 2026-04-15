@extends('layouts.app')

@section('title', 'Data Siswa')
@section('page-title', 'Data Siswa')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <form method="GET" action="{{ route('siswa.search') }}" class="row g-2">
            <div class="col-md-3">
                <select name="kelas_id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ $kelas_id == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <div class="input-group">
                    <input type="text" name="q" class="form-control" placeholder="Cari siswa berdasarkan nama atau NIS..." value="{{ $q ?? '' }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </div>
            <div class="col-md-4 text-end">
                <a href="{{ route('siswa.export', request()->only('q', 'kelas_id')) }}" class="btn btn-success">
                    <i class="bi bi-download"></i> Download Excel
                </a>
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </a>
                <a href="{{ route('siswa.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Tambah Siswa
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>
            @if($kelas_id)
                Daftar Siswa - {{ $siswas->first()?->kelas?->nama_kelas ?? 'Kelas Tidak Ditemukan' }}
            @else
                Daftar Semua Siswa
            @endif
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Kelas</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswas as $siswa)
                    <tr>
                        <td><strong>{{ $siswa->nis }}</strong></td>
                        <td>{{ $siswa->nama }}</td>
                        <td>{{ $siswa->jenis_kelamin }}</td>
                        <td>{{ $siswa->kelas->nama_kelas }}</td>
                        <td>{{ Str::limit($siswa->alamat, 30) }}</td>
                        <td>
                            <a href="{{ route('siswa.show', $siswa->id) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('siswa.destroy', $siswa->id) }}" style="display: inline;">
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
                        <td colspan="6" class="text-center py-4">
                            <p class="text-muted">Tidak ada data siswa</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <nav aria-label="Page navigation" class="mt-4">
            <ul class="pagination justify-content-center">
                @if ($siswas->onFirstPage())
                    <li class="page-item disabled"><span class="page-link">← Sebelumnya</span></li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $siswas->previousPageUrl() }}{{ $q ? '&q=' . $q : '' }}">← Sebelumnya</a>
                    </li>
                @endif

                @foreach ($siswas->getUrlRange(1, $siswas->lastPage()) as $page => $url)
                    @if ($page == $siswas->currentPage())
                        <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $url }}{{ $q ? '&q=' . $q : '' }}">{{ $page }}</a>
                        </li>
                    @endif
                @endforeach

                @if ($siswas->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $siswas->nextPageUrl() }}{{ $q ? '&q=' . $q : '' }}">Berikutnya →</a>
                    </li>
                @else
                    <li class="page-item disabled"><span class="page-link">Berikutnya →</span></li>
                @endif
            </ul>
        </nav>

        <div class="text-center text-muted small mt-2">
            Menampilkan {{ $siswas->firstItem() ?? 0 }} - {{ $siswas->lastItem() ?? 0 }} dari {{ $siswas->total() }} siswa
        </div>
    </div>
</div>
@endsection
