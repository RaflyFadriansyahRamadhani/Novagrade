<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Nilai satu siswa pada satu ploting kelas_mapel.
 *
 * nilai_akhir dan status tidak disimpan di database: keduanya dihitung dari
 * komponen nilai (tugas 30%, UTS 30%, UAS 40%) supaya tidak ada data turunan
 * yang bisa berbeda dengan sumbernya.
 */
class Nilai extends Model
{
    use HasFactory;

    public const BOBOT_TUGAS = 0.3;

    public const BOBOT_UTS = 0.3;

    public const BOBOT_UAS = 0.4;

    public const BATAS_LULUS = 70;

    protected $table = 'nilai';

    protected $fillable = [
        'siswa_id',
        'kelas_mapel_id',
        'nilai_tugas',
        'nilai_uts',
        'nilai_uas',
        'is_validated',
    ];

    protected $casts = [
        'nilai_tugas' => 'integer',
        'nilai_uts' => 'integer',
        'nilai_uas' => 'integer',
        'is_validated' => 'boolean',
    ];

    protected $appends = [
        'nilai_akhir',
        'status',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function kelasMapel(): BelongsTo
    {
        return $this->belongsTo(KelasMapel::class, 'kelas_mapel_id');
    }

    protected function nilaiAkhir(): Attribute
    {
        return Attribute::get(fn (): float => round(
            (self::BOBOT_TUGAS * $this->nilai_tugas)
            + (self::BOBOT_UTS * $this->nilai_uts)
            + (self::BOBOT_UAS * $this->nilai_uas),
            2
        ));
    }

    protected function status(): Attribute
    {
        return Attribute::get(
            fn (): string => $this->nilai_akhir >= self::BATAS_LULUS ? 'Lulus' : 'Tidak Lulus'
        );
    }
}
