
@extends('layout.app')

@section('content')

<h2>Data Kelas</h2>

<a href="{{ route('kelas.create') }}"
   class="btn btn-primary mb-3">
   Tambah Kelas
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
            <th>Nama Kelas</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>

    @foreach($kelas as $item)

    <tr>

        <td>{{ $loop->iteration }}</td>

        <td>{{ $item->nama_kelas }}</td>

        <td>

            <a href="{{ route('kelas.edit',$item->id) }}"
                class="btn btn-warning">
                Edit
            </a>

            <form action="{{ route('kelas.destroy',$item->id) }}"
                method="POST"
                style="display:inline;">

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