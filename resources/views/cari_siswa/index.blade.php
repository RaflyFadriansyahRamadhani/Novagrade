<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Nilai Siswa · NovaGrade</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="public-canvas relative flex min-h-screen flex-col">

{{--
    Foto gedung SMAN 23 Jakarta sebagai latar halaman cek nilai. Sumber: situs resmi
    sekolah, sman23jkt.sch.id (berita "Pembiasaan Pagi Rutin Murid"). Fotonya dipotong
    ke bagian fasad supaya tidak ada wajah murid yang ikut, lalu diturunkan opasitasnya
    dan ditutup lapisan putih yang memudar ke bawah, jadi teks dan kartu tetap terbaca.
--}}
<div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[68vh] max-h-[600px] overflow-hidden">
    <img src="{{ asset('img/sekolah-sman23.jpg') }}" alt=""
         class="h-full w-full scale-[1.03] object-cover object-[center_35%] opacity-[0.3] saturate-[0.85] blur-[1px]">
    <div class="absolute inset-0 bg-gradient-to-b from-white/35 via-white/60 to-transparent"></div>
</div>

<header class="relative mx-auto flex w-full max-w-[1080px] items-center justify-between px-5 py-6 sm:px-8">
    <a href="{{ route('siswa.public.index') }}" class="flex items-center gap-3">
        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-sea-900 text-[15px] font-extrabold text-gold-400 shadow-sm">N</div>
        <div>
            <p class="text-[14px] font-extrabold leading-tight tracking-tight text-slate-900">NovaGrade</p>
            <p class="text-[11px] font-medium text-slate-500">SMAN 23 Jakarta</p>
        </div>
    </a>
    <a href="{{ route('login') }}"
       class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white/80 px-3.5 py-2 text-[13px] font-semibold text-slate-600 shadow-sm backdrop-blur transition hover:border-sea-200 hover:text-sea-700">
        <x-icon name="lock" class="h-4 w-4" />
        <span class="hidden sm:inline">Masuk petugas</span>
        <span class="sm:hidden">Masuk</span>
    </a>
</header>

<main class="relative mx-auto w-full max-w-[1080px] flex-1 px-5 pb-16 sm:px-8 {{ isset($siswa) ? '' : 'flex flex-col justify-center' }}">

    {{-- ============ Pencarian ============ --}}
    <section class="text-center">
        <p class="eyebrow inline-flex items-center gap-2 rounded-full bg-white/70 px-3.5 py-1.5 ring-1 ring-inset ring-sea-100">
            <x-icon name="school" class="h-3.5 w-3.5" />
            Tahun Ajaran 2025/2026
        </p>

        <h1 class="mx-auto mt-5 max-w-[640px] text-[34px] font-extrabold leading-[1.1] tracking-tight text-slate-900 sm:text-[46px]">
            Cek nilai kamu,<br class="hidden sm:block">
            <span class="text-sea-700">langsung dari NIS.</span>
        </h1>

        <p class="mx-auto mt-4 max-w-[520px] text-[15px] leading-relaxed text-slate-600">
            Masukkan Nomor Induk Siswa untuk melihat rekapitulasi nilai akhir
            yang sudah divalidasi guru pengampu.
        </p>

        <form action="{{ route('siswa.public.cari') }}" method="POST"
              class="mx-auto mt-8 w-full max-w-[560px] rounded-3xl border border-white bg-white/90 p-2 shadow-lift backdrop-blur">
            @csrf
            <div class="flex flex-col gap-2 sm:flex-row">
                <div class="relative flex-1">
                    <x-icon name="id-card" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                    <label for="nis" class="sr-only">Nomor Induk Siswa</label>
                    <input id="nis" type="text" name="nis" inputmode="numeric"
                           value="{{ old('nis', $siswa->nis ?? '') }}"
                           placeholder="Nomor Induk Siswa (contoh: 12345)"
                           class="tnum w-full rounded-2xl border-0 bg-slate-50 py-3.5 pl-12 pr-4 text-[15px] font-semibold text-slate-800 placeholder:font-normal placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-sea-100"
                           required autofocus>
                </div>
                <button type="submit" class="btn btn-primary shrink-0 !rounded-2xl !px-6 !py-3.5 !text-[15px]">
                    <x-icon name="search" class="h-4 w-4" />
                    Cek Nilai
                </button>
            </div>
        </form>

        <x-flash />

        @unless(isset($siswa))
            <div class="mx-auto mt-8 grid max-w-[720px] gap-3 text-left sm:grid-cols-3">
                @foreach([
                    ['shield', 'Hanya nilai resmi', 'Nilai muncul setelah divalidasi guru pengampu.'],
                    ['medal', 'Bobot transparan', 'Tugas 30%, UTS 30%, UAS 40%.'],
                    ['chart', 'Ambang kelulusan', 'Nilai akhir minimal 70 dinyatakan lulus.'],
                ] as $card)
                    <div class="rounded-2xl border border-white bg-white/70 p-4 backdrop-blur">
                        <x-icon :name="$card[0]" class="h-5 w-5 text-sea-600" />
                        <p class="mt-2.5 text-[13px] font-bold text-slate-800">{{ $card[1] }}</p>
                        <p class="mt-1 text-[12px] leading-relaxed text-slate-500">{{ $card[2] }}</p>
                    </div>
                @endforeach
            </div>
        @endunless
    </section>

    {{-- ============ Hasil ============ --}}
    @isset($siswa)
        @php
            $daftarNilai = $siswa->nilai ?? collect();
            $totalMapel = $daftarNilai->count();
            $totalLulus = $daftarNilai->filter(fn ($n) => $n->status === 'Lulus')->count();
            $rataRata = $totalMapel > 0 ? round($daftarNilai->avg(fn ($n) => $n->nilai_akhir), 2) : null;
        @endphp

        <section class="mt-10 animate-rise-in">

            {{-- Kartu identitas siswa --}}
            <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-card">
                <div class="flex flex-col gap-6 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-7">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-sea-900 text-xl font-extrabold text-gold-400">
                            {{ strtoupper(substr($siswa->nama_siswa, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-slate-400">Hasil pencarian</p>
                            <h2 class="truncate text-xl font-extrabold tracking-tight text-slate-900">{{ $siswa->nama_siswa }}</h2>
                            <div class="mt-1.5 flex flex-wrap items-center gap-x-4 gap-y-1 text-[13px] text-slate-500">
                                <span class="inline-flex items-center gap-1.5">
                                    <x-icon name="id-card" class="h-3.5 w-3.5 text-slate-400" />
                                    NIS <span class="tnum font-semibold text-slate-700">{{ $siswa->nis }}</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <x-icon name="school" class="h-3.5 w-3.5 text-slate-400" />
                                    Kelas <span class="font-semibold text-slate-700">{{ $siswa->kelas->nama_kelas ?? 'Tidak diketahui' }}</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    @if($totalMapel > 0)
                        <div class="grid grid-cols-3 gap-2 sm:gap-3">
                            <div class="rounded-xl bg-slate-50 px-3 py-2.5 text-center">
                                <p class="tnum text-lg font-extrabold text-slate-900">{{ $totalMapel }}</p>
                                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Mapel</p>
                            </div>
                            <div class="rounded-xl bg-slate-50 px-3 py-2.5 text-center">
                                <p class="tnum text-lg font-extrabold text-sea-700">{{ $rataRata }}</p>
                                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Rata-rata</p>
                            </div>
                            <div class="rounded-xl bg-gold-50 px-3 py-2.5 text-center ring-1 ring-inset ring-gold-200">
                                <p class="tnum text-lg font-extrabold text-gold-700">{{ $totalLulus }}/{{ $totalMapel }}</p>
                                <p class="text-[10px] font-bold uppercase tracking-wide text-gold-700/70">Lulus</p>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Tabel nilai --}}
                <div class="border-t border-slate-100">
                    @if($totalMapel > 0)
                        <div class="table-wrap">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th class="w-12 text-center">No</th>
                                        <th>Mata pelajaran</th>
                                        <th class="text-center">Tugas</th>
                                        <th class="text-center">UTS</th>
                                        <th class="text-center">UAS</th>
                                        <th class="text-center">Nilai akhir</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($daftarNilai as $i => $n)
                                        <tr>
                                            <td class="tnum text-center text-slate-400">{{ $i + 1 }}</td>
                                            <td>
                                                <div class="flex items-center gap-2.5">
                                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-sea-50 text-sea-700">
                                                        <x-icon name="book" class="h-4 w-4" />
                                                    </span>
                                                    <span class="font-semibold text-slate-800">{{ $n->kelasMapel->mapel->nama_mapel ?? 'Mata pelajaran' }}</span>
                                                </div>
                                            </td>
                                            <td class="tnum text-center text-slate-500">{{ $n->nilai_tugas }}</td>
                                            <td class="tnum text-center text-slate-500">{{ $n->nilai_uts }}</td>
                                            <td class="tnum text-center text-slate-500">{{ $n->nilai_uas }}</td>
                                            <td class="text-center">
                                                <span class="tnum text-[17px] font-extrabold {{ $n->status === 'Lulus' ? 'text-slate-900' : 'text-rose-600' }}">{{ $n->nilai_akhir }}</span>
                                            </td>
                                            <td class="text-center">
                                                @if($n->status === 'Lulus')
                                                    <span class="badge badge-lulus">
                                                        <x-icon name="check" class="h-3 w-3" /> Lulus
                                                    </span>
                                                @else
                                                    <span class="badge badge-gagal">
                                                        <x-icon name="x" class="h-3 w-3" /> Tidak lulus
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty">
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gold-50 text-gold-600 ring-1 ring-inset ring-gold-200">
                                <x-icon name="exclamation" class="h-6 w-6" />
                            </span>
                            <div>
                                <p class="text-[15px] font-bold text-slate-800">Nilai belum dirilis</p>
                                <p class="mt-1 text-[13px] text-slate-500">Data siswa ditemukan, tapi nilai belum diinput atau belum divalidasi oleh guru pengampu.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <p class="mt-4 flex items-start gap-2 px-1 text-[12px] leading-relaxed text-slate-500">
                <x-icon name="shield" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-400" />
                Nilai akhir = 30% tugas + 30% UTS + 40% UAS. Hanya nilai yang sudah divalidasi yang ditampilkan di halaman ini.
            </p>
        </section>
    @endisset

</main>

<footer class="relative border-t border-slate-200/70 bg-white/50 py-6 text-center">
    <p class="text-[11px] font-medium text-slate-400">
        NovaGrade · Sistem Informasi Nilai SMAN 23 Jakarta
    </p>
</footer>

</body>
</html>
