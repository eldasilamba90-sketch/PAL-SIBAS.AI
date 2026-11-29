<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ModelAi extends Model
{
    use HasFactory;

    protected $table = 'model_ai';

    protected $primaryKey = 'id_model';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id_model',
        'tgl_pembuatan',
        'konstanta',
        'koefisien',
        'akurasi_r_squared',
        'status_aktif',
    ];

    protected $casts = [
        'tgl_pembuatan' => 'datetime',
        'konstanta' => 'decimal:4',
        'akurasi_r_squared' => 'decimal:4',
    ];

    /**
     * Scope untuk model yang sedang aktif digunakan
     */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status_aktif', 'aktif');
    }

    /**
     * Decode koefisien JSON secara fleksibel
     */
    public function getKoefisienArrayAttribute(): array
    {
        $raw = $this->koefisien;
        if (is_array($raw)) return $raw;
        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            return is_array($decoded) ? $decoded : [];
        }
        return [];
    }

    /**
     * Accessor untuk koefisien 4 indikator sisi eksterior
     */
    public function getKoefisienDepanAttribute(): float
    {
        $c = $this->koefisien_array;
        return (float) ($c['depan'] ?? ($c['dinding'] ?? 1.0));
    }

    public function getKoefisienSampingKiriAttribute(): float
    {
        $c = $this->koefisien_array;
        return (float) ($c['samping_kiri'] ?? ($c['lantai'] ?? 1.0));
    }

    public function getKoefisienSampingKananAttribute(): float
    {
        $c = $this->koefisien_array;
        return (float) ($c['samping_kanan'] ?? ($c['ruang_tamu'] ?? 1.0));
    }

    public function getKoefisienBelakangAttribute(): float
    {
        $c = $this->koefisien_array;
        return (float) ($c['belakang'] ?? ($c['listrik'] ?? 1.0));
    }

    /**
     * Representasi standar 4 koefisien sisi
     */
    public function getKoefisien4SisiAttribute(): array
    {
        return [
            'depan' => $this->koefisien_depan,
            'samping_kiri' => $this->koefisien_samping_kiri,
            'samping_kanan' => $this->koefisien_samping_kanan,
            'belakang' => $this->koefisien_belakang,
        ];
    }

    /**
     * Relasi ke entitas Training (dihasilkan oleh proses training)
     */
    public function training(): HasMany
    {
        return $this->hasMany(Training::class, 'model_id', 'id_model');
    }

    /**
     * Relasi ke entitas Prediksi Bansos (model digunakan untuk memprediksi bansos)
     */
    public function prediksiBansos(): HasMany
    {
        return $this->hasMany(PrediksiBansos::class, 'model_id', 'id_model');
    }
}
