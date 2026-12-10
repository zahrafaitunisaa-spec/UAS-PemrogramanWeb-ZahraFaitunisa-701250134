<?php
// Sistem Pengelolaan Nilai Mahasiswa - UAS Pemrograman Web 2

namespace App\Http\Controllers;
use App\Models\Nilai;
use App\Models\Mahasiswa;
use App\Models\Matkul;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index()
    {
        $nilais = Nilai::with(['mahasiswa', 'matkul'])->get();
        return view('nilai.index', compact('nilais'));
    }

    public function create()
    {
        $mahasiswas = Mahasiswa::all();
        $matkuls = Matkul::all();
        return view('nilai.create', compact('mahasiswas', 'matkuls'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required',
            'matkul_id' => 'required',
            'nilai_angka' => 'required|integer|min:0|max:100',
        ]);

        $angka = $request->nilai_angka;

        if ($angka >= 85) $huruf = 'A';
        elseif ($angka >= 70) $huruf = 'B';
        elseif ($angka >= 55) $huruf = 'C';
        elseif ($angka >= 40) $huruf = 'D';
        else $huruf = 'E';

        $status = $angka >= 55 ? 'Lulus' : 'Tidak Lulus';

        Nilai::create([
            'mahasiswa_id' => $request->mahasiswa_id,
            'matkul_id' => $request->matkul_id,
            'nilai_angka' => $angka,
            'nilai_huruf' => $huruf,
            'status' => $status,
        ]);

        return redirect()->route('nilai.index');
    }

    public function edit(Nilai $nilai)
    {
        $mahasiswas = Mahasiswa::all();
        $matkuls = Matkul::all();
        return view('nilai.edit', compact('nilai', 'mahasiswas', 'matkuls'));
    }

    public function update(Request $request, Nilai $nilai)
    {
        $angka = $request->nilai_angka;

        if ($angka >= 85) $huruf = 'A';
        elseif ($angka >= 70) $huruf = 'B';
        elseif ($angka >= 55) $huruf = 'C';
        elseif ($angka >= 40) $huruf = 'D';
        else $huruf = 'E';

        $status = $angka >= 55 ? 'Lulus' : 'Tidak Lulus';

        $nilai->update([
            'mahasiswa_id' => $request->mahasiswa_id,
            'matkul_id' => $request->matkul_id,
            'nilai_angka' => $angka,
            'nilai_huruf' => $huruf,
            'status' => $status,
        ]);

        return redirect()->route('nilai.index');
    }

    public function destroy(Nilai $nilai)
    {
        $nilai->delete();
        return redirect()->route('nilai.index');
    }
}