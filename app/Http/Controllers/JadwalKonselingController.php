<?php

namespace App\Http\Controllers;

use App\Models\JadwalKonseling;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JadwalKonselingController extends Controller
{
    public function index(Request $request)
    {
        $query = JadwalKonseling::with('siswa')->where('user_id', Auth::id());

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->whereHas('siswa', fn($x) => $x->where('nama', 'like', "%$s%"))
                  ->orWhere('topik', 'like', "%$s%");
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $jadwals = $query->orderBy('tanggal')->orderBy('waktu')->paginate(10)->withQueryString();
        $siswas  = Siswa::orderBy('nama')->get();

        return view('jadwal.index', compact('jadwals', 'siswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'topik'    => 'required|max:255',
            'tanggal'  => 'required|date',
            'waktu'    => 'required',
            'ruangan'  => 'nullable|max:100',
            'status'   => 'required',
            'catatan'  => 'nullable',
        ]);

        JadwalKonseling::create(array_merge(
            $request->only('siswa_id','topik','tanggal','waktu','ruangan','status','catatan'),
            ['user_id' => Auth::id()]
        ));

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil dibuat.');
    }

    public function update(Request $request, JadwalKonseling $jadwal)
    {
        abort_if($jadwal->user_id !== Auth::id(), 403);
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'topik'    => 'required|max:255',
            'tanggal'  => 'required|date',
            'waktu'    => 'required',
            'status'   => 'required',
        ]);
        $jadwal->update($request->only('siswa_id','topik','tanggal','waktu','ruangan','status','catatan'));
        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(JadwalKonseling $jadwal)
    {
        abort_if($jadwal->user_id !== Auth::id(), 403);
        $jadwal->delete();
        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil dihapus.');
    }
}