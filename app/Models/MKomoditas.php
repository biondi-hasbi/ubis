<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MKomoditas extends Model
{
    protected $table = 'm_komoditas';
    protected $primaryKey = 'id_komoditas';
    public $timestamps = false;

    protected $fillable = [
        'nama_komoditas',
        'ppu',
        'botanical_name',
        'english_name',
        'no_pvt',
        'tanggal',
        'adendum_baru'
    ];

    // Relasi ke transaksi
    public function transaksis()
    {
        return $this->hasMany(DTransaksi::class, 'id_komoditas', 'id_komoditas');
    }

    // Relasi ke karakteristik
    public function karakteristiks()
    {
        return $this->hasMany(MKarakteristik::class, 'id_komoditas', 'id_komoditas');
    }
}
