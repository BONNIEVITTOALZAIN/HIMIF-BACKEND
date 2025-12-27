<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    use HasFactory;

    protected $table = 'berita';

    protected $fillable = [
        'user_id',
        'judul',
        'slug',
        'isi',
        'kategori',
        'status',
        'tanggal_publikasi',
    ];

    public function penulis()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
