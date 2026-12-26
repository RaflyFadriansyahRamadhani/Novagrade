<?php

namespace Database\Seeders;

use App\Models\MataPelajaran;
use Illuminate\Database\Seeder;

class MataPelajaranSeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            ['nama_mapel' => 'Fisika', 'jurusan' => 'IPA'],
            ['nama_mapel' => 'Kimia', 'jurusan' => 'IPA'],
            ['nama_mapel' => 'Biologi', 'jurusan' => 'IPA'],
            ['nama_mapel' => 'Ekonomi', 'jurusan' => 'IPS'],
            ['nama_mapel' => 'Geografi', 'jurusan' => 'IPS'],
            ['nama_mapel' => 'Sosiologi', 'jurusan' => 'IPS'],
        ];

        foreach ($daftar as $mapel) {
            MataPelajaran::firstOrCreate($mapel);
        }
    }
}
