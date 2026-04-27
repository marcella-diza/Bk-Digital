<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BK Digital | Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8FAFC;
            overflow: hidden;
        }
        .sidebar-item { transition: all 0.2s; }
        .active-menu { background-color: #EEF2FF; color: #4F46E5; }
        .content-scroll::-webkit-scrollbar { width: 6px; }
        .content-scroll::-webkit-scrollbar-track { background: #F8FAFC; }
        .content-scroll::-webkit-scrollbar-thumb { background: #E2E8F0; border-radius: 10px; }
    </style>
</head>
<body class="flex h-screen text-slate-700">

    {{-- ===================== SIDEBAR ===================== --}}
    <aside class="w-72 bg-white border-r border-slate-100 flex flex-col flex-shrink-0 h-full">
        <div class="p-8">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-indigo-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-shield-heart text-white text-lg"></i>
                </div>
                <span class="text-xl font-extrabold tracking-tight text-slate-800">BK Digital</span>
            </div>
        </div>
        <nav class="flex-1 px-4 space-y-1">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl active-menu font-bold">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
            <a href="{{ route('keluhan.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-50 hover:text-slate-600 sidebar-item font-semibold">
                <i class="fas fa-clipboard-list"></i> Daftar Keluhan
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-50 hover:text-slate-600 sidebar-item font-semibold">
                <i class="fas fa-calendar-alt"></i> Jadwal Konseling
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-50 hover:text-slate-600 sidebar-item font-semibold">
                <i class="fas fa-users"></i> Data Siswa
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-50 hover:text-slate-600 sidebar-item font-semibold">
                <i class="fas fa-file-chart-pie"></i> Laporan
            </a>
        </nav>
        <div class="p-6 space-y-4">
            <a href="{{ route('keluhan.create') }}" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl font-bold text-sm shadow-lg shadow-indigo-100 transition block text-center">
                Buat Laporan Baru
            </a>
            <div class="pt-4 border-t border-slate-50">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 px-4 py-2 text-slate-400 hover:text-red-500 font-semibold transition w-full text-left">
                        <i class="fas fa-sign-out-alt"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ===================== MAIN ===================== --}}
    <main class="flex-1 overflow-y-auto content-scroll">
        <div class="p-8 lg:p-12 max-w-[1400px] mx-auto">

            {{-- HEADER --}}
            <header class="flex justify-between items-center mb-10">
                <div>
                    <h2 class="text-xs font-bold text-indigo-500 uppercase tracking-widest mb-1">Arsip Empati</h2>
                    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
                        Selamat
                        @php
                            $jam = \Carbon\Carbon::now()->hour;
                            echo $jam < 11 ? 'Pagi' : ($jam < 15 ? 'Siang' : 'Sore');
                        @endphp,
                        {{ $namaUser }}
                    </h1>
                    <p class="text-slate-400 text-sm mt-1 font-medium">
                        @if($baruBulanIni > 0)
                            Ada <strong class="text-indigo-500">{{ $baruBulanIni }} laporan</strong> masuk bulan ini.
                        @else
                            Belum ada laporan baru bulan ini.
                        @endif
                    </p>
                </div>
                <div class="flex items-center gap-6">
                    <div class="hidden md:flex items-center gap-2 bg-white px-4 py-2 rounded-xl border border-slate-100 shadow-sm">
                        <i class="fas fa-calendar text-indigo-500"></i>
                        <span class="text-sm font-bold text-slate-600">
                            {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                        </span>
                    </div>
                    <div class="flex items-center gap-3 border-l pl-6 border-slate-200">
                        <div class="text-right">
                            <p class="text-sm font-bold text-slate-800 leading-tight">{{ $namaUser }}</p>
                            <p class="text-[10px] font-bold text-slate-400 uppercase">{{ $roleUser }}</p>
                        </div>
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($namaUser) }}&background=4F46E5&color=fff"
                             class="w-11 h-11 rounded-full ring-2 ring-white shadow-md">
                    </div>
                </div>
            </header>

            {{-- ===================== KARTU STATISTIK ===================== --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">

                {{-- Total --}}
                <div class="bg-white p-7 rounded-[2.5rem] shadow-sm border border-slate-50 flex items-center gap-6 hover:shadow-md transition">
                    <div class="w-16 h-16 bg-indigo-50 text-indigo-600 rounded-3xl flex items-center justify-center text-2xl flex-shrink-0">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-400 uppercase tracking-wide">Total Pengaduan</p>
                        <h3 class="text-4xl font-black text-slate-800">{{ $total }}</h3>
                        @if($persentaseNaik > 0)
                            <p class="text-[11px] text-emerald-500 font-bold mt-1"><i class="fas fa-arrow-up"></i> +{{ $persentaseNaik }}% dari bulan lalu</p>
                        @elseif($persentaseNaik < 0)
                            <p class="text-[11px] text-rose-500 font-bold mt-1"><i class="fas fa-arrow-down"></i> {{ $persentaseNaik }}% dari bulan lalu</p>
                        @else
                            <p class="text-[11px] text-slate-400 font-bold mt-1">Sama seperti bulan lalu</p>
                        @endif
                    </div>
                </div>

                {{-- Proses (bulan ini) --}}
                <div class="bg-white p-7 rounded-[2.5rem] shadow-sm border border-slate-50 flex items-center gap-6 hover:shadow-md transition">
                    <div class="w-16 h-16 bg-amber-50 text-amber-500 rounded-3xl flex items-center justify-center text-2xl flex-shrink-0">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-400 uppercase tracking-wide">Bulan Ini</p>
                        <h3 class="text-4xl font-black text-slate-800">{{ $proses }}</h3>
                        @if($proses > 0)
                            <span class="text-[10px] bg-amber-50 text-amber-600 px-2 py-1 rounded-md font-bold mt-2 inline-block">Perlu Perhatian</span>
                        @else
                            <span class="text-[10px] bg-emerald-50 text-emerald-600 px-2 py-1 rounded-md font-bold mt-2 inline-block">Aman ✓</span>
                        @endif
                    </div>
                </div>

                {{-- Selesai (bulan-bulan lalu) --}}
                <div class="bg-white p-7 rounded-[2.5rem] shadow-sm border border-slate-50 flex items-center gap-6 hover:shadow-md transition">
                    <div class="w-16 h-16 bg-emerald-50 text-emerald-600 rounded-3xl flex items-center justify-center text-2xl flex-shrink-0">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-400 uppercase tracking-wide">Bulan Sebelumnya</p>
                        <h3 class="text-4xl font-black text-slate-800">{{ $selesai }}</h3>
                        <p class="text-[11px] text-slate-400 font-bold mt-1">
                            @if($total > 0)
                                {{ round(($selesai / $total) * 100) }}% dari total
                            @else
                                Belum ada data
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            {{-- ===================== GRID BAWAH ===================== --}}
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-10">
                <div class="xl:col-span-2 space-y-10">

                    {{-- GRAFIK --}}
                    <div class="bg-white p-8 rounded-[3rem] shadow-sm border border-slate-50">
                        <div class="flex justify-between items-center mb-8">
                            <h4 class="text-lg font-extrabold text-slate-800">Tren Pengaduan Mingguan</h4>
                            <span class="text-xs font-bold bg-indigo-50 text-indigo-500 px-4 py-2 rounded-xl">7 Hari Terakhir</span>
                        </div>
                        <div class="h-64">
                            <canvas id="weeklyChart"></canvas>
                        </div>
                    </div>

                    {{-- TABEL LAPORAN TERBARU --}}
                    <div class="bg-white p-8 rounded-[3rem] shadow-sm border border-slate-50">
                        <div class="flex justify-between items-center mb-8">
                            <h4 class="text-lg font-extrabold text-slate-800">Laporan Masuk Terbaru</h4>
                            <a href="{{ route('keluhan.index') }}" class="text-xs font-bold text-indigo-500 hover:underline">Lihat Semua</a>
                        </div>

                        @if($keluhanTerbaru->isEmpty())
                            <div class="flex flex-col items-center justify-center py-10 text-slate-300 gap-3">
                                <i class="fas fa-folder-open text-4xl"></i>
                                <p class="font-semibold text-slate-400">Belum ada laporan masuk.</p>
                            </div>
                        @else
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="text-slate-400 text-[11px] font-bold uppercase tracking-widest border-b border-slate-50">
                                    <tr>
                                        <th class="pb-4 text-left">Pelapor</th>
                                        <th class="pb-4 text-left">Judul Laporan</th>
                                        <th class="pb-4 text-center">Kategori</th>
                                        <th class="pb-4 text-center">Tanggal</th>
                                        <th class="pb-4 text-center">Bukti</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    @foreach($keluhanTerbaru as $p)
                                    <tr class="group hover:bg-slate-50/50 transition">

                                        {{-- Kolom Pelapor: pakai is_anonymous --}}
                                        <td class="py-5">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 bg-indigo-50 rounded-full flex items-center justify-center font-bold text-indigo-400 text-xs flex-shrink-0">
                                                    @if($p->is_anonymous)
                                                        <i class="fas fa-user-secret"></i>
                                                    @else
                                                        {{ strtoupper(substr($p->title, 0, 1)) }}
                                                    @endif
                                                </div>
                                                <div>
                                                    <p class="text-sm font-bold text-slate-800">
                                                        {{ $p->is_anonymous ? 'Anonim' : 'Terverifikasi' }}
                                                   </p>
                                                    <p class="text-[10px] font-bold text-slate-400 uppercase">
                                                        ID: BK-{{ str_pad($p->id, 4, '0', STR_PAD_LEFT) }}
                                                    </p>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- Kolom Judul: pakai title --}}
                                        <td class="py-5 text-sm font-medium text-slate-600">
                                            {{ Str::limit($p->title, 35) }}
                                        </td>

                                        {{-- Kolom Kategori: pakai category --}}
                                        <td class="py-5 text-center">
                                            @php
                                                $catColors = [
                                                    'bullying'  => 'bg-rose-50 text-rose-500',
                                                    'kekerasan' => 'bg-orange-50 text-orange-500',
                                                    'narkoba'   => 'bg-purple-50 text-purple-500',
                                                ];
                                                $catColor = $catColors[strtolower($p->category)] ?? 'bg-indigo-50 text-indigo-500';
                                            @endphp
                                            <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider {{ $catColor }}">
                                                {{ $p->category }}
                                            </span>
                                        </td>

                                        {{-- Kolom Tanggal: pakai created_at --}}
                                        <td class="py-5 text-center text-xs font-semibold text-slate-500">
                                            {{ \Carbon\Carbon::parse($p->created_at)->diffForHumans() }}
                                        </td>

                                        {{-- Kolom Bukti: pakai evidence (bukan foto) --}}
                                        <td class="py-5 text-center">
                                            @if($p->evidence)
                                                <a href="{{ asset('storage/' . $p->evidence) }}"
                                                   target="_blank"
                                                   title="Lihat Bukti"
                                                   class="text-indigo-400 hover:text-indigo-600 transition">
                                                    <i class="fas fa-image text-base"></i>
                                                </a>
                                            @else
                                                <span class="text-slate-200" title="Tidak ada bukti">
                                                    <i class="fas fa-image text-base"></i>
                                                </span>
                                            @endif
                                        </td>

                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- SIDEBAR KANAN: KELUHAN TERBARU --}}
                <div class="bg-white p-8 rounded-[3rem] shadow-sm border border-slate-50 h-fit sticky top-0">
                    <h4 class="text-lg font-extrabold text-slate-800 mb-8 tracking-tight">Keluhan Terbaru</h4>

                    @if($keluhanTerbaru->isEmpty())
                        <div class="flex flex-col items-center py-8 text-slate-300 gap-3">
                            <i class="fas fa-inbox text-4xl"></i>
                            <p class="text-sm text-slate-400 font-semibold">Belum ada keluhan.</p>
                        </div>
                    @else
                    @php
                        $iconList  = ['fa-bullhorn', 'fa-brain', 'fa-users-slash', 'fa-heart-broken', 'fa-exclamation-circle'];
                        $colorList = ['text-purple-500 bg-purple-50', 'text-indigo-500 bg-indigo-50', 'text-rose-500 bg-rose-50'];
                    @endphp
                    <div class="space-y-8">
                        @foreach($keluhanTerbaru as $i => $keluhan)
                        <div class="flex gap-5 relative">
                            @if(!$loop->last)
                                <div class="absolute left-6 top-12 w-[1px] h-10 bg-slate-100"></div>
                            @endif
                            <div class="w-12 h-12 {{ $colorList[$i % count($colorList)] }} rounded-2xl flex-shrink-0 flex items-center justify-center text-lg">
                                <i class="fas {{ $iconList[$i % count($iconList)] }}"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase">
                                    {{ \Carbon\Carbon::parse($keluhan->created_at)->diffForHumans() }}
                                </p>
                                {{-- Pakai title (bukan keluhan/nama) --}}
                                <h5 class="text-sm font-extrabold text-slate-800 mt-0.5">
                                    {{ Str::limit($keluhan->title, 28) }}
                                </h5>
                                {{-- Pakai is_anonymous & category --}}
                                <p class="text-xs font-medium text-slate-500">
                                    {{ $keluhan->is_anonymous ? 'Anonim' : 'Terverifikasi' }}
                                    &bull; {{ strtoupper($keluhan->category) }}
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif

                    <a href="{{ route('keluhan.index') }}"
                       class="block text-center w-full mt-10 py-4 border border-slate-100 rounded-2xl text-slate-500 text-xs font-bold hover:bg-slate-50 transition">
                        Lihat Semua Keluhan →
                    </a>
                </div>
            </div>
        </div>
    </main>

    {{-- ===================== GRAFIK JS ===================== --}}
    <script>
        const hariLabels = @json($hariLabels);
        const hariData   = @json($hariData);

        // Bar tertinggi dapat warna indigo, sisanya abu
        const maxVal   = Math.max(...hariData);
        const maxIndex = hariData.lastIndexOf(maxVal);

        const ctx = document.getElementById('weeklyChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: hariLabels,
                datasets: [{
                    label: 'Laporan',
                    data: hariData,
                    backgroundColor: (context) => context.dataIndex === maxIndex ? '#4F46E5' : '#E2E8F0',
                    borderRadius: 12,
                    barThickness: 35,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { display: false },
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: { font: { size: 10, weight: 'bold' }, color: '#94A3B8' }
                    }
                }
            }
        });
    </script>

</body>
</html>