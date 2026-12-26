<!DOCTYPE html>
<html lang="id">
<head>
    <title>NovaGrade - Cek Nilai Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 800px;">
    <div class="text-center mb-4">
        <h2>🏫 Sistem Informasi Kelulusan SMAN 23 Jakarta</h2>
        <p class="text-muted">Silakan masukkan Nomor Induk Siswa (NIS) Anda untuk melihat rekapitulasi nilai akhir.</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger text-center">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('nilai.cari') }}" method="GET" class="row g-2">
                <div class="col-md-9">
                    <input type="text" name="nis" class="form-control form-control-lg" placeholder="Masukkan NIS Anda (Contoh: 20260101)..." value="{{ $nis ?? '' }}" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary btn-lg w-100">🔍 Cek Nilai</button>
                </div>
            </form>
        </div>
    </div>

    @if(isset($results))
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Hasil Evaluasi Belajar</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Mata Pelajaran</th>
                            <th class="text-center">Nilai Akhir</th>
                            <th class="text-center">Status Kelulusan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($results as $res)
                        <tr>
                            <td>{{ $res->kelasMapel->mapel->nama_mapel ?? 'N/A' }}</td>
                            <td class="text-center fw-bold">{{ $res->nilai_akhir }}</td>
                            <td class="text-center">
                                @if($res->status_kelulusan === 'Lulus')
                                    <span class="badge bg-success">Lulus</span>
                                @else
                                    <span class="badge bg-danger">Tidak Lulus</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted p-4">
                                Nilai Anda belum dirilis atau belum divalidasi oleh Guru pengampu.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="text-center mt-4">
        <a href="/login" class="text-decoration-none text-secondary">🔒 Login Petugas (Admin/Guru)</a>
    </div>
</div>
</body>
</html>