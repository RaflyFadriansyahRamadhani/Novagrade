# NovaGrade - Sistem Informasi Nilai Sekolah

Aplikasi web Laravel untuk mengelola nilai siswa sekolah menengah. Admin mengurus data master (kelas, guru, siswa, mata pelajaran, ploting kurikulum), guru menginput dan memvalidasi nilai, dan siswa bisa mengecek nilai mereka sendiri lewat halaman publik hanya dengan memasukkan NIS.

Proyek ini dibuat untuk tugas sertifikasi BNSP (skema Application Development Design).

## Fitur

**Halaman publik (tanpa login)**
- Siswa memasukkan NIS di halaman depan dan melihat daftar nilai yang sudah divalidasi guru, lengkap dengan nilai akhir dan status kelulusan.

**Dashboard admin**
- CRUD kelas, guru, siswa, dan mata pelajaran.
- Ploting kurikulum: menentukan guru pengampu tiap mata pelajaran di tiap kelas.
- Melihat seluruh rekap nilai, memvalidasi, dan menghapus nilai.

**Dashboard guru**
- Melihat ploting mengajar dan daftar siswa per kelas yang diampu.
- Input nilai satu kelas sekaligus (tugas, UTS, UAS) dan memvalidasi nilai.

**Registrasi**
- Pendaftaran akun admin/guru dari halaman `/register`; akun guru otomatis dibuatkan profil guru.

## Teknologi

- PHP >= 8.3, Laravel 13
- SQLite (default, tanpa konfigurasi tambahan) atau MySQL
- Bootstrap 5 lewat CDN, Blade template

## Cara menjalankan

```bash
git clone https://github.com/RaflyFadriansyahRamadhani/Novagrade.git
cd Novagrade

composer install
cp .env.example .env
php artisan key:generate

# SQLite: buat file database kosong
touch database/database.sqlite

php artisan migrate --seed
php artisan serve
```

Buka http://localhost:8000.

Kalau memakai MySQL, isi `DB_*` di `.env` dengan kredensial database kamu, lalu jalankan `php artisan migrate --seed` seperti biasa.

## Akun demo (dari seeder)

| Peran | Email | Password |
| --- | --- | --- |
| Admin | admin@gmail.com | password |
| Guru (Budi Santoso) | guru@gmail.com | password |
| Guru (Siti Aminah) | guru2@gmail.com | password |

NIS siswa contoh untuk halaman publik: `12345` (Rafly Ramadhan), `12346`, `12347`, `54321`, `54322`, `1192026001`.

## Struktur database

```
kelas            id, nama_kelas
guru             id, user_id (unik, null), nip (unik), nama_guru
siswa            id, nis (unik), nama_siswa, kelas_id -> kelas
mata_pelajaran   id, nama_mapel, jurusan (IPA/IPS), unik (nama_mapel, jurusan)
kelas_mapel      id, kelas_id -> kelas, mapel_id -> mata_pelajaran, guru_id -> guru,
                 unik (kelas_id, mapel_id)
nilai            id, siswa_id -> siswa, kelas_mapel_id -> kelas_mapel,
                 nilai_tugas, nilai_uts, nilai_uas, is_validated,
                 unik (siswa_id, kelas_mapel_id)
users            id, name, email (unik), password, role (admin/guru)
```

Relasi utama:

- Satu kelas punya banyak siswa.
- `kelas_mapel` adalah tabel ploting: satu mata pelajaran diampu satu guru di satu kelas. Kombinasi kelas + mapel hanya boleh ada satu baris.
- Satu siswa punya satu baris `nilai` per ploting `kelas_mapel`.

## Aturan nilai

Nilai akhir dihitung **30% tugas + 30% UTS + 40% UAS**, dan siswa dinyatakan **Lulus** kalau nilai akhirnya minimal 70.

Keduanya dihitung di `App\Models\Nilai` (attribute `nilai_akhir` dan `status`), bukan disimpan sebagai kolom, supaya tidak ada data turunan yang bisa berbeda dengan komponen aslinya. Komponen nilai dibatasi 0-100 lewat validasi di controller.

## Catatan perbaikan struktur

- Nama file migration dan method `down()` disamakan dengan nama tabel sebenarnya (`guru`, `siswa`, `nilai`, `mata_pelajaran`, `kelas_mapel`), jadi `php artisan migrate:rollback` tidak error lagi.
- Model memakai nama class PSR-4 (`Siswa`, `Nilai`, `KelasMapel`). File duplikat `siswa.php`, `nilai.php`, `kelas_mapel.php`, dan `guru_mapel.php` yang bentrok di filesystem case-sensitive sudah dihapus.
- Constraint unik ditambahkan di `kelas_mapel (kelas_id, mapel_id)` dan `nilai (siswa_id, kelas_mapel_id)` supaya data ganda tidak bisa masuk walaupun lewat dua request bersamaan.
- Kolom `nilai_akhir` dan `status` dihapus dari tabel `nilai` karena turunan dari kolom lain.
- Scaffolding Vite/Tailwind dihapus karena tampilan memakai Bootstrap dari CDN; tidak perlu `npm install` atau `npm run build`.
- `.env` tidak ikut di-commit. Kalau kamu pernah memakai `APP_KEY` dari file `.env` lama, jalankan `php artisan key:generate` untuk membuat kunci baru.
