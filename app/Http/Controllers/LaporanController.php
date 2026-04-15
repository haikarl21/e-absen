<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanController extends Controller
{
    // Tampilkan rekap absensi
    public function rekapAbsensi()
    {
        $kelas = Kelas::all();
        return view('laporan.rekap-absensi', compact('kelas'));
    }

    // Generate rekap absensi per siswa
    public function rekapPerSiswa(Request $request)
    {
        $query = Absensi::with('siswa', 'kelas')
            ->selectRaw('siswa_id, status, COUNT(*) as total')
            ->groupBy('siswa_id', 'status');

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->input('kelas_id'));
        }

        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', $request->input('bulan'));
        }

        $rekap = $query->get()->groupBy('siswa_id');

        return view('laporan.rekap-per-siswa', compact('rekap'));
    }

    // Generate rekap absensi per kelas
    public function rekapPerKelas(Request $request)
    {
        $kelasQuery = Kelas::with('siswas');

        if ($request->filled('kelas_id')) {
            $kelasQuery->where('id', $request->input('kelas_id'));
        }

        $kelas = $kelasQuery->get();

        $rekapKelas = [];
        foreach ($kelas as $k) {
            $query = Absensi::where('kelas_id', $k->id);

            if ($request->filled('bulan')) {
                $query->whereMonth('tanggal', $request->input('bulan'));
            }

            $absensis = $query->get();

            $rekapKelas[$k->id] = [
                'nama_kelas' => $k->nama_kelas,
                'total_siswa' => $k->siswas->count(),
                'hadir' => $absensis->where('status', 'Hadir')->count(),
                'izin' => $absensis->where('status', 'Izin')->count(),
                'sakit' => $absensis->where('status', 'Sakit')->count(),
                'alpha' => $absensis->where('status', 'Alpha')->count(),
            ];
        }

        return view('laporan.rekap-per-kelas', compact('rekapKelas'));
    }

    // Tampilkan form laporan
    public function laporanAbsensi()
    {
        $kelas = Kelas::all();
        $siswas = Siswa::all();
        return view('laporan.laporan-absensi', compact('kelas', 'siswas'));
    }

    // Generate laporan dengan filter
    public function generateLaporan(Request $request)
    {
        $query = Absensi::with('siswa', 'kelas', 'guru');

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->input('kelas_id'));
        }

        if ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->input('siswa_id'));
        }

        if ($request->filled('dari_tanggal')) {
            $query->whereDate('tanggal', '>=', $request->input('dari_tanggal'));
        }

        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('tanggal', '<=', $request->input('sampai_tanggal'));
        }

        $laporan = $query->get();

        return view('laporan.laporan-result', compact('laporan'));
    }
}
