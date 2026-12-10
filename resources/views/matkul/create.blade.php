@extends('layout')
@section('content')
<h3>Tambah Mata Kuliah</h3>
<form action="{{ route('matkul.store') }}" method="POST">
    @csrf
    <div class="mb-3"><label>Kode Matkul</label><input type="text" name="kode_matkul" class="form-control" required></div>
    <div class="mb-3"><label>Nama Matkul</label><input type="text" name="nama_matkul" class="form-control" required></div>
    <div class="mb-3"><label>SKS</label><input type="number" name="sks" class="form-control" required></div>
    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('matkul.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection