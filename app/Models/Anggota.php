<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggotas';

    protected $fillable = [
        'user_id',
        'angkatan',
        'program_studi',
        'status_anggota',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pembayaranKas()
    {
        return $this->hasMany(PembayaranKas::class);
    }
}
