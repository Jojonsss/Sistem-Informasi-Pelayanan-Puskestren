<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Poli extends Model
{
    use HasFactory;
    protected $table = 'polis';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'nama_poli',
        'deskripsi',
        'status',
    ];

    public function dokters(): HasMany
    {
        return $this->hasMany(
            Dokter::class,
            'poli_id',
            'id'
        );
    }

    public function kunjungans(): HasMany
    {
        return $this->hasMany(
            Kunjungan::class,
            'poli_id',
            'id'
        );
    }
}
