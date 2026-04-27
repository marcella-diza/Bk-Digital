<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register — BK Digital</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-600 via-indigo-500 to-cyan-400 flex items-center justify-center p-4">

<div class="w-full max-w-lg">
    <div class="bg-white rounded-3xl shadow-2xl p-8">

        {{-- Logo --}}
        <div class="flex items-center gap-3 mb-6">
            <div class="w-11 h-11 bg-indigo-600 rounded-xl flex items-center justify-center text-white text-xl">🛡️</div>
            <span class="text-2xl font-extrabold text-indigo-600">BK Digital</span>
        </div>

        <h1 class="text-2xl font-extrabold text-slate-800 mb-1">Buat Akun Baru</h1>
        <p class="text-slate-400 text-sm mb-6">Daftar untuk mulai menggunakan BK Digital</p>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 rounded-xl px-4 py-3 text-sm font-semibold mb-5">
                ❌ {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            {{-- PILIH ROLE --}}
            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 mb-3">Daftar sebagai</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="role-card cursor-pointer">
                        <input type="radio" name="role" value="guru" class="hidden" {{ old('role','guru') == 'guru' ? 'checked' : '' }} onchange="toggleRole()">
                        <div class="role-box border-2 rounded-2xl p-4 text-center transition-all border-indigo-500 bg-indigo-50" id="box-guru">
                            <div class="text-3xl mb-2">👨‍🏫</div>
                            <div class="font-bold text-slate-700 text-sm">Guru BK</div>
                            <div class="text-xs text-slate-400 mt-1">Konselor sekolah</div>
                        </div>
                    </label>
                    <label class="role-card cursor-pointer">
                        <input type="radio" name="role" value="siswa" class="hidden" {{ old('role') == 'siswa' ? 'checked' : '' }} onchange="toggleRole()">
                        <div class="role-box border-2 rounded-2xl p-4 text-center transition-all border-slate-200 bg-white" id="box-siswa">
                            <div class="text-3xl mb-2">🎒</div>
                            <div class="font-bold text-slate-700 text-sm">Siswa</div>
                            <div class="text-xs text-slate-400 mt-1">Pelajar aktif</div>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Nama --}}
            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    placeholder="Nama lengkap kamu"
                    class="w-full px-4 py-3 rounded-xl border-2 border-slate-100 bg-slate-50 text-sm outline-none focus:border-indigo-500 focus:bg-white transition-all"
                    required>
            </div>

            {{-- Email --}}
            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    placeholder="email@contoh.com"
                    class="w-full px-4 py-3 rounded-xl border-2 border-slate-100 bg-slate-50 text-sm outline-none focus:border-indigo-500 focus:bg-white transition-all"
                    required>
            </div>

            {{-- Field khusus GURU --}}
            <div id="field-guru" class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Sekolah</label>
                <input type="text" name="sekolah" value="{{ old('sekolah') }}"
                    placeholder="Nama sekolah tempat mengajar"
                    class="w-full px-4 py-3 rounded-xl border-2 border-slate-100 bg-slate-50 text-sm outline-none focus:border-indigo-500 focus:bg-white transition-all">
            </div>

            {{-- Field khusus SISWA --}}
            <div id="field-siswa" class="mb-4 hidden">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">NIS</label>
                        <input type="text" name="nis" value="{{ old('nis') }}"
                            placeholder="Nomor Induk Siswa"
                            class="w-full px-4 py-3 rounded-xl border-2 border-slate-100 bg-slate-50 text-sm outline-none focus:border-indigo-500 focus:bg-white transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Kelas</label>
                        <select name="kelas"
                            class="w-full px-4 py-3 rounded-xl border-2 border-slate-100 bg-slate-50 text-sm outline-none focus:border-indigo-500 focus:bg-white transition-all appearance-none cursor-pointer">
                            <option value="">Pilih kelas...</option>
                            <option value="X" {{ old('kelas') == 'X' ? 'selected' : '' }}>Kelas X</option>
                            <option value="XI" {{ old('kelas') == 'XI' ? 'selected' : '' }}>Kelas XI</option>
                            <option value="XII" {{ old('kelas') == 'XII' ? 'selected' : '' }}>Kelas XII</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Password --}}
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Kata Sandi</label>
                    <input type="password" name="password"
                        placeholder="Min. 8 karakter"
                        class="w-full px-4 py-3 rounded-xl border-2 border-slate-100 bg-slate-50 text-sm outline-none focus:border-indigo-500 focus:bg-white transition-all"
                        required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Konfirmasi Sandi</label>
                    <input type="password" name="password_confirmation"
                        placeholder="Ulangi sandi"
                        class="w-full px-4 py-3 rounded-xl border-2 border-slate-100 bg-slate-50 text-sm outline-none focus:border-indigo-500 focus:bg-white transition-all"
                        required>
                </div>
            </div>

            <button type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3.5 rounded-xl transition-all shadow-lg shadow-indigo-200 active:scale-95">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center text-sm text-slate-400 mt-6">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-indigo-600 font-bold hover:underline">Masuk</a>
        </p>
    </div>
</div>

<script>
function toggleRole() {
    const guruSelected = document.querySelector('input[name="role"][value="guru"]').checked;

    // Field show/hide
    document.getElementById('field-guru').classList.toggle('hidden', !guruSelected);
    document.getElementById('field-siswa').classList.toggle('hidden', guruSelected);

    // Style kartu role
    document.getElementById('box-guru').className = guruSelected
        ? 'role-box border-2 rounded-2xl p-4 text-center transition-all border-indigo-500 bg-indigo-50'
        : 'role-box border-2 rounded-2xl p-4 text-center transition-all border-slate-200 bg-white';

    document.getElementById('box-siswa').className = !guruSelected
        ? 'role-box border-2 rounded-2xl p-4 text-center transition-all border-indigo-500 bg-indigo-50'
        : 'role-box border-2 rounded-2xl p-4 text-center transition-all border-slate-200 bg-white';
}

// Jalankan saat halaman load untuk set kondisi awal
toggleRole();
</script>

</body>
</html>