@extends('layout')
@section('content')
<h3>Data Mata Kuliah</h3>
<a href="{{ route('matkul.create') }}" class="btn btn-primary mb-3">+ Tambah Matkul</a>
<table class="table table-bordered">
    <tr><th>Kode</th><th>Nama Matkul</th><th>SKS</th><th>Aksi</th></tr>
    @foreach($matkuls as $m)
    <tr>
        <td>{{ $m->kode_matkul }}</td>
        <td>{{ $m->nama_matkul }}</td>
        <td>{{ $m->sks }}</td>
        <td>
            <a href="{{ route('matkul.edit', $m->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('matkul.destroy', $m->id) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection