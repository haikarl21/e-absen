@extends('layouts.app')

@section('title', 'Data Kelas')
@section('page-title', 'Data Kelas')

@section('content')
<div class="row mb-4">
    <div class="col-md-8"></div>
    <div class="col-md-4 text-end">
        <a href="{{ route('kelas.export') }}" class="btn btn-success me-2">
            <i class="bi bi-download"></i> Download Excel
        </a>
        <a href="{{ route('kelas.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Kelas
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>Daftar Kelas</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nama Kelas</th>
                        <th>Wali Kelas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kelas as $k)
                    <tr>
                        <td><strong>{{ $k->nama_kelas }}</strong></td>
                        <td>{{ $k->guru->nama ?? '-' }}</td>
                        <td>
                            <a href="{{ route('kelas.edit', $k->id) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('kelas.destroy', $k->id) }}" style="display: inline;">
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
                            <p class="text-muted">Tidak ada data kelas</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <nav aria-label="Page navigation" class="mt-4">
            <ul class="pagination justify-content-center">
                @if ($kelas->onFirstPage())
                    <li class="page-item disabled"><span class="page-link">← Sebelumnya</span></li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $kelas->previousPageUrl() }}">← Sebelumnya</a>
                    </li>
                @endif

                @foreach ($kelas->getUrlRange(1, $kelas->lastPage()) as $page => $url)
                    @if ($page == $kelas->currentPage())
                        <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                        </li>
                    @endif
                @endforeach

                @if ($kelas->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $kelas->nextPageUrl() }}">Berikutnya →</a>
                    </li>
                @else
                    <li class="page-item disabled"><span class="page-link">Berikutnya →</span></li>
                @endif
            </ul>
        </nav>

        <div class="text-center text-muted small mt-2">
            Menampilkan {{ $kelas->firstItem() ?? 0 }} - {{ $kelas->lastItem() ?? 0 }} dari {{ $kelas->total() }} kelas
        </div>
    </div>
</div>
@endsection
