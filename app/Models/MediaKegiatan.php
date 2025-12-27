<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MediaKegiatan extends Model
{
     use HasFactory;

    protected $table = 'media_kegiatans';

    protected $fillable = [
        'kegiatan_id',
        'file',
        'tipe',
    ];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }
}
