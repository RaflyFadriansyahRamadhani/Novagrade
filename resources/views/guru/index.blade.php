@extends('layout.app')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 pb-3 border-bottom">
        <div>
            <h2 class="fw-bold text-dark m-0">👨‍🏫 Manajemen Data Master Guru</h2>
            <p class="text-muted small m-0">Kelola informasi tenaga pendidik, nomor induk (NIP), dan hak akses login kurikulum SMAN 23 Jakarta</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ route('guru.create') }}" class="btn btn-primary fw-semibold px-4 py-2 rounded-3 shadow-sm">
                ➕ Tambahkan Guru Baru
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

    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-dark text-white py-3 px-4 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold d-flex align-items-center">
                <span class="me-2">📋</span> Daftar Pengajar Aktif
            </h5>
            <span class="badge bg-light text-dark px-3 py-2 rounded-pill font-monospace small fw-bold">
                Total: {{ count($guru) }} Guru
            </span>
        </div>
        
        <div class="card-body p-0 bg-white">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-light text-uppercase font-monospace small text-muted border-bottom">
                        <tr>
                            <th class="text-center ps-3" width="8%">No</th>
                            <th width="25%">Nomor Induk Pegawai (NIP)</th>
                            <th>Nama Lengkap Guru</th>
                            <th class="text-center pe-4" width="20%">Opsi Pengelolaan</th>
                        </tr>
                    </thead>
                    <tbody class="border-0">
                        @forelse($guru as $g)
                            <tr class="border-bottom border-light-subtle">
                                <td class="text-center ps-3 font-monospace text-muted">{{ $loop->iteration }}</td>
                                
                                <td>
                                    <code class="text-dark bg-light px-2 py-1 rounded border font-monospace fw-bold">{{ $g->nip }}</code>
                                </td>
                                
                                <td>
                                    <span class="fw-semibold text-dark fs-6">{{ $g->nama_guru }}</span>
                                </td>
                                
                                <td class="text-center pe-4">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('guru.edit', $g->id) }}" class="btn btn-sm btn-warning px-3 py-1.5 rounded-2 shadow-sm fw-medium d-flex align-items-center">
                                            📝 Edit
                                        </a>

                                        <form action="{{ route('guru.destroy', $g->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data profil guru ini beserta seluruh relasi kurikulumnya, Sir?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger px-3 py-1.5 rounded-2 d-flex align-items-center">
                                                🗑️ Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center p-5 text-muted">
                                    <div class="fs-1 mb-2">👤</div>
                                    <h6 class="fw-bold text-dark m-0">Belum Ada Data Guru Terdaftar</h6>
                                    <p class="small text-muted m-0">Silakan klik tombol di bagian kanan atas untuk menyuntikkan data pendidik baru.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection