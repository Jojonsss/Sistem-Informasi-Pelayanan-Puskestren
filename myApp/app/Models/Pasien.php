<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pasien extends Model
{
    use HasFactory;

    protected $table = 'pasiens';

    protected $primaryKey = 'id';

    protected $fillable = [
        'user_id',
        'jenis_pasien',
        'no_identitas',
        'alamat',
        'no_hp',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function kunjungans(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'pasien_id', 'id');
    }

    /**
     * Accessor untuk nama pasien yang diambil dari relasi user.
     */
    public function getNamaAttribute(): ?string
    {
        return $this->user?->name;
    }

    /**
     * Accessor kompatibilitas untuk kode yang mengakses id_pasien.
     */
    public function getIdPasienAttribute(): int
    {
        return $this->id;
    }

    /**
     * Sinkronkan user ber-role pasien yang belum memiliki baris profil pasien.
     */
    public static function syncMissingProfiles(): void
    {
        User::where('role', 'pasien')
            ->whereDoesntHave('pasien')
            ->get()
            ->each(fn ($user) => static::firstOrCreate(
                ['user_id' => $user->id],
                ['jenis_pasien' => 'umum']
            ));
    }
}
