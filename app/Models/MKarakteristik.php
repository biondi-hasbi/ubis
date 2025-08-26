<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\MKomoditas;
use App\Models\DTransaksi;
use App\Models\MEkspresi;

class MKarakteristik extends Model
{
    protected $table = 'm_karakteristik';
    protected $primaryKey = 'id_karakteristik';
    public $timestamps = false;

    protected $fillable = [
        'id_komoditas',
        'nama_karakteristik',
        'jenis_karakteristik',
        'kode_pengamatan',
        'stage',
        'eng_nama_karateristik', // biarkan mengikuti nama kolom di DB
        'pengelompok',
        'nomor_ppu',
    ];

    protected $casts = [
        'id_karakteristik' => 'integer',
        'id_komoditas'     => 'integer',
        'pengelompok'      => 'integer', // ganti ke 'boolean' jika ingin true/false
    ];

    // 👉 agar $c->ekspresi_list tersedia otomatis di Blade
    protected $appends = ['ekspresi_list'];

    /** ================== RELATIONS ================== */

    // Ke komoditas (many-to-one)
    public function komoditas()
    {
        return $this->belongsTo(MKomoditas::class, 'id_komoditas', 'id_komoditas');
    }

    // Ke transaksi (one-to-many)
    public function transaksis()
    {
        return $this->hasMany(DTransaksi::class, 'id_karakteristik', 'id_karakteristik');
    }

    // ✅ Relasi yang diperlukan controller: nama method harus "ekspresi"
    public function ekspresi()
    {
        return $this->hasMany(MEkspresi::class, 'id_karakteristik', 'id_karakteristik')
            ->orderBy('no_note')   // sesuaikan bila kolom ini tidak ada
            ->orderBy('id_note');  // fallback
    }

    /** ================== ACCESSORS ================== */

    // Untuk dipakai di Blade: $c->ekspresi_list
    public function getEkspresiListAttribute()
    {
        if (!$this->relationLoaded('ekspresi')) {
            $this->load('ekspresi');
        }

        return $this->ekspresi->map(function ($row) {
            return (object) [
                'ekspresi'        => $row->ekspresi,
                'no_note'         => $row->no_note,
                'varietas_contoh' => $row->varietas_contoh,
            ];
        });
    }

    /** ================== SCOPES (opsional) ================== */

    // Filter by komoditas
    public function scopeForKomoditas($q, $idKomoditas)
    {
        if (!$idKomoditas) return $q;
        return $q->where('id_komoditas', $idKomoditas);
    }

    // Pencarian sederhana di beberapa kolom
    public function scopeSearchLike($q, $term)
    {
        $term = trim((string) $term);
        if ($term === '') return $q;

        $like = '%'.strtolower($term).'%';
        return $q->where(function ($qq) use ($like) {
            $qq->whereRaw('LOWER(nama_karakteristik) LIKE ?', [$like])
               ->orWhereRaw('LOWER(COALESCE(jenis_karakteristik,\'\')) LIKE ?', [$like])
               ->orWhereRaw('LOWER(COALESCE(kode_pengamatan,\'\')) LIKE ?', [$like])
               ->orWhereRaw('LOWER(COALESCE(stage,\'\')) LIKE ?', [$like])
               ->orWhereRaw('LOWER(COALESCE(eng_nama_karateristik,\'\')) LIKE ?', [$like]);
        });
    }
}
