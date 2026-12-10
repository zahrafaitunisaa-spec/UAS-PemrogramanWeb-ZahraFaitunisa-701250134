@extends('layout')
@section('content')
<h3>Tambah Mahasiswa</h3>
<form action="{{ route('mahasiswa.store') }}" method="POST">
    @csrf
    <div class="mb-3"><label>NIM</label><input type="text" name="nim" class="form-control" required></div>
    <div class="mb-3"><label>Nama</label><input type="text" name="nama" class="form-control" required></div>
    <div class="mb-3"><label>Prodi</label><input type="text" name="prodi" class="form-control" required></div>
    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection