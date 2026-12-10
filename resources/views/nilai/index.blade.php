@extends('layout')
@section('content')
<h3>Data Nilai Mahasiswa</h3>
<a href="{{ route('nilai.create') }}" class="btn btn-primary mb-3">+ Input Nilai</a>
<table class="table table-bordered">
    <tr><th>Mahasiswa</th><th>Matkul</th><th>Angka</th><th>Huruf</th><th>Status</th><th>Aksi</th></tr>
    @foreach($nilais as $n)
    <tr>
        <td>{{ $n->mahasiswa->nama }} ({{ $n->mahasiswa->nim }})</td>
        <td>{{ $n->matkul->nama_matkul }}</td>
        <td>{{ $n->nilai_angka }}</td>
        <td>{{ $n->nilai_huruf }}</td>
        <td>
            @if($n->status == 'Lulus')
                <span class="badge bg-success">Lulus</span>
            @else
                <span class="badge bg-danger">Tidak Lulus</span>
            @endif
        </td>
        <td>
            <a href="{{ route('nilai.edit', $n->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('nilai.destroy', $n->id) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection