<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    // Tampilkan daftar siswa
    public function index(Request $request)
    {
        $kelas_id = $request->input('kelas_id');
        $kelas = Kelas::all();
        
        // Query dengan filter kelas
        $query = Siswa::with('kelas');
        
        if ($kelas_id) {
            $query->where('kelas_id', $kelas_id);
        }
        
        $siswas = $query->paginate(15);
        
        return view('siswa.index', compact('siswas', 'kelas', 'kelas_id'));
    }

    // Tampilkan form tambah siswa
    public function create()
    {
        $kelas = Kelas::all();
        return view('siswa.create', compact('kelas'));
    }

    // Simpan siswa baru
    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:siswas',
            'nama' => 'required',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'alamat' => 'required',
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        Siswa::create($request->all());

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil ditambahkan');
    }

    // Tampilkan detail siswa
    public function show(Siswa $siswa)
    {
        return view('siswa.show', compact('siswa'));
    }

    // Tampilkan form edit siswa
    public function edit(Siswa $siswa)
    {
        $kelas = Kelas::all();
        return view('siswa.edit', compact('siswa', 'kelas'));
    }

    // Update siswa
    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nis' => 'required|unique:siswas,nis,' . $siswa->id,
            'nama' => 'required',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'alamat' => 'required',
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        $siswa->update($request->all());

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil diupdate');
    }

    // Hapus siswa
    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil dihapus');
    }

    // Pencarian siswa
    public function search(Request $request)
    {
        $q = $request->input('q');
        $kelas_id = $request->input('kelas_id');
        $kelas = Kelas::all();
        
        $query = Siswa::with('kelas');
        
        if ($q) {
            $query->where(function($builder) use ($q) {
                $builder->where('nama', 'like', '%' . $q . '%')
                    ->orWhere('nis', 'like', '%' . $q . '%');
            });
        }
        
        if ($kelas_id) {
            $query->where('kelas_id', $kelas_id);
        }
        
        $siswas = $query->paginate(15);
        
        return view('siswa.index', compact('siswas', 'kelas', 'kelas_id', 'q'));
    }

            // Download data siswa dalam format tabel Excel
            public function export(Request $request)
            {
                $q = $request->input('q');
                $kelas_id = $request->input('kelas_id');

                $query = Siswa::with('kelas')
                    ->orderBy('nama');

                if ($q) {
                    $query->where(function ($builder) use ($q) {
                        $builder->where('nama', 'like', '%' . $q . '%')
                            ->orWhere('nis', 'like', '%' . $q . '%');
                    });
                }

                if ($kelas_id) {
                    $query->where('kelas_id', $kelas_id);
                }

                $siswas = $query->get();
                $filename = 'data_siswa_' . now()->format('Ymd_His') . '.xls';

                return response()->view('siswa.export', compact('siswas', 'q', 'kelas_id'), 200, [
                    'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
                    'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                    'Pragma' => 'no-cache',
                    'Cache-Control' => 'max-age=0',
                ]);
            }
}
