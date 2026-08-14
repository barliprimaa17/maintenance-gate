@extends('layouts.app')

@section('title', 'Verifikasi OTP')

@section('content')

<div class="content-box" style="max-width:600px; margin:auto;">

    <h1>Verifikasi Email</h1>

    <p>
        Masukkan kode OTP yang telah dikirim ke email Anda.
    </p>

    @if(session('success'))

        <div class="success">
            {{ session('success') }}
        </div>

    @endif

    @if($errors->any())

        <div style="
            background:#f8d7da;
            color:#842029;
            padding:12px;
            border-radius:6px;
            margin-bottom:15px;
        ">

            @foreach($errors->all() as $error)

                <div>
                    {{ $error }}
                </div>

            @endforeach

        </div>

    @endif

    <form
        action="{{ route('otp.verify.process') }}"
        method="POST"
    >

        @csrf

        <label>
            Kode OTP
        </label>

        <input
            type="text"
            name="otp"
            maxlength="6"
            inputmode="numeric"
            placeholder="Masukkan 6 digit OTP"
            style="
                font-size:24px;
                text-align:center;
                letter-spacing:8px;
            "
            required
        >

        <br><br>

        <button
            type="submit"
            class="btn-add"
        >
            Verifikasi OTP
        </button>

    </form>

    <p style="
        margin-top:20px;
        color:#777;
        font-size:13px;
    ">
        Kode OTP berlaku selama 5 menit.
    </p>

</div>

@endsection