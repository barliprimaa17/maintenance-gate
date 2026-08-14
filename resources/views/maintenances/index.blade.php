@extends('layouts.app')

@section('title', 'Data Maintenance')

@section('content')

<div class="page-header">

    <div>

        <h1>
            Data Maintenance
        </h1>

        <p>
            Kelola riwayat pemeriksaan dan perawatan sistem akses pintu masuk
        </p>

    </div>

</div>


<div class="content-box">


    @if(session('success'))

        <div class="success">
            {{ session('success') }}
        </div>

    @endif


    {{-- Tambah Maintenance --}}

    @if(
        auth()->user()->role === 'admin' ||
        auth()->user()->role === 'teknisi'
    )

        <a
            href="{{ route('maintenances.create') }}"
            class="btn-add"
        >
            + Tambah Maintenance
        </a>

    @endif


    <div class="table-responsive">

        <table>

            <thead>

                <tr>

                    <th>No</th>

                    <th>Tanggal</th>

                    <th>Gate</th>

                    <th>Komponen</th>

                    <th>Teknisi</th>

                    <th>Jenis</th>

                    <th>Sebelum</th>

                    <th>Sesudah</th>

                    <th>Aksi</th>

                </tr>

            </thead>


            <tbody>

                @forelse($maintenances as $maintenance)

                    <tr>

                        {{-- NO --}}

                        <td>
                            {{ $loop->iteration }}
                        </td>


                        {{-- TANGGAL --}}

                        <td>
                            {{ $maintenance->tanggal_maintenance->format('d-m-Y') }}
                        </td>


                        {{-- GATE --}}

                        <td>

                            <strong>
                                {{ $maintenance->gate->kode_gate }}
                            </strong>

                            <br>

                            <small style="color:#64748b;">
                                {{ $maintenance->gate->nama_gate }}
                            </small>

                        </td>


                        {{-- KOMPONEN --}}

                        <td>

                            <strong>
                                {{ $maintenance->component->kode_komponen }}
                            </strong>

                            <br>

                            <small style="color:#64748b;">
                                {{ $maintenance->component->nama_komponen }}
                            </small>

                        </td>


                        {{-- TEKNISI --}}

                        <td>

                            <strong>
                                {{ $maintenance->technician->kode_teknisi }}
                            </strong>

                            <br>

                            <small style="color:#64748b;">
                                {{ $maintenance->technician->nama }}
                            </small>

                        </td>


                        {{-- JENIS --}}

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


                        {{-- KONDISI SEBELUM --}}

                        <td>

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

                        </td>


                        {{-- KONDISI SESUDAH --}}

                        <td>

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

                        </td>


                        {{-- AKSI --}}

                        <td
                            style="
                                white-space:nowrap;
                                min-width:220px;
                            "
                        >

                            {{-- Detail --}}

                            <a
                                href="{{ route('maintenances.show', $maintenance->id) }}"
                                class="btn"
                            >
                                Detail
                            </a>


                            {{-- Edit hanya Admin --}}

                            @if(auth()->user()->role === 'admin')

                                <a
                                    href="{{ route('maintenances.edit', $maintenance->id) }}"
                                    class="btn btn-edit"
                                >
                                    Edit
                                </a>


                                {{-- Hapus hanya Admin --}}

                                <form
                                    action="{{ route('maintenances.destroy', $maintenance->id) }}"
                                    method="POST"
                                    style="display:inline;"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn-delete"
                                        onclick="return confirm('Yakin ingin menghapus data maintenance ini?')"
                                    >
                                        Hapus
                                    </button>

                                </form>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="9"
                            style="text-align:center; padding:35px;"
                        >
                            Belum ada data maintenance.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>


<style>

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
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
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