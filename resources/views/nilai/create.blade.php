@extends('layout')
@section('content')
<h3>Input Nilai</h3>
<form action="{{ route('nilai.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Mahasiswa</label>
        <select name="mahasiswa_id" class="form-control" required>
            <option value="">-- Pilih Mahasiswa --</option>
            @foreach($mahasiswas as $m)
            <option value="{{ $m->id }}">{{ $m->nama }} - {{ $m->nim }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Mata Kuliah</label>
        <select name="matkul_id" class="form-control" required>
            <option value="">-- Pilih Matkul --</option>
            @foreach($matkuls as $m)
            <option value="{{ $m->id }}">{{ $m->nama_matkul }} ({{ $m->kode_matkul }})</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3"><label>Nilai Angka (0-100)</label><input type="number" name="nilai_angka" class="form-control" min="0" max="100" required></div>
    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection