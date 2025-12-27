<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PembayaranKas extends Model
{
    use HasFactory;

    protected $table = 'pembayaran_kas';

    protected $fillable = [
        'anggota_id',
        'periode',
        'jumlah',
        'metode_pembayaran',
        'status',
    ];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function bukti()
    {
        return $this->hasOne(BuktiPembayaran::class);
    }

    public function verifikasi()
    {
        return $this->hasOne(VerifikasiKas::class);
    }
}
