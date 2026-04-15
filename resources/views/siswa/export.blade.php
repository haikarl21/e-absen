<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #222;
        }
        h2 {
            margin: 0 0 6px;
        }
        .meta {
            margin-bottom: 14px;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #999;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background: #d9e2f3;
            font-weight: bold;
        }
        tr:nth-child(even) td {
            background: #f8f9fb;
        }
    </style>
</head>
<body>
    <h2>Data Siswa</h2>
    <div class="meta">
        @if($q)
            Pencarian: {{ $q }}<br>
        @endif
        @if($kelas_id)
            Kelas ID: {{ $kelas_id }}<br>
        @endif
        Tanggal Export: {{ now()->format('d/m/Y H:i:s') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Kelas</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @forelse($siswas as $siswa)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $siswa->nis }}</td>
                    <td>{{ $siswa->nama }}</td>
                    <td>{{ $siswa->jenis_kelamin }}</td>
                    <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                    <td>{{ $siswa->alamat }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Tidak ada data siswa</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>