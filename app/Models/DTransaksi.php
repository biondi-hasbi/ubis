<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DTransaksi extends Model
{

    protected $table = 'd_transaksi';
    protected $primaryKey = 'id_d_trans';
    public $timestamps = false; // Ubah ke true jika ada kolom created_at & updated_at

    protected $fillable = [
        'id_varietas',
        'id_komoditas',
        'id_karakteristik',
        'keterangan',
        'foto',
        'tgl_input',
        'ekspresi',
        'note',
        'tahun_uji',
    ];

    // Relasi ke varietas
    public function varietas()
    {
        return $this->belongsTo(MVarietas::class, 'id_varietas', 'id_varietas');
    }

    // Relasi ke komoditas
    public function komoditas()
    {
        return $this->belongsTo(MKomoditas::class, 'id_komoditas', 'id_komoditas');
    }

    // Relasi ke karakteristik
    public function karakteristik()
    {
        return $this->belongsTo(MKarakteristik::class, 'id_karakteristik', 'id_karakteristik');
    }
}
