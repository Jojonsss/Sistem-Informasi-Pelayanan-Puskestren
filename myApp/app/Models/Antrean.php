<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Antrean extends Model
{
    use HasFactory;
    protected $table = 'antreans';

    protected $primaryKey = 'id';

    protected $fillable = [
        'kunjungan_id',
        'nomor_antrian',
        'status',
        'waktu_daftar',
    ];

    protected $casts = [
        'waktu_daftar' => 'datetime',
    ];

    protected $appends = [
        'id_antrean',
        'nomor_antrean',
    ];

    public function kunjungan(): BelongsTo
    {
        return $this->belongsTo(
            Kunjungan::class,
            'kunjungan_id',
            'id'
        );
    }

    /**
     * Alias accessor agar $antrean->id_antrean mengembalikan id.
     */
    public function getIdAntreanAttribute(): int
    {
        return $this->id;
    }

    /**
     * Alias accessor agar $antrean->nomor_antrean mengembalikan nomor_antrian.
     */
    public function getNomorAntreanAttribute()
    {
        return $this->nomor_antrian;
    }
}
