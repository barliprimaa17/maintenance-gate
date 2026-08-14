<?php

namespace App\Http\Controllers;

use App\Mail\OtpMail;
use App\Models\EmailOtp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email:rfc,dns',
                'unique:users,email',
            ],

            'role' => 'required|in:admin,supervisor,teknisi',

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        // Hapus OTP lama untuk email yang sama
        EmailOtp::where('email', $request->email)->delete();

        // Generate OTP 6 digit
        $otp = (string) random_int(100000, 999999);

        // Simpan data sementara
        EmailOtp::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password),
            'otp' => Hash::make($otp),
            'expires_at' => now()->addMinutes(5),
        ]);

        // Simpan email di session untuk proses verifikasi
        session([
            'otp_email' => $request->email,
        ]);

        // Kirim OTP ke email
        Mail::to($request->email)->send(
            new OtpMail($otp)
        );

        return redirect()
            ->route('otp.verify')
            ->with('success', 'Kode OTP telah dikirim ke email Anda.');
    }
}