@extends('layout.app')

@section('title', 'Mata Pelajaran')
@section('crumb', 'Data Master · Mata Pelajaran')

@section('content')
    <x-page-header title="Mata pelajaran" subtitle="Daftar mapel per jurusan yang bisa diploting ke kelas.">
        <x-slot:actions>
            <a href="{{ route('mapel.create') }}" class="btn btn-primary">
                <x-icon name="plus" class="h-4 w-4" /> Tambah mapel
            </a>
        </x-slot:actions>
    </x-page-header>

    <x-flash />

    <div class="card overflow-hidden">
        @if($mapel->isEmpty())
            <div class="empty">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                    <x-icon name="book" class="h-6 w-6" />
                </span>
                <div>
                    <p class="text-[15px] font-bold text-slate-800">Belum ada mata pelajaran</p>
                    <p class="mt-1 text-[13px] text-slate-500">Tambahkan mapel untuk menyusun kurikulum.</p>
                </div>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th class="w-14 text-center">No</th>
                            <th>Nama mata pelajaran</th>
                            <th class="w-32">Jurusan</th>
                            <th class="w-48 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mapel as $item)
                            <tr>
                                <td class="tnum text-center text-slate-400">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="flex items-center gap-2.5">
                                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-sea-50 text-sea-700">
                                            <x-icon name="book" class="h-4 w-4" />
                                        </span>
                                        <span class="font-semibold text-slate-800">{{ $item->nama_mapel }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge {{ $item->jurusan === 'IPA' ? 'badge-sea' : 'badge-slate' }}">{{ $item->jurusan }}</span>
                                </td>
                                <td>
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('mapel.edit', $item->id) }}" class="btn btn-secondary btn-sm">
                                            <x-icon name="pencil" class="h-3.5 w-3.5" /> Edit
                                        </a>
                                        <form action="{{ route('mapel.destroy', $item->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus mata pelajaran {{ $item->nama_mapel }}?')">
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
