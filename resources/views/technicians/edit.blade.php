@extends('layouts.app')

@section('title', 'Edit Teknisi')

@section('content')

<div class="page-header">

    <div>
        <h1>
            Edit Data Teknisi
        </h1>

        <p>
            Perbarui informasi teknisi yang bertanggung jawab dalam kegiatan maintenance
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
        action="{{ route('technicians.update', $technician->id) }}"
        method="POST"
    >

        @csrf
        @method('PUT')


        {{-- KODE TEKNISI --}}

        <div style="margin-bottom:18px;">

            <label
                for="kode_teknisi"
                style="
                    display:block;
                    margin-bottom:7px;
                    font-size:13px;
                    font-weight:700;
                    color:#374151;
                "
            >
                Kode Teknisi
            </label>

            <input
                type="text"
                id="kode_teknisi"
                name="{{ $technician->kode_teknisi }}"
                readonly
                style="background:#f1f5f9;"
            >

        </div>


        {{-- NAMA --}}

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
                value="{{ old('nama', $technician->nama) }}"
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
                value="{{ old('no_telepon', $technician->no_telepon) }}"
                placeholder="Contoh: 081263700624"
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
                    {{ old('status', $technician->status) == 'Aktif' ? 'selected' : '' }}
                >
                    Aktif
                </option>

                <option
                    value="Tidak Aktif"
                    {{ old('status', $technician->status) == 'Tidak Aktif' ? 'selected' : '' }}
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
            >{{ old('keterangan', $technician->keterangan) }}</textarea>

        </div>


        {{-- TOMBOL --}}

        <button
            type="submit"
            class="btn"
        >
            Simpan Perubahan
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