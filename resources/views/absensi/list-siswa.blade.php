<div class="card">
    <div class="card-header bg-light">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">
                    <i class="bi bi-list-check"></i> Daftar Siswa
                </h5>
                <small class="text-muted">
                    Tanggal: <strong>{{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}</strong>
                </small>
            </div>
            <div>
                <span class="badge bg-info">{{ $siswas->count() }} Siswa</span>
            </div>
        </div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('absensi.store') }}">
            @csrf

            <input type="hidden" name="kelas_id" value="{{ $kelas_id }}">
            <input type="hidden" name="tanggal" value="{{ $tanggal }}">

            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%; text-align: center;">No</th>
                            <th style="width: 12%;">NIS</th>
                            <th style="width: 35%;">Nama Siswa</th>
                            <th style="width: 48%; text-align: center;">Status Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($siswas as $index => $siswa)
                        <tr>
                            <td style="text-align: center; vertical-align: middle;">
                                <strong>{{ $index + 1 }}</strong>
                            </td>
                            <td>
                                <code>{{ $siswa->nis }}</code>
                            </td>
                            <td>
                                <strong>{{ $siswa->nama }}</strong>
                                <br>
                                <small class="text-muted">{{ $siswa->jenis_kelamin }}</small>
                            </td>
                            <td style="vertical-align: middle;">
                                @php
                                    $currentAbsensi = $existingAbsensi->get($siswa->id);
                                    $currentStatus = $currentAbsensi?->status ?? 'Hadir';
                                @endphp
                                <div class="btn-group w-100" role="group">
                                    <input type="radio" class="btn-check" name="absensi[{{ $siswa->id }}]" id="hadir_{{ $siswa->id }}" value="Hadir" {{ $currentStatus == 'Hadir' ? 'checked' : '' }} required>
                                    <label class="btn btn-outline-success" for="hadir_{{ $siswa->id }}">
                                        <i class="bi bi-check-circle"></i> Hadir
                                    </label>

                                    <input type="radio" class="btn-check" name="absensi[{{ $siswa->id }}]" id="izin_{{ $siswa->id }}" value="Izin" {{ $currentStatus == 'Izin' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-info" for="izin_{{ $siswa->id }}">
                                        <i class="bi bi-info-circle"></i> Izin
                                    </label>

                                    <input type="radio" class="btn-check" name="absensi[{{ $siswa->id }}]" id="sakit_{{ $siswa->id }}" value="Sakit" {{ $currentStatus == 'Sakit' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-warning" for="sakit_{{ $siswa->id }}">
                                        <i class="bi bi-exclamation-circle"></i> Sakit
                                    </label>

                                    <input type="radio" class="btn-check" name="absensi[{{ $siswa->id }}]" id="alpha_{{ $siswa->id }}" value="Alpha" {{ $currentStatus == 'Alpha' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-danger" for="alpha_{{ $siswa->id }}">
                                        <i class="bi bi-x-circle"></i> Alpha
                                    </label>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4">
                                <p class="text-muted mb-0">
                                    <i class="bi bi-inbox"></i> Tidak ada siswa di kelas ini
                                </p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($siswas->count() > 0)
            <div class="d-flex gap-2 mt-4 pt-3 border-top flex-wrap">
                <button type="submit" name="action" value="simpan_saja" class="btn btn-primary btn-lg">
                    <i class="bi bi-check-lg"></i> Simpan Absensi
                </button>
                <button type="submit" name="action" value="simpan_dan_kirim" class="btn btn-success btn-lg">
                    <i class="bi bi-whatsapp"></i> Simpan & Kirim ke WA
                </button>
                <button type="reset" class="btn btn-secondary btn-lg">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </button>
            </div>
            @endif
        </form>
    </div>
</div>

<style>
    .btn-group .btn {
        font-size: 13px;
        padding: 8px 12px;
    }
    .btn-group .btn i {
        margin-right: 4px;
    }
    table code {
        background-color: #f0f0f0;
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 12px;
    }

    @media (max-width: 768px) {
        .btn-group .btn {
            font-size: 11px;
            padding: 6px 8px;
        }
        .btn-group {
            gap: 2px !important;
        }
    }
</style>
