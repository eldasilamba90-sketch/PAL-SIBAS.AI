<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Masyarakat extends Model
{
    use HasFactory;

    protected $table = 'masyarakat';

    protected $primaryKey = 'id_masyarakat';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id_masyarakat',
        'user_id',
        'nama_warga',
        'alamat_RT_RW',
        'foto_ktp',
    ];

    /**
     * Relasi ke entitas User akun warga
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    /**
     * Relasi ke entitas Rumah Warga
     */
    public function rumahWarga(): HasOne
    {
        return $this->hasOne(RumahWarga::class, 'masyarakat_id', 'id_masyarakat');
    }

    /**
     * Relasi ke entitas Kriteria Indikator
     */
    public function kriteriaIndikator(): HasMany
    {
        return $this->hasMany(KriteriaIndikator::class, 'masyarakat_id', 'id_masyarakat');
    }
}
