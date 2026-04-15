<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Absensi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();
        $totalGuru = Guru::count();
        $totalKelas = Kelas::count();
        
        // Absensi hari ini
        $absensiHariIni = Absensi::whereDate('tanggal', Carbon::today())->count();
        
        // Statistik kehadiran bulan ini
        $hariIni = Carbon::today();
        $absensiHariIniBulan = Absensi::whereMonth('tanggal', $hariIni->month)
            ->whereYear('tanggal', $hariIni->year)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->get();

        return view('dashboard.index', [
            'totalSiswa' => $totalSiswa,
            'totalGuru' => $totalGuru,
            'totalKelas' => $totalKelas,
            'absensiHariIni' => $absensiHariIni,
            'statistikKehadiran' => $absensiHariIniBulan,
        ]);
    }
}
