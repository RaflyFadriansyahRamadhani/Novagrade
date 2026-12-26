@extends('layout.app')

@section('content')
<div class="container-fluid">
    
    <div class="card bg-white border-0 shadow-sm p-4 mb-4 rounded-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold text-dark m-0">Selamat Datang, {{ Auth::user()->name }}!</h4>
                <p class="text-muted m-0 small">Sistem Informasi Akademik NovaGrade • Hak Akses: <span class="badge bg-primary">{{ ucfirst(Auth::user()->role) }}</span></p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm px-3 rounded-pill">🚪 Keluar Aplikasi</button>
            </form>
        </div>
    </div>

    @if(Auth::user()->role === 'admin')
        <div class="row mb-3">
            <div class="col-12">
                <h5 class="fw-bold text-secondary mb-3">📊 Ringkasan Ploting Kurikulum & Data Master</h5>
                
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-dark text-white py-3">
                        <h6 class="m-0 fw-bold">Daftar Kelas, Mata Pelajaran, dan Guru Pengampu</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%" class="text-center">No</th>
                                        <th>Nama Kelas</th>
                                        <th>Mata Pelajaran Terdaftar</th>
                                        <th>ID / NIP Guru</th>
                                        <th>Nama Guru Lengkap</th>
                                        <th class="text-center">Total Murid</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($plotings as $key => $p)
                                        <tr>
                                            <td class="text-center text-muted">{{ $key + 1 }}</td>
                                            <td><span class="badge bg-secondary p-2">🏫 {{ $p->kelas->nama_kelas ?? 'N/A' }}</span></td>
                                            <td class="fw-bold text-primary">📚 {{ $p->mapel->nama_mapel ?? 'N/A' }}</td>
                                            <td><code class="text-dark">{{ $p->guru->nip ?? 'N/A' }}</code></td>
                                            <td><strong>{{ $p->guru->nama_guru ?? 'N/A' }}</strong></td>
                                            <td class="text-center fw-bold text-success">
                                                {{ $p->kelas && $p->kelas->siswa ? $p->kelas->siswa->count() : 0 }} Siswa
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted p-4">Belum ada ploting data kurikulum yang dibuat oleh Admin.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    @endif


    @if(Auth::user()->role === 'guru')
        <div class="row">
            
            <div class="col-md-6 mb-4">
                <h5 class="fw-bold text-secondary mb-3">🔗 Daftar Tugas Mengajar & Kelas</h5>
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white py-3">
                        <h6 class="m-0 fw-bold">Mata Pelajaran & Kelas yang Anda Ampu</h6>
                    </div>
                    <div class="card-body p-3">
                        <p class="small text-muted mb-3">Berikut adalah mata pelajaran yang terploting atas nama NIP: <strong>{{ $guruInfo->nip ?? '-' }}</strong></p>
                        
                        <div class="list-group">
                            @forelse($myPlotings as $mp)
                                <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center rounded-3 p-3 mb-2 border {{ isset($selected_ploting) && $selected_ploting == $mp->id ? 'border-primary bg-light' : '' }}">
                                    <div>
                                        <h6 class="fw-bold text-dark mb-1">📚 {{ $mp->mapel->nama_mapel ?? 'N/A' }}</h6>
                                        <small class="text-muted">Kelas: <strong>{{ $mp->kelas->nama_kelas ?? 'N/A' }}</strong></small>
                                    </div>
                                    <a href="?view_siswa_from_ploting={{ $mp->id }}" class="btn btn-sm btn-primary rounded-pill px-3">
                                        👁️ {{ isset($selected_ploting) && $selected_ploting == $mp->id ? 'Sedang Dilihat' : 'Lihat Murid' }}
                                    </a>
                                </div>
                            @empty
                                <div class="text-center py-3 text-muted">Anda belum memiliki ploting mengajar untuk semester ini.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <h5 class="fw-bold text-secondary mb-3">👨‍🎓 Rincian Anak Murid Terdaftar</h5>
                
                @if($selected_ploting && count($students) > 0)
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-success text-white py-3">
                            <h6 class="m-0 fw-bold">Anggota Kelas Murid</h6>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped table-hover mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th width="10%" class="text-center">No</th>
                                        <th width="25%">NIS</th>
                                        <th>Nama Lengkap Siswa</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($students as $index => $student)
                                        <tr>
                                            <td class="text-center text-muted">{{ $index + 1 }}</td>
                                            <td><code class="text-dark fw-bold">{{ $student->nis }}</code></td>
                                            <td class="text-dark"><strong>{{ $student->nama_siswa }}</strong></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @elseif($selected_ploting)
                    <div class="alert alert-warning border-0 p-3 shadow-sm">
                        ⚠️ Kelas ini terdaftar dalam kurikulum Anda, namun belum memiliki data siswa di dalamnya.
                    </div>
                @else
                    <div class="card border-0 bg-white text-center p-5 rounded-3 shadow-sm text-muted">
                        <div class="fs-1 mb-2">👈</div>
                        <h6>Silakan klik tombol <strong>"Lihat Murid"</strong> di sebelah kiri untuk membongkar daftar nama siswa terdaftar berdasarkan mata pelajaran dan kelasnya.</h6>
                    </div>
                @endif
            </div>

        </div>
    @endif

</div>
@endsection