@extends('layouts.app')

@section('title', 'Detail Komponen')

@section('content')

<div class="page-header">

    <div>

        <h1>
            Detail Komponen
        </h1>

        <p>
            Informasi lengkap komponen yang digunakan pada access gate
        </p>

    </div>

</div>


<div class="content-box">

    <div class="item">

        <div class="label">
            Kode Komponen
        </div>

        <div class="value">
            {{ $component->kode_komponen }}
        </div>

    </div>


    <div class="item">

        <div class="label">
            Nama Komponen
        </div>

        <div class="value">
            {{ $component->nama_komponen }}
        </div>

    </div>


    <div class="item">

        <div class="label">
            Jenis Komponen
        </div>

        <div class="value">
            {{ $component->jenis_komponen }}
        </div>

    </div>


    <div class="item">

        <div class="label">
            Gate
        </div>

        <div class="value">
            {{ $component->gate->kode_gate ?? '-' }}
            -
            {{ $component->gate->nama_gate ?? '-' }}
        </div>

    </div>


    <div class="item">

        <div class="label">
            Merek / Brand
        </div>

        <div class="value">
            {{ $component->merek ?? '-' }}
        </div>

    </div>


    <div class="item">

        <div class="label">
            Model / Tipe
        </div>

        <div class="value">
            {{ $component->model_tipe ?? '-' }}
        </div>

    </div>


    <div class="item">

        <div class="label">
            Status
        </div>

        <div class="value">

            @if($component->status === 'Normal')

                <span class="status-badge good">
                    Normal
                </span>

            @elseif($component->status === 'Maintenance')

                <span class="status-badge warning">
                    Maintenance
                </span>

            @else

                <span class="status-badge danger">
                    Rusak
                </span>

            @endif

        </div>

    </div>


    <div class="item">

        <div class="label">
            Tanggal Pemasangan
        </div>

        <div class="value">

            @if($component->tanggal_pemasangan)

                {{ $component->tanggal_pemasangan->format('d-m-Y') }}

            @else

                -

            @endif

        </div>

    </div>


    <div style="margin-top:22px;">

        <a
            href="{{ route('components.index') }}"
            class="btn"
        >
            ← Kembali
        </a>

    </div>

</div>


<style>

.item {
    padding: 15px 0;
    border-bottom: 1px solid #edf0f2;
}

.item:first-child {
    padding-top: 0;
}

.item:last-of-type {
    border-bottom: none;
}

.label {
    margin-bottom: 6px;
    color: #64748b;
    font-size: 12px;
    font-weight: 700;
}

.value {
    color: #1f2937;
    font-size: 14px;
    line-height: 1.5;
}

</style>

@endsection