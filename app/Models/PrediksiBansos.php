<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrediksiBansos extends Model
{
    use HasFactory;

    protected $table = 'prediksi_bansos';

    protected $primaryKey = 'id_prediksi';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id_prediksi',
        'user_id',
        'rumah_id',
        'kriteria_id',
        'model_id',
        'training_id',
        'tgl_analisa',
        'nama_warga',
        'foto_analisa',
        'catatan_analisa',
        // Alias Virtual 4 Indikator Eksterior Rumah
        'x1_depan',
        'x2_samping_kiri',
        'x3_samping_kanan',
        'x4_belakang',
        'depan',
        'samping_kiri',
        'samping_kanan',
        'belakang',
        // Kolom Fisik Database
        'x1_dinding',
        'x2_lantai',
        'x3_ruang_tamu',
        'x4_listrik',
        'nilai_konstanta',
        'hasil_regresi_y',
        'persamaan_diterapkan',
        'nilai_residual',
        'total_skor',
        'status_kelayakan',
        'rekomendasi_program',
    ];

    protected $appends = [
        'x1_depan',
        'x2_samping_kiri',
        'x3_samping_kanan',
        'x4_belakang',
    ];

    protected $casts = [
        'tgl_analisa' => 'datetime',
        'x1_dinding' => 'decimal:2',
        'x2_lantai' => 'decimal:2',
        'x3_ruang_tamu' => 'decimal:2',
        'x4_listrik' => 'decimal:2',
        'nilai_konstanta' => 'decimal:4',
        'hasil_regresi_y' => 'decimal:4',
        'nilai_residual' => 'decimal:4',
        'total_skor' => 'decimal:2',
    ];

    /**
     * Accessor & Mutator X1: Depan Rumah (mapping ke kolom fisik x1_dinding)
     */
    public function getX1DepanAttribute()
    {
        return $this->attributes['x1_dinding'] ?? null;
    }

    public function setX1DepanAttribute($value): void
    {
        $this->attributes['x1_dinding'] = $value;
    }

    public function getDepanAttribute()
    {
        return $this->getX1DepanAttribute();
    }

    public function setDepanAttribute($value): void
    {
        $this->setX1DepanAttribute($value);
    }

    /**
     * Accessor & Mutator X2: Samping Kiri (mapping ke kolom fisik x2_lantai)
     */
    public function getX2SampingKiriAttribute()
    {
        return $this->attributes['x2_lantai'] ?? null;
    }

    public function setX2SampingKiriAttribute($value): void
    {
        $this->attributes['x2_lantai'] = $value;
    }

    public function getSampingKiriAttribute()
    {
        return $this->getX2SampingKiriAttribute();
    }

    public function setSampingKiriAttribute($value): void
    {
        $this->setX2SampingKiriAttribute($value);
    }

    /**
     * Accessor & Mutator X3: Samping Kanan (mapping ke kolom fisik x3_ruang_tamu)
     */
    public function getX3SampingKananAttribute()
    {
        return $this->attributes['x3_ruang_tamu'] ?? null;
    }

    public function setX3SampingKananAttribute($value): void
    {
        $this->attributes['x3_ruang_tamu'] = $value;
    }

    public function getSampingKananAttribute()
    {
        return $this->getX3SampingKananAttribute();
    }

    public function setSampingKananAttribute($value): void
    {
        $this->setX3SampingKananAttribute($value);
    }

    /**
     * Accessor & Mutator X4: Belakang Rumah (mapping ke kolom fisik x4_listrik)
     */
    public function getX4BelakangAttribute()
    {
        return $this->attributes['x4_listrik'] ?? null;
    }

    public function setX4BelakangAttribute($value): void
    {
        $this->attributes['x4_listrik'] = $value;
    }

    public function getBelakangAttribute()
    {
        return $this->getX4BelakangAttribute();
    }

    public function setBelakangAttribute($value): void
    {
        $this->setX4BelakangAttribute($value);
    }

    /**
     * Relasi ke entitas User yang melakukan penilaian
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    /**
     * Relasi ke entitas Rumah Warga yang dinilai
     */
    public function rumahWarga(): BelongsTo
    {
        return $this->belongsTo(RumahWarga::class, 'rumah_id', 'id_rumah');
    }

    /**
     * Relasi ke entitas Kriteria Indikator
     */
    public function kriteriaIndikator(): BelongsTo
    {
        return $this->belongsTo(KriteriaIndikator::class, 'kriteria_id', 'id_kriteria');
    }

    /**
     * Relasi ke entitas Model AI yang digunakan
     */
    public function modelAi(): BelongsTo
    {
        return $this->belongsTo(ModelAi::class, 'model_id', 'id_model');
    }

    /**
     * Relasi ke entitas Training yang digunakan
     */
    public function training(): BelongsTo
    {
        return $this->belongsTo(Training::class, 'training_id', 'id_training');
    }
}
