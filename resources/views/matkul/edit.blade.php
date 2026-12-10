@extends('layout')
@section('content')
<h3>Edit Mata Kuliah</h3>
<form action="{{ route('matkul.update', $matkul->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3"><label>Kode Matkul</label><input type="text" name="kode_matkul" class="form-control" value="{{ $matkul->kode_matkul }}" required></div>
    <div class="mb-3"><label>Nama Matkul</label><input type="text" name="nama_matkul" class="form-control" value="{{ $matkul->nama_matkul }}" required></div>
    <div class="mb-3"><label>SKS</label><input type="number" name="sks" class="form-control" value="{{ $matkul->sks }}" required></div>
    <button class="btn btn-success">Update</button>
    <a href="{{ route('matkul.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection