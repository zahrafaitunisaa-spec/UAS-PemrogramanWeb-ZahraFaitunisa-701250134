@extends('layout')
@section('content')
<h3>Edit Nilai</h3>
<form action="{{ route('nilai.update', $nilai->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Mahasiswa</label>
        <select name="mahasiswa_id" class="form-control" required>
            @foreach($mahasiswas as $m)
            <option value="{{ $m->id }}" {{ $nilai->mahasiswa_id == $m->id ? 'selected' : '' }}>{{ $m->nama }} - {{ $m->nim }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Mata Kuliah</label>
        <select name="matkul_id" class="form-control" required>
            @foreach($matkuls as $m)
            <option value="{{ $m->id }}" {{ $nilai->matkul_id == $m->id ? 'selected' : '' }}>{{ $m->nama_matkul }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3"><label>Nilai Angka (0-100)</label><input type="number" name="nilai_angka" class="form-control" value="{{ $nilai->nilai_angka }}" min="0" max="100" required></div>
    <button class="btn btn-success">Update</button>
    <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection