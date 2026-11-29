<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Admin extends Model
{
    use HasFactory;

    protected $table = 'admin';

    protected $primaryKey = 'id_admin';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id_admin',
        'user_id',
        'foto',
    ];

    /**
     * Relasi ke entitas User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    /**
     * Relasi ke entitas Training OLS yang dieksekusi admin
     */
    public function training(): HasMany
    {
        return $this->hasMany(Training::class, 'user_id', 'user_id');
    }
}
