<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    // Tampilkan daftar guru
    public function index(Request $request)
    {
        $query = $request->input('q');
        $gurus = Guru::query()
            ->when($query, function ($q) use ($query) {
                return $q->where('nama', 'like', '%' . $query . '%')
                    ->orWhere('nip', 'like', '%' . $query . '%');
            })
            ->paginate(15);
        
        return view('guru.index', compact('gurus', 'query'));
    }

    // Pencarian guru
    public function search(Request $request)
    {
        $query = $request->input('q');
        $gurus = Guru::query()
            ->when($query, function ($q) use ($query) {
                return $q->where('nama', 'like', '%' . $query . '%')
                    ->orWhere('nip', 'like', '%' . $query . '%');
            })
            ->paginate(15);
        
        return view('guru.index', compact('gurus', 'query'));
    }

            // Download data guru dalam format tabel Excel
            public function export(Request $request)
            {
                $query = $request->input('q');

                $gurusQuery = Guru::query()
                    ->orderBy('nama');

                if ($query) {
                    $gurusQuery->where(function ($builder) use ($query) {
                        $builder->where('nama', 'like', '%' . $query . '%')
                            ->orWhere('nip', 'like', '%' . $query . '%');
                    });
                }

                $gurus = $gurusQuery->get();
                $filename = 'data_guru_' . now()->format('Ymd_His') . '.xls';

                return response()->view('guru.export', compact('gurus', 'query'), 200, [
                    'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
                    'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                    'Pragma' => 'no-cache',
                    'Cache-Control' => 'max-age=0',
                ]);
            }

    // Tampilkan form tambah guru
    public function create()
    {
        return view('guru.create');
    }

    // Simpan guru baru
    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|unique:gurus',
            'nama' => 'required',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'alamat' => 'required',
        ]);

        Guru::create($request->all());

        return redirect()->route('guru.index')->with('success', 'Guru berhasil ditambahkan');
    }

    // Tampilkan detail guru
    public function show(Guru $guru)
    {
        return view('guru.show', compact('guru'));
    }

    // Tampilkan form edit guru
    public function edit(Guru $guru)
    {
        return view('guru.edit', compact('guru'));
    }

    // Update guru
    public function update(Request $request, Guru $guru)
    {
        $request->validate([
            'nip' => 'required|unique:gurus,nip,' . $guru->id,
            'nama' => 'required',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'alamat' => 'required',
        ]);

        $guru->update($request->all());

        return redirect()->route('guru.index')->with('success', 'Guru berhasil diupdate');
    }

    // Hapus guru
    public function destroy(Guru $guru)
    {
        $guru->delete();
        return redirect()->route('guru.index')->with('success', 'Guru berhasil dihapus');
    }
}
