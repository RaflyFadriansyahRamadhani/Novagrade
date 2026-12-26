<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NovaGrade · Cek Nilai Siswa</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="public-canvas flex min-h-screen items-center justify-center px-5">
    <div class="w-full max-w-[520px] rounded-3xl border border-slate-200/80 bg-white p-8 text-center shadow-card">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-sea-900 text-lg font-extrabold text-gold-400">N</div>
        <h1 class="mt-5 text-2xl font-extrabold tracking-tight text-slate-900">NovaGrade</h1>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">
            Sistem informasi nilai SMAN 23 Jakarta. Cek nilai lewat NIS, atau masuk sebagai admin/guru.
        </p>
        <div class="mt-6 flex flex-col gap-2 sm:flex-row sm:justify-center">
            <a href="{{ route('siswa.public.index') }}" class="btn btn-primary">Cek nilai siswa</a>
            <a href="{{ route('login') }}" class="btn btn-secondary">Masuk petugas</a>
        </div>
    </div>
</body>
</html>
