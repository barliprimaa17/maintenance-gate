@extends('layouts.app')

@section('title', 'Data Komponen')

@section('content')

<div class="page-header">

    <div>

        <h1>
            Data Komponen
        </h1>

        <p>
            Kelola data komponen yang digunakan pada access gate
        </p>

    </div>

</div>


<div class="content-box">


    @if(session('success'))

        <div class="success">
            {{ session('success') }}
        </div>

    @endif


    {{-- Tambah Komponen hanya Admin --}}

    @if(auth()->user()->role === 'admin')

        <a
            href="{{ route('components.create') }}"
            class="btn-add"
        >
            + Tambah Komponen
        </a>

    @endif


    <div class="table-responsive">

        <table>

            <thead>

                <tr>

                    <th>No</th>

                    <th>Kode Komponen</th>

                    <th>Nama Komponen</th>

                    <th>Jenis</th>

                    <th>Gate</th>

                    <th>Status</th>

                    <th>Aksi</th>

                </tr>

            </thead>


            <tbody>

                @forelse($components as $component)

                    <tr>

                        <td>
                            {{ $loop->iteration }}
                        </td>


                        <td>
                            <strong>
                                {{ $component->kode_komponen }}
                            </strong>
                        </td>


                        <td>
                            {{ $component->nama_komponen }}
                        </td>


                        <td>
                            {{ $component->jenis_komponen }}
                        </td>


                        <td>
                            {{ $component->gate->kode_gate ?? '-' }}
                        </td>


                        <td>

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

                        </td>


                        <td>

                            {{-- Semua role boleh melihat Detail --}}

                            <a
                                href="{{ route('components.show', $component->id) }}"
                                class="btn"
                            >
                                Detail
                            </a>


                            {{-- Edit dan Hapus hanya Admin --}}

                            @if(auth()->user()->role === 'admin')

                                <a
                                    href="{{ route('components.edit', $component->id) }}"
                                    class="btn btn-edit"
                                >
                                    Edit
                                </a>


                                <form
                                    action="{{ route('components.destroy', $component->id) }}"
                                    method="POST"
                                    style="display:inline;"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn-delete"
                                        onclick="return confirm('Yakin ingin menghapus data komponen ini?')"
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
                            Belum ada data komponen.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection