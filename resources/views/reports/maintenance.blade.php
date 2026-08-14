@extends('layouts.app')

@section('title', 'Laporan Maintenance')

@section('content')

<style>
    .report-container {
        width: 100%;
    }

    .report-header,
    .filter-card,
    .report-table-card,
    .report-footer {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,.06);
    }

    .report-header {
        padding: 24px 28px;
        margin-bottom: 18px;
    }

    .report-header-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid #0F9D8A;
        padding-bottom: 16px;
    }

    .company-identity {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .report-logo {
        width: 72px;
        height: 72px;
        object-fit: contain;
    }

    .company-name {
        font-size: 21px;
        font-weight: 700;
        color: #0F9D8A;
        margin-bottom: 5px;
    }

    .company-subtitle {
        font-size: 12px;
        color: #64748b;
    }

    .report-code {
        text-align: right;
        font-size: 11px;
        line-height: 1.6;
        color: #64748b;
    }

    .report-title {
        text-align: center;
        margin-top: 20px;
    }

    .report-title h1 {
        margin: 0;
        font-size: 23px;
        color: #1f2937;
        text-transform: uppercase;
        letter-spacing: .6px;
    }

    .report-title p {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .filter-card {
        padding: 20px 22px;
        margin-bottom: 18px;
    }

    .filter-title {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 16px;
        color: #1f2937;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .filter-group label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 6px;
        color: #475569;
    }

    .filter-group input,
    .filter-group select {
        width: 100%;
        height: 40px;
        padding: 8px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #fff;
        font-size: 12px;
        outline: none;
    }

    .filter-group input:focus,
    .filter-group select:focus {
        border-color: #0F9D8A;
        box-shadow: 0 0 0 3px rgba(15,157,138,.10);
    }

    .filter-actions {
        margin-top: 16px;
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn-report {
        border: none;
        padding: 9px 15px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-filter { background: #0F9D8A; color: #fff; }
    .btn-reset { background: #64748b; color: #fff; }
    .btn-print { background: #2563eb; color: #fff; }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 18px;
    }

    .summary-card {
        background: #fff;
        padding: 16px 18px;
        border-radius: 10px;
        border-left: 4px solid #0F9D8A;
        box-shadow: 0 4px 15px rgba(0,0,0,.05);
    }

    .summary-label {
        font-size: 11px;
        color: #64748b;
        margin-bottom: 5px;
    }

    .summary-number {
        font-size: 24px;
        font-weight: 700;
        color: #0F9D8A;
    }

    .report-table-card {
        padding: 22px;
    }

    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 16px;
    }

    .table-header h2 {
        margin: 0;
        font-size: 17px;
        color: #1f2937;
    }

    .period-info {
        font-size: 11px;
        color: #64748b;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1180px;
    }

    .report-table th {
        background: #0F9D8A;
        color: #fff;
        padding: 11px 9px;
        font-size: 11px;
        text-align: left;
        border: 1px solid #0c8475;
        white-space: nowrap;
    }

    .report-table td {
        padding: 10px 9px;
        font-size: 11px;
        border: 1px solid #e2e8f0;
        vertical-align: top;
        color: #334155;
    }

    .report-table tbody tr:nth-child(even) {
        background: #f8fafc;
    }

    .report-table tbody tr:hover {
        background: #eef8f6;
    }

    .no-column {
        text-align: center;
        width: 42px;
    }

    .date-column {
        white-space: nowrap;
    }

    .code-main {
        display: block;
        font-weight: 700;
        color: #0F9D8A;
    }

    .sub-text {
        margin-top: 2px;
        font-size: 10px;
        color: #64748b;
    }

    .badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 6px;
        font-size: 10px;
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

    .status-baik {
        color: #0F9D8A;
        font-weight: 700;
    }

    .status-perawatan {
        color: #fd7e14;
        font-weight: 700;
    }

    .status-rusak {
        color: #dc3545;
        font-weight: 700;
    }

    .report-footer {
        display: none;
        margin-top: 28px;
        padding: 24px;
    }

    .signature-area {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 90px;
        text-align: center;
    }

    .signature-box {
        min-height: 125px;
    }

    .signature-line {
        margin-top: 72px;
        border-top: 1px solid #333;
        padding-top: 8px;
        font-weight: 700;
    }

    .signature-role {
        font-size: 11px;
        color: #64748b;
        margin-top: 3px;
    }

    .document-footer {
        margin-top: 18px;
        padding-top: 10px;
        border-top: 1px solid #d1d5db;
        display: flex;
        justify-content: space-between;
        gap: 20px;
        font-size: 10px;
        color: #64748b;
    }

    @media (max-width: 1000px) {
        .filter-grid,
        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    .print-period-box {
        display: none;
    }

    .print-document-title {
        display: none;
    }

    @media print {
        @page {
            size: A4 landscape;
            margin: 10mm 12mm 12mm 12mm;
        }

        html,
        body {
            background: #fff !important;
            color: #111 !important;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            margin: 0 !important;
            padding: 0 !important;
        }

        .sidebar,
        .filter-card,
        .page-footer,
        .main-header,
        .report-code,
        .btn-report {
            display: none !important;
        }

        .app-main,
        .report-container {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: none !important;
        }

        .report-header,
        .report-table-card,
        .report-footer,
        .summary-card {
            background: #fff !important;
            box-shadow: none !important;
            border-radius: 0 !important;
        }

        .report-header {
            padding: 0 0 8mm !important;
            margin: 0 0 5mm !important;
        }

        .report-header-top {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            border-bottom: 1.5px solid #222 !important;
            padding-bottom: 4mm !important;
        }

        .company-identity {
            gap: 4mm !important;
        }

        .report-logo {
            width: 58px !important;
            height: 58px !important;
        }

        .company-name {
            color: #111 !important;
            font-size: 16px !important;
            letter-spacing: .2px;
        }

        .company-subtitle {
            color: #333 !important;
            font-size: 9px !important;
        }

        .report-title {
            margin-top: 4mm !important;
        }

        .report-title h1 {
            color: #111 !important;
            font-size: 18px !important;
            letter-spacing: .5px;
        }

        .report-title p {
            color: #444 !important;
            font-size: 9px !important;
            margin-top: 2mm !important;
        }

        .print-document-title {
            display: block !important;
            margin-top: 4mm !important;
            font-size: 9px !important;
            color: #222 !important;
        }

        .print-document-title table {
            width: 100%;
            border-collapse: collapse;
        }

        .print-document-title td {
            padding: 1.5mm 2mm;
            border-bottom: 1px solid #d4d4d4;
            font-size: 9px;
        }

        .print-document-title .label {
            width: 18%;
            font-weight: 700;
        }

        .summary-grid {
            display: grid !important;
            grid-template-columns: repeat(4, 1fr) !important;
            gap: 0 !important;
            margin: 0 0 4mm !important;
            border: 1px solid #222;
        }

        .summary-card {
            border: 0 !important;
            border-right: 1px solid #222 !important;
            border-left: 0 !important;
            padding: 2.5mm 2mm !important;
            box-shadow: none !important;
            border-radius: 0 !important;
        }

        .summary-card:last-child {
            border-right: 0 !important;
        }

        .summary-label {
            color: #222 !important;
            font-size: 8px !important;
            margin-bottom: 1mm !important;
        }

        .summary-number {
            color: #111 !important;
            font-size: 13px !important;
        }

        .report-table-card {
            padding: 0 !important;
            margin: 0 !important;
        }

        .table-header {
            margin-bottom: 2.5mm !important;
            border-bottom: 1px solid #222;
            padding-bottom: 1.5mm;
        }

        .table-header h2 {
            font-size: 11px !important;
            color: #111 !important;
        }

        .period-info {
            font-size: 8px !important;
            color: #333 !important;
        }

        .report-table {
            width: 100% !important;
            min-width: 0 !important;
            border-collapse: collapse !important;
            table-layout: fixed !important;
        }

        .report-table th {
            background: #e9ecef !important;
            color: #111 !important;
            border: 1px solid #333 !important;
            font-size: 7.5px !important;
            font-weight: 700 !important;
            padding: 2mm 1.5mm !important;
            white-space: normal !important;
            text-transform: uppercase;
        }

        .report-table td {
            background: #fff !important;
            color: #111 !important;
            border: 1px solid #666 !important;
            font-size: 7.5px !important;
            padding: 2mm 1.5mm !important;
            vertical-align: top !important;
            word-wrap: break-word;
        }

        .report-table tbody tr:nth-child(even) {
            background: #fff !important;
        }

        .code-main {
            color: #111 !important;
            font-size: 7.5px !important;
            font-weight: 700 !important;
        }

        .sub-text {
            color: #333 !important;
            font-size: 7px !important;
        }

        .badge {
            border: 1px solid #555 !important;
            background: #fff !important;
            color: #111 !important;
            font-size: 7px !important;
            padding: 1mm 1.5mm !important;
        }

        .status-baik,
        .status-perawatan,
        .status-rusak {
            color: #111 !important;
            font-weight: 700 !important;
        }

        .report-footer {
            display: block !important;
            margin-top: 8mm !important;
            padding: 0 !important;
        }

        .signature-area {
            display: grid !important;
            grid-template-columns: 1fr 1fr !important;
            gap: 30mm !important;
            margin-top: 5mm !important;
        }

        .signature-box {
            min-height: 28mm !important;
            font-size: 9px !important;
        }

        .signature-line {
            margin-top: 18mm !important;
            border-top: 1px solid #222 !important;
            padding-top: 2mm !important;
            font-size: 9px !important;
        }

        .signature-role {
            font-size: 8px !important;
            color: #333 !important;
        }

        .document-footer {
            margin-top: 5mm !important;
            padding-top: 2mm !important;
            border-top: 1px solid #999 !important;
            font-size: 7.5px !important;
            color: #333 !important;
        }
    }
</style>

<div class="report-container">

    <div class="report-header">

        <div class="report-header-top">

            <div class="company-identity">

                <img
                    src="{{ asset('images/wilmar-logo.jpeg') }}"
                    alt="Logo Wilmar"
                    class="report-logo"
                >

                <div>

                    <div class="company-name">
                        PT WILMAR
                    </div>

                    <div class="company-subtitle">
                        Sistem Informasi Manajemen Maintenance Access Gate
                    </div>

                </div>

            </div>

            <div class="report-code">

                <strong>
                    LAPORAN MAINTENANCE
                </strong>

                <br>

                Dokumen:
                LPM-{{ date('Ymd') }}

            </div>

        </div>

        <div class="report-title">

            <h1>
                Laporan Maintenance Access Gate
            </h1>

            <p>
                Riwayat pemeriksaan, perawatan, dan perbaikan sistem akses pintu masuk
            </p>

        </div>

        <div class="print-document-title">

            <table>
                <tr>
                    <td class="label">Periode Laporan</td>
                    <td>
                        {{ request('tanggal_mulai') ?: 'Semua' }}
                        s/d
                        {{ request('tanggal_selesai') ?: 'Semua' }}
                    </td>
                    <td class="label">Tanggal Cetak</td>
                    <td>{{ date('d-m-Y H:i') }}</td>
                </tr>

                <tr>
                    <td class="label">Gate</td>
                    <td>
                        @if(request('gate_id'))
                            @php
                                $selectedGate = $gates->firstWhere('id', request('gate_id'));
                            @endphp
                            {{ $selectedGate ? $selectedGate->kode_gate . ' - ' . $selectedGate->nama_gate : '-' }}
                        @else
                            Semua Gate
                        @endif
                    </td>

                    <td class="label">Jenis Maintenance</td>
                    <td>
                        {{ request('jenis_maintenance') ?: 'Semua Jenis' }}
                    </td>
                </tr>
            </table>

        </div>

    </div>


    <div class="filter-card">

        <div class="filter-title">
            Filter Laporan
        </div>

        <form
            action="{{ route('reports.maintenance') }}"
            method="GET"
        >

            <div class="filter-grid">

                <div class="filter-group">

                    <label>
                        Tanggal Mulai
                    </label>

                    <input
                        type="text"
                        name="tanggal_mulai"
                        value="{{ request('tanggal_mulai') }}"
                        placeholder="dd/mm/yyyy"
                        maxlength="10"
                        autocomplete="off"
                    >

                </div>

                <div class="filter-group">

                    <label>
                        Tanggal Selesai
                    </label>

                    <input
                        type="text"
                        name="tanggal_selesai"
                        value="{{ request('tanggal_selesai') }}"
                        placeholder="dd/mm/yyyy"
                        maxlength="10"
                        autocomplete="off"
                    >

                </div>

                <div class="filter-group">

                    <label>
                        Gate
                    </label>

                    <select name="gate_id">

                        <option value="">
                            Semua Gate
                        </option>

                        @foreach($gates as $gate)

                            <option
                                value="{{ $gate->id }}"
                                {{ request('gate_id') == $gate->id ? 'selected' : '' }}
                            >
                                {{ $gate->kode_gate }} - {{ $gate->nama_gate }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="filter-group">

                    <label>
                        Jenis Maintenance
                    </label>

                    <select name="jenis_maintenance">

                        <option value="">
                            Semua Jenis
                        </option>

                        <option
                            value="Preventive"
                            {{ request('jenis_maintenance') == 'Preventive' ? 'selected' : '' }}
                        >
                            Preventive
                        </option>

                        <option
                            value="Corrective"
                            {{ request('jenis_maintenance') == 'Corrective' ? 'selected' : '' }}
                        >
                            Corrective
                        </option>

                    </select>

                </div>

            </div>

            <div class="filter-actions">

                <button
                    type="submit"
                    class="btn-report btn-filter"
                >
                    Tampilkan
                </button>

                <a
                    href="{{ route('reports.maintenance') }}"
                    class="btn-report btn-reset"
                >
                    Reset
                </a>

                <button
                    type="button"
                    onclick="window.print()"
                    class="btn-report btn-print"
                >
                    Cetak Laporan
                </button>

            </div>

        </form>

    </div>


    @php
        $totalData = $maintenances->count();

        $totalPreventive = $maintenances
            ->where('jenis_maintenance', 'Preventive')
            ->count();

        $totalCorrective = $maintenances
            ->where('jenis_maintenance', 'Corrective')
            ->count();

        $totalBaik = $maintenances
            ->where('kondisi_sesudah', 'Baik')
            ->count();

        $periodeMulai = request('tanggal_mulai');
        $periodeSelesai = request('tanggal_selesai');
    @endphp


    <div class="summary-grid">

        <div class="summary-card">
            <div class="summary-label">Total Maintenance</div>
            <div class="summary-number">{{ $totalData }}</div>
        </div>

        <div class="summary-card">
            <div class="summary-label">Preventive Maintenance</div>
            <div class="summary-number">{{ $totalPreventive }}</div>
        </div>

        <div class="summary-card">
            <div class="summary-label">Corrective Maintenance</div>
            <div class="summary-number">{{ $totalCorrective }}</div>
        </div>

        <div class="summary-card">
            <div class="summary-label">Kondisi Kembali Baik</div>
            <div class="summary-number">{{ $totalBaik }}</div>
        </div>

    </div>


    <div class="report-table-card">

        <div class="table-header">

            <div>

                <h2>
                    Rincian Riwayat Maintenance
                </h2>

                <div class="period-info">

                    Periode:

                    {{ $periodeMulai ?: 'Semua' }}

                    s/d

                    {{ $periodeSelesai ?: 'Semua' }}

                </div>

            </div>

            <div class="period-info">

                Dicetak:
                {{ date('d-m-Y H:i') }}

            </div>

        </div>


        <div class="table-wrapper">

            <table class="report-table">

                <thead>

                    <tr>

                        <th class="no-column">
                            No
                        </th>

                        <th>
                            Tanggal
                        </th>

                        <th>
                            Gate
                        </th>

                        <th>
                            Komponen
                        </th>

                        <th>
                            Teknisi
                        </th>

                        <th>
                            Jenis
                        </th>

                        <th>
                            Kondisi Sebelum
                        </th>

                        <th>
                            Tindakan Maintenance
                        </th>

                        <th>
                            Kondisi Sesudah
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($maintenances as $maintenance)

                        <tr>

                            <td class="no-column">
                                {{ $loop->iteration }}
                            </td>

                            <td class="date-column">
                                {{ $maintenance->tanggal_maintenance->format('d-m-Y') }}
                            </td>

                            <td>

                                <span class="code-main">
                                    {{ $maintenance->gate->kode_gate ?? '-' }}
                                </span>

                                <div class="sub-text">
                                    {{ $maintenance->gate->nama_gate ?? '-' }}
                                </div>

                            </td>

                            <td>

                                <span class="code-main">
                                    {{ $maintenance->component->kode_komponen ?? '-' }}
                                </span>

                                <div class="sub-text">
                                    {{ $maintenance->component->nama_komponen ?? '-' }}
                                </div>

                            </td>

                            <td>

                                <span class="code-main">
                                    {{ $maintenance->technician->kode_teknisi ?? '-' }}
                                </span>

                                <div class="sub-text">
                                    {{ $maintenance->technician->nama ?? '-' }}
                                </div>

                            </td>

                            <td>

                                @if($maintenance->jenis_maintenance === 'Preventive')

                                    <span class="badge badge-preventive">
                                        Preventive
                                    </span>

                                @else

                                    <span class="badge badge-corrective">
                                        Corrective
                                    </span>

                                @endif

                            </td>

                            <td>

                                @if($maintenance->kondisi_sebelum === 'Baik')

                                    <span class="status-baik">
                                        Baik
                                    </span>

                                @elseif($maintenance->kondisi_sebelum === 'Perlu Perawatan')

                                    <span class="status-perawatan">
                                        Perlu Perawatan
                                    </span>

                                @else

                                    <span class="status-rusak">
                                        Rusak
                                    </span>

                                @endif

                            </td>

                            <td>
                                {{ $maintenance->tindakan }}
                            </td>

                            <td>

                                @if($maintenance->kondisi_sesudah === 'Baik')

                                    <span class="status-baik">
                                        Baik
                                    </span>

                                @elseif($maintenance->kondisi_sesudah === 'Perlu Perawatan')

                                    <span class="status-perawatan">
                                        Perlu Perawatan
                                    </span>

                                @else

                                    <span class="status-rusak">
                                        Rusak
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="9"
                                style="
                                    text-align:center;
                                    padding:35px;
                                    color:#64748b;
                                "
                            >
                                Tidak ada data maintenance berdasarkan filter yang dipilih.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    <div class="report-footer">

        <div class="signature-area">

            <div class="signature-box">

                <div>
                    Mengetahui,
                </div>

                <div class="signature-line">
                    Penanggung Jawab
                </div>

                <div class="signature-role">
                    Maintenance / Engineering
                </div>

            </div>


            <div class="signature-box">

                <div>
                    Diperiksa,
                </div>

                <div class="signature-line">
                    Supervisor
                </div>

                <div class="signature-role">
                    Maintenance / Engineering
                </div>

            </div>

        </div>


        <div class="document-footer">

            <span>
                Dokumen Laporan Maintenance
            </span>

            <span>
                Dicetak: {{ date('d-m-Y H:i') }}
            </span>

        </div>

    </div>

</div>

@endsection
