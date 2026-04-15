@extends('layouts.app')

@section('title', 'Kirim Notifikasi ke Wali Kelas')
@section('page-title', 'Kirim Notifikasi')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="bi bi-chat-dots"></i> Kirim Notifikasi ke Wali Kelas
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info mb-4">
                    <i class="bi bi-info-circle"></i>
                    <strong>Informasi:</strong> Kirim laporan absensi {{ $kelas->nama_kelas }} ke wali kelas melalui WhatsApp atau metode lain.
                </div>

                <div class="mb-4">
                    <h6>
                        <i class="bi bi-door-closed"></i> {{ $kelas->nama_kelas }}
                        @if($kelas->guru)
                            <br>
                            <small class="text-muted">Wali Kelas: <strong>{{ $kelas->guru->nama }}</strong></small>
                        @endif
                    </h6>
                    <small class="text-muted">Tanggal: <strong>{{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}</strong></small>
                </div>

                <div class="table-responsive mb-4">
                    <table class="table table-sm table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($absensis as $index => $absensi)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $absensi->siswa->nama }}</td>
                                <td>
                                    @php
                                        $statusClass = match($absensi->status) {
                                            'Hadir' => 'success',
                                            'Izin' => 'info',
                                            'Sakit' => 'warning',
                                            'Alpha' => 'danger',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $statusClass }}">{{ $absensi->status }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-success btn-lg" onclick="kirimWhatsApp()">
                        <i class="bi bi-whatsapp"></i> Kirim via WhatsApp
                    </button>
                    <button type="button" class="btn btn-info btn-lg" onclick="copyMessage()">
                        <i class="bi bi-files"></i> Copy Pesan
                    </button>
                    <a href="{{ route('absensi.index') }}" class="btn btn-secondary btn-lg">
                        <i class="bi bi-x-lg"></i> Batal
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden textarea untuk copy -->
<textarea id="messageText" style="display: none;"></textarea>

@section('script')
<script>
function generateMessage() {
    const kelas = "{{ $kelas->nama_kelas }}";
    const tanggal = "{{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}";
    
    const absensis = @json($absensis);
    
    let message = "📋 *Laporan Absensi Siswa*\n\n";
    message += "Kelas: *" + kelas + "*\n";
    message += "Tanggal: *" + tanggal + "*\n";
    message += "================\n\n";
    
    absensis.forEach((item, index) => {
        const emoji = {
            'Hadir': '✅',
            'Izin': 'ℹ️',
            'Sakit': '🤒',
            'Alpha': '❌'
        }[item.status] || '❓';
        
        message += emoji + " " + item.siswa.nama + ": " + item.status + "\n";
    });
    
    message += "\n================\n";
    message += "Dikirim dari Sistem Absensi\n";
    message += new Date().toLocaleString('id-ID');
    
    return message;
}

function kirimWhatsApp() {
    const message = generateMessage();
    const encodedMessage = encodeURIComponent(message);
    
    @if($kelas->guru && $kelas->guru->phone)
        const phone = "{{ str_replace(['+', '-', ' '], '', $kelas->guru->phone) }}";
        window.open(`https://wa.me/${phone}?text=${encodedMessage}`, '_blank');
    @else
        // Jika tidak ada nomor, buka tanpa nomor tujuan (user bisa pilih)
        window.open(`https://wa.me/?text=${encodedMessage}`, '_blank');
    @endif
}

function copyMessage() {
    const message = generateMessage();
    const textarea = document.getElementById('messageText');
    textarea.value = message;
    textarea.select();
    
    try {
        document.execCommand('copy');
        alert('Pesan berhasil dicopy ke clipboard!');
    } catch (err) {
        alert('Gagal mengcopy pesan');
    }
}
</script>
@endsection
@endsection
