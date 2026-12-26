<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Ploting kurikulum: satu mata pelajaran diampu satu guru pada satu kelas.
 * Kombinasi (kelas_id, mapel_id) unik.
 */
class KelasMapel extends Model
{
    use HasFactory;

    protected $table = 'kelas_mapel';

    protected $fillable = [
        'kelas_id',
        'mapel_id',
        'guru_id',
    ];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function mapel(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'mapel_id');
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function nilai(): HasMany
    {
        return $this->hasMany(Nilai::class, 'kelas_mapel_id');
    }
}
