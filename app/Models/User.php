<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // Ubah jika nama tabel bukan 'users' atau berada di schema Postgres:
    protected $table = 'users';        // contoh Postgres: 'ppu.users'

    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    // Tabel Anda tidak punya created_at/updated_at
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'nip',
        'email',
        'jabatan',
        'password',
        'last_login',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'last_login' => 'datetime',
        'password'   => 'hashed', // otomatis di-hash saat diset
    ];

    /**
     * Helper: cari user berdasarkan NIP atau Email (opsional untuk proses login).
     */
    public static function findForLogin(string $login): ?self
    {
        $q = static::query();
        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            return $q->whereRaw('LOWER(email)=?', [strtolower($login)])->first();
        }
        return $q->where('nip', $login)->first();
    }
}
