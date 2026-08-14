<?php

namespace App\Http\Controllers;

use App\Models\EmailOtp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class OtpController extends Controller
{
    public function show()
    {
        if (!session('otp_email')) {
            return redirect()
                ->route('users.create')
                ->with('error', 'Silakan daftar akun terlebih dahulu.');
        }

        return view('users.verify-otp');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits' => 'Kode OTP harus terdiri dari 6 digit.',
        ]);

        $email = session('otp_email');

        $otpData = EmailOtp::where('email', $email)->first();

        if (!$otpData) {
            return back()->withErrors([
                'otp' => 'Data OTP tidak ditemukan atau sudah digunakan.',
            ]);
        }

        // Cek masa berlaku OTP
        if (now()->greaterThan($otpData->expires_at)) {
            return back()->withErrors([
                'otp' => 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang.',
            ]);
        }

        // Cek OTP
        if (!Hash::check($request->otp, $otpData->otp)) {
            return back()->withErrors([
                'otp' => 'Kode OTP salah.',
            ]);
        }

        // Buat akun setelah OTP benar
        User::create([
            'name' => $otpData->name,
            'email' => $otpData->email,
            'password' => $otpData->password,
            'role' => $otpData->role,
            'email_verified_at' => now(),
        ]);

        // Hapus OTP setelah berhasil digunakan
        $otpData->delete();

        // Bersihkan session
        session()->forget('otp_email');

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun berhasil dibuat dan email telah diverifikasi.');
    }
}