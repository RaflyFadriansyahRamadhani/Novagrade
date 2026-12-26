@extends('layout.app')

@section('title', 'Buat Ploting')
@section('crumb', 'Kurikulum · Ploting · Buat')

@section('content')
    <div class="mx-auto max-w-[600px]">
        <a href="{{ route('kelas-mapel.index') }}" class="mb-5 inline-flex items-center gap-1.5 text-[13px] font-semibold text-slate-500 transition hover:text-sea-700">
            <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Kembali ke ploting
        </a>

        <x-page-header title="Buat ploting" subtitle="Tentukan kelas, mata pelajaran, lalu guru pengampu." />

        <x-flash />

        <form action="{{ route('kelas-mapel.store') }}" method="POST" class="card card-pad space-y-4">
            @csrf

            @php
                $langkah = [
                    ['kelas_id', 'Target kelas', $kelas, fn ($k) => $k->nama_kelas, 'school', 'Pilih kelas'],
                    ['mapel_id', 'Mata pelajaran', $mapels, fn ($m) => $m->nama_mapel . ' (' . $m->jurusan . ')', 'book', 'Pilih mata pelajaran'],
                    ['guru_id', 'Guru pengajar', $gurus, fn ($g) => $g->nama_guru, 'teacher', 'Pilih guru'],
                ];
            @endphp

            @foreach($langkah as $i => $row)
                @php [$name, $judul, $options, $label, $icon, $placeholder] = $row; @endphp
                <div>
                    <label class="label flex items-center gap-2" for="{{ $name }}">
                        <span class="flex h-5 w-5 items-center justify-center rounded-md bg-sea-50 text-[11px] font-bold text-sea-700">{{ $i + 1 }}</span>
                        {{ $judul }}
                    </label>
                    <select id="{{ $name }}" name="{{ $name }}" class="select @error($name) input-error @enderror" required>
                        <option value="">-- {{ $placeholder }} --</option>
                        @foreach($options as $opt)
                            <option value="{{ $opt->id }}" {{ old($name) == $opt->id ? 'selected' : '' }}>{{ $label($opt) }}</option>
                        @endforeach
                    </select>
                    @error($name) <span class="error-text">{{ $message }}</span> @enderror
                </div>
            @endforeach

            <p class="rounded-xl bg-slate-50 px-3.5 py-3 text-[12px] leading-relaxed text-slate-500">
                Satu kombinasi kelas dan mata pelajaran hanya boleh punya satu ploting. Data ganda akan ditolak sistem.
            </p>

            <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-5">
                <a href="{{ route('kelas-mapel.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <x-icon name="link" class="h-4 w-4" /> Simpan ploting
                </button>
            </div>
        </form>
    </div>
@endsection
