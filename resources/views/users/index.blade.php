@extends('layouts.app')

@section('title', 'Data Akun')

@section('content')

<h1>Data Akun</h1>

<p>
    Kelola akun pengguna sistem Access Maintenance.
</p>

@if(session('success'))

    <div class="success">
        {{ session('success') }}
    </div>

@endif

<a
    href="{{ route('users.create') }}"
    class="btn-add"
>
    + Tambah Akun
</a>

<table>

    <thead>

        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status Email</th>
        </tr>

    </thead>

    <tbody>

        @forelse($users as $user)

            <tr>

                <td>
                    {{ $loop->iteration }}
                </td>

                <td>
                    {{ $user->name }}
                </td>

                <td>
                    {{ $user->email }}
                </td>

                <td>
                    {{ ucfirst($user->role) }}
                </td>

                <td>

                    @if($user->email_verified_at)

                        <span style="
                            color:#198754;
                            font-weight:bold;
                        ">
                            ✓ Terverifikasi
                        </span>

                    @else

                        <span style="
                            color:#dc3545;
                            font-weight:bold;
                        ">
                            Belum Terverifikasi
                        </span>

                    @endif

                </td>

            </tr>

        @empty

            <tr>

                <td
                    colspan="5"
                    style="text-align:center;"
                >
                    Belum ada data akun.
                </td>

            </tr>

        @endforelse

    </tbody>

</table>

@endsection