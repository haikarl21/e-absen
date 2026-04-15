<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Absensi {{ $kelas->nama_kelas }} - {{ \Carbon\Carbon::parse($tanggal_mulai)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($tanggal_akhir)->format('d/m/Y') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: white;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #667eea;
        }
        .header h1 {
            color: #333;
            margin: 10px 0;
            font-size: 24px;
        }
        .header p {
            color: #666;
            margin: 5px 0;
            font-size: 14px;
        }
        .info-table {
            margin-bottom: 20px;
            width: 100%;
        }
        .info-table td {
            padding: 5px 10px;
            font-size: 13px;
        }
        .info-table .label {
            font-weight: bold;
            width: 150px;
            color: #333;
        }
        table.absensi {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table.absensi th {
            background-color: #667eea;
            color: white;
            padding: 12px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
        }
        table.absensi td {
            padding: 10px 12px;
            border: 1px solid #ddd;
            font-size: 12px;
        }
        table.absensi tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        table.absensi tr:hover {
            background-color: #efefef;
        }
        .status-hadir {
            background-color: #d4edda;
            color: #155724;
            padding: 4px 8px;
            border-radius: 3px;
            font-weight: 600;
        }
        .status-izin {
            background-color: #d1ecf1;
            color: #0c5460;
            padding: 4px 8px;
            border-radius: 3px;
            font-weight: 600;
        }
        .status-sakit {
            background-color: #fff3cd;
            color: #856404;
            padding: 4px 8px;
            border-radius: 3px;
            font-weight: 600;
        }
        .status-alpha {
            background-color: #f8d7da;
            color: #721c24;
            padding: 4px 8px;
            border-radius: 3px;
            font-weight: 600;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 11px;
            color: #999;
        }
        .student-header {
            background-color: #e8eaf6;
            padding: 10px 12px;
            font-weight: 600;
            color: #333;
            margin-top: 15px;
            border-left: 4px solid #667eea;
        }
        .print-button {
            text-align: center;
            margin-bottom: 20px;
        }
        @media print {
            .print-button {
                display: none;
            }
            body {
                background-color: white;
            }
        }
    </style>
</head>
<body>
    <div class="container" style="margin: 20px auto; max-width: 900px;">
        <div class="print-button">
            <button onclick="window.print()" class="btn btn-primary">
                <i class="bi bi-printer"></i> Cetak / Simpan sebagai PDF
            </button>
        </div>

        <!-- Header -->
        <div class="header">
            <h1>📋 Laporan Absensi Siswa</h1>
            <p>{{ $kelas->nama_kelas }}</p>
        </div>

        <!-- Info -->
        <table class="info-table">
            <tr>
                <td class="label">Kelas</td>
                <td>: {{ $kelas->nama_kelas }}</td>
            </tr>
            @if($kelas->guru)
            <tr>
                <td class="label">Wali Kelas</td>
                <td>: {{ $kelas->guru->nama }}</td>
            </tr>
            @endif
            <tr>
                <td class="label">Periode Laporan</td>
                <td>: {{ \Carbon\Carbon::parse($tanggal_mulai)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($tanggal_akhir)->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Cetak</td>
                <td>: {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</td>
            </tr>
        </table>

        <!-- Data Absensi -->
        @forelse($siswasAbsensi as $siswaData)
            <div class="student-header">
                NIS: {{ $siswaData['siswa']->nis }} | Nama: {{ $siswaData['siswa']->nama }}
            </div>
            <table class="absensi">
                <thead>
                    <tr>
                        <th style="width: 20%;">Tanggal</th>
                        <th style="width: 15%;">Hari</th>
                        <th style="width: 30%;">Status</th>
                        <th style="width: 35%;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $currentDate = \Carbon\Carbon::parse($tanggal_mulai);
                        $endDate = \Carbon\Carbon::parse($tanggal_akhir);
                        $totalHadir = 0;
                        $totalIzin = 0;
                        $totalSakit = 0;
                        $totalAlpha = 0;
                    @endphp
                    
                    @while($currentDate <= $endDate)
                        @php
                            $tanggal = $currentDate->toDateString();
                            $status = $siswaData['data'][$tanggal] ?? '-';
                            
                            if ($status == 'Hadir') $totalHadir++;
                            elseif ($status == 'Izin') $totalIzin++;
                            elseif ($status == 'Sakit') $totalSakit++;
                            elseif ($status == 'Alpha') $totalAlpha++;
                        @endphp
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}</td>
                            <td>
                                @php
                                    $hari = [
                                        'Monday' => 'Senin',
                                        'Tuesday' => 'Selasa',
                                        'Wednesday' => 'Rabu',
                                        'Thursday' => 'Kamis',
                                        'Friday' => 'Jumat',
                                        'Saturday' => 'Sabtu',
                                        'Sunday' => 'Minggu'
                                    ];
                                    $hariIndonesia = $hari[\Carbon\Carbon::parse($tanggal)->format('l')] ?? '-';
                                @endphp
                                {{ $hariIndonesia }}
                            </td>
                            <td>
                                @php
                                    $statusClass = match($status) {
                                        'Hadir' => 'status-hadir',
                                        'Izin' => 'status-izin',
                                        'Sakit' => 'status-sakit',
                                        'Alpha' => 'status-alpha',
                                        default => ''
                                    };
                                @endphp
                                <span class="{{ $statusClass }}">{{ $status }}</span>
                            </td>
                            <td>-</td>
                        </tr>
                        @php $currentDate->addDay(); @endphp
                    @endwhile
                </tbody>
            </table>

            <!-- Summary -->
            <table class="absensi" style="margin-bottom: 30px;">
                <thead>
                    <tr>
                        <th>Rekapitulasi</th>
                        <th>Hadir</th>
                        <th>Izin</th>
                        <th>Sakit</th>
                        <th>Alpha</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="font-weight: 600;">Total</td>
                        <td><span class="status-hadir">{{ $totalHadir }}</span></td>
                        <td><span class="status-izin">{{ $totalIzin }}</span></td>
                        <td><span class="status-sakit">{{ $totalSakit }}</span></td>
                        <td><span class="status-alpha">{{ $totalAlpha }}</span></td>
                    </tr>
                </tbody>
            </table>
        @empty
            <div class="alert alert-info">
                <i class="bi bi-inbox"></i> Tidak ada data absensi untuk periode yang dipilih.
            </div>
        @endforelse

        <!-- Footer -->
        <div class="footer">
            <p>Laporan ini dicetak dari Sistem Informasi Absensi Siswa</p>
            <p>© {{ \Carbon\Carbon::now()->year }} - Sekolah Anda</p>
        </div>
    </div>

    <script>
        // Auto print setelah halaman load (optional)
        // window.onload = function() {
        //     window.print();
        // };
    </script>
</body>
</html>
