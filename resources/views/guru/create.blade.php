@extends('layout.app')

@section('title', 'Tambah Guru')
@section('crumb', 'Data Master · Guru · Tambah')

@section('content')
    <div class="mx-auto max-w-[600px]">
        <a href="{{ route('guru.index') }}" class="mb-5 inline-flex items-center gap-1.5 text-[13px] font-semibold text-slate-500 transition hover:text-sea-700">
            <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Kembali ke data guru
        </a>

        <x-page-header title="Tambah guru" subtitle="Akun login guru dibuat bersamaan dengan profil guru." />

        <x-flash />

        <form action="{{ route('guru.store') }}" method="POST" class="card card-pad space-y-4">
            @csrf

            <div>
                <label class="label" for="nip">NIP</label>
                <input id="nip" type="text" name="nip" value="{{ old('nip') }}"
                       class="input @error('nip') input-error @enderror" placeholder="Nomor Induk Pegawai" required autofocus>
                @error('nip') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="label" for="nama_guru">Nama guru</label>
                <input id="nama_guru" type="text" name="nama_guru" value="{{ old('nama_guru') }}"
                       class="input @error('nama_guru') input-error @enderror" placeholder="Nama lengkap dan gelar" required>
                @error('nama_guru') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="label" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="input @error('email') input-error @enderror" placeholder="guru@sman23jkt.sch.id" required>
                @error('email') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="label" for="password">Kata sandi</label>
                <input id="password" type="password" name="password"
                       class="input @error('password') input-error @enderror" placeholder="Minimal 6 karakter" required>
                @error('password') <span class="error-text">{{ $message }}</span> @enderror
                <span class="hint">Dipakai guru untuk masuk ke dashboard.</span>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-5">
                <a href="{{ route('guru.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <x-icon name="save" class="h-4 w-4" /> Simpan guru
                </button>
            </div>
        </form>
    </div>
@endsection
