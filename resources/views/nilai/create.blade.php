@extends('layout.app')

@section('title', 'Input Nilai')
@section('crumb', 'Akademik · Nilai · Input')

@section('content')
    <div class="mx-auto max-w-[980px]">
        <a href="{{ route('nilai.index') }}" class="mb-5 inline-flex items-center gap-1.5 text-[13px] font-semibold text-slate-500 transition hover:text-sea-700">
            <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Kembali ke daftar nilai
        </a>

        <x-page-header title="Input nilai siswa" subtitle="Pilih kelas dan mata pelajaran, lalu isi komponen nilai 0-100." />

        <x-flash />

        <form action="{{ route('nilai.create') }}" method="GET" id="filter_form" class="card card-pad">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="kelas_id">Kelas</label>
                    <select id="kelas_id" name="kelas_id" class="select" onchange="document.getElementById('filter_form').submit()" required>
                        <option value="">-- Pilih kelas --</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}" {{ $selected_kelas == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="label" for="mapel_id">Mata pelajaran</label>
                    <select id="mapel_id" name="mapel_id" class="select" onchange="document.getElementById('filter_form').submit()"
                            {{ ! $selected_kelas ? 'disabled' : '' }} required>
                        <option value="">-- Pilih mata pelajaran --</option>
                        @foreach($mapels as $m)
                            <option value="{{ $m->id }}" {{ $selected_mapel == $m->id ? 'selected' : '' }}>{{ $m->nama_mapel }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <noscript>
                <button type="submit" class="btn btn-secondary mt-4">Tampilkan siswa</button>
            </noscript>
        </form>

        @if($selected_kelas && $selected_mapel)
            <form action="{{ route('nilai.store') }}" method="POST" class="mt-5 card overflow-hidden">
                @csrf
                <input type="hidden" name="kelas_id" value="{{ $selected_kelas }}">
                <input type="hidden" name="mapel_id" value="{{ $selected_mapel }}">

                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div>
                        <h2 class="text-[15px] font-bold text-slate-900">Daftar siswa</h2>
                        <p class="mt-0.5 text-[12px] text-slate-500">Nilai akhir dihitung otomatis: 30% tugas + 30% UTS + 40% UAS.</p>
                    </div>
                    <span class="badge badge-sea">{{ count($siswas) }} siswa</span>
                </div>

                @if(count($siswas) === 0)
                    <div class="empty">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gold-50 text-gold-600 ring-1 ring-inset ring-gold-200">
                            <x-icon name="exclamation" class="h-6 w-6" />
                        </span>
                        <div>
                            <p class="text-[15px] font-bold text-slate-800">Tidak ada siswa</p>
                            <p class="mt-1 text-[13px] text-slate-500">Belum ada siswa terdaftar di kelas ini.</p>
                        </div>
                    </div>
                @else
                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th class="w-36">NIS</th>
                                    <th>Nama siswa</th>
                                    <th class="w-28 text-center">Tugas</th>
                                    <th class="w-28 text-center">UTS</th>
                                    <th class="w-28 text-center">UAS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($siswas as $siswa)
                                    <tr>
                                        <td class="tnum text-[13px] font-semibold text-slate-600">{{ $siswa->nis }}</td>
                                        <td class="font-semibold text-slate-800">{{ $siswa->nama_siswa }}</td>
                                        @foreach(['nilai_tugas', 'nilai_uts', 'nilai_uas'] as $komponen)
                                            <td class="text-center">
                                                <input type="number" name="nilai_data[{{ $siswa->id }}][{{ $komponen }}]"
                                                       class="tnum w-20 rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-center text-sm font-semibold text-slate-800 focus:border-sea-500 focus:outline-none focus:ring-4 focus:ring-sea-100"
                                                       placeholder="0" min="0" max="100" required>
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 px-5 py-4">
                        <p class="text-[12px] text-slate-500">Nilai yang disimpan akan berstatus pending sampai divalidasi.</p>
                        <button type="submit" class="btn btn-primary">
                            <x-icon name="save" class="h-4 w-4" /> Simpan nilai kelas
                        </button>
                    </div>
                @endif
            </form>
        @else
            <div class="mt-5 card">
                <div class="empty">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                        <x-icon name="exclamation" class="h-6 w-6" />
                    </span>
                    <div>
                        <p class="text-[15px] font-bold text-slate-800">Pilih kelas dan mata pelajaran</p>
                        <p class="mt-1 text-[13px] text-slate-500">Daftar siswa muncul setelah keduanya dipilih.</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
