@extends('layouts.app')

@section('title', 'Data Guru')
@section('page-title', 'Data Guru')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <form method="GET" action="{{ route('guru.search') }}" class="row g-2">
            <div class="col-md-6">
                <div class="input-group">
                    <input type="text" name="q" class="form-control" placeholder="Cari guru berdasarkan nama atau NIP..." value="{{ $query ?? '' }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </div>
            <div class="col-md-6 text-end">
                <a href="{{ route('guru.export', request()->only('q')) }}" class="btn btn-success">
                    <i class="bi bi-download"></i> Download Excel
                </a>
                <a href="{{ route('guru.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </a>
                <a href="{{ route('guru.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Tambah Guru
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>Daftar Guru</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>NIP</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($gurus as $guru)
                    <tr>
                        <td><strong>{{ $guru->nip }}</strong></td>
                        <td>{{ $guru->nama }}</td>
                        <td>{{ $guru->jenis_kelamin }}</td>
                        <td>{{ Str::limit($guru->alamat, 30) }}</td>
                        <td>
                            <a href="{{ route('guru.show', $guru->id) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('guru.edit', $guru->id) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('guru.destroy', $guru->id) }}" style="display: inline;">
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
                        <td colspan="5" class="text-center py-4">
                            <p class="text-muted">Tidak ada data guru</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <nav aria-label="Page navigation" class="mt-4">
            <ul class="pagination justify-content-center">
                @if ($gurus->onFirstPage())
                    <li class="page-item disabled"><span class="page-link">← Sebelumnya</span></li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $gurus->previousPageUrl() }}{{ $query ? '&q=' . $query : '' }}">← Sebelumnya</a>
                    </li>
                @endif

                @foreach ($gurus->getUrlRange(1, $gurus->lastPage()) as $page => $url)
                    @if ($page == $gurus->currentPage())
                        <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $url }}{{ $query ? '&q=' . $query : '' }}">{{ $page }}</a>
                        </li>
                    @endif
                @endforeach

                @if ($gurus->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $gurus->nextPageUrl() }}{{ $query ? '&q=' . $query : '' }}">Berikutnya →</a>
                    </li>
                @else
                    <li class="page-item disabled"><span class="page-link">Berikutnya →</span></li>
                @endif
            </ul>
        </nav>

        <div class="text-center text-muted small mt-2">
            Menampilkan {{ $gurus->firstItem() ?? 0 }} - {{ $gurus->lastItem() ?? 0 }} dari {{ $gurus->total() }} guru
        </div>
    </div>
</div>
@endsection
