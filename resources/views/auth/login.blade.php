@extends('layout.auth')

@section('title', 'Masuk Dashboard')

@section('content')
    <h2 class="text-[26px] font-extrabold tracking-tight text-slate-900">Masuk dashboard</h2>
    <p class="mt-1.5 text-sm text-slate-500">Khusus admin dan guru SMAN 23 Jakarta.</p>

    <div class="mt-7">
        <x-flash />
    </div>

    <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="label" for="email">Alamat email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="input @error('email') input-error @enderror"
                   placeholder="nama@sman23jkt.sch.id" required autofocus>
        </div>

        <div>
            <label class="label" for="password">Kata sandi</label>
            <input id="password" type="password" name="password"
                   class="input @error('password') input-error @enderror"
                   placeholder="Masukkan kata sandi" required>
        </div>

        <button type="submit" class="btn btn-primary w-full !py-3">
            Masuk
            <x-icon name="arrow-right" class="h-4 w-4" />
        </button>
    </form>

    <div class="mt-7 rounded-xl border border-slate-200 bg-white px-4 py-3 text-center text-[13px] text-slate-500">
        Belum punya akun?
        <a href="{{ route('register.form') }}" class="font-semibold text-sea-700 hover:underline">Daftar di sini</a>
    </div>

    <div class="mt-3 rounded-xl border border-sea-100 bg-sea-50/70 px-4 py-3 text-center text-[13px] text-sea-800">
        Siswa ingin cek nilai?
        <a href="{{ route('siswa.public.index') }}" class="font-semibold text-sea-700 hover:underline">Buka halaman cek nilai</a>
    </div>
@endsection
