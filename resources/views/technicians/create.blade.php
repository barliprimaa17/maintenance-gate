@extends('layouts.app')

@section('title', 'Tambah Teknisi')

@section('content')

<div class="page-header">

    <div>

        <h1>
            Tambah Teknisi
        </h1>

        <p>
            Tambahkan data teknisi yang bertanggung jawab dalam kegiatan maintenance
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
        action="{{ route('technicians.store') }}"
        method="POST"
    >

        @csrf
        {{-- NAMA TEKNISI --}}

        <div style="margin-bottom:18px;">

            <label
                for="nama"
                style="
                    display:block;
                    margin-bottom:7px;
                    font-size:13px;
                    font-weight:700;
                    color:#374151;
                "
            >
                Nama Teknisi
            </label>

            <input
                type="text"
                id="nama"
                name="nama"
                value="{{ old('nama') }}"
                placeholder="Masukkan nama teknisi"
                required
            >

        </div>


        {{-- NO TELEPON --}}

        <div style="margin-bottom:18px;">

            <label
                for="no_telepon"
                style="
                    display:block;
                    margin-bottom:7px;
                    font-size:13px;
                    font-weight:700;
                    color:#374151;
                "
            >
                No. Telepon
            </label>

            <input
                type="text"
                id="no_telepon"
                name="no_telepon"
                value="{{ old('no_telepon') }}"
                placeholder="Contoh: 081234567890"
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
                    value="Aktif"
                    {{ old('status', 'Aktif') === 'Aktif' ? 'selected' : '' }}
                >
                    Aktif
                </option>

                <option
                    value="Tidak Aktif"
                    {{ old('status') === 'Tidak Aktif' ? 'selected' : '' }}
                >
                    Tidak Aktif
                </option>

            </select>

        </div>


        {{-- KETERANGAN --}}

        <div style="margin-bottom:22px;">

            <label
                for="keterangan"
                style="
                    display:block;
                    margin-bottom:7px;
                    font-size:13px;
                    font-weight:700;
                    color:#374151;
                "
            >
                Keterangan
            </label>

            <textarea
                id="keterangan"
                name="keterangan"
                rows="4"
                placeholder="Masukkan keterangan teknisi"
            >{{ old('keterangan') }}</textarea>

        </div>


        {{-- TOMBOL --}}

        <button
            type="submit"
            class="btn"
        >
            Simpan
        </button>

        <a
            href="{{ route('technicians.index') }}"
            class="btn"
            style="background:#64748b;"
        >
            Batal
        </a>

    </form>

</div>

@endsection