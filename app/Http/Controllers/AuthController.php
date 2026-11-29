<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login admin.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    /**
     * Proses autentikasi login admin.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang di Panel Admin, ' . Auth::user()->name . '!');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai.',
        ])->onlyInput('email');
    }

    /**
     * Proses logout admin.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar dari portal admin.');
    }

    /**
     * Tampilkan halaman form lupa kata sandi.
     */
    public function showForgotPassword()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.forgot-password');
    }

    /**
     * Kirim kode OTP 6-digit untuk reset kata sandi.
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Alamat email tidak terdaftar sebagai administrator Kelurahan Palanro.',
            ])->withInput();
        }

        // Generate kode OTP 6-digit numerik
        $otp = (string) random_int(100000, 999999);

        // Simpan ke tabel password_reset_tokens
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => Hash::make($otp),
                'created_at' => now(),
            ]
        );

        // Simpan ke sesi untuk keperluan verifikasi dan kemudahan demo/lokal
        session([
            'password_reset_email' => $request->email,
            'password_reset_otp' => $otp,
            'password_reset_expires' => now()->addMinutes(10)->timestamp,
        ]);

        return redirect()->route('password.otp.show')
            ->with('success', "Kode verifikasi OTP telah dibuat untuk {$request->email}.")
            ->with('demo_otp', $otp);
    }

    /**
     * Tampilkan halaman input verifikasi OTP.
     */
    public function showVerifyOtp()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        $email = session('password_reset_email');

        if (!$email) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Sesi telah kedaluwarsa. Silakan masukkan email Anda kembali.']);
        }

        return view('auth.verify-otp', [
            'email' => $email,
        ]);
    }

    /**
     * Validasi kode OTP yang diinputkan pengguna.
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'string', 'size:6'],
        ], [
            'otp.required' => 'Kode OTP 6-digit wajib diisi.',
            'otp.size' => 'Kode OTP harus terdiri dari 6 digit angka.',
        ]);

        $email = session('password_reset_email');

        if (!$email) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Sesi verifikasi telah kedaluwarsa. Silakan mulai kembali.']);
        }

        // Cek waktu kedaluwarsa (10 menit)
        $expires = session('password_reset_expires', 0);
        if (now()->timestamp > $expires) {
            return back()->withErrors([
                'otp' => 'Kode OTP telah kedaluwarsa (berlaku 10 menit). Silakan klik "Kirim Ulang Kode OTP".',
            ]);
        }

        // Cek kesesuaian OTP dengan DB atau sesi
        $record = DB::table('password_reset_tokens')->where('email', $email)->first();
        $isValid = false;

        if ($record && Hash::check($request->otp, $record->token)) {
            $isValid = true;
        } elseif ($request->otp === session('password_reset_otp')) {
            $isValid = true;
        }

        if (!$isValid) {
            return back()->withErrors([
                'otp' => 'Kode verifikasi OTP salah. Silakan periksa kembali 6 digit kode yang diterima.',
            ]);
        }

        // Tandai bahwa email ini telah lolos verifikasi OTP
        $resetToken = Str::random(60);
        session([
            'password_reset_verified' => true,
            'password_reset_token' => $resetToken,
        ]);

        return redirect()->route('password.reset')
            ->with('success', 'Verifikasi OTP berhasil! Silakan tentukan kata sandi baru Anda.');
    }

    /**
     * Kirim ulang kode OTP.
     */
    public function resendOtp()
    {
        $email = session('password_reset_email');

        if (!$email) {
            return redirect()->route('password.request');
        }

        $otp = (string) random_int(100000, 999999);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => Hash::make($otp),
                'created_at' => now(),
            ]
        );

        session([
            'password_reset_otp' => $otp,
            'password_reset_expires' => now()->addMinutes(10)->timestamp,
        ]);

        return back()
            ->with('success', 'Kode OTP baru telah dikirimkan.')
            ->with('demo_otp', $otp);
    }

    /**
     * Tampilkan halaman ganti kata sandi baru.
     */
    public function showResetPassword()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        if (!session('password_reset_verified') || !session('password_reset_email')) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Silakan verifikasi kode OTP terlebih dahulu sebelum mengganti kata sandi.']);
        }

        return view('auth.reset-password', [
            'email' => session('password_reset_email'),
        ]);
    }

    /**
     * Eksekusi pembaruan kata sandi baru ke database.
     */
    public function resetPassword(Request $request)
    {
        if (!session('password_reset_verified') || !session('password_reset_email')) {
            return redirect()->route('password.request');
        }

        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak sesuai.',
        ]);

        $email = session('password_reset_email');
        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Pengguna tidak ditemukan. Silakan ulangi proses.']);
        }

        // Perbarui password
        $user->password = Hash::make($request->password);
        $user->save();

        // Hapus token reset dari DB dan session
        DB::table('password_reset_tokens')->where('email', $email)->delete();
        session()->forget([
            'password_reset_email',
            'password_reset_otp',
            'password_reset_expires',
            'password_reset_verified',
            'password_reset_token',
        ]);

        return redirect()->route('login')
            ->with('success', 'Kata sandi berhasil diperbarui! Silakan masuk dengan kata sandi baru Anda.');
    }
}
