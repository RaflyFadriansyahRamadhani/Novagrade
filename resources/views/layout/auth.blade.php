<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masuk') · NovaGrade</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="min-h-full bg-slate-50">
<div class="flex min-h-screen">

    {{-- Panel identitas sekolah --}}
    <aside class="relative hidden w-[46%] max-w-[620px] flex-col justify-between overflow-hidden bg-gradient-to-br from-sea-800 via-sea-900 to-sea-950 p-12 lg:flex">
        <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-sea-600/30 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-28 -left-16 h-80 w-80 rounded-full bg-gold-400/10 blur-3xl"></div>

        <div class="relative flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gold-400 text-[17px] font-extrabold text-sea-950">N</div>
            <div>
                <p class="text-[15px] font-extrabold tracking-tight text-white">NovaGrade</p>
                <p class="text-[11px] font-medium text-sea-200/70">SMAN 23 Jakarta</p>
            </div>
        </div>

        <div class="relative max-w-sm">
            <p class="mb-4 inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-[0.14em] text-gold-300">
                <x-icon name="school" class="h-3.5 w-3.5" /> Sistem Informasi Nilai
            </p>
            <h1 class="text-[34px] font-extrabold leading-[1.15] tracking-tight text-white">
                Satu tempat untuk<br>nilai, kelas,<br>dan rapor.
            </h1>
            <p class="mt-4 text-sm leading-relaxed text-sea-100/70">
                Admin mengelola data master, guru menginput dan memvalidasi nilai,
                siswa mengecek hasil belajarnya sendiri lewat NIS.
            </p>
        </div>

        <div class="relative grid grid-cols-3 gap-3">
            @foreach([['30%', 'Bobot Tugas'], ['30%', 'Bobot UTS'], ['40%', 'Bobot UAS']] as $stat)
                <div class="rounded-xl border border-white/10 bg-white/5 px-3 py-3">
                    <p class="tnum text-lg font-extrabold text-gold-300">{{ $stat[0] }}</p>
                    <p class="mt-0.5 text-[11px] font-medium text-sea-100/60">{{ $stat[1] }}</p>
                </div>
            @endforeach
        </div>
    </aside>

    {{-- Panel formulir --}}
    <main class="flex w-full flex-col justify-center px-5 py-10 sm:px-10 lg:w-[54%]">
        <div class="mx-auto w-full max-w-[420px]">
            <a href="{{ route('siswa.public.index') }}" class="mb-8 inline-flex items-center gap-2 text-[13px] font-semibold text-slate-500 transition hover:text-sea-700 lg:hidden">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-sea-900 text-sm font-extrabold text-gold-400">N</div>
                NovaGrade · SMAN 23 Jakarta
            </a>

            @yield('content')

            <p class="mt-10 text-center text-[11px] font-medium text-slate-400">
                &copy; {{ date('Y') }} NovaGrade · Sistem Informasi Nilai SMAN 23 Jakarta
            </p>
        </div>
    </main>
</div>
</body>
</html>
