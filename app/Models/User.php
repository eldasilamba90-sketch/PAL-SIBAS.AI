<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'id_user';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'nama_lengkap',
        'email',
        'password',
        'no_hp',
        'role',
    ];

    protected $hidden = [
        'password',
    ];

    protected $appends = [
        'name',
        'foto_url',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Accessor untuk properti 'name' (kompatibilitas Laravel Auth).
     */
    public function getNameAttribute(): string
    {
        return $this->nama_lengkap ?? 'Administrator';
    }

    /**
     * Mutator untuk properti 'name'.
     */
    public function setNameAttribute($value): void
    {
        $this->attributes['nama_lengkap'] = $value;
    }

    /**
     * Accessor untuk foto profil admin / user
     */
    public function getFotoUrlAttribute(): ?string
    {
        $admin = $this->admin;
        if ($admin && !empty($admin->foto)) {
            if (str_starts_with($admin->foto, 'http')) {
                return $admin->foto;
            }
            if (file_exists(public_path($admin->foto))) {
                return asset($admin->foto);
            }
            return asset('storage/' . $admin->foto);
        }
        return null;
    }

    /**
     * Kolom identitas autentikasi.
     */
    public function getAuthIdentifierName(): string
    {
        return 'id_user';
    }

    public function getRememberTokenName(): ?string
    {
        return null;
    }

    /**
     * Relasi ke profil Masyarakat (1 to 1)
     */
    public function masyarakat(): HasOne
    {
        return $this->hasOne(Masyarakat::class, 'user_id', 'id_user');
    }

    /**
     * Relasi ke profil Admin (1 to 1)
     */
    public function admin(): HasOne
    {
        return $this->hasOne(Admin::class, 'user_id', 'id_user');
    }

    /**
     * Relasi ke data Rumah Warga
     */
    public function rumahWarga(): HasMany
    {
        return $this->hasMany(RumahWarga::class, 'user_id', 'id_user');
    }

    /**
     * Relasi ke riwayat Training model OLS
     */
    public function training(): HasMany
    {
        return $this->hasMany(Training::class, 'user_id', 'id_user');
    }

    /**
     * Relasi ke data Prediksi Bansos
     */
    public function prediksiBansos(): HasMany
    {
        return $this->hasMany(PrediksiBansos::class, 'user_id', 'id_user');
    }
}
