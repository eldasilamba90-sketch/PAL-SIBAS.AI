<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegulasiDesil extends Model
{
    use HasFactory;

    protected $table = 'regulasi_desil';

    protected $fillable = [
        'kode_desil',
        'urutan',
        'badge_desil',
        'lembaga',
        'judul',
        'label_alokasi',
        'nilai_alokasi',
        'satuan_alokasi',
        'deskripsi',
        'dasar_hukum',
        'warna',
        'status_aktif',
    ];

    protected $casts = [
        'urutan' => 'integer',
        'status_aktif' => 'boolean',
    ];
}
