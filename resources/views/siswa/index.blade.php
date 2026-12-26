@extends('layout.app')
@section('content')

<h2>Data Siswa</h2>

<a href="{{ route('siswa.create') }}"
class="btn btn-primary mb-3">
Tambah Siswa
</a>

<table class="table table-bordered">

<thead>
<tr>
<th>NIS</th>
<th>Nama</th>
<th>Kelas</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

@foreach($siswa as $item)

<tr>

<td>{{ $item->nis }}</td>

<td>{{ $item->nama_siswa }}</td>

<td>{{ $item->kelas->nama_kelas }}</td>

<td>

<a href="{{ route('siswa.edit',$item->id) }}"
class="btn btn-warning">
Edit
</a>

<form action="{{ route('siswa.destroy',$item->id) }}"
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