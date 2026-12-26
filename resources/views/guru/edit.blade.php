@extends('layout.app')

@section('title', 'Edit Guru')
@section('crumb', 'Data Master · Guru · Edit')

@section('content')
    <div class="mx-auto max-w-[600px]">
        <a href="{{ route('guru.index') }}" class="mb-5 inline-flex items-center gap-1.5 text-[13px] font-semibold text-slate-500 transition hover:text-sea-700">
            <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Kembali ke data guru
        </a>

        <x-page-header title="Edit guru" subtitle="{{ $guru->nama_guru }}" />

        <x-flash />

        <form action="{{ route('guru.update', $guru->id) }}" method="POST" class="card card-pad space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="label" for="nip">NIP</label>
                <input id="nip" type="text" name="nip" value="{{ old('nip', $guru->nip) }}"
                       class="input @error('nip') input-error @enderror" required autofocus>
                @error('nip') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="label" for="nama_guru">Nama guru</label>
                <input id="nama_guru" type="text" name="nama_guru" value="{{ old('nama_guru', $guru->nama_guru) }}"
                       class="input @error('nama_guru') input-error @enderror" required>
                @error('nama_guru') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-5">
                <a href="{{ route('guru.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <x-icon name="save" class="h-4 w-4" /> Simpan perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
