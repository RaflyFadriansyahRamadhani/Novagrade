<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\KelasMapel;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(MataPelajaranSeeder::class);

        // 1. Kelas
        $ipa1 = Kelas::firstOrCreate(['nama_kelas' => 'XI IPA 1']);
        $ipa2 = Kelas::firstOrCreate(['nama_kelas' => 'XI IPA 2']);
        $ips1 = Kelas::firstOrCreate(['nama_kelas' => 'XI IPS 1']);

        // 2. Akun admin
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'NovaGrade Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // 3. Akun guru + profil guru
        $budi = $this->buatGuru('Budi Santoso, S.Pd', 'guru@gmail.com', '198712122020121001');
        $siti = $this->buatGuru('Siti Aminah, S.Pd', 'guru2@gmail.com', '199003152021012002');

        // 4. Siswa
        $rafly = Siswa::firstOrCreate(
            ['nis' => '12345'],
            ['nama_siswa' => 'Rafly Ramadhan', 'kelas_id' => $ipa1->id]
        );
        $nadia = Siswa::firstOrCreate(
            ['nis' => '12346'],
            ['nama_siswa' => 'Nadia Putri', 'kelas_id' => $ipa1->id]
        );
        $bagas = Siswa::firstOrCreate(
            ['nis' => '12347'],
            ['nama_siswa' => 'Bagas Pratama', 'kelas_id' => $ipa1->id]
        );
        $ahmad = Siswa::firstOrCreate(
            ['nis' => '54321'],
            ['nama_siswa' => 'Ahmad Fauzi', 'kelas_id' => $ips1->id]
        );
        $rahma = Siswa::firstOrCreate(
            ['nis' => '54322'],
            ['nama_siswa' => 'Siti Rahma', 'kelas_id' => $ips1->id]
        );
        $dwi = Siswa::firstOrCreate(
            ['nis' => '1192026001'],
            ['nama_siswa' => 'Dwi Lestari', 'kelas_id' => $ipa2->id]
        );

        // 5. Ploting kurikulum (satu mapel satu guru per kelas)
        $fisika = MataPelajaran::where('nama_mapel', 'Fisika')->first();
        $kimia = MataPelajaran::where('nama_mapel', 'Kimia')->first();
        $biologi = MataPelajaran::where('nama_mapel', 'Biologi')->first();
        $ekonomi = MataPelajaran::where('nama_mapel', 'Ekonomi')->first();
        $geografi = MataPelajaran::where('nama_mapel', 'Geografi')->first();
        $sosiologi = MataPelajaran::where('nama_mapel', 'Sosiologi')->first();

        $ploting = [
            [$ipa1, $fisika, $budi],
            [$ipa1, $kimia, $siti],
            [$ipa1, $biologi, $budi],
            [$ipa2, $fisika, $budi],
            [$ipa2, $kimia, $siti],
            [$ips1, $ekonomi, $siti],
            [$ips1, $geografi, $budi],
            [$ips1, $sosiologi, $siti],
        ];

        foreach ($ploting as [$kelas, $mapel, $guru]) {
            KelasMapel::firstOrCreate([
                'kelas_id' => $kelas->id,
                'mapel_id' => $mapel->id,
            ], [
                'guru_id' => $guru->id,
            ]);
        }

        // 6. Nilai contoh. Tugas 30%, UTS 30%, UAS 40%.
        $nilai = [
            [$rafly, $ipa1, 'Fisika', [85, 80, 90], true],
            [$rafly, $ipa1, 'Kimia', [78, 82, 88], true],
            [$rafly, $ipa1, 'Biologi', [90, 88, 92], true],
            [$nadia, $ipa1, 'Fisika', [75, 70, 68], true],
            [$nadia, $ipa1, 'Kimia', [88, 90, 85], true],
            [$nadia, $ipa1, 'Biologi', [80, 84, 86], true],
            [$bagas, $ipa1, 'Fisika', [60, 65, 62], true],
            [$bagas, $ipa1, 'Kimia', [70, 72, 75], false],
            [$bagas, $ipa1, 'Biologi', [66, 70, 71], false],
            [$ahmad, $ips1, 'Ekonomi', [82, 78, 85], true],
            [$ahmad, $ips1, 'Geografi', [74, 76, 80], true],
            [$ahmad, $ips1, 'Sosiologi', [88, 85, 90], true],
            [$rahma, $ips1, 'Ekonomi', [90, 92, 94], true],
            [$rahma, $ips1, 'Geografi', [85, 88, 86], true],
            [$rahma, $ips1, 'Sosiologi', [78, 80, 82], true],
            [$dwi, $ipa2, 'Fisika', [72, 74, 70], false],
            [$dwi, $ipa2, 'Kimia', [80, 82, 84], false],
        ];

        foreach ($nilai as [$siswa, $kelas, $namaMapel, $komponen, $divalidasi]) {
            $mapel = MataPelajaran::where('nama_mapel', $namaMapel)->first();

            $plot = KelasMapel::where('kelas_id', $kelas->id)
                ->where('mapel_id', $mapel->id)
                ->first();

            if (! $plot) {
                continue;
            }

            Nilai::updateOrCreate(
                [
                    'siswa_id' => $siswa->id,
                    'kelas_mapel_id' => $plot->id,
                ],
                [
                    'nilai_tugas' => $komponen[0],
                    'nilai_uts' => $komponen[1],
                    'nilai_uas' => $komponen[2],
                    'is_validated' => $divalidasi,
                ]
            );
        }
    }

    private function buatGuru(string $nama, string $email, string $nip): Guru
    {
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $nama,
                'password' => Hash::make('password'),
                'role' => 'guru',
            ]
        );

        return Guru::firstOrCreate(
            ['nip' => $nip],
            [
                'user_id' => $user->id,
                'nama_guru' => $nama,
            ]
        );
    }
}
