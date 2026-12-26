@extends('layout.app')

@section('content')
<div class="container" style="max-width: 600px;">
    <div class="card shadow mt-4">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">🔗 Ploting Kurikulum NovaGrade</h4>
            <small class="text-muted">Atur Guru pengampu mata pelajaran berdasarkan kelas</small>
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

            <form action="{{ route('kelas-mapel.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-bold">1. Pilih Target Kelas</label>
                    <select name="kelas_id" class="form-select" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                                🏫 {{ $k->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">2. Pilih Mata Pelajaran</label>
                    <select name="mapel_id" class="form-select" required>
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        @foreach($mapels as $m)
                            <option value="{{ $m->id }}" {{ old('mapel_id') == $m->id ? 'selected' : '' }}>
                                📚 {{ $m->nama_mapel }} ({{ $m->jurusan }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">3. Tentukan Guru Pengajar</label>
                    <select name="guru_id" class="form-select" required>
                        <option value="">-- Pilih Guru --</option>
                        @foreach($gurus as $g)
                            <option value="{{ $g->id }}" {{ old('guru_id') == $g->id ? 'selected' : '' }}>
                                👨‍🏫 {{ $g->nama_guru }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('kelas-mapel.index') }}" class="btn btn-secondary">🔙 Kembali</a>
                    <button type="submit" class="btn btn-dark">🔗 Hubungkan & Kunci Ploting</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection