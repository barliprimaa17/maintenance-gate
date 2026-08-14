<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Verifikasi Email</title>
</head>

<body style="font-family: Arial, sans-serif; background:#f4f6f9; padding:30px;">

    <div style="
        max-width:500px;
        margin:auto;
        background:white;
        padding:30px;
        border-radius:12px;
        text-align:center;
    ">

        <h2 style="color:#0F9D8A;">
            Access Maintenance
        </h2>

        <p>
            Gunakan kode OTP berikut untuk memverifikasi email Anda:
        </p>

        <div style="
            font-size:32px;
            font-weight:bold;
            letter-spacing:8px;
            color:#0F9D8A;
            margin:25px 0;
        ">
            {{ $otp }}
        </div>

        <p>
            Kode ini berlaku selama <strong>5 menit</strong>.
        </p>

        <p style="color:#777; font-size:12px;">
            Jika Anda tidak melakukan pendaftaran akun,
            abaikan email ini.
        </p>

    </div>

</body>

</html>