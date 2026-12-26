<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NovaGrade') · NovaGrade</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="min-h-full bg-slate-50">

<input id="nav-toggle" type="checkbox" class="peer sr-only">

{{-- Tombol menu untuk layar kecil --}}
<label for="nav-toggle"
       class="fixed left-4 top-3.5 z-[60] inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:text-sea-700 lg:hidden">
    <span class="sr-only">Buka menu</span>
    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/>
    </svg>
</label>

<label for="nav-toggle" class="fixed inset-0 z-40 hidden bg-sea-950/50 backdrop-blur-sm peer-checked:block lg:hidden"></label>

{{-- ============ Sidebar ============ --}}
<aside class="fixed inset-y-0 left-0 z-50 flex w-[272px] -translate-x-full flex-col bg-gradient-to-b from-sea-900 via-sea-900 to-sea-950 transition-transform duration-300 ease-out peer-checked:translate-x-0 lg:translate-x-0">

    <div class="flex items-center gap-3 px-5 pb-5 pt-6">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gold-400 font-extrabold text-sea-950 shadow-[0_6px_18px_-6px_rgba(255,222,0,.7)]">
            <span class="text-[17px] leading-none tracking-tight">N</span>
        </div>
        <div class="min-w-0">
            <p class="truncate text-[15px] font-extrabold tracking-tight text-white">NovaGrade</p>
            <p class="truncate text-[11px] font-medium text-sea-200/70">SMAN 23 Jakarta</p>
        </div>
    </div>

    <nav class="flex-1 overflow-y-auto px-3 pb-4">
        <p class="nav-label">Ringkasan</p>
        <a href="{{ route('dashboard') }}" class="nav-link {{ Request::is('dashboard*') ? 'nav-link-active' : '' }}">
            <x-icon name="dashboard" class="h-[18px] w-[18px] shrink-0" />
            <span>Dashboard</span>
        </a>

        @if(Auth::check() && Auth::user()->role === 'admin')
            <p class="nav-label">Data Master</p>
            <a href="{{ route('guru.index') }}" class="nav-link {{ Request::is('guru*') ? 'nav-link-active' : '' }}">
                <x-icon name="teacher" class="h-[18px] w-[18px] shrink-0" />
                <span>Data Guru</span>
            </a>
            <a href="{{ route('siswa.index') }}" class="nav-link {{ Request::is('siswa*') ? 'nav-link-active' : '' }}">
                <x-icon name="student" class="h-[18px] w-[18px] shrink-0" />
                <span>Data Siswa</span>
            </a>
            <a href="{{ route('kelas.index') }}" class="nav-link {{ Request::is('kelas') || Request::is('kelas/*') ? 'nav-link-active' : '' }}">
                <x-icon name="school" class="h-[18px] w-[18px] shrink-0" />
                <span>Data Kelas</span>
            </a>
            <a href="{{ route('mapel.index') }}" class="nav-link {{ Request::is('mapel*') ? 'nav-link-active' : '' }}">
                <x-icon name="book" class="h-[18px] w-[18px] shrink-0" />
                <span>Mata Pelajaran</span>
            </a>

            <p class="nav-label">Kurikulum</p>
            <a href="{{ route('kelas-mapel.index') }}" class="nav-link {{ Request::is('kelas-mapel*') ? 'nav-link-active' : '' }}">
                <x-icon name="link" class="h-[18px] w-[18px] shrink-0" />
                <span>Ploting Kelas &amp; Mapel</span>
            </a>
        @endif

        @if(Auth::check())
            <p class="nav-label">Akademik</p>
            <a href="{{ route('nilai.index') }}" class="nav-link {{ Request::is('nilai*') ? 'nav-link-active' : '' }}">
                <x-icon name="clipboard" class="h-[18px] w-[18px] shrink-0" />
                <span>Input &amp; Validasi Nilai</span>
            </a>
        @endif

        <p class="nav-label">Publik</p>
        <a href="{{ route('siswa.public.index') }}" class="nav-link">
            <x-icon name="search" class="h-[18px] w-[18px] shrink-0" />
            <span>Cek Nilai Siswa</span>
        </a>
    </nav>

    <div class="border-t border-white/10 p-3">
        @auth
            <div class="flex items-center gap-3 rounded-xl bg-white/5 px-3 py-2.5">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-sea-700 text-sm font-bold text-white ring-2 ring-white/10">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-[13px] font-semibold text-white">{{ Auth::user()->name }}</p>
                    <p class="text-[11px] font-medium uppercase tracking-wide text-gold-400">{{ Auth::user()->role }}</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="mt-2">
                @csrf
                <button type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-xl border border-white/10 px-3 py-2 text-[13px] font-semibold text-sea-100/80 transition hover:border-rose-400/40 hover:bg-rose-500/10 hover:text-rose-200">
                    <x-icon name="logout" class="h-4 w-4" />
                    Keluar
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn btn-gold w-full">
                <x-icon name="lock" class="h-4 w-4" />
                Masuk Petugas
            </a>
        @endauth
    </div>
</aside>

{{-- ============ Isi halaman ============ --}}
<div class="flex min-h-screen flex-col lg:pl-[272px]">

    <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/85 backdrop-blur-md">
        <div class="mx-auto flex h-16 w-full max-w-[1180px] items-center gap-3 pl-16 pr-4 sm:pr-6 lg:pl-10">
            <div class="min-w-0 flex-1">
                <p class="truncate text-[11px] font-bold uppercase tracking-[0.14em] text-slate-400">Sistem Informasi Nilai Sekolah</p>
                <p class="truncate text-[13px] font-semibold text-slate-700">@yield('crumb', 'NovaGrade · SMAN 23 Jakarta')</p>
            </div>
            @auth
                <span class="hidden items-center gap-1.5 rounded-full bg-sea-50 px-3 py-1.5 text-[11px] font-bold uppercase tracking-wide text-sea-700 ring-1 ring-inset ring-sea-100 sm:inline-flex">
                    <x-icon name="shield" class="h-3.5 w-3.5" />
                    {{ Auth::user()->role }}
                </span>
            @endauth
        </div>
    </header>

    <main class="mx-auto w-full max-w-[1180px] flex-1 px-4 pb-16 pt-7 sm:px-6 lg:px-10">
        @yield('content')
    </main>

    <footer class="border-t border-slate-200/70 px-4 py-5 text-center text-[11px] font-medium text-slate-400 sm:px-6 lg:px-10">
        NovaGrade · Sistem Informasi Nilai SMAN 23 Jakarta
    </footer>
</div>

@stack('scripts')
</body>
</html>
