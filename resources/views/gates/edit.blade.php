<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Gate</title>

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
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h1 {
            margin-top: 0;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            margin-top: 20px;
            background: #0F9D8A;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 6px;
            cursor: pointer;
        }

        .back {
            margin-left: 10px;
            text-decoration: none;
        }

        .error {
            background: #f8d7da;
            color: #842029;
            padding: 12px;
            border-radius: 6px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Edit Data Gate</h1>

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('gates.update', $gate->id) }}" method="POST">

        @csrf
        @method('PUT')

        <label>Kode Gate</label>
        <input
            type="text"
            name="kode_gate"
            value="{{ old('kode_gate', $gate->kode_gate) }}"
        >

        <label>Nama Gate</label>
        <input
            type="text"
            name="nama_gate"
            value="{{ old('nama_gate', $gate->nama_gate) }}"
        >

        <label>Lokasi</label>
        <input
            type="text"
            name="lokasi"
            value="{{ old('lokasi', $gate->lokasi) }}"
        >

        <label>Jenis Gate</label>
        <input
            type="text"
            name="jenis_gate"
            value="{{ old('jenis_gate', $gate->jenis_gate) }}"
        >

        <label>Status</label>
        <select name="status">

            <option value="Normal"
                {{ old('status', $gate->status) == 'Normal' ? 'selected' : '' }}>
                Normal
            </option>

            <option value="Maintenance"
                {{ old('status', $gate->status) == 'Maintenance' ? 'selected' : '' }}>
                Maintenance
            </option>

            <option value="Rusak"
                {{ old('status', $gate->status) == 'Rusak' ? 'selected' : '' }}>
                Rusak
            </option>

        </select>

        <label>Keterangan</label>

        <textarea
            name="keterangan"
            rows="4"
        >{{ old('keterangan', $gate->keterangan) }}</textarea>

        <button type="submit">
            Simpan Perubahan
        </button>

        <a href="{{ route('gates.index') }}" class="back">
            Kembali
        </a>

    </form>

</div>

</body>
</html>