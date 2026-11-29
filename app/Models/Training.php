<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Training extends Model
{
    use HasFactory;

    protected $table = 'training';

    protected $primaryKey = 'id_training';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id_training',
        'user_id',
        'model_id',
        'tgl_training',
        'nama_dataset',
        'format_dataset',
        'file_dataset',
        'ukuran_file',
        'jumlah_file',
        'split_ratio',
        'jumlah_sampel',
        'konstanta',
        // Alias Virtual 4 Indikator Eksterior Rumah
        'koefisien_x1_depan',
        'koefisien_x2_samping_kiri',
        'koefisien_x3_samping_kanan',
        'koefisien_x4_belakang',
        'koefisien_depan',
        'koefisien_samping_kiri',
        'koefisien_samping_kanan',
        'koefisien_belakang',
        // Kolom Fisik Database
        'koefisien_x1_dinding',
        'koefisien_x2_lantai',
        'koefisien_x3_ruang_tamu',
        'koefisien_x4_listrik',
        'koefisien_regresi',
        'persamaan_model',
        'akurasi_hasil',
        'r_squared',
        'adjusted_r_squared',
        'mean_squared_error',
        'root_mean_squared_error',
        'mean_absolute_error',
        'durasi_detik',
        'status_training',
        'catatan',
    ];

    protected $appends = [
        'koefisien_x1_depan',
        'koefisien_x2_samping_kiri',
        'koefisien_x3_samping_kanan',
        'koefisien_x4_belakang',
    ];

    protected $casts = [
        'tgl_training' => 'datetime',
        'jumlah_file' => 'integer',
        'jumlah_sampel' => 'integer',
        'konstanta' => 'decimal:4',
        'koefisien_x1_dinding' => 'decimal:4',
        'koefisien_x2_lantai' => 'decimal:4',
        'koefisien_x3_ruang_tamu' => 'decimal:4',
        'koefisien_x4_listrik' => 'decimal:4',
        'koefisien_regresi' => 'array',
        'akurasi_hasil' => 'decimal:4',
        'r_squared' => 'decimal:4',
        'adjusted_r_squared' => 'decimal:4',
        'mean_squared_error' => 'decimal:4',
        'root_mean_squared_error' => 'decimal:4',
        'mean_absolute_error' => 'decimal:4',
        'durasi_detik' => 'decimal:2',
    ];

    /**
     * Accessor & Mutator Koefisien X1: Depan Rumah (mapping ke kolom fisik koefisien_x1_dinding)
     */
    public function getKoefisienX1DepanAttribute()
    {
        return $this->attributes['koefisien_x1_dinding'] ?? null;
    }

    public function setKoefisienX1DepanAttribute($value): void
    {
        $this->attributes['koefisien_x1_dinding'] = $value;
    }

    public function getKoefisienDepanAttribute()
    {
        return $this->getKoefisienX1DepanAttribute();
    }

    public function setKoefisienDepanAttribute($value): void
    {
        $this->setKoefisienX1DepanAttribute($value);
    }

    /**
     * Accessor & Mutator Koefisien X2: Samping Kiri (mapping ke kolom fisik koefisien_x2_lantai)
     */
    public function getKoefisienX2SampingKiriAttribute()
    {
        return $this->attributes['koefisien_x2_lantai'] ?? null;
    }

    public function setKoefisienX2SampingKiriAttribute($value): void
    {
        $this->attributes['koefisien_x2_lantai'] = $value;
    }

    public function getKoefisienSampingKiriAttribute()
    {
        return $this->getKoefisienX2SampingKiriAttribute();
    }

    public function setKoefisienSampingKiriAttribute($value): void
    {
        $this->setKoefisienX2SampingKiriAttribute($value);
    }

    /**
     * Accessor & Mutator Koefisien X3: Samping Kanan (mapping ke kolom fisik koefisien_x3_ruang_tamu)
     */
    public function getKoefisienX3SampingKananAttribute()
    {
        return $this->attributes['koefisien_x3_ruang_tamu'] ?? null;
    }

    public function setKoefisienX3SampingKananAttribute($value): void
    {
        $this->attributes['koefisien_x3_ruang_tamu'] = $value;
    }

    public function getKoefisienSampingKananAttribute()
    {
        return $this->getKoefisienX3SampingKananAttribute();
    }

    public function setKoefisienSampingKananAttribute($value): void
    {
        $this->setKoefisienX3SampingKananAttribute($value);
    }

    /**
     * Accessor & Mutator Koefisien X4: Belakang Rumah (mapping ke kolom fisik koefisien_x4_listrik)
     */
    public function getKoefisienX4BelakangAttribute()
    {
        return $this->attributes['koefisien_x4_listrik'] ?? null;
    }

    public function setKoefisienX4BelakangAttribute($value): void
    {
        $this->attributes['koefisien_x4_listrik'] = $value;
    }

    public function getKoefisienBelakangAttribute()
    {
        return $this->getKoefisienX4BelakangAttribute();
    }

    public function setKoefisienBelakangAttribute($value): void
    {
        $this->setKoefisienX4BelakangAttribute($value);
    }

    /**
     * Helper untuk mendapatkan representasi standar 4 koefisien sisi
     */
    public function getKoefisien4SisiAttribute(): array
    {
        $data = is_array($this->koefisien_regresi) ? $this->koefisien_regresi : [];
        return [
            'depan' => (float) ($this->koefisien_x1_depan ?? ($data['depan'] ?? ($data['dinding'] ?? 1.0))),
            'samping_kiri' => (float) ($this->koefisien_x2_samping_kiri ?? ($data['samping_kiri'] ?? ($data['lantai'] ?? 1.0))),
            'samping_kanan' => (float) ($this->koefisien_x3_samping_kanan ?? ($data['samping_kanan'] ?? ($data['ruang_tamu'] ?? 1.0))),
            'belakang' => (float) ($this->koefisien_x4_belakang ?? ($data['belakang'] ?? ($data['listrik'] ?? 1.0))),
        ];
    }

    /**
     * Relasi ke entitas User / Admin yang melakukan training
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    /**
     * Relasi ke entitas Model AI yang dihasilkan
     */
    public function modelAi(): BelongsTo
    {
        return $this->belongsTo(ModelAi::class, 'model_id', 'id_model');
    }

    /**
     * Relasi ke entitas Prediksi Bansos
     */
    public function prediksiBansos(): HasMany
    {
        return $this->hasMany(PrediksiBansos::class, 'training_id', 'id_training');
    }
}
