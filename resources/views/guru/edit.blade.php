{{-- =========================================
     NOVAGRADE - EDIT GURU

     Fungsi:
     Mengubah data guru

========================================= --}}

@extends('layout.app')

@section('content')

<h2>Edit Guru</h2>

<form action="{{ route('guru.update',$guru->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label>NIP</label>

        <input
            type="text"
            name="nip"
            value="{{ $guru->nip }}"
            class="form-control"
            required>

    </div>

    <div class="mb-3">

        <label>Nama Guru</label>

        <input
            type="text"
            name="nama_guru"
            value="{{ $guru->nama_guru }}"
            class="form-control"
            required>

    </div>

    <button class="btn btn-success">

        Update

    </button>

    <a href="{{ route('guru.index') }}"
       class="btn btn-secondary">

        Kembali

    </a>

</form>

@endsection