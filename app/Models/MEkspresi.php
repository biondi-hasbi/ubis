<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MEkspresi extends Model
{
    protected $table = 'm_ekspresi';
    protected $primaryKey = 'id_note';
    public $timestamps = false;

    // Jika id_note auto-increment integer: biarkan default (incrementing=true, keyType='int')
    // Jika BUKAN auto-increment / pakai UUID: uncomment 2 baris di bawah
    // public $incrementing = false;
    // protected $keyType = 'string';

    protected $fillable = [
        'no_note',
        'ekspresi',
        'id_karakteristik',
        'eng_ekspresi',
        'varietas_contoh',
        'inbrida_contoh',
    ];

    protected $casts = [
        'id_note'          => 'integer',
        'id_karakteristik' => 'integer',
    ];

    public function karakteristik()
    {
        return $this->belongsTo(MKarakteristik::class, 'id_karakteristik', 'id_karakteristik');
    }

    /* ===== Helper Scopes untuk controller/index ===== */

    // Filter berdasarkan komoditas melalui relasi karakteristik
    public function scopeForKomoditas($q, $idKomoditas)
    {
        if (!$idKomoditas) return $q;
        return $q->whereHas('karakteristik', function ($qq) use ($idKomoditas) {
            $qq->where('id_komoditas', $idKomoditas);
        });
    }

    // Filter berdasarkan karakteristik langsung
    public function scopeForKarakteristik($q, $idKarakteristik)
    {
        if (!$idKarakteristik) return $q;
        return $q->where('id_karakteristik', $idKarakteristik);
    }

    // Pencarian fulltext sederhana di beberapa kolom
    public function scopeSearchLike($q, $term)
    {
        $term = trim((string) $term);
        if ($term === '') return $q;

        $like = '%'.strtolower($term).'%';
        return $q->where(function ($qq) use ($like) {
            $qq->whereRaw('LOWER(COALESCE(no_note, \'\')) LIKE ?', [$like])
               ->orWhereRaw('LOWER(COALESCE(ekspresi, \'\')) LIKE ?', [$like])
               ->orWhereRaw('LOWER(COALESCE(eng_ekspresi, \'\')) LIKE ?', [$like])
               ->orWhereRaw('LOWER(COALESCE(varietas_contoh, \'\')) LIKE ?', [$like])
               ->orWhereRaw('LOWER(COALESCE(inbrida_contoh, \'\')) LIKE ?', [$like]);
        });
    }
}
