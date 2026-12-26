@extends('layout.app')

@section('title', 'Data Guru')
@section('crumb', 'Data Master · Guru')

@section('content')
    <x-page-header title="Data guru" subtitle="Tenaga pendidik, NIP, dan akun login yang terhubung.">
        <x-slot:actions>
            <a href="{{ route('guru.create') }}" class="btn btn-primary">
                <x-icon name="user-plus" class="h-4 w-4" /> Tambah guru
            </a>
        </x-slot:actions>
    </x-page-header>

    <x-flash />

    <div class="card overflow-hidden">
        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="text-[15px] font-bold text-slate-900">Pengajar aktif</h2>
                <p class="mt-0.5 text-[12px] text-slate-500">Data induk guru dan NIP.</p>
            </div>
            <span class="badge badge-sea">{{ count($guru) }} guru</span>
        </div>

        @if(count($guru) === 0)
            <div class="empty">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                    <x-icon name="teacher" class="h-6 w-6" />
                </span>
                <div>
                    <p class="text-[15px] font-bold text-slate-800">Belum ada guru</p>
                    <p class="mt-1 text-[13px] text-slate-500">Tambahkan data pendidik untuk mulai menyusun ploting.</p>
                </div>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th class="w-14 text-center">No</th>
                            <th>NIP</th>
                            <th>Nama guru</th>
                            <th class="w-48 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($guru as $g)
                            <tr>
                                <td class="tnum text-center text-slate-400">{{ $loop->iteration }}</td>
                                <td><span class="tnum rounded-lg bg-slate-50 px-2 py-1 text-[13px] font-semibold text-slate-600 ring-1 ring-inset ring-slate-200">{{ $g->nip }}</span></td>
                                <td>
                                    <div class="flex items-center gap-2.5">
                                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-sea-50 text-[12px] font-bold text-sea-700">
                                            {{ strtoupper(substr($g->nama_guru, 0, 1)) }}
                                        </span>
                                        <span class="font-semibold text-slate-800">{{ $g->nama_guru }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('guru.edit', $g->id) }}" class="btn btn-secondary btn-sm">
                                            <x-icon name="pencil" class="h-3.5 w-3.5" /> Edit
                                        </a>
                                        <form action="{{ route('guru.destroy', $g->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus profil guru ini beserta relasi kurikulumnya?')">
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
