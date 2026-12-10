@extends('layout')
@section('content')
<h3>Edit Mahasiswa</h3>
<form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3"><label>NIM</label><input type="text" name="nim" class="form-control" value="{{ $mahasiswa->nim }}" required></div>
    <div class="mb-3"><label>Nama</label><input type="text" name="nama" class="form-control" value="{{ $mahasiswa->nama }}" required></div>
    <div class="mb-3"><label>Prodi</label><input type="text" name="prodi" class="form-control" value="{{ $mahasiswa->prodi }}" required></div>
    <button class="btn btn-success">Update</button>
    <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection