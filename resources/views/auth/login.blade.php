<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login - Access Maintenance</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            min-height: 100vh;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            width: 420px;
            max-width: 90%;
        }

        .login-card {
            background: white;
            border-radius: 14px;
            padding: 40px;
            box-shadow: 0 8px 30px rgba(0,0,0,.10);
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .wilmar-logo {
            width: 170px;
            height: 55px;
            margin: 0 auto 10px;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .wilmar-logo img {
            max-width: 170px;
            max-height: 55px;
            width: auto;
            height: auto;
            display: block;
            object-fit: contain;
        }

        .logo h1 {
            margin: 0;
            color: #0F9D8A;
            font-size: 23px;
        }

        .logo p {
            margin: 7px 0 0;
            color: #777;
            font-size: 13px;
        }

        .system-title {
            text-align: center;
            margin-bottom: 25px;
        }

        .system-title h2 {
            margin: 0;
            font-size: 18px;
            color: #333;
        }

        .system-title p {
            margin-top: 6px;
            color: #888;
            font-size: 12px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: bold;
            color: #444;
        }

        .form-group input {
            width: 100%;
            height: 44px;

            padding: 10px 12px;

            border: 1px solid #ced4da;
            border-radius: 7px;

            font-size: 14px;
            outline: none;
        }

        .form-group input:focus {
            border-color: #0F9D8A;
            box-shadow: 0 0 0 3px rgba(25,135,84,.10);
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 7px;

            margin-bottom: 20px;

            font-size: 13px;
            color: #666;
        }

        .remember input {
            width: 15px;
            height: 15px;
        }

        .error {
            background: #f8d7da;
            color: #842029;

            padding: 10px 12px;
            border-radius: 6px;

            margin-bottom: 18px;

            font-size: 13px;
        }

        .status {
            background: #d1e7dd;
            color: #0f5132;

            padding: 10px 12px;
            border-radius: 6px;

            margin-bottom: 18px;

            font-size: 13px;
        }

        .btn-login {
            width: 100%;
            height: 44px;

            border: none;
            border-radius: 7px;

            background: #0F9D8A;
            color: white;

            font-size: 14px;
            font-weight: bold;

            cursor: pointer;
        }

        .btn-login:hover {
            background: #157347;
        }

        .footer {
            text-align: center;

            margin-top: 25px;
            padding-top: 18px;

            border-top: 1px solid #eee;

            color: #999;
            font-size: 11px;
        }

    </style>

</head>


<body>


<div class="login-container">


    <div class="login-card">


        {{-- LOGO --}}

        <div class="logo">

            <div class="wilmar-logo">
        <img
            src="{{ asset('images/wilmar-logo.jpeg') }}"
            alt="Logo Wilmar"
        >
            </div>

            <h1>
                ACCESS MAINTENANCE
            </h1>

            <p>
                PT Wilmar
            </p>

        </div>


        {{-- JUDUL --}}

        <div class="system-title">

            <h2>
                Sistem Manajemen Maintenance
            </h2>

            <p>
                Silakan masuk untuk melanjutkan
            </p>

        </div>


        {{-- SESSION STATUS --}}

        @if (session('status'))

            <div class="status">

                {{ session('status') }}

            </div>

        @endif


        {{-- ERROR --}}

        @if ($errors->any())

            <div class="error">

                @foreach ($errors->all() as $error)

                    <div>
                        {{ $error }}
                    </div>

                @endforeach

            </div>

        @endif


        {{-- FORM LOGIN --}}

        <form
            method="POST"
            action="{{ route('login') }}"
        >

            @csrf


            {{-- EMAIL --}}

            <div class="form-group">

                <label for="email">
                    Email
                </label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Masukkan email"
                >

            </div>


            {{-- PASSWORD --}}

            <div class="form-group">

                <label for="password">
                    Password
                </label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                >

            </div>


            {{-- REMEMBER --}}

            <label class="remember">

                <input
                    type="checkbox"
                    name="remember"
                >

                Ingat saya

            </label>


            {{-- LOGIN --}}

            <button
                type="submit"
                class="btn-login"
            >

                MASUK

            </button>

        </form>


        {{-- FOOTER --}}

        <div class="footer">

            Sistem Informasi Manajemen Maintenance Access Gate

            <br>

            © {{ date('Y') }} PT Wilmar

        </div>


    </div>

</div>


</body>

</html>