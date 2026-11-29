<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataRumah extends Model
{
    use HasFactory;

    protected $table = 'data_rumahs';

    protected $fillable = [
        'nama',
        'nik',
        'no_kk',
        'foto_ktp',
        'foto_kk',
        'dokumen_tanah',
        'foto_depan',
        'foto_samping_kiri',
        'foto_samping_kanan',
        'foto_belakang',
        'lingkungan',
        'rt',
        'rw',
        'jumlah_jiwa',
        // Alias Virtual 4 Indikator Eksterior Rumah
        'depan',
        'depan_bobot',
        'samping_kiri',
        'samping_kiri_bobot',
        'samping_kanan',
        'samping_kanan_bobot',
        'belakang',
        'belakang_bobot',
        // Kolom Fisik Database
        'dinding',
        'dinding_bobot',
        'lantai',
        'lantai_bobot',
        'ruang_tamu',
        'ruang_tamu_bobot',
        'listrik',
        'listrik_bobot',
        'skor_ai',
        'rekomendasi',
        'status_muskel',
        'catatan',
    ];

    protected $appends = [
        'formatted_rt_rw',
        'alamat_lengkap',
        'berkas_lengkap_count',
        'depan',
        'depan_bobot',
        'samping_kiri',
        'samping_kiri_bobot',
        'samping_kanan',
        'samping_kanan_bobot',
        'belakang',
        'belakang_bobot',
    ];

    public function getFormattedRtRwAttribute(): string
    {
        $rt = str_pad($this->rt ?? '01', 2, '0', STR_PAD_LEFT);
        $rw = str_pad($this->rw ?? '01', 2, '0', STR_PAD_LEFT);
        return "RT {$rt} / RW {$rw}";
    }

    public function getAlamatLengkapAttribute(): string
    {
        return "Kelurahan Palanro, {$this->formatted_rt_rw}";
    }

    /**
     * Hitung jumlah item BERKAS RESMI WAJIB (maks 4):
     * 1. e-KTP, 2. Kartu Keluarga, 3. Bukti Penguasaan Tanah, 4. Foto 4 Sisi Rumah
     */
    public function getBerkasLengkapCountAttribute(): int
    {
        $count = 0;
        if (!empty($this->foto_ktp)) $count++;
        if (!empty($this->foto_kk)) $count++;
        if (!empty($this->dokumen_tanah)) $count++;
        if (!empty($this->foto_depan) && !empty($this->foto_samping_kiri) && !empty($this->foto_samping_kanan) && !empty($this->foto_belakang)) {
            $count++;
        }
        return $count;
    }

    protected $casts = [
        'jumlah_jiwa' => 'integer',
        'dinding_bobot' => 'integer',
        'lantai_bobot' => 'integer',
        'ruang_tamu_bobot' => 'integer',
        'listrik_bobot' => 'integer',
        'skor_ai' => 'decimal:2',
    ];

    /**
     * Accessor & Mutator X1: Depan Rumah (Mapping ke kolom fisik dinding)
     */
    public function getDepanAttribute(): ?string
    {
        return $this->attributes['dinding'] ?? null;
    }

    public function setDepanAttribute(?string $value): void
    {
        $this->attributes['dinding'] = $value;
    }

    public function getDepanBobotAttribute(): ?int
    {
        return isset($this->attributes['dinding_bobot']) ? (int) $this->attributes['dinding_bobot'] : null;
    }

    public function setDepanBobotAttribute($value): void
    {
        $this->attributes['dinding_bobot'] = $value;
    }

    /**
     * Accessor & Mutator X2: Samping Kiri (Mapping ke kolom fisik lantai)
     */
    public function getSampingKiriAttribute(): ?string
    {
        return $this->attributes['lantai'] ?? null;
    }

    public function setSampingKiriAttribute(?string $value): void
    {
        $this->attributes['lantai'] = $value;
    }

    public function getSampingKiriBobotAttribute(): ?int
    {
        return isset($this->attributes['lantai_bobot']) ? (int) $this->attributes['lantai_bobot'] : null;
    }

    public function setSampingKiriBobotAttribute($value): void
    {
        $this->attributes['lantai_bobot'] = $value;
    }

    /**
     * Accessor & Mutator X3: Samping Kanan (Mapping ke kolom fisik ruang_tamu)
     */
    public function getSampingKananAttribute(): ?string
    {
        return $this->attributes['ruang_tamu'] ?? null;
    }

    public function setSampingKananAttribute(?string $value): void
    {
        $this->attributes['ruang_tamu'] = $value;
    }

    public function getSampingKananBobotAttribute(): ?int
    {
        return isset($this->attributes['ruang_tamu_bobot']) ? (int) $this->attributes['ruang_tamu_bobot'] : null;
    }

    public function setSampingKananBobotAttribute($value): void
    {
        $this->attributes['ruang_tamu_bobot'] = $value;
    }

    /**
     * Accessor & Mutator X4: Belakang Rumah (Mapping ke kolom fisik listrik)
     */
    public function getBelakangAttribute(): ?string
    {
        return $this->attributes['listrik'] ?? null;
    }

    public function setBelakangAttribute(?string $value): void
    {
        $this->attributes['listrik'] = $value;
    }

    public function getBelakangBobotAttribute(): ?int
    {
        return isset($this->attributes['listrik_bobot']) ? (int) $this->attributes['listrik_bobot'] : null;
    }

    public function setBelakangBobotAttribute($value): void
    {
        $this->attributes['listrik_bobot'] = $value;
    }

    /**
     * Hitung total akumulasi bobot riil 4 sisi rumah (Maks 100 poin)
     */
    public function getTotalBobotAttribute(): int
    {
        return (int) ($this->depan_bobot ?? 0)
            + (int) ($this->samping_kiri_bobot ?? 0)
            + (int) ($this->samping_kanan_bobot ?? 0)
            + (int) ($this->belakang_bobot ?? 0);
    }
}
