<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Keluhan | BK Digital</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        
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

        /* Modal Foto */
        #fotoModal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(0,0,0,0.75);
            backdrop-filter: blur(6px);
            align-items: center;
            justify-content: center;
        }
        #fotoModal.active { display: flex; }
        #fotoModal img {
            max-width: 90vw;
            max-height: 82vh;
            border-radius: 1.5rem;
            box-shadow: 0 25px 60px rgba(0,0,0,0.5);
            object-fit: contain;
        }
        #fotoModal .modal-box {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }
        #fotoModal .modal-close {
            position: absolute;
            top: -1rem;
            right: -1rem;
            width: 2.5rem;
            height: 2.5rem;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1rem;
            color: #475569;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            transition: all 0.2s;
            z-index: 10;
        }
        #fotoModal .modal-close:hover { background: #fee2e2; color: #ef4444; transform: scale(1.1); }
        #fotoModal .modal-actions { display: flex; gap: 0.75rem; }
        #fotoModal .btn-download {
            padding: 0.5rem 1.25rem;
            background: #4F46E5;
            color: white;
            border-radius: 0.75rem;
            font-weight: 700;
            font-size: 0.8rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            transition: background 0.2s;
        }
        #fotoModal .btn-download:hover { background: #4338CA; }
        #fotoModal .btn-newtab {
            padding: 0.5rem 1.25rem;
            background: rgba(255,255,255,0.15);
            color: white;
            border-radius: 0.75rem;
            font-weight: 700;
            font-size: 0.8rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            border: 1px solid rgba(255,255,255,0.3);
            transition: background 0.2s;
        }
        #fotoModal .btn-newtab:hover { background: rgba(255,255,255,0.25); }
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
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-50 hover:text-slate-600 sidebar-item font-semibold">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
            <a href="{{ route('keluhan.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl active-menu font-bold">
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

    {{-- ===================== MAIN CONTENT ===================== --}}
    <main class="flex-1 overflow-y-auto content-scroll p-8 lg:p-12">
        <div class="max-w-[1400px] mx-auto">
            
            <header class="flex justify-between items-center mb-10">
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Daftar Keluhan</h1>
                    <p class="text-slate-400 text-sm mt-1 font-medium">Pantau semua laporan yang masuk di sini.</p>
                </div>
                <div class="bg-indigo-50 text-indigo-600 font-bold text-sm px-4 py-2 rounded-xl">
                    {{ $pengaduans->total() }} Laporan
                </div>
            </header>

            {{-- ===================== FORM FILTER ===================== --}}
            <form action="{{ route('keluhan.index') }}" method="GET" id="filterForm">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
                    
                    {{-- Search --}}
                    <div class="flex items-center gap-2 w-full max-w-lg">
                        <div class="relative flex-1">
                            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                            <input 
                                type="text" 
                                name="search" 
                                id="inputSearch"
                                value="{{ request('search') }}" 
                                placeholder="Cari judul laporan..." 
                                class="w-full pl-11 pr-4 py-3 rounded-2xl bg-white border border-slate-200 
                                       focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 
                                       transition shadow-sm outline-none text-sm font-medium"
                            >
                        </div>
                        <button type="submit" 
                            class="px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold 
                                   rounded-2xl transition shadow-sm text-sm flex items-center gap-2 flex-shrink-0">
                            <i class="fas fa-search"></i> Cari
                        </button>
                        @if(request('search'))
                        <a href="{{ route('keluhan.index', ['urutkan' => request('urutkan', 'Terbaru')]) }}" 
                           title="Hapus pencarian"
                           class="px-4 py-3 bg-rose-50 hover:bg-rose-100 text-rose-400 hover:text-rose-600 font-bold 
                                  rounded-2xl transition text-sm flex items-center flex-shrink-0">
                            <i class="fas fa-times"></i>
                        </a>
                        @endif
                    </div>

                    {{-- Sort --}}
                    <div class="flex items-center gap-3">
                        {{-- Pertahankan nilai search saat sort berubah --}}
                        <input type="hidden" name="search" value="{{ request('search') }}">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Urutkan:</span>
                        <select name="urutkan" onchange="document.getElementById('filterForm').submit()" 
                            class="bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-semibold outline-none cursor-pointer focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                            <option value="Terbaru" {{ request('urutkan', 'Terbaru') == 'Terbaru' ? 'selected' : '' }}>🕐 Terbaru</option>
                            <option value="Terlama" {{ request('urutkan') == 'Terlama' ? 'selected' : '' }}>🕰️ Terlama</option>
                        </select>
                    </div>
                </div>
            </form>

            {{-- ===================== TABEL ===================== --}}
            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-50 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-50/50 border-b border-slate-100">
                            <tr>
                                <th class="px-8 py-5 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Judul & Pelapor</th>
                                <th class="px-8 py-5 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Kategori</th>
                                <th class="px-8 py-5 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Tanggal Kejadian</th>
                                <th class="px-8 py-5 text-center text-xs font-bold text-slate-400 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($pengaduans as $item)
                            <tr class="hover:bg-slate-50/50 transition group">

                                {{-- Judul & Pelapor --}}
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 bg-indigo-50 text-indigo-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                            <i class="fas fa-file-alt"></i>
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-800 leading-none mb-1">{{ $item->title }}</p>
                                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tight">
                                                {{ $item->is_anonymous ? '🔒 Identitas Anonim' : '✅ Identitas Terverifikasi' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Kategori --}}
                                <td class="px-8 py-6">
                                    @php
                                        $categoryColors = [
                                            'bullying'   => 'bg-rose-50 text-rose-500',
                                            'kekerasan'  => 'bg-orange-50 text-orange-500',
                                            'narkoba'    => 'bg-purple-50 text-purple-500',
                                            'lainnya'    => 'bg-slate-100 text-slate-500',
                                        ];
                                        $colorClass = $categoryColors[strtolower($item->category)] ?? 'bg-indigo-50 text-indigo-500';
                                    @endphp
                                    <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest {{ $colorClass }}">
                                        {{ $item->category }}
                                    </span>
                                </td>

                                {{-- Tanggal Kejadian --}}
                                <td class="px-8 py-6 text-sm font-semibold text-slate-600">
                                    <i class="far fa-calendar-alt mr-2 text-slate-300"></i>
                                    {{ \Carbon\Carbon::parse($item->incident_date)->translatedFormat('d F Y') }}
                                </td>

                                {{-- Aksi --}}
                                <td class="px-8 py-6">
                                    <div class="flex items-center justify-center gap-4">

                                        {{-- 
                                            PERBAIKAN: Kolom foto di DB namanya "evidence", bukan "foto"
                                            Foto ditampilkan di modal preview, bukan buka tab baru langsung
                                        --}}
                                        @if($item->evidence)
                                            <button 
                                                type="button" 
                                                onclick="bukaFoto('{{ asset('storage/' . $item->evidence) }}')"
                                                title="Lihat Bukti Foto"
                                                class="text-indigo-400 hover:text-indigo-600 transition hover:scale-110 transform">
                                                <i class="fas fa-image text-lg"></i>
                                            </button>
                                        @else
                                            <span class="text-slate-200 cursor-not-allowed" title="Tidak ada foto bukti">
                                                <i class="fas fa-image text-lg"></i>
                                            </span>
                                        @endif

                                        {{-- Tombol Hapus --}}
                                        <button 
                                            type="button" 
                                            onclick="confirmDelete({{ $item->id }})" 
                                            title="Hapus Laporan"
                                            class="text-rose-300 hover:text-rose-500 transition hover:scale-110 transform">
                                            <i class="fas fa-trash-alt text-lg"></i>
                                        </button>

                                        {{-- Hidden Form Hapus --}}
                                        <form id="delete-form-{{ $item->id }}" action="{{ route('keluhan.destroy', $item->id) }}" method="POST" class="hidden">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-8 py-20 text-center">
                                    <div class="flex flex-col items-center gap-3 text-slate-300">
                                        <i class="fas fa-folder-open text-5xl"></i>
                                        <p class="font-semibold text-slate-400">Tidak ada laporan yang ditemukan.</p>
                                        @if(request('search'))
                                            <p class="text-sm text-slate-400">
                                                Hasil pencarian untuk <strong class="text-indigo-400">"{{ request('search') }}"</strong> tidak ada.
                                            </p>
                                            <a href="{{ route('keluhan.index') }}" class="text-sm text-indigo-500 hover:underline font-semibold mt-1">
                                                ← Tampilkan semua laporan
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($pengaduans->hasPages())
                <div class="px-8 py-5 border-t border-slate-50 flex items-center justify-between">
                    <p class="text-sm text-slate-400 font-medium">
                        Menampilkan {{ $pengaduans->firstItem() }}–{{ $pengaduans->lastItem() }} dari {{ $pengaduans->total() }} laporan
                    </p>
                    <div>
                        {{ $pengaduans->appends(request()->query())->links() }}
                    </div>
                </div>
                @endif
            </div>

        </div>
    </main>

    {{-- ===================== MODAL PREVIEW FOTO ===================== --}}
    <div id="fotoModal" onclick="tutupFotoJikaBackground(event)">
        <div class="modal-box">
            <button class="modal-close" onclick="tutupFoto()" title="Tutup">
                <i class="fas fa-times"></i>
            </button>
            <img id="fotoPreview" src="" alt="Bukti Foto">
            <div class="modal-actions">
                <a id="btnDownload" href="" download class="btn-download">
                    <i class="fas fa-download"></i> Unduh Foto
                </a>
                <a id="btnNewTab" href="" target="_blank" class="btn-newtab">
                    <i class="fas fa-external-link-alt"></i> Buka Tab Baru
                </a>
            </div>
        </div>
    </div>

    {{-- ===================== JAVASCRIPT ===================== --}}
    <script>
        // Modal foto
        function bukaFoto(url) {
            document.getElementById('fotoPreview').src = url;
            document.getElementById('btnDownload').href = url;
            document.getElementById('btnNewTab').href = url;
            document.getElementById('fotoModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function tutupFoto() {
            document.getElementById('fotoModal').classList.remove('active');
            document.getElementById('fotoPreview').src = '';
            document.body.style.overflow = '';
        }

        function tutupFotoJikaBackground(event) {
            if (event.target === document.getElementById('fotoModal')) tutupFoto();
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') tutupFoto();
        });

        // Konfirmasi hapus
        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus laporan ini?',
                text: "Data yang sudah dihapus tidak bisa dikembalikan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-trash-alt mr-1"></i> Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: '!rounded-3xl',
                    confirmButton: '!rounded-xl !bg-rose-500',
                    cancelButton: '!rounded-xl',
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }

        // Notifikasi session
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2500,
                timerProgressBar: true,
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: "{{ session('error') }}",
            });
        @endif
    </script>

</body>
</html>