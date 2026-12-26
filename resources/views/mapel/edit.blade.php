@extends('layout.app')

@section('title', 'Edit Mata Pelajaran')
@section('crumb', 'Data Master · Mata Pelajaran · Edit')

@section('content')
    <div class="mx-auto max-w-[560px]">
        <a href="{{ route('mapel.index') }}" class="mb-5 inline-flex items-center gap-1.5 text-[13px] font-semibold text-slate-500 transition hover:text-sea-700">
            <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Kembali ke mata pelajaran
        </a>

        <x-page-header title="Edit mata pelajaran" subtitle="{{ $mapel->nama_mapel }} ({{ $mapel->jurusan }})" />

        <x-flash />

        <form action="{{ route('mapel.update', $mapel->id) }}" method="POST" class="card card-pad space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="label" for="nama_mapel">Nama mata pelajaran</label>
                <input id="nama_mapel" type="text" name="nama_mapel" value="{{ old('nama_mapel', $mapel->nama_mapel) }}"
                       class="input @error('nama_mapel') input-error @enderror" required autofocus>
                @error('nama_mapel') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="label" for="jurusan">Jurusan</label>
                <select id="jurusan" name="jurusan" class="select @error('jurusan') input-error @enderror" required>
                    <option value="IPA" {{ old('jurusan', $mapel->jurusan) === 'IPA' ? 'selected' : '' }}>IPA</option>
                    <option value="IPS" {{ old('jurusan', $mapel->jurusan) === 'IPS' ? 'selected' : '' }}>IPS</option>
                </select>
                @error('jurusan') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-5">
                <a href="{{ route('mapel.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <x-icon name="save" class="h-4 w-4" /> Simpan perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
