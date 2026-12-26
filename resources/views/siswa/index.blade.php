@extends('layout.app')

@section('title', 'Data Siswa')
@section('crumb', 'Data Master · Siswa')

@section('content')
    <x-page-header title="Data siswa" subtitle="NIS, nama, dan kelas setiap siswa.">
        <x-slot:actions>
            <a href="{{ route('siswa.create') }}" class="btn btn-primary">
                <x-icon name="user-plus" class="h-4 w-4" /> Tambah siswa
            </a>
        </x-slot:actions>
    </x-page-header>

    <x-flash />

    <div class="card overflow-hidden">
        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="text-[15px] font-bold text-slate-900">Siswa terdaftar</h2>
                <p class="mt-0.5 text-[12px] text-slate-500">NIS dipakai siswa untuk mengecek nilainya.</p>
            </div>
            <span class="badge badge-sea">{{ $siswa->count() }} siswa</span>
        </div>

        @if($siswa->isEmpty())
            <div class="empty">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                    <x-icon name="student" class="h-6 w-6" />
                </span>
                <div>
                    <p class="text-[15px] font-bold text-slate-800">Belum ada siswa</p>
                    <p class="mt-1 text-[13px] text-slate-500">Tambahkan siswa dan tempatkan di kelasnya.</p>
                </div>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th class="w-14 text-center">No</th>
                            <th class="w-40">NIS</th>
                            <th>Nama siswa</th>
                            <th class="w-40">Kelas</th>
                            <th class="w-48 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($siswa as $item)
                            <tr>
                                <td class="tnum text-center text-slate-400">{{ $loop->iteration }}</td>
                                <td><span class="tnum text-[13px] font-semibold text-slate-600">{{ $item->nis }}</span></td>
                                <td>
                                    <div class="flex items-center gap-2.5">
                                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-sea-50 text-[12px] font-bold text-sea-700">
                                            {{ strtoupper(substr($item->nama_siswa, 0, 1)) }}
                                        </span>
                                        <span class="font-semibold text-slate-800">{{ $item->nama_siswa }}</span>
                                    </div>
                                </td>
                                <td><span class="badge badge-slate">{{ $item->kelas->nama_kelas ?? '-' }}</span></td>
                                <td>
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('siswa.edit', $item->id) }}" class="btn btn-secondary btn-sm">
                                            <x-icon name="pencil" class="h-3.5 w-3.5" /> Edit
                                        </a>
                                        <form action="{{ route('siswa.destroy', $item->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus data siswa {{ $item->nama_siswa }}?')">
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
