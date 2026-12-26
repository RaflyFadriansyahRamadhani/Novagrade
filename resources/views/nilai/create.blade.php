@extends('layout.app')

@section('content')
<div class="container-fluid" style="max-width: 900px;">
    <div class="card shadow mt-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">➕ Input Nilai Siswa SMAN 23 Jakarta (Native Mode)</h4>
        </div>
        <div class="card-body">
            
            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('nilai.create') }}" method="GET" id="filter_form">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Pilih Kelas</label>
                        <select name="kelas_id" class="form-select" onchange="document.getElementById('filter_form').submit()" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}" {{ $selected_kelas == $k->id ? 'selected' : '' }}>
                                    🏫 {{ $k->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Pilih Mata Pelajaran</label>
                        <select name="mapel_id" class="form-select" onchange="document.getElementById('filter_form').submit()" {{ !$selected_kelas ? 'disabled' : '' }} required>
                            <option value="">-- Pilih Mata Pelajaran --</option>
                            @foreach($mapels as $m)
                                <option value="{{ $m->id }}" {{ $selected_mapel == $m->id ? 'selected' : '' }}>
                                    📚 {{ $m->nama_mapel }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </form>

            <hr class="bg-secondary my-4">

            @if($selected_kelas && $selected_mapel)
                <form action="{{ route('nilai.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="kelas_id" value="{{ $selected_kelas }}">
                    <input type="hidden" name="mapel_id" value="{{ $selected_mapel }}">

                    <h5 class="text-secondary mb-3">Daftar Siswa & Komponen Nilai (0 - 100)</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle text-nowrap">
                            <thead class="table-light">
                                <tr>
                                    <th width="15%">NIS</th>
                                    <th width="40%">Nama Siswa</th>
                                    <th width="15%" class="text-center">Tugas (30%)</th>
                                    <th width="15%" class="text-center">UTS (30%)</th>
                                    <th width="15%" class="text-center">UAS (40%)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($siswas as $siswa)
                                <tr>
                                    <td><code class="text-dark">{{ $siswa->nis }}</code></td>
                                    <td><strong>{{ $siswa->nama_siswa }}</strong></td>
                                    <td>
                                        <input type="number" name="nilai_data[{{ $siswa->id }}][nilai_tugas]" class="form-control text-center" placeholder="0-100" min="0" max="100" required>
                                    </td>
                                    <td>
                                        <input type="number" name="nilai_data[{{ $siswa->id }}][nilai_uts]" class="form-control text-center" placeholder="0-100" min="0" max="100" required>
                                    </td>
                                    <td>
                                        <input type="number" name="nilai_data[{{ $siswa->id }}][nilai_uas]" class="form-control text-center" placeholder="0-100" min="0" max="100" required>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted p-3">Tidak ada siswa terdaftar di kelas ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('nilai.index') }}" class="btn btn-secondary">🔙 Kembali</a>
                        @if(count($siswas) > 0)
                            <button type="submit" class="btn btn-success">💾 Simpan Nilai Kelas</button>
                        @endif
                    </div>
                </form>
            @else
                <div class="text-center p-4 text-muted border rounded bg-light">
                    ⚠️ Silakan tentukan <strong>Pilih Kelas</strong> dan <strong>Mata Pelajaran</strong> di atas terlebih dahulu untuk menampilkan data siswa.
                </div>
            @endif

        </div>
    </div>
</div>
@endsection