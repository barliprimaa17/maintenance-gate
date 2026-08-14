@extends('layouts.app')

@section('title', 'Tambah Komponen')

@section('content')

<div class="page-header">

    <div>

        <h1>
            Tambah Komponen
        </h1>

        <p>
            Tambahkan data komponen yang digunakan pada access gate
        </p>

    </div>

</div>


<div class="content-box">


    @if($errors->any())

        <div
            class="success"
            style="
                background:#fdebed;
                color:#b42318;
                border-color:#f5c2c7;
            "
        >

            <strong>
                Terdapat kesalahan:
            </strong>

            <ul style="margin:8px 0 0 18px;">

                @foreach($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    <form
        action="{{ route('components.store') }}"
        method="POST"
    >

        @csrf


        {{-- KODE KOMPONEN --}}

        <div style="margin-bottom:18px;">

            <label
                for="kode_komponen"
                style="
                    display:block;
                    margin-bottom:7px;
                    font-size:13px;
                    font-weight:700;
                    color:#374151;
                "
            >
                Kode Komponen
            </label>

            <input
                type="text"
                id="kode_komponen"
                name="kode_komponen"
                value="{{ old('kode_komponen') }}"
                placeholder="Contoh: CMP-001"
                required
            >

        </div>


        {{-- NAMA KOMPONEN --}}

        <div style="margin-bottom:18px;">

            <label
                for="nama_komponen"
                style="
                    display:block;
                    margin-bottom:7px;
                    font-size:13px;
                    font-weight:700;
                    color:#374151;
                "
            >
                Nama Komponen
            </label>

            <input
                type="text"
                id="nama_komponen"
                name="nama_komponen"
                value="{{ old('nama_komponen') }}"
                placeholder="Contoh: Barrier Gate Motor"
                required
            >

        </div>


        {{-- JENIS KOMPONEN --}}

        <div style="margin-bottom:18px;">

            <label
                for="jenis_komponen"
                style="
                    display:block;
                    margin-bottom:7px;
                    font-size:13px;
                    font-weight:700;
                    color:#374151;
                "
            >
                Jenis Komponen
            </label>

            <input
                type="text"
                id="jenis_komponen"
                name="jenis_komponen"
                value="{{ old('jenis_komponen') }}"
                placeholder="Contoh: Motor, Sensor, Controller"
                required
            >

        </div>


        {{-- GATE --}}

        <div style="margin-bottom:18px;">

            <label
                for="gate_id"
                style="
                    display:block;
                    margin-bottom:7px;
                    font-size:13px;
                    font-weight:700;
                    color:#374151;
                "
            >
                Gate
            </label>

            <select
                id="gate_id"
                name="gate_id"
                required
            >

                <option value="">
                    -- Pilih Gate --
                </option>

                @foreach($gates as $gate)

                    <option
                        value="{{ $gate->id }}"
                        {{ old('gate_id') == $gate->id ? 'selected' : '' }}
                    >
                        {{ $gate->kode_gate }} -
                        {{ $gate->nama_gate }}
                    </option>

                @endforeach

            </select>

        </div>


        {{-- MEREK --}}

        <div style="margin-bottom:18px;">

            <label
                for="merek"
                style="
                    display:block;
                    margin-bottom:7px;
                    font-size:13px;
                    font-weight:700;
                    color:#374151;
                "
            >
                Merek / Brand
            </label>

            <input
                type="text"
                id="merek"
                name="merek"
                value="{{ old('merek') }}"
                placeholder="Contoh: FAAC"
            >

        </div>


        {{-- MODEL / TIPE --}}

        <div style="margin-bottom:18px;">

            <label
                for="model_tipe"
                style="
                    display:block;
                    margin-bottom:7px;
                    font-size:13px;
                    font-weight:700;
                    color:#374151;
                "
            >
                Model / Tipe
            </label>

            <input
                type="text"
                id="model_tipe"
                name="model_tipe"
                value="{{ old('model_tipe') }}"
                placeholder="Contoh: 615 BPR"
            >

        </div>


        {{-- STATUS --}}

        <div style="margin-bottom:18px;">

            <label
                for="status"
                style="
                    display:block;
                    margin-bottom:7px;
                    font-size:13px;
                    font-weight:700;
                    color:#374151;
                "
            >
                Status
            </label>

            <select
                id="status"
                name="status"
                required
            >

                <option
                    value="Normal"
                    {{ old('status', 'Normal') == 'Normal' ? 'selected' : '' }}
                >
                    Normal
                </option>

                <option
                    value="Maintenance"
                    {{ old('status') == 'Maintenance' ? 'selected' : '' }}
                >
                    Maintenance
                </option>

                <option
                    value="Rusak"
                    {{ old('status') == 'Rusak' ? 'selected' : '' }}
                >
                    Rusak
                </option>

            </select>

        </div>


        {{-- TANGGAL PEMASANGAN --}}

        <div style="margin-bottom:22px;">

            <label
                for="tanggal_pemasangan"
                style="
                    display:block;
                    margin-bottom:7px;
                    font-size:13px;
                    font-weight:700;
                    color:#374151;
                "
            >
                Tanggal Pemasangan
            </label>

            <input
                type="date"
                id="tanggal_pemasangan"
                name="tanggal_pemasangan"
                value="{{ old('tanggal_pemasangan') }}"
            >

        </div>


        {{-- TOMBOL --}}

        <button
            type="submit"
            class="btn"
        >
            Simpan
        </button>

        <a
            href="{{ route('components.index') }}"
            class="btn"
            style="background:#64748b;"
        >
            Batal
        </a>

    </form>

</div>

@endsection