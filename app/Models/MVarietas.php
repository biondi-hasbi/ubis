<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MVarietas extends Model
{
    protected $table = 'm_varietas';
    protected $primaryKey = 'id_varietas';
    public $timestamps = false;      // set true kalau tabel punya created_at/updated_at
    public $incrementing = true;     // ubah jika PK bukan auto-increment (mis. UUID)

    protected $fillable = [
        'nama_varietas',
        'id_stat_varietas',
        'id_komoditas',
        'no_sertifikat',
        'pemilik_varietas',
    ];

    // --- Relasi ---

    // Status varietas (m_status_varietas)
    public function statusVarietas()
    {
        return $this->belongsTo(MStatusVarietas::class, 'id_stat_varietas', 'id_stat_varietas');
    }

    // Komoditas (m_komoditas)
    public function komoditas()
    {
        return $this->belongsTo(MKomoditas::class, 'id_komoditas', 'id_komoditas');
    }

    // Transaksi (d_transaksi) — INI yang dipakai di withCount([... 'transaksi' ...])
    public function transaksi()
    {
        return $this->hasMany(DTransaksi::class, 'id_varietas', 'id_varietas');
    }

    // --- Scope bantu (opsional) ---

    // Hanya varietas yang sudah punya data di d_transaksi
    public function scopeOnlyHasData($q)
    {
        return $q->whereExists(function ($sub) {
            $sub->selectRaw(1)
                ->from('d_transaksi as dt')
                ->whereColumn('dt.id_varietas', "{$this->table}.id_varietas");
        });
    }

    // Cari by nama (case-insensitive)
    public function scopeSearchNama($q, ?string $term)
    {
        if (!trim((string)$term)) return $q;
        return $q->whereRaw('LOWER(nama_varietas) LIKE ?', ['%'.strtolower($term).'%']);
    }

    // ... kode lain di atas

public function statusRef()
{
    // FK: m_varietas.id_stat_varietas -> m_status_varietas.id_stat_varietas
    return $this->belongsTo(\App\Models\MStatusVarietas::class, 'id_stat_varietas', 'id_stat_varietas');
}

}
