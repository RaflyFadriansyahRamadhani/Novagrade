@extends('layout.app')

@section('title', 'Edit Siswa')
@section('crumb', 'Data Master · Siswa · Edit')

@section('content')
    <div class="mx-auto max-w-[600px]">
        <a href="{{ route('siswa.index') }}" class="mb-5 inline-flex items-center gap-1.5 text-[13px] font-semibold text-slate-500 transition hover:text-sea-700">
            <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Kembali ke data siswa
        </a>

        <x-page-header title="Edit siswa" subtitle="{{ $siswa->nama_siswa }}" />

        <x-flash />

        <form action="{{ route('siswa.update', $siswa->id) }}" method="POST" class="card card-pad space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="label" for="nis">NIS</label>
                <input id="nis" type="text" name="nis" value="{{ old('nis', $siswa->nis) }}"
                       class="input tnum @error('nis') input-error @enderror" required>
                @error('nis') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="label" for="nama_siswa">Nama siswa</label>
                <input id="nama_siswa" type="text" name="nama_siswa" value="{{ old('nama_siswa', $siswa->nama_siswa) }}"
                       class="input @error('nama_siswa') input-error @enderror" required>
                @error('nama_siswa') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="label" for="kelas_id">Kelas</label>
                <select id="kelas_id" name="kelas_id" class="select @error('kelas_id') input-error @enderror" required>
                    @foreach($kelas as $item)
                        <option value="{{ $item->id }}" {{ old('kelas_id', $siswa->kelas_id) == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_kelas }}
                        </option>
                    @endforeach
                </select>
                @error('kelas_id') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-5">
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <x-icon name="save" class="h-4 w-4" /> Simpan perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
