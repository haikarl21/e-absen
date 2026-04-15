<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Guru;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    // Tampilkan daftar kelas
    public function index()
    {
        $kelas = Kelas::with('guru')->paginate(10);
        return view('kelas.index', compact('kelas'));
    }

    // Download data kelas dalam format tabel Excel
    public function export()
    {
        $kelas = Kelas::with('guru')
            ->orderBy('nama_kelas')
            ->get();
        $filename = 'data_kelas_' . now()->format('Ymd_His') . '.xls';

        return response()->view('kelas.export', compact('kelas'), 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    // Tampilkan form tambah kelas
    public function create()
    {
        $gurus = Guru::all();
        return view('kelas.create', compact('gurus'));
    }

    // Simpan kelas baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|unique:kelas',
            'guru_id' => 'nullable|exists:gurus,id',
        ]);

        Kelas::create($request->all());

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil ditambahkan');
    }

    // Tampilkan form edit kelas
    public function edit(Kelas $kela)
    {
        $gurus = Guru::all();
        return view('kelas.edit', compact('kela', 'gurus'));
    }

    // Update kelas
    public function update(Request $request, Kelas $kela)
    {
        $request->validate([
            'nama_kelas' => 'required|unique:kelas,nama_kelas,' . $kela->id,
            'guru_id' => 'nullable|exists:gurus,id',
        ]);

        $kela->update($request->all());

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil diupdate');
    }

    // Hapus kelas
    public function destroy(Kelas $kela)
    {
        $kela->delete();
        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil dihapus');
    }
}
