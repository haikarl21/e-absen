<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    use HasFactory;

    protected $table = 'mapels';

    protected $fillable = [
        'nama_mapel',
        'guru_id',
    ];

    // Relasi dengan Guru
    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }
}
