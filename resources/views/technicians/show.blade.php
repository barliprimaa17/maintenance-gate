@extends('layouts.app')

@section('title', 'Detail Teknisi')

@section('content')

<div class="page-header">

    <div>

        <h1>
            Detail Teknisi
        </h1>

        <p>
            Informasi lengkap teknisi yang terdaftar dalam sistem maintenance
        </p>

    </div>

</div>


<div class="content-box">


    <div class="item">

        <div class="label">
            Kode Teknisi
        </div>

        <div class="value">
            {{ $technician->kode_teknisi }}
        </div>

    </div>


    <div class="item">

        <div class="label">
            Nama Teknisi
        </div>

        <div class="value">
            {{ $technician->nama }}
        </div>

    </div>


    <div class="item">

        <div class="label">
            No. Telepon
        </div>

        <div class="value">
            {{ $technician->no_telepon ?? '-' }}
        </div>

    </div>


    <div class="item">

        <div class="label">
            Status
        </div>

        <div class="value">

            @if($technician->status === 'Aktif')

                <span class="status-badge good">
                    Aktif
                </span>

            @else

                <span class="status-badge danger">
                    Tidak Aktif
                </span>

            @endif

        </div>

    </div>


    <div class="item">

        <div class="label">
            Keterangan
        </div>

        <div class="value">
            {{ $technician->keterangan ?? '-' }}
        </div>

    </div>


    <div style="margin-top:22px;">

        <a
            href="{{ route('technicians.index') }}"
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