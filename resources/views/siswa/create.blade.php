@extends('layout.app')

@section('content')

<form action="{{ route('siswa.store') }}" method="POST" class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow-md" id="siswaForm">
    @csrf
    
    <h2 class="text-2xl font-bold mb-6 text-gray-800 border-b pb-2">Tambah Data Siswa</h2>
    
    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-2">NIS Siswa</label>
        <input type="text" class="form-control" placeholder="Dibuat otomatis oleh sistem..." readonly>
        @error('nis') 
            <small class="text-red-500 text-sm mt-1 block">{{ $message }}</small> 
        @enderror
        <small class="text-gray-500 text-xs mt-1 block">* Harus berupa angka</small>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-2">Nama Siswa</label>
        <input type="text" 
               name="nama_siswa" 
               id="nama_siswa"
               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('nama_siswa') border-red-500 @enderror" 
               value="{{ old('nama_siswa') }}" 
               required
               minlength="3"
               maxlength="100">
        @error('nama_siswa') 
            <small class="text-red-500 text-sm mt-1 block">{{ $message }}</small> 
        @enderror
    </div>

    <div class="mb-6">
        <label class="block text-gray-700 font-medium mb-2">Kelas</label>
        <select name="kelas_id" 
                id="kelas_id"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('kelas_id') border-red-500 @enderror" 
                required>
            <option value="">-- Pilih Kelas --</option>
            @foreach($kelas as $k)
                <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                    {{ $k->nama_kelas }}
                </option>
            @endforeach
        </select>
        @error('kelas_id') 
            <small class="text-red-500 text-sm mt-1 block">{{ $message }}</small> 
        @enderror
    </div>

    <div class="flex gap-3">
        <button type="submit" 
                id="submitBtn"
                class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-md transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">
            Simpan Siswa
        </button>
        
        <a href="{{ route('siswa.index') }}" 
           class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-md transition duration-200 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 text-center">
            Batal
        </a>
    </div>
</form>

<script>
document.getElementById('siswaForm').addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Menyimpan...';
    
    // Form akan tetap ter-submit
    // Jika ada error dari server, tombol akan aktif kembali (perlu penanganan di sisi server)
});
</script>

@endsection 