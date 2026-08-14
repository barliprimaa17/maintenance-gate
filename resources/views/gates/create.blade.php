<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Gate</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 40px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 15px;
            box-sizing: border-box;
        }

        button {
            background: #0F9D8A;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 6px;
            cursor: pointer;
        }

        a {
            text-decoration: none;
            margin-left: 10px;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Tambah Data Gate</h1>

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('gates.store') }}" method="POST">

        @csrf

        <label>Kode Gate</label>
        <input type="text" name="kode_gate"
               placeholder="Contoh: G-001"
               value="{{ old('kode_gate') }}">

        <label>Nama Gate</label>
        <input type="text" name="nama_gate"
               placeholder="Contoh: Gate Utama"
               value="{{ old('nama_gate') }}">

        <label>Lokasi</label>
        <input type="text" name="lokasi"
               placeholder="Contoh: Pintu Masuk Utama"
               value="{{ old('lokasi') }}">

        <label>Jenis Gate</label>
        <input type="text" name="jenis_gate"
               placeholder="Contoh: Gate Kendaraan"
               value="{{ old('jenis_gate') }}">

        <label>Status</label>
        <select name="status">
            <option value="Normal">Normal</option>
            <option value="Maintenance">Maintenance</option>
            <option value="Rusak">Rusak</option>
        </select>

        <label>Keterangan</label>
        <textarea name="keterangan"
                  rows="4"
                  placeholder="Keterangan tambahan"></textarea>

        <button type="submit">
            Simpan
        </button>

        <a href="{{ route('gates.index') }}">
            Kembali
        </a>

    </form>

</div>

</body>
</html>