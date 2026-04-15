<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    protected $table = 'gurus';

    protected $fillable = [
        'nip',
        'nama',
        'jenis_kelamin',
        'alamat',
    ];

    // Relasi dengan Kelas (Wali Kelas)
    public function kelas()
    {
        return $this->hasMany(Kelas::class);
    }

    // Relasi dengan Mapel
    public function mapels()
    {
        return $this->hasMany(Mapel::class);
    }

    // Relasi dengan Absensi
    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }
}
