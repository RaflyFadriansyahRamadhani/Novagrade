<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MataPelajaran extends Model
{
    protected $table = 'mata_pelajaran';

    protected $fillable = [
        'nama_mapel',
        'jurusan',
    ];

    public function kelasMapel(): HasMany
    {
        return $this->hasMany(KelasMapel::class, 'mapel_id');
    }
}
