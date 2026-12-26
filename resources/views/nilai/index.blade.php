@extends('layout.app')

@section('title', 'Input & Validasi Nilai')
@section('crumb', 'Akademik · Nilai')

@section('content')
    <x-page-header title="Input & validasi nilai" subtitle="Nilai yang sudah divalidasi langsung muncul di halaman cek nilai siswa.">
        <x-slot:actions>
            <a href="{{ route('nilai.create') }}" class="btn btn-primary">
                <x-icon name="plus" class="h-4 w-4" /> Input nilai baru
            </a>
        </x-slot:actions>
    </x-page-header>

    <x-flash />

    @forelse($groupedNilais as $namaKelas => $mapels)
        <section class="mb-8">
            <div class="mb-3 flex items-center gap-3">
                <span class="inline-flex items-center gap-2 rounded-full bg-sea-900 px-3.5 py-1.5 text-[13px] font-bold text-white">
                    <x-icon name="school" class="h-3.5 w-3.5 text-gold-400" />
                    {{ $namaKelas }}
                </span>
                <span class="h-px flex-1 bg-slate-200"></span>
            </div>

            <div class="space-y-4">
                @foreach($mapels as $namaMapel => $listNilai)
                    <div class="card overflow-hidden">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-sea-50 text-sea-700">
                                    <x-icon name="book" class="h-4 w-4" />
                                </span>
                                <h3 class="text-[14px] font-bold text-slate-900">{{ $namaMapel }}</h3>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="badge badge-slate">{{ $listNilai->count() }} nilai</span>
                                <span class="badge badge-lulus">{{ $listNilai->where('is_validated', true)->count() }} terverifikasi</span>
                            </div>
                        </div>

                        <div class="table-wrap">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Nama siswa</th>
                                        <th class="text-center">Tugas <span class="font-normal text-slate-400">30%</span></th>
                                        <th class="text-center">UTS <span class="font-normal text-slate-400">30%</span></th>
                                        <th class="text-center">UAS <span class="font-normal text-slate-400">40%</span></th>
                                        <th class="text-center">Nilai akhir</th>
                                        <th class="text-center">Kelulusan</th>
                                        <th class="text-center">Verifikasi</th>
                                        <th class="text-right">Tindakan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($listNilai as $nilai)
                                        <tr>
                                            <td class="font-semibold text-slate-800">{{ $nilai->siswa->nama_siswa ?? 'N/A' }}</td>
                                            <td class="tnum text-center text-slate-500">{{ $nilai->nilai_tugas }}</td>
                                            <td class="tnum text-center text-slate-500">{{ $nilai->nilai_uts }}</td>
                                            <td class="tnum text-center text-slate-500">{{ $nilai->nilai_uas }}</td>
                                            <td class="text-center">
                                                <span class="tnum text-[15px] font-extrabold {{ $nilai->status === 'Lulus' ? 'text-sea-700' : 'text-rose-600' }}">{{ $nilai->nilai_akhir }}</span>
                                            </td>
                                            <td class="text-center">
                                                @if($nilai->status === 'Lulus')
                                                    <span class="badge badge-lulus">Lulus</span>
                                                @else
                                                    <span class="badge badge-gagal">Tidak lulus</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($nilai->is_validated)
                                                    <span class="badge badge-lulus">
                                                        <x-icon name="check-circle" class="h-3 w-3" /> Terverifikasi
                                                    </span>
                                                @else
                                                    <span class="badge badge-pending">
                                                        <x-icon name="exclamation" class="h-3 w-3" /> Pending
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="flex items-center justify-end gap-2">
                                                    @if(! $nilai->is_validated)
                                                        <form action="{{ route('nilai.validasi', $nilai->id) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm {{ Auth::user()->role === 'guru' ? 'btn-primary' : 'btn-secondary' }}">
                                                                <x-icon name="check" class="h-3.5 w-3.5" /> Validasi
                                                            </button>
                                                        </form>
                                                    @endif

                                                    @if(Auth::user()->role === 'admin')
                                                        <form action="{{ route('nilai.destroy', $nilai->id) }}" method="POST"
                                                              onsubmit="return confirm('Hapus data nilai ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" title="Hapus nilai"
                                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-rose-200 text-rose-600 transition hover:border-rose-300 hover:bg-rose-50">
                                                                <x-icon name="trash" class="h-4 w-4" />
                                                                <span class="sr-only">Hapus nilai</span>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @empty
        <div class="card">
            <div class="empty">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                    <x-icon name="clipboard" class="h-7 w-7" />
                </span>
                <div>
                    <p class="text-[16px] font-bold text-slate-800">Belum ada data nilai</p>
                    <p class="mt-1 max-w-sm text-[13px] text-slate-500">Belum ada nilai yang terdaftar atau ditugaskan kepada Anda semester ini.</p>
                </div>
                <a href="{{ route('nilai.create') }}" class="btn btn-primary btn-sm">
                    <x-icon name="plus" class="h-3.5 w-3.5" /> Input nilai
                </a>
            </div>
        </div>
    @endforelse
@endsection
