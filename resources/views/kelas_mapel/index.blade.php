@extends('layout.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>🔗 Data Manajemen Ploting Mengajar Guru</h2>
        <a href="{{ route('kelas-mapel.create') }}" class="btn btn-dark">➕ Buat Ploting Baru</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Daftar Pembagian Tugas Mengajar SMAN 23 Jakarta</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th width="25%">Nama Kelas</th>
                            <th width="35%">Mata Pelajaran</th>
                            <th width="25%">Guru Pengampu</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($plotings as $index => $p)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            
                            <td><strong>{{ $p->kelas->nama_kelas ?? 'N/A' }}</strong></td>
                            <td>{{ $p->mapel->nama_mapel ?? 'N/A' }} <span class="text-muted small">({{ $p->mapel->jurusan ?? '-' }})</span></td>
                            <td>
                                <span class="badge bg-info text-dark" style="font-size: 13px;">
                                    👨‍🏫 {{ $p->guru->nama_guru ?? 'N/A' }}
                                </span>
                            </td>
                            
                            <td class="text-center">
                                <form action="{{ route('kelas-mapel.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus relasi ploting kurikulum ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">🗑️ Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center p-4 text-muted">
                                Belum ada ploting mata pelajaran dan guru yang terdaftar di sistem.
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