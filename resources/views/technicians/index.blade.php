@extends('layouts.app')

@section('title', 'Data Teknisi')

@section('content')

<div class="page-header">

    <div>

        <h1>
            Data Teknisi
        </h1>

        <p>
            Kelola data teknisi yang bertanggung jawab dalam kegiatan maintenance
        </p>

    </div>

</div>


<div class="content-box">


    @if(session('success'))

        <div class="success">
            {{ session('success') }}
        </div>

    @endif


    {{-- Tambah Teknisi hanya Admin --}}

    @if(auth()->user()->role === 'admin')

        <a
            href="{{ route('technicians.create') }}"
            class="btn-add"
        >
            + Tambah Teknisi
        </a>

    @endif


    <div class="table-responsive">

        <table>

            <thead>

                <tr>

                    <th>No</th>

                    <th>Kode Teknisi</th>

                    <th>Nama Teknisi</th>

                    <th>No. Telepon</th>

                    <th>Status</th>

                    <th>Keterangan</th>

                    <th>Aksi</th>

                </tr>

            </thead>


            <tbody>

                @forelse($technicians as $technician)

                    <tr>

                        <td>
                            {{ $loop->iteration }}
                        </td>


                        <td>
                            <strong>
                                {{ $technician->kode_teknisi }}
                            </strong>
                        </td>


                        <td>
                            {{ $technician->nama }}
                        </td>


                        <td>
                            {{ $technician->no_telepon ?? '-' }}
                        </td>


                        <td>

                            @if($technician->status === 'Aktif')

                                <span class="status-badge good">
                                    Aktif
                                </span>

                            @else

                                <span class="status-badge danger">
                                    Tidak Aktif
                                </span>

                            @endif

                        </td>


                        <td>
                            {{ $technician->keterangan ?? '-' }}
                        </td>


                        <td>

                            {{-- Semua role boleh melihat Detail --}}

                            <a
                                href="{{ route('technicians.show', $technician->id) }}"
                                class="btn"
                            >
                                Detail
                            </a>


                            {{-- Edit dan Hapus hanya Admin --}}

                            @if(auth()->user()->role === 'admin')

                                <a
                                    href="{{ route('technicians.edit', $technician->id) }}"
                                    class="btn btn-edit"
                                >
                                    Edit
                                </a>


                                <form
                                    action="{{ route('technicians.destroy', $technician->id) }}"
                                    method="POST"
                                    style="display:inline;"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn-delete"
                                        onclick="return confirm('Yakin ingin menghapus data teknisi ini?')"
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
                            colspan="7"
                            style="text-align:center;"
                        >
                            Belum ada data teknisi.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection