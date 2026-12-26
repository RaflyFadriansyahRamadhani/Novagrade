<?php

namespace Tests\Feature;

use App\Models\KelasMapel;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SistemNilaiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_halaman_publik_bisa_dibuka(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('NOVAGRADE')
            ->assertSee('Nomor Induk Siswa');
    }

    public function test_siswa_melihat_nilai_yang_sudah_divalidasi(): void
    {
        $this->post('/proses-cari', ['nis' => '12345'])
            ->assertOk()
            ->assertSee('Rafly Ramadhan')
            ->assertSee('Fisika');

        // Bagas punya nilai Kimia dan Biologi yang belum divalidasi, jadi tidak boleh tampil.
        $bagas = Siswa::where('nis', '12347')->first();
        $this->assertSame(2, $bagas->nilai()->where('is_validated', false)->count());

        $this->post('/proses-cari', ['nis' => '12347'])
            ->assertOk()
            ->assertSee('Fisika')
            ->assertDontSee('Kimia')
            ->assertDontSee('Biologi');
    }

    public function test_nis_yang_tidak_ada_ditolak(): void
    {
        $this->post('/proses-cari', ['nis' => '00000'])
            ->assertRedirect()
            ->assertSessionHas('error');
    }

    public function test_admin_bisa_membuka_semua_halaman_data_master(): void
    {
        $admin = User::where('email', 'admin@gmail.com')->first();

        foreach (['/dashboard', '/kelas', '/guru', '/siswa', '/mapel', '/kelas-mapel', '/nilai', '/nilai/create'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_guru_bisa_membuka_dashboard_dan_input_nilai(): void
    {
        $guru = User::where('email', 'guru@gmail.com')->first();

        $this->actingAs($guru)->get('/dashboard')->assertOk()->assertSee('Daftar Tugas Mengajar');
        $this->actingAs($guru)->get('/nilai')->assertOk();
        $this->actingAs($guru)->get('/nilai/create?kelas_id=1&mapel_id=1')->assertOk();
    }

    public function test_nilai_akhir_dan_status_dihitung_dari_komponen(): void
    {
        $siswa = Siswa::where('nis', '12345')->first();
        $ploting = KelasMapel::where('kelas_id', $siswa->kelas_id)->first();

        $nilai = Nilai::updateOrCreate(
            ['siswa_id' => $siswa->id, 'kelas_mapel_id' => $ploting->id],
            ['nilai_tugas' => 100, 'nilai_uts' => 80, 'nilai_uas' => 70, 'is_validated' => true]
        );

        // 30% x 100 + 30% x 80 + 40% x 70 = 82
        $this->assertSame(82.0, $nilai->fresh()->nilai_akhir);
        $this->assertSame('Lulus', $nilai->fresh()->status);

        $nilai->update(['nilai_tugas' => 50, 'nilai_uts' => 50, 'nilai_uas' => 50]);

        $this->assertSame(50.0, $nilai->fresh()->nilai_akhir);
        $this->assertSame('Tidak Lulus', $nilai->fresh()->status);
    }

    public function test_ploting_kelas_dan_mapel_tidak_boleh_ganda(): void
    {
        $ploting = KelasMapel::first();

        $this->expectException(QueryException::class);

        KelasMapel::create([
            'kelas_id' => $ploting->kelas_id,
            'mapel_id' => $ploting->mapel_id,
            'guru_id' => $ploting->guru_id,
        ]);
    }

    public function test_nilai_siswa_per_ploting_tidak_boleh_ganda(): void
    {
        $nilai = Nilai::first();

        $this->expectException(QueryException::class);

        Nilai::create([
            'siswa_id' => $nilai->siswa_id,
            'kelas_mapel_id' => $nilai->kelas_mapel_id,
            'nilai_tugas' => 10,
            'nilai_uts' => 10,
            'nilai_uas' => 10,
        ]);
    }
}
