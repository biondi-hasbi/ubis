<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembayaranPVT extends Model
{
    protected $table = 'pembayaran_pvts';

    protected $fillable = [
        'no_sertifikat',
        'pembayaran_ke',
        'tgl_bayar',
        'nominal',
        'bukti_bayar',
    ];
}
