<?php

namespace App\Http\Controllers;

use App\Models\Keluhan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KeluhanController extends Controller
{
    // Menampilkan daftar semua keluhan
    public function index(Request $request)
    {
        $query = Keluhan::with('user')->latest();

        // Filter pencarian
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Urutan
        if ($request->urutkan === 'Terlama') {
            $query->reorder('created_at', 'asc');
        }

        $pengaduans = $query->paginate(10)->withQueryString();

        return view('keluhan.index', compact('pengaduans'));
    }

    // Menampilkan form buat laporan
    public function create()
    {
        return view('keluhan.create');
    }

    // Menyimpan data laporan baru
    public function store(Request $request)
    {
        // Validasi — nama field HARUS sama dengan name= di form HTML
        $request->validate([
            'title'         => 'required|string|max:255',
            'category'      => 'required|string',
            'incident_date' => 'required|date|before_or_equal:today',
            'description'   => 'required|string|min:5',
            'evidence'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'title.required'         => 'Judul pengaduan wajib diisi.',
            'category.required'      => 'Kategori wajib dipilih.',
            'incident_date.required' => 'Tanggal kejadian wajib diisi.',
            'description.required'   => 'Deskripsi wajib diisi.',
            'description.min'        => 'Deskripsi minimal 5 karakter.',
            'evidence.image'         => 'File bukti harus berupa gambar.',
            'evidence.max'           => 'Ukuran foto maksimal 2MB.',
        ]);

        // Upload foto bukti jika ada
        $evidencePath = null;
        if ($request->hasFile('evidence')) {
            $evidencePath = $request->file('evidence')->store('evidence', 'public');
        }

        Keluhan::create([
            'user_id'       => Auth::id(),
            'title'         => $request->title,
            'category'      => $request->category,
            'incident_date' => $request->incident_date,
            'description'   => $request->description,
            'evidence'      => $evidencePath,
            'is_anonymous'  => $request->boolean('is_anonymous'),
            'status'        => 'Baru',
        ]);

        return redirect()->route('keluhan.index')
            ->with('success', 'Laporan berhasil terkirim!');
    }

    // Hapus keluhan
    public function destroy(Keluhan $keluhan)
    {
        // Hapus foto jika ada
        if ($keluhan->evidence) {
            Storage::disk('public')->delete($keluhan->evidence);
        }

        $keluhan->delete();

        return redirect()->route('keluhan.index')
            ->with('success', 'Laporan berhasil dihapus.');
    }
}