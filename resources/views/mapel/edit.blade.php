{{-- =========================================
     NOVAGRADE - EDIT MATA PELAJARAN

     Fungsi:
     Mengubah data mata pelajaran

========================================= --}}

@extends('layout.app')

@section('content')

<h2>Edit Mata Pelajaran</h2>

<form action="{{ route('mapel.update',$mapel->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label>Nama Mata Pelajaran</label>

        <input
            type="text"
            name="nama_mapel"
            class="form-control"
            value="{{ $mapel->nama_mapel }}">

    </div>

    <div class="mb-3">

        <label>Jurusan</label>

        <select
            name="jurusan"
            class="form-control">

            <option
                value="IPA"
                {{ $mapel->jurusan == 'IPA' ? 'selected' : '' }}>

                IPA

            </option>

            <option
                value="IPS"
                {{ $mapel->jurusan == 'IPS' ? 'selected' : '' }}>

                IPS

            </option>

        </select>

    </div>

    <button class="btn btn-success">

        Update

    </button>

    <a href="{{ route('mapel.index') }}"
       class="btn btn-secondary">

        Kembali

    </a>

</form>

@endsection