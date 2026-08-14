@extends('layouts.app')

@section('title', 'Data Gate')

@section('content')

<h1>Data Gate</h1>

<p>
    Kelola data akses pintu masuk perusahaan
</p>


@if(session('success'))

    <div class="success">
        {{ session('success') }}
    </div>

@endif


{{-- Tombol Tambah hanya untuk Admin --}}
@if(auth()->user()->role === 'admin')

    <a href="{{ route('gates.create') }}" class="btn-add">
        + Tambah Gate
    </a>

@endif


<table>

    <thead>

        <tr>

            <th>No</th>
            <th>Kode Gate</th>
            <th>Nama Gate</th>
            <th>Lokasi</th>
            <th>Jenis</th>
            <th>Status</th>
            <th>Aksi</th>

        </tr>

    </thead>


    <tbody>

        @forelse($gates as $gate)

            <tr>

                <td>
                    {{ $loop->iteration }}
                </td>

                <td>
                    {{ $gate->kode_gate }}
                </td>

                <td>
                    {{ $gate->nama_gate }}
                </td>

                <td>
                    {{ $gate->lokasi }}
                </td>

                <td>
                    {{ $gate->jenis_gate }}
                </td>

                <td>

                    @if($gate->status == 'Normal')

                        <span style="color:#0F9D8A;font-weight:bold;">
                            {{ $gate->status }}
                        </span>

                    @elseif($gate->status == 'Maintenance')

                        <span style="color:#fd7e14;font-weight:bold;">
                            {{ $gate->status }}
                        </span>

                    @else

                        <span style="color:#dc3545;font-weight:bold;">
                            {{ $gate->status }}
                        </span>

                    @endif

                </td>

                <td>

                    {{-- Detail boleh diakses semua role --}}

                    <a
                        href="{{ route('gates.show', $gate->id) }}"
                        class="btn"
                    >
                        Detail
                    </a>


                    {{-- Edit hanya Admin --}}

                    @if(auth()->user()->role === 'admin')

                        <a
                            href="{{ route('gates.edit', $gate->id) }}"
                            class="btn btn-edit"
                        >
                            Edit
                        </a>


                        {{-- Hapus hanya Admin --}}

                        <form
                            action="{{ route('gates.destroy', $gate->id) }}"
                            method="POST"
                            style="display:inline;"
                        >

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn-delete"
                                onclick="return confirm('Yakin ingin menghapus data ini?')"
                            >
                                Hapus
                            </button>

                        </form>

                    @endif

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="7" style="text-align:center;">
                    Belum ada data gate.
                </td>

            </tr>

        @endforelse

    </tbody>

</table>

@endsection