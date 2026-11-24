<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Kunjungan extends Model
{
    use HasFactory;

    protected $table = 'kunjungans';

    protected $primaryKey = 'id';

    protected $fillable = [
        'pasien_id',
        'dokter_id',
        'poli_id',
        'tanggal_kunjungan',
        'status',
        'keluhan',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
    ];

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(
            Pasien::class,
            'pasien_id',
            'id'
        );
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(
            Dokter::class,
            'dokter_id',
            'id'
        );
    }

    public function poli(): BelongsTo
    {
        return $this->belongsTo(
            Poli::class,
            'poli_id',
            'id'
        );
    }

    public function antrean(): HasOne
    {
        return $this->hasOne(
            Antrean::class,
            'kunjungan_id',
            'id'
        );
    }

    public function pemeriksaan(): HasOne
    {
        return $this->hasOne(
            Pemeriksaan::class,
            'kunjungan_id',
            'id'
        );
    }

    public function diagnosis(): HasOne
    {
        return $this->hasOne(
            Diagnosis::class,
            'kunjungan_id',
            'id'
        );
    }

    /**
     * Alias accessor agar $kunjungan->tanggal mengembalikan tanggal_kunjungan.
     */
    public function getTanggalAttribute()
    {
        return $this->tanggal_kunjungan;
    }

    /**
     * Alias accessor agar $kunjungan->keluhan_awal mengembalikan keluhan.
     */
    public function getKeluhanAwalAttribute()
    {
        return $this->keluhan;
    }
}
