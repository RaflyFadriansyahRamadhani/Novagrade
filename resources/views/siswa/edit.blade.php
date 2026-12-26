@extends('layout.app')

@section('content')

<h2>Edit Siswa</h2>

<form action="{{ route('siswa.update',$siswa->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label>NIS</label>

        <input type="text"
               name="nis"
               value="{{ $siswa->nis }}"
               class="form-control">

    </div>

    <div class="mb-3">

        <label>Nama Siswa</label>

        <input type="text"
               name="nama_siswa"
               value="{{ $siswa->nama_siswa }}"
               class="form-control">

    </div>

    <div class="mb-3">

        <label>Kelas</label>

        <select name="kelas_id"
                class="form-control">

            @foreach($kelas as $item)

            <option
                value="{{ $item->id }}"
                {{ $item->id == $siswa->kelas_id ? 'selected' : '' }}>

                {{ $item->nama_kelas }}

            </option>

            @endforeach

        </select>

    </div>

    <button class="btn btn-success">
        Update
    </button>

</form>

@endsection