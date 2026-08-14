@extends('layouts.app')

@section('title', 'Detail Gate')

@section('content')

<style>

    .detail-container {
        max-width: 1100px;
        margin: 0 auto;
    }

    .page-title {
        margin-bottom: 20px;
    }

    .page-title h1 {
        margin: 0 0 6px;
        font-size: 30px;
        color: #1f2937;
    }

    .page-title p {
        margin: 0;
        color: #64748b;
        font-size: 15px;
    }


    /* =========================
       INFORMASI GATE
    ========================= */

    .gate-card {
        background: white;
        border-radius: 10px;
        padding: 24px;
        box-shadow: 0 3px 12px rgba(0,0,0,.06);
        margin-bottom: 20px;
    }

    .gate-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 20px;
    }

    .gate-code {
        font-size: 14px;
        font-weight: 700;
        color: #0F9D8A;
        margin-bottom: 5px;
    }

    .gate-name {
        font-size: 24px;
        font-weight: 700;
        color: #1f2937;
    }


    /* =========================
       STATUS
    ========================= */

    .status {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }

    .status-normal {
        background: #d1e7dd;
        color: #0f5132;
    }

    .status-rusak {
        background: #f8d7da;
        color: #842029;
    }

    .status-perawatan {
        background: #fff3cd;
        color: #664d03;
    }


    /* =========================
       INFORMASI
    ========================= */

    .gate-info {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px 35px;
        border-top: 1px solid #e5e7eb;
        padding-top: 20px;
    }

    .info-item label {
        display: block;
        font-size: 12px;
        color: #64748b;
        margin-bottom: 5px;
    }

    .info-item span {
        font-size: 14px;
        font-weight: 600;
        color: #1f2937;
    }


    /* =========================
       KOMPONEN
    ========================= */

    .component-card {
        background: white;
        border-radius: 10px;
        padding: 24px;
        box-shadow: 0 3px 12px rgba(0,0,0,.06);
    }

    .component-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }

    .component-header h2 {
        margin: 0;
        font-size: 20px;
        color: #1f2937;
    }

    .component-count {
        color: #64748b;
        font-size: 13px;
    }


    .component-table {
        width: 100%;
        border-collapse: collapse;
    }

    .component-table th {
        background: #0F9D8A;
        color: white;
        text-align: left;
        padding: 12px;
        font-size: 13px;
    }

    .component-table td {
        padding: 12px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 14px;
        vertical-align: middle;
    }

    .component-table tr:last-child td {
        border-bottom: none;
    }


    /* =========================
       KONDISI KOMPONEN
    ========================= */

    .condition-good {
        color: #0F9D8A;
        font-weight: 700;
    }

    .condition-warning {
        color: #fd7e14;
        font-weight: 700;
    }

    .condition-danger {
        color: #dc3545;
        font-weight: 700;
    }


    /* =========================
       BUTTON
    ========================= */

    .actions {
        margin-top: 20px;
    }

    .btn-back {
        display: inline-block;
        background: #6c757d;
        color: white;
        text-decoration: none;
        padding: 9px 16px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-back:hover {
        background: #5c636a;
        color: white;
    }

    .btn-edit {
        display: inline-block;
        background: #ffc107;
        color: #212529;
        text-decoration: none;
        padding: 9px 16px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        margin-left: 6px;
    }

    .btn-edit:hover {
        background: #ffca2c;
        color: #212529;
    }


    /* =========================
       EMPTY
    ========================= */

    .empty-component {
        text-align: center;
        padding: 35px 20px;
        color: #64748b;
        font-size: 14px;
    }


    @media(max-width: 800px) {

        .gate-info {
            grid-template-columns: 1fr;
        }

        .gate-header {
            flex-direction: column;
        }

        .component-card {
            overflow-x: auto;
        }

        .component-table {
            min-width: 700px;
        }

    }

</style>


<div class="detail-container">


    {{-- JUDUL --}}

    <div class="page-title">

        <h1>
            Detail Gate
        </h1>

        <p>
            Informasi gate dan komponen yang terpasang
        </p>

    </div>


    {{-- INFORMASI GATE --}}

    <div class="gate-card">

        <div class="gate-header">

            <div>

                <div class="gate-code">
                    {{ $gate->kode_gate }}
                </div>

                <div class="gate-name">
                    {{ $gate->nama_gate }}
                </div>

            </div>


            {{-- STATUS GATE --}}

            <div>

                @if($gate->status == 'Normal')

                    <span class="status status-normal">
                        🟢 Normal
                    </span>

                @elseif($gate->status == 'Perlu Perawatan')

                    <span class="status status-perawatan">
                        🟡 Perlu Perawatan
                    </span>

                @else

                    <span class="status status-rusak">
                        🔴 Rusak
                    </span>

                @endif

            </div>

        </div>


        <div class="gate-info">

            <div class="info-item">

                <label>
                    Lokasi
                </label>

                <span>
                    {{ $gate->lokasi }}
                </span>

            </div>


            <div class="info-item">

                <label>
                    Jenis Gate
                </label>

                <span>
                    {{ $gate->jenis_gate }}
                </span>

            </div>


            <div class="info-item">

                <label>
                    Keterangan
                </label>

                <span>
                    {{ $gate->keterangan ?? '-' }}
                </span>

            </div>


            <div class="info-item">

                <label>
                    Jumlah Komponen
                </label>

                <span>
                    {{ $gate->components->count() }} Komponen
                </span>

            </div>

        </div>

    </div>


    {{-- KOMPONEN --}}

    <div class="component-card">

        <div class="component-header">

            <div>

                <h2>
                    Komponen Terpasang
                </h2>

                <div class="component-count">
                    Daftar komponen yang terhubung dengan gate ini
                </div>

            </div>

        </div>


        @if($gate->components->count() > 0)

            <table class="component-table">

                <thead>

                    <tr>

                        <th>
                            No
                        </th>

                        <th>
                            Nama Komponen
                        </th>

                        <th>
                            Kategori
                        </th>

                        <th>
                            Kondisi
                        </th>

                        <th>
                            Keterangan
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @foreach($gate->components as $component)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>


                            <td>
                                <strong>
                                    {{ $component->nama_komponen }}
                                </strong>
                            </td>


                            <td>
                                {{ $component->kategori }}
                            </td>


                            <td>

                                @if($component->kondisi == 'Baik')

                                    <span class="condition-good">
                                        🟢 Baik
                                    </span>

                                @elseif($component->kondisi == 'Perlu Perawatan')

                                    <span class="condition-warning">
                                        🟡 Perlu Perawatan
                                    </span>

                                @else

                                    <span class="condition-danger">
                                        🔴 Rusak
                                    </span>

                                @endif

                            </td>


                            <td>
                                {{ $component->keterangan ?? '-' }}
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        @else

            <div class="empty-component">

                Belum ada komponen yang terdaftar pada gate ini.

            </div>

        @endif
        </div>
        {{-- RIWAYAT MAINTENANCE --}}

        <div class="component-card" style="margin-top: 20px;">

            <div class="component-header">

                <div>

                    <h2>
                        Riwayat Maintenance
                    </h2>

                    <div class="component-count">
                        Riwayat kegiatan maintenance pada gate ini
                    </div>

                </div>

            </div>


            @if($gate->maintenances->count() > 0)

                <table class="component-table">

                    <thead>

                        <tr>

                            <th>
                                No
                            </th>

                            <th>
                                Tanggal
                            </th>

                            <th>
                                Komponen
                            </th>

                            <th>
                                Jenis
                            </th>

                            <th>
                                Teknisi
                            </th>

                            <th>
                                Kondisi
                            </th>

                            <th>
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach($gate->maintenances as $maintenance)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>


                                <td>
                                    {{ $maintenance->tanggal_maintenance->format('d-m-Y') }}
                                </td>


                                <td>

                                    {{ $maintenance->component->nama_komponen ?? '-' }}

                                </td>


                                <td>

                                    @if($maintenance->jenis_maintenance == 'Preventive')

                                        <span style="
                                            color:#0F9D8A;
                                            font-weight:700;
                                        ">
                                            Preventive
                                        </span>

                                    @else

                                        <span style="
                                            color:#dc3545;
                                            font-weight:700;
                                        ">
                                            Corrective
                                        </span>

                                    @endif

                                </td>


                                <td>

                                    {{ $maintenance->technician->nama ?? '-' }}

                                </td>


                                <td>

                                    {{ $maintenance->kondisi_sebelum }}
                                    →

                                    {{ $maintenance->kondisi_sesudah }}

                                </td>


                                <td>

                                    <a
                                        href="{{ route('maintenances.show', $maintenance->id) }}"
                                        class="btn"
                                    >
                                        Detail
                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            @else

                <div class="empty-component">

                    Belum ada riwayat maintenance pada gate ini.

                </div>

            @endif

        </div>
        {{-- BUTTON --}}
        <div class="actions">

            <a
                href="{{ route('gates.index') }}"
                class="btn-back"
            >
                ← Kembali
            </a>


            <a
                href="{{ route('gates.edit', $gate->id) }}"
                class="btn-edit"
            >
                Edit Gate
            </a>

        </div>

    </div>


</div>

@endsection