@extends('layout.app')

@section('content')
<div class="container-fluid py-3">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 pb-3 border-bottom">
        <div>
            <h2 class="fw-bold text-dark m-0">📝 Pengolahan & Validasi Nilai</h2>
            <p class="text-muted small m-0">Kelola, verifikasi, dan publikasikan hasil belajar siswa SMAN 23 Jakarta</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ route('nilai.create') }}" class="btn btn-primary fw-semibold px-4 py-2 rounded-3 shadow-sm">
                ➕ Input Rekap Nilai Baru
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm d-flex align-items-center rounded-3 mb-4" role="alert">
            <span class="fs-5 me-2">✅</span>
            <div>{{ session('success') }}</div>
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm d-flex align-items-center rounded-3 mb-4" role="alert">
            <span class="fs-5 me-2">⚠️</span>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    @forelse($groupedNilais as $namaKelas => $mapels)
        <div class="mb-5">
            <div class="d-flex align-items-center mb-4">
                <div class="bg-dark text-white fw-bold px-4 py-2 rounded-pill shadow-sm fs-5">
                    🏫 Kelas: {{ $namaKelas }}
                </div>
                <div class="flex-grow-1 ms-3 border-top border-2 border-secondary-subtle opacity-50"></div>
            </div>
            
            <div class="row row-cols-1 g-4">
                @foreach($mapels as $namaMapel => $listNilai)
                    <div class="col">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-2">
                            
                            <div class="card-header bg-secondary bg-gradient text-white py-3 px-4 d-flex justify-content-between align-items-center border-0">
                                <h5 class="mb-0 fw-bold d-flex align-items-center">
                                    <span class="me-2">📚</span> {{ $namaMapel }}
                                </h5>
                                <span class="badge bg-dark bg-opacity-50 px-3 py-2 rounded-pill font-monospace small">
                                    {{ $listNilai->count() }} Data Nilai
                                </span>
                            </div>

                            <div class="card-body p-0 bg-white">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0 align-middle table-nowrap">
                                        <thead class="table-light text-uppercase font-monospace small text-muted border-bottom">
                                            <tr>
                                                <th class="ps-4 py-3">Nama Lengkap Siswa</th>
                                                <th class="text-center">Tugas (30%)</th>
                                                <th class="text-center">UTS (30%)</th>
                                                <th class="text-center">UAS (40%)</th>
                                                <th class="text-center">Nilai Akhir</th>
                                                <th class="text-center">Kelulusan</th>
                                                <th class="text-center">Status Verifikasi</th>
                                                <th class="text-center pe-4" width="18%">Opsi Tindakan</th>
                                            </tr>
                                        </thead>
                                        <tbody class="border-0">
                                            @foreach($listNilai as $nilai)
                                                <tr class="border-bottom border-light-subtle">
                                                    <td class="ps-4 py-3">
                                                        <span class="fw-semibold text-dark">{{ $nilai->siswa->nama_siswa ?? 'N/A' }}</span>
                                                    </td>
                                                    
                                                    <td class="text-center font-monospace">{{ $nilai->nilai_tugas }}</td>
                                                    <td class="text-center font-monospace">{{ $nilai->nilai_uts }}</td>
                                                    <td class="text-center font-monospace">{{ $nilai->nilai_uas }}</td>
                                                    
                                                    <td class="text-center fw-bold text-primary font-monospace fs-6">{{ $nilai->nilai_akhir }}</td>
                                                    
                                                    <td class="text-center">
                                                        @if($nilai->status === 'Lulus')
                                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1.5 rounded-pill small fw-bold">Lulus</span>
                                                        @else
                                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-1.5 rounded-pill small fw-bold">Tidak Lulus</span>
                                                        @endif
                                                    </td>
                                                    
                                                    <td class="text-center">
                                                        @if($nilai->is_validated)
                                                            <span class="badge bg-light text-success border border-success-subtle px-2.5 py-1.5 rounded-3 small">
                                                                🟢 Terverifikasi
                                                            </span>
                                                        @else
                                                            <span class="badge bg-light text-warning border border-warning-subtle px-2.5 py-1.5 rounded-3 small">
                                                                🟡 Pending
                                                            </span>
                                                        @endif
                                                    </td>
                                                    
                                                    <td class="text-center pe-4">
                                                        <div class="d-flex justify-content-center gap-1">
                                                            
                                                            @if(!$nilai->is_validated)
                                                                @if(Auth::user()->role === 'guru')
                                                                    <form action="{{ route('nilai.validasi', $nilai->id) }}" method="POST" class="d-inline">
                                                                        @csrf
                                                                        <button type="submit" class="btn btn-sm btn-success px-2.5 py-1 rounded-2 shadow-sm fw-medium">✅ Validasi</button>
                                                                    </form>
                                                                @endif

                                                                @if(Auth::user()->role === 'admin')
                                                                    <form action="{{ route('nilai.validasi', $nilai->id) }}" method="POST" class="d-inline">
                                                                        @csrf
                                                                        <button type="submit" class="btn btn-sm btn-outline-success px-2 py-1 rounded-2 fw-medium">✅ Validasi</button>
                                                                    </form>
                                                                @endif
                                                            @endif

                                                            @if(Auth::user()->role === 'admin')
                                                                <form action="{{ route('nilai.destroy', $nilai->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data nilai ini?')">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1 rounded-2">🗑️ Hapus</button>
                                                                </form>
                                                            @endif

                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="card border-0 shadow-sm p-5 bg-white text-center rounded-4 text-muted my-5">
            <div class="fs-1 mb-3">📂</div>
            <h5 class="fw-bold text-dark">Tidak Ada Data Rekapitulasi</h5>
            <p class="small text-muted mb-0">Belum ada data nilai siswa yang terdaftar atau ditugaskan kepada Anda semester ini, Sir.</p>
        </div>
    @endforelse

</div>
@endsection