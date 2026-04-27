<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Siswa::withCount('keluhans');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('nama','like',"%$s%")->orWhere('nis','like',"%$s%"));
        }
        if ($request->filled('kelas'))   $query->where('kelas', $request->kelas);
        if ($request->filled('jurusan')) $query->where('jurusan', $request->jurusan);

        $siswas = $query->orderBy('nama')->paginate(10)->withQueryString();
        return view('siswa.index', compact('siswas'));
    }

    public function show(Siswa $siswa)
    {
        $siswa->load(['keluhans' => fn($q) => $q->latest()->limit(5)]);
        return view('siswa.show', compact('siswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'    => 'required|max:255',
            'nis'     => 'required|unique:siswas,nis',
            'kelas'   => 'required|in:X,XI,XII',
            'jurusan' => 'required',
            'gender'  => 'required|in:Laki-laki,Perempuan',
        ], [
            'nama.required' => 'Nama siswa wajib diisi.',
            'nis.required'  => 'NIS wajib diisi.',
            'nis.unique'    => 'NIS sudah terdaftar.',
        ]);

        Siswa::create($request->all());
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nama'    => 'required|max:255',
            'nis'     => 'required|unique:siswas,nis,'.$siswa->id,
            'kelas'   => 'required|in:X,XI,XII',
            'jurusan' => 'required',
            'gender'  => 'required|in:Laki-laki,Perempuan',
        ]);
        $siswa->update($request->all());
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }
}