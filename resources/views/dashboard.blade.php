@extends('layout.app')

@section('title', 'Dashboard')
@section('crumb', 'Dashboard')

@section('content')
    @php
        $isAdmin = Auth::user()->role === 'admin';
        $jam = (int) date('H');
        $salam = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
    @endphp

    {{-- ============ Sambutan ============ --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-sea-800 via-sea-900 to-sea-950 p-6 shadow-lift sm:p-8">
        <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full bg-sea-500/25 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-1/3 h-56 w-56 rounded-full bg-gold-400/10 blur-3xl"></div>

        <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-gold-300">{{ $salam }},</p>
                <h1 class="mt-1.5 text-[26px] font-extrabold leading-tight tracking-tight text-white sm:text-[30px]">
                    {{ Auth::user()->name }}
                </h1>
                <p class="mt-2 flex flex-wrap items-center gap-2 text-[13px] text-sea-100/70">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide text-white">
                        <x-icon name="shield" class="h-3.5 w-3.5" />
                        {{ Auth::user()->role }}
                    </span>
                    Sistem Informasi Nilai · SMAN 23 Jakarta
                </p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/5 px-4 py-2.5 text-[13px] font-semibold text-white/80 backdrop-blur transition hover:border-rose-300/40 hover:bg-rose-500/15 hover:text-rose-100">
                    <x-icon name="logout" class="h-4 w-4" />
                    Keluar aplikasi
                </button>
            </form>
        </div>
    </div>

    <div class="mt-6">
        <x-flash />
    </div>

    @if($isAdmin)
        @php
            $plotings = $plotings ?? collect();
            $totalKelas = $plotings->pluck('kelas_id')->unique()->count();
            $totalMapel = $plotings->pluck('mapel_id')->unique()->count();
            $totalGuru = $plotings->pluck('guru_id')->unique()->count();
            $totalSiswa = $plotings->flatMap(fn ($p) => $p->kelas->siswa ?? collect())->unique('id')->count();
        @endphp

        {{-- Statistik ringkas, dihitung dari ploting yang ada --}}
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                ['school', 'Kelas terploting', $totalKelas, 'text-sea-700', 'bg-sea-50'],
                ['book', 'Mata pelajaran', $totalMapel, 'text-sea-700', 'bg-sea-50'],
                ['teacher', 'Guru pengampu', $totalGuru, 'text-sea-700', 'bg-sea-50'],
                ['student', 'Siswa terdaftar', $totalSiswa, 'text-gold-700', 'bg-gold-50'],
            ] as $stat)
                <div class="card card-pad">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl {{ $stat[4] }} {{ $stat[3] }}">
                            <x-icon :name="$stat[0]" class="h-[18px] w-[18px]" />
                        </span>
                        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">{{ $stat[1] }}</p>
                    </div>
                    <p class="tnum mt-3 text-[30px] font-extrabold leading-none tracking-tight text-slate-900">{{ $stat[2] }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-6 card overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                <div>
                    <h2 class="text-[15px] font-bold text-slate-900">Ploting kurikulum</h2>
                    <p class="mt-0.5 text-[12px] text-slate-500">Kelas, mata pelajaran, dan guru pengampu.</p>
                </div>
                <a href="{{ route('kelas-mapel.index') }}" class="btn btn-secondary btn-sm">
                    Kelola ploting
                    <x-icon name="chevron-right" class="h-3.5 w-3.5" />
                </a>
            </div>

            @if($plotings->isEmpty())
                <div class="empty">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                        <x-icon name="folder" class="h-6 w-6" />
                    </span>
                    <div>
                        <p class="text-[15px] font-bold text-slate-800">Belum ada ploting</p>
                        <p class="mt-1 text-[13px] text-slate-500">Buat ploting kurikulum dulu supaya nilai bisa diinput.</p>
                    </div>
                    <a href="{{ route('kelas-mapel.create') }}" class="btn btn-primary btn-sm">
                        <x-icon name="plus" class="h-3.5 w-3.5" /> Buat ploting
                    </a>
                </div>
            @else
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th class="w-12 text-center">No</th>
                                <th>Kelas</th>
                                <th>Mata pelajaran</th>
                                <th>Guru pengampu</th>
                                <th class="text-center">Siswa</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach($plotings as $i => $p)
                                <tr>
                                    <td class="tnum text-center text-slate-400">{{ $i + 1 }}</td>
                                    <td>
                                        <span class="badge badge-slate">{{ $p->kelas->nama_kelas ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-2">
                                            <span class="font-semibold text-slate-800">{{ $p->mapel->nama_mapel ?? 'N/A' }}</span>
                                            @if($p->mapel->jurusan ?? null)
                                                <span class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">{{ $p->mapel->jurusan }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <p class="font-medium text-slate-700">{{ $p->guru->nama_guru ?? 'N/A' }}</p>
                                        <p class="tnum text-[11px] text-slate-400">NIP {{ $p->guru->nip ?? '-' }}</p>
                                    </td>
                                    <td class="tnum text-center font-semibold text-slate-700">
                                        {{ $p->kelas && $p->kelas->siswa ? $p->kelas->siswa->count() : 0 }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @endif

    @if(Auth::user()->role === 'guru')
        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.05fr)]">

            {{-- Tugas mengajar --}}
            <div class="card overflow-hidden">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="text-[15px] font-bold text-slate-900">Tugas mengajar</h2>
                    <p class="mt-0.5 text-[12px] text-slate-500">
                        NIP <span class="tnum font-semibold text-slate-700">{{ $guruInfo->nip ?? '-' }}</span>
                    </p>
                </div>

                @php $myPlotings = $myPlotings ?? collect(); @endphp

                @if($myPlotings->isEmpty())
                    <div class="empty">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                            <x-icon name="folder" class="h-6 w-6" />
                        </span>
                        <div>
                            <p class="text-[15px] font-bold text-slate-800">Belum ada ploting</p>
                            <p class="mt-1 text-[13px] text-slate-500">Anda belum memiliki ploting mengajar untuk semester ini.</p>
                        </div>
                    </div>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach($myPlotings as $mp)
                            @php $aktif = isset($selected_ploting) && $selected_ploting == $mp->id; @endphp
                            <li class="flex items-center justify-between gap-3 px-5 py-3.5 transition hover:bg-slate-50/70 {{ $aktif ? 'bg-sea-50/60' : '' }}">
                                <div class="flex min-w-0 items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $aktif ? 'bg-sea-700 text-white' : 'bg-sea-50 text-sea-700' }}">
                                        <x-icon name="book" class="h-[18px] w-[18px]" />
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate text-[13.5px] font-semibold text-slate-800">{{ $mp->mapel->nama_mapel ?? 'N/A' }}</p>
                                        <p class="text-[12px] text-slate-500">Kelas {{ $mp->kelas->nama_kelas ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <a href="?view_siswa_from_ploting={{ $mp->id }}"
                                   class="btn btn-sm shrink-0 {{ $aktif ? 'btn-primary' : 'btn-secondary' }}">
                                    <x-icon name="eye" class="h-3.5 w-3.5" />
                                    {{ $aktif ? 'Dilihat' : 'Lihat murid' }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- Daftar murid --}}
            <div class="card overflow-hidden">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="text-[15px] font-bold text-slate-900">Daftar murid</h2>
                    <p class="mt-0.5 text-[12px] text-slate-500">
                        @if($selected_ploting && count($students) > 0)
                            {{ count($students) }} siswa terdaftar di kelas ini.
                        @else
                            Pilih salah satu ploting untuk melihat nama siswa.
                        @endif
                    </p>
                </div>

                @if($selected_ploting && count($students) > 0)
                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th class="w-12 text-center">No</th>
                                    <th>NIS</th>
                                    <th>Nama siswa</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($students as $i => $student)
                                    <tr>
                                        <td class="tnum text-center text-slate-400">{{ $i + 1 }}</td>
                                        <td class="tnum font-semibold text-slate-600">{{ $student->nis }}</td>
                                        <td class="font-medium text-slate-800">{{ $student->nama_siswa }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @elseif($selected_ploting)
                    <div class="empty">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gold-50 text-gold-600 ring-1 ring-inset ring-gold-200">
                            <x-icon name="exclamation" class="h-6 w-6" />
                        </span>
                        <div>
                            <p class="text-[15px] font-bold text-slate-800">Belum ada siswa</p>
                            <p class="mt-1 text-[13px] text-slate-500">Kelas ini terdaftar di kurikulum Anda, tapi belum memiliki data siswa.</p>
                        </div>
                    </div>
                @else
                    <div class="empty">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                            <x-icon name="student" class="h-6 w-6" />
                        </span>
                        <div>
                            <p class="text-[15px] font-bold text-slate-800">Belum ada kelas dipilih</p>
                            <p class="mt-1 text-[13px] text-slate-500">Klik "Lihat murid" pada salah satu ploting di samping.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif
@endsection
