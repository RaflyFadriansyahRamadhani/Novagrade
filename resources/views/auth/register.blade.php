@extends('layout.auth')

@section('title', 'Daftar Akun')

@section('content')
    <h2 class="text-[26px] font-extrabold tracking-tight text-slate-900">Buat akun baru</h2>
    <p class="mt-1.5 text-sm text-slate-500">Akun guru otomatis dibuatkan profil guru.</p>

    <div class="mt-7">
        <x-flash />
    </div>

    <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="label" for="name">Nama lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}"
                   class="input @error('name') input-error @enderror"
                   placeholder="Nama dan gelar" required>
        </div>

        <div>
            <label class="label" for="email">Alamat email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="input @error('email') input-error @enderror"
                   placeholder="guru@sman23jkt.sch.id" required>
        </div>

        <div>
            <label class="label" for="password">Kata sandi</label>
            <input id="password" type="password" name="password"
                   class="input @error('password') input-error @enderror"
                   placeholder="Minimal 6 karakter" required>
            <span class="hint">Minimal 6 karakter.</span>
        </div>

        <div>
            <label class="label" for="role">Hak akses</label>
            <select id="role" name="role" class="select @error('role') input-error @enderror" required>
                <option value="guru" {{ old('role') === 'guru' ? 'selected' : '' }}>Guru pengampu</option>
                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary w-full !py-3">
            Daftar
            <x-icon name="arrow-right" class="h-4 w-4" />
        </button>
    </form>

    <div class="mt-7 rounded-xl border border-slate-200 bg-white px-4 py-3 text-center text-[13px] text-slate-500">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-sea-700 hover:underline">Masuk di sini</a>
    </div>
@endsection
