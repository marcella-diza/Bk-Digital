<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan | BK Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; }
    </style>
</head>
<body class="text-slate-800">

    <div class="max-w-6xl mx-auto px-4 py-12">

        {{-- HEADER --}}
        <header class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h1 class="text-4xl font-extrabold text-[#1e3a8a] mb-2">Buat Laporan Baru</h1>
                <p class="text-slate-500 text-lg font-medium">Sampaikan keluhanmu, kami siap membantu.</p>
            </div>
            <a href="{{ route('keluhan.index') }}" class="inline-flex items-center text-slate-500 hover:text-[#1e3a8a] font-bold transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali ke Daftar Keluhan
            </a>
        </header>

        {{-- Tampilkan error validasi jika ada --}}
        @if($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 rounded-2xl p-5">
            <p class="font-bold text-red-600 mb-2 text-sm uppercase tracking-wide">Mohon perbaiki kesalahan berikut:</p>
            <ul class="space-y-1">
                @foreach($errors->all() as $error)
                    <li class="text-red-500 text-sm font-medium flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-red-400 rounded-full flex-shrink-0"></span>
                        {{ $error }}
                    </li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- FORM UTAMA --}}
            <div class="lg:col-span-2">

                {{-- 
                    PERBAIKAN UTAMA: 
                    route('pengaduan.store') → route('keluhan.store')
                    Nama file input: evidence (sesuai kolom DB)
                --}}
                <form action="{{ route('keluhan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    {{-- Judul --}}
                    <div class="space-y-3">
                        <label class="text-sm font-bold text-slate-700 uppercase tracking-wider">
                            Judul Pengaduan <span class="text-red-400">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="title" 
                            value="{{ old('title') }}" 
                            placeholder="Apa inti masalah yang ingin dilaporkan?" 
                            class="w-full bg-[#f1f5f9] rounded-xl p-4 border-2 
                                   {{ $errors->has('title') ? 'border-red-400 bg-red-50' : 'border-transparent' }}
                                   focus:border-blue-500 focus:bg-white outline-none transition-all"
                        >
                        @error('title')
                            <p class="text-red-500 text-xs font-semibold flex items-center gap-1">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Kategori & Tanggal --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <label class="text-sm font-bold text-slate-700 uppercase tracking-wider">
                                Kategori <span class="text-red-400">*</span>
                            </label>
                            <select 
                                name="category" 
                                class="w-full bg-[#f1f5f9] rounded-xl p-4 border-2 border-transparent 
                                       focus:border-blue-500 focus:bg-white outline-none appearance-none cursor-pointer"
                            >
                                <option value="" disabled {{ old('category') ? '' : 'selected' }}>-- Pilih Kategori --</option>
                                <option value="bullying"  {{ old('category') == 'bullying'  ? 'selected' : '' }}>Bullying</option>
                                <option value="akademik"  {{ old('category') == 'akademik'  ? 'selected' : '' }}>Akademik</option>
                                <option value="pribadi"   {{ old('category') == 'pribadi'   ? 'selected' : '' }}>Masalah Pribadi</option>
                                <option value="kekerasan" {{ old('category') == 'kekerasan' ? 'selected' : '' }}>Kekerasan</option>
                                <option value="narkoba"   {{ old('category') == 'narkoba'   ? 'selected' : '' }}>Narkoba</option>
                                <option value="sarana"    {{ old('category') == 'sarana'    ? 'selected' : '' }}>Sarana Prasarana</option>
                                <option value="lainnya"   {{ old('category') == 'lainnya'   ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('category')
                                <p class="text-red-500 text-xs font-semibold">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="space-y-3">
                            <label class="text-sm font-bold text-slate-700 uppercase tracking-wider">
                                Tanggal Kejadian <span class="text-red-400">*</span>
                            </label>
                            <input 
                                type="date" 
                                name="incident_date" 
                                value="{{ old('incident_date', date('Y-m-d')) }}" 
                                max="{{ date('Y-m-d') }}"
                                class="w-full bg-[#f1f5f9] rounded-xl p-4 border-2 border-transparent 
                                       focus:border-blue-500 focus:bg-white outline-none"
                            >
                            @error('incident_date')
                                <p class="text-red-500 text-xs font-semibold">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="space-y-3">
                        <label class="text-sm font-bold text-slate-700 uppercase tracking-wider">
                            Deskripsi Lengkap <span class="text-red-400">*</span>
                        </label>
                        <textarea 
                            name="description" 
                            rows="6" 
                            placeholder="Ceritakan detail kejadiannya di sini. Semakin detail semakin mudah kami tindak lanjuti..." 
                            class="w-full bg-[#f1f5f9] rounded-xl p-4 border-2 
                                   {{ $errors->has('description') ? 'border-red-400 bg-red-50' : 'border-transparent' }}
                                   focus:border-blue-500 focus:bg-white outline-none transition-all resize-none"
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-xs font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 
                        Upload Bukti
                        PERBAIKAN: name="evidence" (sesuai kolom DB), bukan name="foto"
                        Preview foto ditampilkan setelah user memilih file
                    --}}
                    <div class="space-y-3">
                        <label class="text-sm font-bold text-slate-700 uppercase tracking-wider">
                            Unggah Bukti <span class="text-slate-400 font-normal normal-case">(Opsional, maks. 2MB)</span>
                        </label>
                        <div class="flex items-center justify-center w-full">
                            <label 
                                for="evidence"
                                class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed 
                                       border-slate-200 rounded-2xl cursor-pointer bg-slate-50 hover:bg-blue-50 
                                       hover:border-blue-300 transition-all" 
                                id="dropzone"
                            >
                                <div class="flex flex-col items-center justify-center pt-5 pb-6 text-slate-400" id="dropzoneText">
                                    <svg class="w-10 h-10 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    <p class="text-sm font-medium">Klik untuk pilih foto bukti</p>
                                    <p class="text-xs text-slate-300 mt-1">JPG, PNG, WEBP — Maks. 2MB</p>
                                </div>
                                {{-- Preview foto setelah dipilih --}}
                                <img id="previewImg" src="" alt="Preview" 
                                     class="hidden max-h-36 rounded-xl object-contain p-2">
                                {{-- Input file, name harus "evidence" --}}
                                <input type="file" name="evidence" id="evidence" accept="image/*" class="hidden">
                            </label>
                        </div>
                        @error('evidence')
                            <p class="text-red-500 text-xs font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Anonim & Tombol Submit --}}
                    <div class="pt-8 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-6">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input 
                                type="checkbox" 
                                name="is_anonymous" 
                                value="1" 
                                {{ old('is_anonymous') ? 'checked' : '' }}
                                class="w-5 h-5 rounded border-slate-300 text-blue-700 focus:ring-blue-500 transition-all cursor-pointer"
                            >
                            <div>
                                <span class="text-sm text-slate-700 font-bold group-hover:text-slate-900 block">
                                    Kirim sebagai Anonim
                                </span>
                                <span class="text-xs text-slate-400 font-medium">Identitas kamu tidak akan ditampilkan</span>
                            </div>
                        </label>
                        
                        <button 
                            type="submit" 
                            class="bg-[#1e3a8a] hover:bg-blue-800 text-white px-10 py-4 rounded-xl font-bold 
                                   shadow-lg shadow-blue-100 transition-all active:scale-95 flex items-center gap-2"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                            </svg>
                            Kirim Laporan
                        </button>
                    </div>

                </form>
            </div>

            {{-- SIDEBAR PANDUAN --}}
            <aside class="space-y-6">
                <div class="bg-[#f1f5f9] rounded-[2rem] p-8 border border-slate-100 shadow-sm">
                    <h3 class="text-lg font-bold text-[#1e3a8a] mb-6 uppercase tracking-wider">Panduan Pengisian</h3>
                    <ul class="space-y-5">
                        <li class="flex gap-4">
                            <div class="bg-white w-8 h-8 rounded-lg flex items-center justify-center font-bold text-blue-700 shrink-0 shadow-sm text-sm">1</div>
                            <p class="text-sm text-slate-600 leading-relaxed font-medium">Gunakan bahasa yang sopan dan jelas.</p>
                        </li>
                        <li class="flex gap-4">
                            <div class="bg-white w-8 h-8 rounded-lg flex items-center justify-center font-bold text-blue-700 shrink-0 shadow-sm text-sm">2</div>
                            <p class="text-sm text-slate-600 leading-relaxed font-medium">Sebutkan waktu dan tempat kejadian secara spesifik.</p>
                        </li>
                        <li class="flex gap-4">
                            <div class="bg-white w-8 h-8 rounded-lg flex items-center justify-center font-bold text-blue-700 shrink-0 shadow-sm text-sm">3</div>
                            <p class="text-sm text-slate-600 leading-relaxed font-medium">Sertakan foto bukti jika ada untuk mempercepat penanganan.</p>
                        </li>
                        <li class="flex gap-4">
                            <div class="bg-white w-8 h-8 rounded-lg flex items-center justify-center font-bold text-blue-700 shrink-0 shadow-sm text-sm">4</div>
                            <p class="text-sm text-slate-600 leading-relaxed font-medium">Centang "Anonim" jika tidak ingin identitasmu diketahui.</p>
                        </li>
                    </ul>
                </div>

                <div class="bg-[#1e3a8a] rounded-[2rem] p-8 text-white shadow-xl shadow-blue-200">
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2 uppercase tracking-wider">Privasi Terjamin</h3>
                    <p class="text-sm opacity-80 leading-relaxed font-medium">
                        Setiap laporan yang masuk akan ditangani secara profesional dan rahasia oleh tim BK kami.
                    </p>
                </div>
            </aside>

        </div>
    </div>

    {{-- JavaScript: Preview foto sebelum submit --}}
    <script>
        const inputEvidence = document.getElementById('evidence');
        const previewImg    = document.getElementById('previewImg');
        const dropzoneText  = document.getElementById('dropzoneText');

        inputEvidence.addEventListener('change', function () {
            const file = this.files[0];

            if (file) {
                // Validasi ukuran di sisi client (2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file terlalu besar! Maksimal 2MB.');
                    this.value = '';
                    previewImg.classList.add('hidden');
                    dropzoneText.classList.remove('hidden');
                    return;
                }

                // Tampilkan preview
                const reader = new FileReader();
                reader.onload = function (e) {
                    previewImg.src = e.target.result;
                    previewImg.classList.remove('hidden');
                    dropzoneText.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                previewImg.classList.add('hidden');
                dropzoneText.classList.remove('hidden');
            }
        });
    </script>

</body>
</html>