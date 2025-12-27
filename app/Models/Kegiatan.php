<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatans';

    protected $fillable = [
        'program_kerja_id',
        'judul',
        'deskripsi',
        'tanggal_kegiatan',
    ];

    public function programKerja()
    {
        return $this->belongsTo(ProgramKerja::class);
    }

    public function media()
    {
        return $this->hasMany(MediaKegiatan::class);
    }
}
