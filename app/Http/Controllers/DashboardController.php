<?php

namespace App\Http\Controllers;

use App\Models\Keluhan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // ============================================================
        // Kolom NYATA di tabel pengaduans kamu:
        // id, title, category, incident_date, description,
        // evidence, is_anonymous, created_at, updated_at
        //
        // Kolom status & prioritas TIDAK ADA — jadi tidak dipakai.
        // Kolom foto = evidence (bukan foto)
        // ============================================================

        // Total semua pengaduan
        $total = Keluhan::count();

        // Karena tidak ada kolom status, kita pakai logika berdasarkan waktu:
        // "Proses"  = laporan yang masuk bulan ini
        // "Selesai" = laporan dari bulan-bulan sebelumnya
        // Jika ingin status nyata, tambahkan kolom status ke tabel via migration.
        $proses = Keluhan::whereMonth('created_at', Carbon::now()->month)
                           ->whereYear('created_at', Carbon::now()->year)
                           ->count();

        $selesai = $total - $proses;

        // Laporan baru bulan ini (untuk greeting header)
        $baruBulanIni = $proses;

        // Persentase perubahan vs bulan lalu
        $bulanLalu = Keluhan::whereMonth('created_at', Carbon::now()->subMonth()->month)
                               ->whereYear('created_at', Carbon::now()->subMonth()->year)
                               ->count();

        $persentaseNaik = 0;
        if ($bulanLalu > 0) {
            $persentaseNaik = round((($baruBulanIni - $bulanLalu) / $bulanLalu) * 100);
        }

        // 5 laporan terbaru untuk tabel di dashboard
        $keluhans = Keluhan::latest()->take(5)->get();

        // 3 laporan terbaru untuk sidebar kanan
        $keluhanTerbaru = Keluhan::latest()->take(3)->get();

        // Data grafik batang 7 hari terakhir
        $hariLabels = [];
        $hariData   = [];
        $namaHari   = ['MIN', 'SEN', 'SEL', 'RAB', 'KAM', 'JUM', 'SAB'];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal     = Carbon::now()->subDays($i);
            $hariLabels[] = $namaHari[$tanggal->dayOfWeek];
            $hariData[]   = Keluhan::whereDate('created_at', $tanggal->toDateString())->count();
        }

        // Nama & role user yang sedang login
        $namaUser = auth()->user()->name ?? 'Konselor';
        $roleUser = auth()->user()->role ?? 'Konselor BK';

        return view('dashboard', compact(
            'total',
            'proses',
            'selesai',
            'keluhanTerbaru',
            'baruBulanIni',
            'hariLabels',
            'hariData',
            'persentaseNaik',
            'namaUser',
            'roleUser'
        ));
    }
}