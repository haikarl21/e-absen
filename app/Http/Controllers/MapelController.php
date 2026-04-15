<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use App\Models\Guru;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    // Tampilkan daftar mapel
    public function index()
    {
        $mapels = Mapel::with('guru')->get();
        return view('mapel.index', compact('mapels'));
    }

    // Tampilkan form tambah mapel
    public function create()
    {
        $gurus = Guru::all();
        return view('mapel.create', compact('gurus'));
    }

    // Simpan mapel baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_mapel' => 'required',
            'guru_id' => 'required|exists:gurus,id',
        ]);

        Mapel::create($request->all());

        return redirect()->route('mapel.index')->with('success', 'Mata Pelajaran berhasil ditambahkan');
    }

    // Tampilkan form edit mapel
    public function edit(Mapel $mapel)
    {
        $gurus = Guru::all();
        return view('mapel.edit', compact('mapel', 'gurus'));
    }

    // Update mapel
    public function update(Request $request, Mapel $mapel)
    {
        $request->validate([
            'nama_mapel' => 'required',
            'guru_id' => 'required|exists:gurus,id',
        ]);

        $mapel->update($request->all());

        return redirect()->route('mapel.index')->with('success', 'Mata Pelajaran berhasil diupdate');
    }

    // Hapus mapel
    public function destroy(Mapel $mapel)
    {
        $mapel->delete();
        return redirect()->route('mapel.index')->with('success', 'Mata Pelajaran berhasil dihapus');
    }
}
