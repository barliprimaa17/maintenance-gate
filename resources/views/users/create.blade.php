@extends('layouts.app')

@section('title', 'Tambah Akun')

@section('content')

<div class="content-box">

    <h1>Tambah Akun</h1>

    <p>
        Tambahkan akun pengguna baru ke sistem.
    </p>

    @if($errors->any())

        <div class="error"
             style="
                background:#f8d7da;
                color:#842029;
                padding:12px;
                border-radius:6px;
                margin-bottom:15px;
             ">

            <strong>Terjadi kesalahan:</strong>

            <ul style="margin-bottom:0;">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form
        action="{{ route('users.store') }}"
        method="POST"
    >

        @csrf

        <label>
            Nama
        </label>

        <input
            type="text"
            name="name"
            value="{{ old('name') }}"
            placeholder="Masukkan nama"
            required
        >

        <br><br>

        <label>
            Email
        </label>

        <input
            type="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="contoh@gmail.com"
            required
        >

        <small style="color:#777;">
            Email harus valid karena kode OTP akan dikirim ke alamat ini.
        </small>

        <br><br>

        <label>
            Role
        </label>

        <select name="role" required>

            <option value="">
                -- Pilih Role --
            </option>

            <option
                value="admin"
                {{ old('role') == 'admin' ? 'selected' : '' }}
            >
                Admin
            </option>

            <option
                value="supervisor"
                {{ old('role') == 'supervisor' ? 'selected' : '' }}
            >
                Supervisor
            </option>

            <option
                value="teknisi"
                {{ old('role') == 'teknisi' ? 'selected' : '' }}
            >
                Teknisi
            </option>

        </select>

        <br><br>

        <label>
            Password
        </label>

        <input
            type="password"
            name="password"
            placeholder="Minimal 8 karakter"
            required
        >

        <br><br>

        <label>
            Konfirmasi Password
        </label>

        <input
            type="password"
            name="password_confirmation"
            placeholder="Ulangi password"
            required
        >

        <br><br>

        <button
            type="submit"
            class="btn-add"
        >
            Kirim OTP
        </button>

        <a
            href="{{ route('users.index') }}"
            class="btn"
        >
            Kembali
        </a>

    </form>

</div>

@endsection