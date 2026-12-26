@extends('layout.app')

@section('title', 'Tambah Siswa')
@section('crumb', 'Data Master · Siswa · Tambah')

@section('content')
    <div class="mx-auto max-w-[600px]">
        <a href="{{ route('siswa.index') }}" class="mb-5 inline-flex items-center gap-1.5 text-[13px] font-semibold text-slate-500 transition hover:text-sea-700">
            <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Kembali ke data siswa
        </a>

        <x-page-header title="Tambah siswa" subtitle="NIS dibuat otomatis oleh sistem." />

        <x-flash />

        <form action="{{ route('siswa.store') }}" method="POST" id="siswaForm" class="card card-pad space-y-4">
            @csrf

            <div>
                <label class="label" for="nis-preview">NIS siswa</label>
                <div class="relative">
                    <input id="nis-preview" type="text" value="Dibuat otomatis oleh sistem"
                           class="input cursor-not-allowed bg-slate-50 pr-24 text-slate-400" readonly>
                    <span class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded-lg bg-white px-2 py-1 text-[10px] font-bold uppercase tracking-wide text-slate-400 ring-1 ring-inset ring-slate-200">otomatis</span>
                </div>
                @error('nis') <span class="error-text">{{ $message }}</span> @enderror
                <span class="hint">NIS harus berupa angka dan unik untuk setiap siswa.</span>
            </div>

            <div>
                <label class="label" for="nama_siswa">Nama siswa</label>
                <input id="nama_siswa" type="text" name="nama_siswa" value="{{ old('nama_siswa') }}"
                       class="input @error('nama_siswa') input-error @enderror"
                       placeholder="Nama lengkap siswa" minlength="3" maxlength="100" required autofocus>
                @error('nama_siswa') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="label" for="kelas_id">Kelas</label>
                <select id="kelas_id" name="kelas_id" class="select @error('kelas_id') input-error @enderror" required>
                    <option value="">-- Pilih kelas --</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
                @error('kelas_id') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-5">
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" id="submitBtn" class="btn btn-primary">
                    <x-icon name="save" class="h-4 w-4" /> Simpan siswa
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('siswaForm').addEventListener('submit', function () {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.textContent = 'Menyimpan...';
    });
</script>
@endpush
