<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('dashboard')
                ->with('success', 'Selamat datang, ' . Auth::user()->name . '!');
        }

        return back()
            ->withErrors(['email' => 'Email atau kata sandi salah.'])
            ->withInput($request->only('email'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

public function register(Request $request)
{
    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email',
        'role'     => 'required|in:guru,siswa',
        'password' => 'required|min:8|confirmed',
        // Guru
        'sekolah'  => 'required_if:role,guru|nullable|string|max:255',
        // Siswa
        'nis'      => 'required_if:role,siswa|nullable|string',
        'kelas'    => 'required_if:role,siswa|nullable|in:X,XI,XII',
    ], [
        'name.required'     => 'Nama lengkap wajib diisi.',
        'email.unique'      => 'Email sudah digunakan.',
        'password.min'      => 'Kata sandi minimal 8 karakter.',
        'password.confirmed'=> 'Konfirmasi kata sandi tidak cocok.',
        'sekolah.required_if' => 'Nama sekolah wajib diisi untuk Guru BK.',
        'nis.required_if'   => 'NIS wajib diisi untuk Siswa.',
        'kelas.required_if' => 'Kelas wajib dipilih untuk Siswa.',
    ]);

    $user = User::create([
        'name'     => $request->name,
        'nip'      => '-',   // isi default karena kolom masih ada
        'email'    => $request->email,
        'role'     => $request->role,
        'sekolah'  => $request->role == 'guru' ? $request->sekolah : null,
        'password' => Hash::make($request->password),
    ]);

    Auth::login($user);
    $request->session()->regenerate();

    return redirect()->route('dashboard')
        ->with('success', 'Akun berhasil dibuat! Selamat datang, ' . $user->name . '!');
}

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Berhasil keluar!');
    }

    public function showForgot()
    {
        return view('auth.forgot');
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'Email tidak ditemukan.',
        ]);

        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        DB::table('password_resets')->where('email', $request->email)->delete();
        DB::table('password_resets')->insert([
            'email'      => $request->email,
            'otp'        => $otp,
            'expires_at' => Carbon::now()->addMinutes(10),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        try {
            Mail::to($request->email)->send(new \App\Mail\OtpMail($otp, $request->email));
        } catch (\Exception $e) {
            \Log::warning('Gagal kirim OTP: ' . $e->getMessage());
        }

        return redirect()->route('otp.form')
            ->with('otp_email', $request->email)
            ->with('success', 'Kode OTP dikirim ke email kamu.');
    }

    public function showOtp()
    {
        if (!session('otp_email')) return redirect()->route('forgot');
        return view('auth.otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp'   => 'required|digits:6',
        ]);

        $record = DB::table('password_resets')
            ->where('email', $request->email)
            ->where('otp', $request->otp)
            ->first();

        if (!$record) {
            return back()->withErrors(['otp' => 'Kode OTP salah.'])
                ->with('otp_email', $request->email);
        }

        if (Carbon::now()->isAfter($record->expires_at)) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa.'])
                ->with('otp_email', $request->email);
        }

        session(['otp_verified' => true, 'reset_email' => $request->email]);
        return redirect()->route('reset.form');
    }

    public function showReset()
    {
        if (!session('otp_verified')) return redirect()->route('forgot');
        return view('auth.reset');
    }

    public function resetPassword(Request $request)
    {
        if (!session('otp_verified')) return redirect()->route('forgot');

        $request->validate([
            'password' => 'required|min:8|confirmed',
        ], [
            'password.min'       => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi tidak cocok.',
        ]);

        User::where('email', session('reset_email'))
            ->update(['password' => Hash::make($request->password)]);

        DB::table('password_resets')->where('email', session('reset_email'))->delete();
        session()->forget(['otp_verified', 'reset_email', 'otp_email']);

        return redirect()->route('login')->with('success', 'Kata sandi berhasil direset!');
    }
}