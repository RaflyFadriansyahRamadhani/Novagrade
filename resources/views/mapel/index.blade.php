{{-- =========================================
     NOVAGRADE - HALAMAN DATA MATA PELAJARAN

     Fungsi:
     Menampilkan seluruh data mata pelajaran

========================================= --}}

@extends('layout.app')

@section('content')

<h2>Data Mata Pelajaran</h2>

<a href="{{ route('mapel.create') }}"
   class="btn btn-primary mb-3">

    Tambah Mata Pelajaran

</a>

@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif

<table class="table table-bordered">

    <thead>

        <tr>

            <th>No</th>
            <th>Nama Mata Pelajaran</th>
            <th>Jurusan</th>
            <th>Aksi</th>

        </tr>

    </thead>

    <tbody>

    @foreach($mapel as $item)

    <tr>

        <td>{{ $loop->iteration }}</td>

        <td>{{ $item->nama_mapel }}</td>

        <td>{{ $item->jurusan }}</td>

        <td>

            <a href="{{ route('mapel.edit',$item->id) }}"
               class="btn btn-warning">

                Edit

            </a>

            <form
                action="{{ route('mapel.destroy',$item->id) }}"
                method="POST"
                style="display:inline">

                @csrf
                @method('DELETE')

                <button class="btn btn-danger">

                    Hapus

                </button>

            </form>

        </td>

    </tr>

    @endforeach

    </tbody>

</table>

@endsection