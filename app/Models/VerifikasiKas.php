<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VerifikasiKas extends Model
{
    use HasFactory;

    protected $table = 'verifikasi_kas';

    protected $fillable = [
        'pembayaran_kas_id',
        'diverifikasi_oleh',
        'status',
        'catatan',
        'tanggal_verifikasi',
    ];

    public function pembayaranKas()
    {
        return $this->belongsTo(PembayaranKas::class);
    }

    public function bendahara()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }
}
