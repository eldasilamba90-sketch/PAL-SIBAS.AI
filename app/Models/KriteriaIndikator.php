<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KriteriaIndikator extends Model
{
    use HasFactory;

    protected $table = 'kriteria_indikator';

    protected $primaryKey = 'id_kriteria';

    public $incrementing = false;

    protected $keyType = 'int';

    // Konstanta 4 Indikator Eksterior Rumah (Maks 25 poin per indikator)
    public const INDIKATOR_DEPAN = 'Kondisi Depan Rumah';
    public const INDIKATOR_SAMPING_KIRI = 'Kondisi Samping Kiri';
    public const INDIKATOR_SAMPING_KANAN = 'Kondisi Samping Kanan';
    public const INDIKATOR_BELAKANG = 'Kondisi Belakang Rumah';

    protected $fillable = [
        'id_kriteria',
        'rumah_id',
        'masyarakat_id',
        'nama_indikator',
        'sub_kondisi',
        'bobot_poin',
    ];

    protected $casts = [
        'bobot_poin' => 'integer',
    ];

    /**
     * Daftar 4 kategori indikator eksterior rumah
     */
    public static function getIndikatorList(): array
    {
        return [
            self::INDIKATOR_DEPAN => [
                'kode' => 'X1',
                'label' => 'Tampak Depan (Fasad)',
                'max_poin' => 25,
            ],
            self::INDIKATOR_SAMPING_KIRI => [
                'kode' => 'X2',
                'label' => 'Samping Kiri Rumah',
                'max_poin' => 25,
            ],
            self::INDIKATOR_SAMPING_KANAN => [
                'kode' => 'X3',
                'label' => 'Samping Kanan Rumah',
                'max_poin' => 25,
            ],
            self::INDIKATOR_BELAKANG => [
                'kode' => 'X4',
                'label' => 'Belakang Rumah / Dapur',
                'max_poin' => 25,
            ],
        ];
    }

    /**
     * Query Scopes untuk memfilter indikator sisi rumah
     */
    public function scopeDepan(Builder $query): Builder
    {
        return $query->where('nama_indikator', self::INDIKATOR_DEPAN);
    }

    public function scopeSampingKiri(Builder $query): Builder
    {
        return $query->where('nama_indikator', self::INDIKATOR_SAMPING_KIRI);
    }

    public function scopeSampingKanan(Builder $query): Builder
    {
        return $query->where('nama_indikator', self::INDIKATOR_SAMPING_KANAN);
    }

    public function scopeBelakang(Builder $query): Builder
    {
        return $query->where('nama_indikator', self::INDIKATOR_BELAKANG);
    }

    /**
     * Relasi ke entitas Rumah Warga
     */
    public function rumahWarga(): BelongsTo
    {
        return $this->belongsTo(RumahWarga::class, 'rumah_id', 'id_rumah');
    }

    /**
     * Relasi ke entitas Masyarakat
     */
    public function masyarakat(): BelongsTo
    {
        return $this->belongsTo(Masyarakat::class, 'masyarakat_id', 'id_masyarakat');
    }

    /**
     * Relasi ke entitas Prediksi Bansos
     */
    public function prediksiBansos(): HasMany
    {
        return $this->hasMany(PrediksiBansos::class, 'kriteria_id', 'id_kriteria');
    }
}
