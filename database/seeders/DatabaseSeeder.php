<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Mapel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Buat Guru Users
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);

        User::create([
            'name' => 'Siti Nurhayati',
            'email' => 'siti@example.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);

        // Buat Data Guru
        $guru1 = Guru::create([
            'nip' => '1001',
            'nama' => 'Budi Santoso',
            'jenis_kelamin' => 'Laki-laki',
            'alamat' => 'Jl. Merdeka No. 10',
        ]);

        $guru2 = Guru::create([
            'nip' => '1002',
            'nama' => 'Siti Nurhayati',
            'jenis_kelamin' => 'Perempuan',
            'alamat' => 'Jl. Sudirman No. 25',
        ]);

        $guru3 = Guru::create([
            'nip' => '1003',
            'nama' => 'Ahmad Hidayat',
            'jenis_kelamin' => 'Laki-laki',
            'alamat' => 'Jl. Gatot Subroto No. 15',
        ]);

        // Buat Data Kelas
        $kelas1 = Kelas::create([
            'nama_kelas' => 'X-A',
            'guru_id' => $guru1->id,
        ]);

        $kelas2 = Kelas::create([
            'nama_kelas' => 'X-B',
            'guru_id' => $guru2->id,
        ]);

        $kelas3 = Kelas::create([
            'nama_kelas' => 'XI-A',
            'guru_id' => $guru3->id,
        ]);

        // Buat Data Siswa
        $siswas = [
            ['nis' => '001', 'nama' => 'Aldi Pratama', 'jenis_kelamin' => 'Laki-laki', 'alamat' => 'Jl. Ahmad Yani No. 5', 'kelas_id' => $kelas1->id],
            ['nis' => '002', 'nama' => 'Bella Rosiana', 'jenis_kelamin' => 'Perempuan', 'alamat' => 'Jl. Diponegoro No. 8', 'kelas_id' => $kelas1->id],
            ['nis' => '003', 'nama' => 'Cahyo Wijaya', 'jenis_kelamin' => 'Laki-laki', 'alamat' => 'Jl. Imam Bonjol No. 12', 'kelas_id' => $kelas1->id],
            ['nis' => '004', 'nama' => 'Dewi Kusuma', 'jenis_kelamin' => 'Perempuan', 'alamat' => 'Jl. Hasanuddin No. 3', 'kelas_id' => $kelas1->id],
            ['nis' => '005', 'nama' => 'Eka Putri', 'jenis_kelamin' => 'Perempuan', 'alamat' => 'Jl. Gajah Mada No. 20', 'kelas_id' => $kelas1->id],
            
            ['nis' => '006', 'nama' => 'Fajar Syaiful', 'jenis_kelamin' => 'Laki-laki', 'alamat' => 'Jl. Erlangga No. 7', 'kelas_id' => $kelas2->id],
            ['nis' => '007', 'nama' => 'Gina Maharani', 'jenis_kelamin' => 'Perempuan', 'alamat' => 'Jl. Flores No. 11', 'kelas_id' => $kelas2->id],
            ['nis' => '008', 'nama' => 'Hendra Putra', 'jenis_kelamin' => 'Laki-laki', 'alamat' => 'Jl. Lombok No. 6', 'kelas_id' => $kelas2->id],
            ['nis' => '009', 'nama' => 'Indra Gunawan', 'jenis_kelamin' => 'Laki-laki', 'alamat' => 'Jl. Nusa Dua No. 4', 'kelas_id' => $kelas2->id],
            ['nis' => '010', 'nama' => 'Jiya Pratiwi', 'jenis_kelamin' => 'Perempuan', 'alamat' => 'Jl. Pulau Bali No. 9', 'kelas_id' => $kelas2->id],
            
            ['nis' => '011', 'nama' => 'Karina Dewi', 'jenis_kelamin' => 'Perempuan', 'alamat' => 'Jl. Puri No. 2', 'kelas_id' => $kelas3->id],
            ['nis' => '012', 'nama' => 'Lukman Hafiz', 'jenis_kelamin' => 'Laki-laki', 'alamat' => 'Jl. Rajawali No. 14', 'kelas_id' => $kelas3->id],
        ];

        foreach ($siswas as $siswa) {
            Siswa::create($siswa);
        }

        // Buat Data Mata Pelajaran
        Mapel::create([
            'nama_mapel' => 'Matematika',
            'guru_id' => $guru1->id,
        ]);

        Mapel::create([
            'nama_mapel' => 'Bahasa Indonesia',
            'guru_id' => $guru2->id,
        ]);

        Mapel::create([
            'nama_mapel' => 'Bahasa Inggris',
            'guru_id' => $guru3->id,
        ]);

        Mapel::create([
            'nama_mapel' => 'IPA',
            'guru_id' => $guru1->id,
        ]);

        Mapel::create([
            'nama_mapel' => 'IPS',
            'guru_id' => $guru2->id,
        ]);
    }
}
