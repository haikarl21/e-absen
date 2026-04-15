<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru</title>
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
    <h2>Data Guru</h2>
    <div class="meta">
        @if($query)
            Pencarian: {{ $query }}<br>
        @endif
        Tanggal Export: {{ now()->format('d/m/Y H:i:s') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIP</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @forelse($gurus as $guru)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $guru->nip }}</td>
                    <td>{{ $guru->nama }}</td>
                    <td>{{ $guru->jenis_kelamin }}</td>
                    <td>{{ $guru->alamat }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Tidak ada data guru</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>