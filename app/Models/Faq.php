<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasFactory;

    protected $table = 'faqs';

    protected $fillable = [
        'kategori',
        'nama_kategori',
        'pertanyaan',
        'jawaban',
        'dasar_regulasi',
        'urutan',
        'status_aktif',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
        'urutan' => 'integer',
    ];

    /**
     * Scope untuk FAQ yang berstatus aktif ditampilkan
     */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status_aktif', true)->orderBy('urutan', 'asc');
    }

    /**
     * Scope berdasarkan kategori FAQ
     */
    public function scopeKategori(Builder $query, string $kategori): Builder
    {
        return $query->where('kategori', $kategori);
    }
}
