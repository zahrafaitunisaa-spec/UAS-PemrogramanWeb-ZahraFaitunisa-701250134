@extends('layout')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Data Mahasiswa</h4>
        <small class="text-muted">UIN Sultan Thaha Saifuddin Jambi</small>
    </div>
    <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary">+ Tambah Mahasiswa</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
<thead><tr><th>No</th><th>NIM</th><th>Nama</th><th>Prodi</th><th>Angkatan</th><th>Aksi</th></tr></thead>
<tbody>
@forelse($mahasiswa as $i => $m)
<tr>
    <td>{{ $i+1 }}</td>
    <td>{{ $m->nim }}</td>
    <td>{{ $m->nama }}</td>
    <td>{{ $m->prodi }}</td>
    <td>{{ $m->angkatan }}</td>
    <td>
        <a href="{{ route('mahasiswa.edit', $m->id) }}" class="btn btn-sm btn-warning">Edit</a>
        <form action="{{ route('mahasiswa.destroy', $m->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Hapus</button>
        </form>
    </td>
</tr>
@empty
<tr><td colspan="6" class="text-center">Belum ada data mahasiswa</td></tr>
@endforelse
</tbody>
</table>
@endsection