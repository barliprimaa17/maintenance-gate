@extends('layouts.app')

@section('title', 'Detail Maintenance')

@section('content')

<div class="page-header">

    <div>

        <h1>
            Detail Maintenance
        </h1>

        <p>
            Informasi lengkap riwayat pemeriksaan dan perawatan access gate
        </p>

    </div>

</div>


<div class="content-box">


    {{-- TANGGAL --}}

    <div class="item">

        <div class="label">
            Tanggal Maintenance
        </div>

        <div class="value">
            {{ $maintenance->tanggal_maintenance->format('d-m-Y') }}
        </div>

    </div>


    {{-- GATE --}}

    <div class="item">

        <div class="label">
            Gate
        </div>

        <div class="value">

            <strong>
                {{ $maintenance->gate->kode_gate }}
            </strong>

            -
            {{ $maintenance->gate->nama_gate }}

        </div>

    </div>


    {{-- KOMPONEN --}}

    <div class="item">

        <div class="label">
            Komponen
        </div>

        <div class="value">

            <strong>
                {{ $maintenance->component->kode_komponen }}
            </strong>

            -
            {{ $maintenance->component->nama_komponen }}

        </div>

    </div>


    {{-- TEKNISI --}}

    <div class="item">

        <div class="label">
            Teknisi
        </div>

        <div class="value">

            <strong>
                {{ $maintenance->technician->kode_teknisi }}
            </strong>

            -
            {{ $maintenance->technician->nama }}

        </div>

    </div>


    {{-- JENIS --}}

    <div class="item">

        <div class="label">
            Jenis Maintenance
        </div>

        <div class="value">

            @if($maintenance->jenis_maintenance === 'Preventive')

                <span class="badge badge-preventive">
                    Preventive
                </span>

            @else

                <span class="badge badge-corrective">
                    Corrective
                </span>

            @endif

        </div>

    </div>


    {{-- KONDISI SEBELUM --}}

    <div class="item">

        <div class="label">
            Kondisi Sebelum
        </div>

        <div class="value">

            @if($maintenance->kondisi_sebelum === 'Baik')

                <span class="condition-text good">
                    Baik
                </span>

            @elseif($maintenance->kondisi_sebelum === 'Perlu Perawatan')

                <span class="condition-text warning">
                    Perlu Perawatan
                </span>

            @else

                <span class="condition-text danger">
                    Rusak
                </span>

            @endif

        </div>

    </div>


    {{-- MASALAH --}}

    <div class="item">

        <div class="label">
            Masalah / Temuan
        </div>

        <div class="value">
            {{ $maintenance->masalah ?: '-' }}
        </div>

    </div>


    {{-- TINDAKAN --}}

    <div class="item">

        <div class="label">
            Tindakan Maintenance
        </div>

        <div class="value">
            {{ $maintenance->tindakan }}
        </div>

    </div>


    {{-- KONDISI SESUDAH --}}

    <div class="item">

        <div class="label">
            Kondisi Sesudah
        </div>

        <div class="value">

            @if($maintenance->kondisi_sesudah === 'Baik')

                <span class="condition-text good">
                    Baik
                </span>

            @elseif($maintenance->kondisi_sesudah === 'Perlu Perawatan')

                <span class="condition-text warning">
                    Perlu Perawatan
                </span>

            @else

                <span class="condition-text danger">
                    Rusak
                </span>

            @endif

        </div>

    </div>


    {{-- KETERANGAN --}}

    <div class="item">

        <div class="label">
            Keterangan
        </div>

        <div class="value">
            {{ $maintenance->keterangan ?: '-' }}
        </div>

    </div>


    {{-- KEMBALI --}}

    <div style="margin-top:22px;">

        <a
            href="{{ route('maintenances.index') }}"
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
    line-height: 1.6;
}

.badge {
    display: inline-block;
    padding: 7px 13px;
    border-radius: 6px;
    font-size: 12px;
    line-height: 1.2;
    font-weight: 700;
    white-space: nowrap;
}

.badge-preventive {
    background: #d5f4fb;
    color: #087f8c;
}

.badge-corrective {
    background: #f8d7da;
    color: #b42318;
}

.condition-text {
    font-size: 13px;
    font-weight: 700;
}

.condition-text.good {
    color: #0F9D8A;
}

.condition-text.warning {
    color: #fd7e14;
}

.condition-text.danger {
    color: #dc3545;
}

</style>

@endsection