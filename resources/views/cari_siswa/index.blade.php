<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencarian Nilai Siswa - NovaGrade</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .search-container {
            max-width: 800px;
            margin-top: 50px;
            margin-bottom: 50px;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        .table-responsive {
            background: #fff;
            border-radius: 8px;
            padding: 10px;
        }
    </style>
</head>
<body>

    <div class="container search-container">
        
        <div class="card mb-4">
            <div class="card-body p-4 text-center">
                <h2 class="fw-bold text-primary mb-2">NOVAGRADE</h2>
                <p class="text-muted mb-4">Sistem Cek Nilai & Hasil Belajar Siswa</p>
                
                <form action="{{ route('siswa.public.cari') }}" method="POST" class="row g-2 justify-content-center">
                    @csrf
                    <div class="col-md-8">
                        <input type="text" name="nis" class="form-control form-control-lg" 
                               placeholder="Masukkan Nomor Induk Siswa (NIS)..." 
                               value="{{ old('nis', $siswa->nis ?? '') }}" required>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary btn-lg w-100">Cari Nilai</button>
                    </div>
                </form>

                @if(session('error'))
                    <div class="alert alert-danger mt-3 mb-0" role="alert">
                        {{ session('error') }}
                    </div>
                @endif
            </div>
        </div>

        @if(isset($siswa))
            <div class="card">
                <div class="card-header bg-white pt-4 px-4 border-0">
                    <h4 class="fw-bold text-dark m-0">Hasil Pencarian Siswa</h4>
                    <hr>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="row mb-4">
                        <div class="col-sm-3 fw-bold text-muted">Nama Lengkap</div>
                        <div class="col-sm-9 fw-bold text-primary">: {{ $siswa->nama_siswa }}</div>
                        
                        <div class="col-sm-3 fw-bold text-muted">NIS</div>
                        <div class="col-sm-9">: {{ $siswa->nis }}</div>
                        
                        <div class="col-sm-3 fw-bold text-muted">Kelas</div>
                        <div class="col-sm-9">: {{ $siswa->kelas->nama_kelas ?? 'Tidak Diketahui' }}</div>
                    </div>

                    <h5 class="fw-bold mb-3 text-secondary">Daftar Nilai Mata Pelajaran</h5>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered align-middle m-0">
                            <thead class="table-primary text-center">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Mata Pelajaran</th>
                                    <th width="12%">Nilai Tugas</th>
                                    <th width="12%">Nilai UTS</th>
                                    <th width="12%">Nilai UAS</th>
                                    <th width="15%">Nilai Akhir</th>
                                    <th width="15%">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse(($siswa->nilai ?? []) as $key => $n)
                                    <tr>
                                        <td class="text-center">{{ $key + 1 }}</td>
                                        <td>{{ $n->kelasMapel->mapel->nama_mapel ?? 'Mata Pelajaran' }}</td>
                                        <td class="text-center">{{ $n->nilai_tugas }}</td>
                                        <td class="text-center">{{ $n->nilai_uts }}</td>
                                        <td class="text-center">{{ $n->nilai_uas }}</td>
                                        <td class="text-center fw-bold text-dark">{{ $n->nilai_akhir }}</td>
                                        <td class="text-center">
                                            @if($n->status === 'Lulus')
                                                <span class="badge bg-success px-2 py-1.5">Lulus</span>
                                            @else
                                                <span class="badge bg-danger px-2 py-1.5">Tidak Lulus</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-3">
                                            ⚠️ Data siswa ditemukan, namun nilai belum diinput atau belum divalidasi oleh Guru/Admin.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="text-center mt-4">
                        <small class="text-muted">Apakah Anda Admin/Guru? <a href="{{ route('login') }}" class="text-decoration-none">Login Dashboard</a></small>
                    </div>

                </div>
            </div>
        @endif

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>