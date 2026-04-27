<?php

namespace App\Http\Controllers;

use App\Models\Keluhan;
use App\Models\JadwalKonseling;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $uid = Auth::id();

        $query = Keluhan::with('siswa')->where('user_id', $uid);
        if ($request->filled('bulan')) $query->whereMonth('created_at', $request->bulan);
        if ($request->filled('tahun')) $query->whereYear('created_at', $request->tahun);

        $keluhans     = $query->latest()->paginate(15)->withQueryString();
        $totalKeluhan = Keluhan::where('user_id', $uid)->count();
        $selesai      = Keluhan::where('user_id', $uid)->where('status','Selesai')->count();
        $proses       = Keluhan::where('user_id', $uid)->where('status','Proses')->count();
        $totalJadwal  = JadwalKonseling::where('user_id', $uid)->count();

        $kategoris = ['Bullying','Akademik','Keluarga','Pergaulan','Karir','Kesehatan Mental','Lainnya'];
        $freqData  = Keluhan::where('user_id', $uid)
            ->selectRaw('category as kategori, COUNT(*) as jumlah')
            ->groupBy('category')
            ->pluck('jumlah','kategori')
            ->toArray();

        $freqKategori = [];
        foreach ($kategoris as $k) {
            $freqKategori[$k] = $freqData[$k] ?? 0;
        }
        $maxFreq = max($freqKategori) ?: 1;

        arsort($freqKategori);
        $top3 = array_slice($freqKategori, 0, 3, true);
        $tahunList = range(Carbon::now()->year, 2023);

        return view('laporan.index', compact(
            'keluhans','totalKeluhan','selesai','proses',
            'totalJadwal','freqKategori','maxFreq','top3','tahunList','kategoris'
        ));
    }

    public function export(Request $request)
    {
        $uid      = Auth::id();
        $keluhans = Keluhan::where('user_id', $uid)
            ->when($request->bulan, fn($q) => $q->whereMonth('created_at', $request->bulan))
            ->when($request->tahun, fn($q) => $q->whereYear('created_at', $request->tahun))
            ->latest()->get();

        $filename = 'laporan-bk-' . now()->format('Y-m-d') . '.csv';
        $headers  = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($keluhans) {
            $f = fopen('php://output', 'w');
            fprintf($f, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($f, ['No','Judul','Kategori','Status','Tanggal']);
            foreach ($keluhans as $i => $k) {
                fputcsv($f, [
                    $i + 1,
                    $k->title,
                    $k->category,
                    $k->status,
                    $k->created_at->format('d/m/Y'),
                ]);
            }
            fclose($f);
        };

        return response()->stream($callback, 200, $headers);
    }
}