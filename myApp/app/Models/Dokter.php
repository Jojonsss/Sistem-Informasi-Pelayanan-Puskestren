<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dokter extends Model
{
    use HasFactory;
    protected $table = 'dokters';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'user_id',
        'poli_id',
        'nama',
        'spesialisasi',
        'no_sip',
        'no_hp',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id',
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

    public function kunjungans(): HasMany
    {
        return $this->hasMany(
            Kunjungan::class,
            'dokter_id',
            'id'
        );
    }

    /**
     * Sinkronkan user ber-role dokter yang belum memiliki baris profil dokter.
     */
    public static function syncMissingProfiles(): void
    {
        $dokterUsers = User::where('role', 'dokter')
            ->whereDoesntHave('dokter')
            ->get();

        if ($dokterUsers->isEmpty()) {
            return;
        }

        $defaultPoliId = Poli::where('status', 'aktif')->value('id') ?? Poli::value('id');
        if (!$defaultPoliId) {
            $defaultPoliId = Poli::create([
                'nama_poli' => 'Poli Umum',
                'deskripsi' => 'Pelayanan pemeriksaan kesehatan umum.',
                'status' => 'aktif',
            ])->id;
        }

        foreach ($dokterUsers as $user) {
            static::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'poli_id' => $defaultPoliId,
                    'nama' => $user->name,
                    'spesialisasi' => 'Dokter Umum',
                ]
            );
        }
    }
}
