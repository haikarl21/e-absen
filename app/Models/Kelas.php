<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';
    protected $guarded = [];
    public $timestamps = true;

    protected $fillable = [
        'nama_kelas',
        'guru_id',
    ];

    // Relasi dengan Guru (Wali Kelas)
    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    // Relasi dengan Siswa
    public function siswas()
    {
        return $this->hasMany(Siswa::class);
    }

    // Relasi dengan Absensi
    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }
}
