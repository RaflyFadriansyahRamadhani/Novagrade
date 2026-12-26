@extends('layout.app')

@section('title', 'Edit Kelas')
@section('crumb', 'Data Master · Kelas · Edit')

@section('content')
    <div class="mx-auto max-w-[560px]">
        <a href="{{ route('kelas.index') }}" class="mb-5 inline-flex items-center gap-1.5 text-[13px] font-semibold text-slate-500 transition hover:text-sea-700">
            <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Kembali ke data kelas
        </a>

        <x-page-header title="Edit kelas" subtitle="{{ $kelas->nama_kelas }}" />

        <x-flash />

        <form action="{{ route('kelas.update', $kelas->id) }}" method="POST" class="card card-pad">
            @csrf
            @method('PUT')

            <div>
                <label class="label" for="nama_kelas">Nama kelas</label>
                <input id="nama_kelas" type="text" name="nama_kelas" value="{{ old('nama_kelas', $kelas->nama_kelas) }}"
                       class="input @error('nama_kelas') input-error @enderror" required autofocus>
                @error('nama_kelas') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="mt-6 flex items-center justify-end gap-2 border-t border-slate-100 pt-5">
                <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <x-icon name="save" class="h-4 w-4" /> Simpan perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
