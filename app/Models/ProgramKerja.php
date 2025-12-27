<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramKerja extends Model
{
    use HasFactory;

    protected $table = 'program_kerjas';

    protected $fillable = [
        'divisi_id',
        'nama_program',
        'deskripsi',
        'tanggal_mulai',
        'tanggal_selesai',
        'penanggung_jawab',
        'status',
    ];

    public function divisi()
    {
        return $this->belongsTo(Divisi::class);
    }

    public function kegiatan()
    {
        return $this->hasMany(Kegiatan::class);
    }
}
