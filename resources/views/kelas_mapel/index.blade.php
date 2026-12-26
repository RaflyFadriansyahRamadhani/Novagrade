@extends('layout.app')

@section('title', 'Ploting Kelas & Mapel')
@section('crumb', 'Kurikulum · Ploting')

@section('content')
    <x-page-header title="Ploting kurikulum" subtitle="Satu mata pelajaran diampu satu guru di satu kelas.">
        <x-slot:actions>
            <a href="{{ route('kelas-mapel.create') }}" class="btn btn-primary">
                <x-icon name="plus" class="h-4 w-4" /> Buat ploting
            </a>
        </x-slot:actions>
    </x-page-header>

    <x-flash />

    <div class="card overflow-hidden">
        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="text-[15px] font-bold text-slate-900">Pembagian tugas mengajar</h2>
                <p class="mt-0.5 text-[12px] text-slate-500">Kelas, mata pelajaran, dan guru pengampu.</p>
            </div>
            <span class="badge badge-sea">{{ $plotings->count() }} ploting</span>
        </div>

        @if($plotings->isEmpty())
            <div class="empty">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                    <x-icon name="link" class="h-6 w-6" />
                </span>
                <div>
                    <p class="text-[15px] font-bold text-slate-800">Belum ada ploting</p>
                    <p class="mt-1 text-[13px] text-slate-500">Hubungkan kelas, mapel, dan guru untuk mulai input nilai.</p>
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
                            <th class="w-14 text-center">No</th>
                            <th class="w-40">Kelas</th>
                            <th>Mata pelajaran</th>
                            <th>Guru pengampu</th>
                            <th class="w-32 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($plotings as $index => $p)
                            <tr>
                                <td class="tnum text-center text-slate-400">{{ $index + 1 }}</td>
                                <td><span class="badge badge-slate">{{ $p->kelas->nama_kelas ?? 'N/A' }}</span></td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <span class="font-semibold text-slate-800">{{ $p->mapel->nama_mapel ?? 'N/A' }}</span>
                                        <span class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">{{ $p->mapel->jurusan ?? '-' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="flex items-center gap-2.5">
                                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-sea-50 text-[11px] font-bold text-sea-700">
                                            {{ strtoupper(substr($p->guru->nama_guru ?? 'N', 0, 1)) }}
                                        </span>
                                        <span class="font-medium text-slate-700">{{ $p->guru->nama_guru ?? 'N/A' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="flex justify-end">
                                        <form action="{{ route('kelas-mapel.destroy', $p->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus ploting kurikulum ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <x-icon name="trash" class="h-3.5 w-3.5" /> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
