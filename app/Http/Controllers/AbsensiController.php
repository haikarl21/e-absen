<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    // Tampilkan form input absensi
    public function create()
    {
        $kelas = Kelas::all();
        $guru = Auth::user();
        
        return view('absensi.create', compact('kelas', 'guru'));
    }

    // Dapatkan siswa berdasarkan kelas dan tanggal
    public function getSiswaByKelas(Request $request)
    {
        $kelas_id = $request->input('kelas_id');
        $tanggal = $request->input('tanggal');
        
        $siswas = Siswa::where('kelas_id', $kelas_id)->get();
        $existingAbsensi = Absensi::where('kelas_id', $kelas_id)
            ->where('tanggal', $tanggal)
            ->get()
            ->keyBy('siswa_id');

        return view('absensi.list-siswa', compact('siswas', 'existingAbsensi', 'kelas_id', 'tanggal'));
    }

    // Simpan data absensi
    public function store(Request $request)
    {
        $kelas_id = $request->input('kelas_id');
        $tanggal = $request->input('tanggal');
        $guru_id = Auth::user()->id;
        $absensis = $request->input('absensi', []);
        $action = $request->input('action', 'simpan_saja');

        foreach ($absensis as $siswa_id => $status) {
            Absensi::updateOrCreate(
                [
                    'siswa_id' => $siswa_id,
                    'tanggal' => $tanggal,
                ],
                [
                    'kelas_id' => $kelas_id,
                    'status' => $status,
                    'guru_id' => $guru_id,
                ]
            );
        }

        if ($action == 'simpan_dan_kirim') {
            return redirect()->route('absensi.notifikasi', [
                'kelas_id' => $kelas_id,
                'tanggal' => $tanggal
            ])->with('success', 'Absensi berhasil disimpan. Siap untuk dikirim ke WA.');
        }

        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil disimpan');
    }

    // Tampilkan halaman notifikasi ke wali kelas
    public function showNotifikasi(Request $request)
    {
        $kelas_id = $request->input('kelas_id');
        $tanggal = $request->input('tanggal');
        
        $kelas = Kelas::findOrFail($kelas_id);
        $absensis = Absensi::where('kelas_id', $kelas_id)
            ->where('tanggal', $tanggal)
            ->with('siswa')
            ->get();

        return view('absensi.notifikasi', compact('kelas', 'absensis', 'tanggal'));
    }

    // Tampilkan halaman export PDF
    public function showExportForm()
    {
        $kelas = Kelas::all();
        return view('absensi.export', compact('kelas'));
    }

    // Export data absensi ke PDF
    public function exportPdf(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        $kelas_id = $request->input('kelas_id');
        $tanggal_mulai = $request->input('tanggal_mulai');
        $tanggal_akhir = $request->input('tanggal_akhir');

        $kelas = Kelas::findOrFail($kelas_id);
        
        $absensis = Absensi::where('kelas_id', $kelas_id)
            ->whereBetween('tanggal', [$tanggal_mulai, $tanggal_akhir])
            ->with(['siswa', 'guru'])
            ->orderBy('tanggal')
            ->orderBy('siswa_id')
            ->get();

        // Group by siswa
        $siswasAbsensi = [];
        foreach ($absensis as $absensi) {
            if (!isset($siswasAbsensi[$absensi->siswa_id])) {
                $siswasAbsensi[$absensi->siswa_id] = [
                    'siswa' => $absensi->siswa,
                    'data' => []
                ];
            }
            $siswasAbsensi[$absensi->siswa_id]['data'][$absensi->tanggal] = $absensi->status;
        }

        return view('absensi.pdf-export', compact('kelas', 'siswasAbsensi', 'tanggal_mulai', 'tanggal_akhir'));
    }

    // Tampilkan daftar absensi
    public function index()
    {
        $absensis = Absensi::with(['siswa', 'kelas', 'guru'])->get();
        return view('absensi.index', compact('absensis'));
    }

    // Tampilkan form edit absensi
    public function edit(Absensi $absensi)
    {
        return view('absensi.edit', compact('absensi'));
    }

    // Update absensi
    public function update(Request $request, Absensi $absensi)
    {
        $request->validate([
            'status' => 'required|in:Hadir,Izin,Sakit,Alpha',
            'keterangan' => 'nullable',
        ]);

        $absensi->update($request->all());

        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil diupdate');
    }

    // Hapus absensi
    public function destroy(Absensi $absensi)
    {
        $absensi->delete();
        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil dihapus');
    }

    // Filter absensi berdasarkan tanggal atau kelas
    public function filter(Request $request)
    {
        $query = Absensi::with(['siswa', 'kelas', 'guru']);

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->input('kelas_id'));
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->input('tanggal'));
        }

        $absensis = $query->get();

        return view('absensi.index', compact('absensis'));
    }
}
