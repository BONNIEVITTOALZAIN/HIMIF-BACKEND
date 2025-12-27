<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuktiPembayaran extends Model
{
    use HasFactory;

    protected $table = 'bukti_pembayarans';

    protected $fillable = [
        'pembayaran_kas_id',
        'file_bukti',
    ];

    public function pembayaranKas()
    {
        return $this->belongsTo(PembayaranKas::class);
    }
}
