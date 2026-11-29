<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RumahWarga extends Model
{
    use HasFactory;

    protected $table = 'rumah_warga';

    protected $primaryKey = 'id_rumah';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id_rumah',
        'user_id',
        'masyarakat_id',
        'nama_kepala_keluarga',
        'alamat_RT_RW',
        'foto_rumah',
        // Alias Virtual 4 Indikator Eksterior Rumah
        'kondisi_depan',
        'kondisi_samping_kiri',
        'kondisi_samping_kanan',
        'kondisi_belakang',
        // Kolom Fisik Database
        'kondisi_dinding',
        'kondisi_lantai',
        'kondisi_ruang_tamu',
        'sumber_daya_listrik',
    ];

    protected $appends = [
        'kondisi_depan',
        'kondisi_samping_kiri',
        'kondisi_samping_kanan',
        'kondisi_belakang',
    ];

    /**
     * Accessor & Mutator X1: Tampak Depan (kondisi_depan <-> kolom fisik kondisi_dinding)
     */
    public function getKondisiDepanAttribute(): ?string
    {
        return $this->attributes['kondisi_dinding'] ?? null;
    }

    public function setKondisiDepanAttribute(?string $value): void
    {
        $this->attributes['kondisi_dinding'] = $value;
    }

    /**
     * Accessor & Mutator X2: Samping Kiri (kondisi_samping_kiri <-> kolom fisik kondisi_lantai)
     */
    public function getKondisiSampingKiriAttribute(): ?string
    {
        return $this->attributes['kondisi_lantai'] ?? null;
    }

    public function setKondisiSampingKiriAttribute(?string $value): void
    {
        $this->attributes['kondisi_lantai'] = $value;
    }

    /**
     * Accessor & Mutator X3: Samping Kanan (kondisi_samping_kanan <-> kolom fisik kondisi_ruang_tamu)
     */
    public function getKondisiSampingKananAttribute(): ?string
    {
        return $this->attributes['kondisi_ruang_tamu'] ?? null;
    }

    public function setKondisiSampingKananAttribute(?string $value): void
    {
        $this->attributes['kondisi_ruang_tamu'] = $value;
    }

    /**
     * Accessor & Mutator X4: Belakang Rumah (kondisi_belakang <-> kolom fisik sumber_daya_listrik)
     */
    public function getKondisiBelakangAttribute(): ?string
    {
        return $this->attributes['sumber_daya_listrik'] ?? null;
    }

    public function setKondisiBelakangAttribute(?string $value): void
    {
        $this->attributes['sumber_daya_listrik'] = $value;
    }

    /**
     * Relasi ke entitas Masyarakat (1 to 1)
     */
    public function masyarakat(): BelongsTo
    {
        return $this->belongsTo(Masyarakat::class, 'masyarakat_id', 'id_masyarakat');
    }

    /**
     * Relasi ke entitas User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    /**
     * Relasi ke entitas Kriteria Indikator (1 rumah dinilai N kriteria)
     */
    public function kriteriaIndikator(): HasMany
    {
        return $this->hasMany(KriteriaIndikator::class, 'rumah_id', 'id_rumah');
    }

    /**
     * Relasi ke entitas Prediksi Bansos
     */
    public function prediksiBansos(): HasMany
    {
        return $this->hasMany(PrediksiBansos::class, 'rumah_id', 'id_rumah');
    }
}
