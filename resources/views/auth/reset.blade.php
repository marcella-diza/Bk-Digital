<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Sandi — BK Digital</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-600 via-indigo-500 to-cyan-400 flex items-center justify-center p-4">

<div class="w-full max-w-md">
    <div class="bg-white rounded-3xl shadow-2xl p-8">

        <div class="flex items-center gap-3 mb-8">
            <div class="w-11 h-11 bg-indigo-600 rounded-xl flex items-center justify-center text-white text-xl">🛡️</div>
            <span class="text-2xl font-extrabold text-indigo-600">BK Digital</span>
        </div>

        <h1 class="text-2xl font-extrabold text-slate-800 mb-1">Buat Sandi Baru 🔒</h1>
        <p class="text-slate-400 text-sm mb-7">Masukkan kata sandi baru untuk akun kamu.</p>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 rounded-xl px-4 py-3 text-sm font-semibold mb-5">
                ❌ {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('reset.password') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-2">Kata Sandi Baru</label>
                <input type="password" name="password"
                    placeholder="Min. 8 karakter"
                    class="w-full px-4 py-3 rounded-xl border-2 border-slate-100 bg-slate-50 text-sm outline-none focus:border-indigo-500 focus:bg-white transition-all @error('password') border-red-400 @enderror"
                    required autofocus>
                @error('password')
                    <p class="text-red-500 text-xs font-semibold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 mb-2">Konfirmasi Kata Sandi Baru</label>
                <input type="password" name="password_confirmation"
                    placeholder="Ulangi kata sandi baru"
                    class="w-full px-4 py-3 rounded-xl border-2 border-slate-100 bg-slate-50 text-sm outline-none focus:border-indigo-500 focus:bg-white transition-all"
                    required>
            </div>

            <button type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3.5 rounded-xl transition-all shadow-lg shadow-indigo-200 active:scale-95">
                Reset Kata Sandi
            </button>
        </form>
    </div>
</div>

</body>
</html>