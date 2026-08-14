<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        @yield('title', 'Access Maintenance')
    </title>

    <style>

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f6f8fb;
            color: #1f2937;
            overflow-x: hidden;
        }

        .app-layout {
            min-height: 100vh;
        }

        /* =========================
           SIDEBAR
        ========================= */

        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;

            width: 200px;

            background: linear-gradient(
                180deg,
                #0f9d8a 0%,
                #078b7b 100%
            );

            color: white;

            padding: 24px 15px;

            overflow-y: auto;

            box-shadow: 3px 0 15px rgba(0,0,0,.06);

            z-index: 1000;
        }

        .brand {
            text-align: center;
            margin-bottom: 34px;
        }

        .brand h2 {
            margin: 0;
            color: white;
            font-size: 21px;
            font-weight: 700;
            line-height: 1.15;
        }

        .brand p {
            margin: 9px 0 0;
            color: rgba(255,255,255,.86);
            font-size: 12px;
        }

        .menu-title {
            margin: 23px 6px 9px;
            color: rgba(255,255,255,.78);
            font-size: 11px;
            font-weight: 500;
            text-transform: uppercase;
        }

        .menu a,
        .logout-button {
            display: flex;
            align-items: center;
            width: 100%;
            min-height: 42px;

            margin-bottom: 5px;
            padding: 10px 12px;

            border: 0;
            border-radius: 8px;

            color: white;
            background: transparent;

            text-decoration: none;
            font-family: inherit;
            font-size: 13px;
            font-weight: 500;

            transition: .18s ease;
            cursor: pointer;
        }

        .menu a:hover,
        .logout-button:hover {
            background: rgba(255,255,255,.12);
        }

        .menu a.active {
            background: rgba(0,0,0,.15);
            font-weight: 700;
        }

        /* =========================
           MAIN
        ========================= */

        .app-main {
            margin-left: 200px;
            width: auto;
            min-width: 0;
            min-height: 100vh;
            padding: 26px 30px 24px;
        }

        .page-shell {
            width: 100%;
        }

        /* =========================
           PAGE HEADER
        ========================= */

        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 20px;
        }

        .page-header h1,
        .app-main > h1 {
            margin: 0;
            color: #1f2937;
            font-size: 29px;
            line-height: 1.2;
            font-weight: 700;
        }

        .page-header p,
        .app-main > p {
            margin: 7px 0 0;
            color: #64748b;
            font-size: 13px;
        }

        .user-box {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 205px;
            padding: 11px 14px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0,0,0,.07);
            color: #334155;
            font-size: 13px;
        }

        .user-box .user-name {
            font-weight: 700;
        }

        .user-box .user-role {
            color: #64748b;
            font-size: 11px;
        }

        .logout-link {
            margin-left: auto;
            border: 0;
            background: transparent;
            color: #dc3545;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        /* =========================
           CONTENT CARD
        ========================= */

        .content-box {
            width: 100%;
            padding: 22px;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0,0,0,.06);
        }

        /* Existing CRUD pages are kept unchanged,
           but their table and action area are visually balanced. */
        .app-main > .page-shell > h1 {
            margin-top: 0;
            margin-bottom: 5px;
        }

        .app-main > .page-shell > p {
            margin-bottom: 16px;
        }

        .app-main > .page-shell > .btn-add {
            margin-bottom: 16px;
        }

        /* =========================
           FEEDBACK
        ========================= */

        .success {
            margin-bottom: 18px;
            padding: 12px 15px;
            border: 1px solid #c9ebd6;
            border-radius: 8px;
            background: #e7f7ed;
            color: #198754;
            font-size: 13px;
        }

        /* =========================
           ADD BUTTON
        ========================= */

        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 6px;

            margin-bottom: 18px;
            padding: 10px 16px;

            border-radius: 8px;

            background: #0f9d8a;
            color: white;

            text-decoration: none;
            font-size: 13px;
            font-weight: 700;

            transition: .18s ease;
        }

        .btn-add:hover {
            background: #087f71;
            color: white;
            transform: translateY(-1px);
        }

        /* =========================
           TABLE
        ========================= */

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .app-main table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 4px 16px rgba(0,0,0,.05);
        }

        .app-main table thead th {
            padding: 14px 13px;
            background: #0f9d8a;
            color: white;
            text-align: left;

            font-size: 12px;
            font-weight: 700;
            line-height: 1.25;
            white-space: nowrap;
        }

        .app-main table tbody td {
            padding: 14px 13px;
            border-bottom: 1px solid #edf0f2;

            color: #374151;
            font-size: 13px;
            line-height: 1.45;
            vertical-align: middle;
        }

        .app-main table tbody tr {
            background: #fff;
            transition: .15s ease;
        }

        .app-main table tbody tr:hover {
            background: #f7fffd;
        }

        .app-main table tbody tr:last-child td {
            border-bottom: 0;
        }

        /* =========================
           ACTION BUTTONS
        ========================= */

        .btn,
        .btn-edit,
        .btn-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            min-width: 64px;
            min-height: 36px;

            margin: 0 5px 4px 0;
            padding: 8px 13px;

            border: 0;
            border-radius: 7px;

            font-family: inherit;
            font-size: 11px;
            font-weight: 700;

            text-decoration: none;
            cursor: pointer;

            transition: .18s ease;
        }

        .btn {
            background: #0f9d8a;
            color: white;
        }

        .btn:hover {
            background: #087f71;
            color: white;
            transform: translateY(-1px);
        }

        .btn-edit {
            background: #fbbf24;
            color: #422006;
        }

        .btn-edit:hover {
            background: #f59e0b;
            color: #422006;
            transform: translateY(-1px);
        }

        .btn-delete {
            background: #dc3545;
            color: white;
        }

        .btn-delete:hover {
            background: #bb2d3b;
            color: white;
            transform: translateY(-1px);
        }


        .app-main > .page-shell > table {
            margin-top: 8px;
        }

        .app-main > .page-shell > table,
        .app-main > .page-shell > .table-responsive {
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0,0,0,.055);
        }

        /* =========================
           STATUS BADGES
        ========================= */

        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-badge.good {
            background: #e7f7ed;
            color: #198754;
        }

        .status-badge.warning {
            background: #fff3cd;
            color: #997404;
        }

        .status-badge.danger {
            background: #fdebed;
            color: #dc3545;
        }

        /* =========================
           FORMS
        ========================= */

        .app-main input,
        .app-main select,
        .app-main textarea {
            width: 100%;
            padding: 10px 12px;

            border: 1px solid #cbd5e1;
            border-radius: 7px;

            background: #fff;
            color: #1f2937;

            font-family: inherit;
            font-size: 13px;

            outline: none;
        }

        .app-main input:focus,
        .app-main select:focus,
        .app-main textarea:focus {
            border-color: #0f9d8a;
            box-shadow: 0 0 0 3px rgba(15,157,138,.10);
        }

        /* =========================
           FOOTER
        ========================= */

        .page-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;

            margin-top: 18px;
            padding: 0 2px;

            color: #64748b;
            font-size: 11px;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 900px) {

            .sidebar {
                width: 170px;
            }

            .app-main {
                margin-left: 170px;
                padding: 22px 18px;
            }

            .page-header {
                flex-direction: column;
            }

            .user-box {
                width: 100%;
            }
        }

        @media (max-width: 650px) {

            .sidebar {
                width: 150px;
                padding: 20px 10px;
            }

            .app-main {
                margin-left: 150px;
                padding: 18px 12px;
            }

            .app-main table {
                min-width: 900px;
            }
        }

    </style>

</head>

<body>

<div class="app-layout">

    {{-- =========================
         SIDEBAR
    ========================= --}}

    <aside class="sidebar">

        <div class="brand">
            <h2>
                ACCESS<br>
                MAINTENANCE
            </h2>

            <p>
                PT Wilmar
            </p>
        </div>

        <div class="menu-title">
            Menu Utama
        </div>

        <div class="menu">

            <a
                href="{{ route('dashboard') }}"
                class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"
            >
                🏠 Dashboard
            </a>

            <a
                href="{{ route('gates.index') }}"
                class="{{ request()->routeIs('gates.*') ? 'active' : '' }}"
            >
                🚪 Data Gate
            </a>

            <a
                href="{{ route('components.index') }}"
                class="{{ request()->routeIs('components.*') ? 'active' : '' }}"
            >
                🔧 Data Komponen
            </a>

            <a
                href="{{ route('technicians.index') }}"
                class="{{ request()->routeIs('technicians.*') ? 'active' : '' }}"
            >
                👷 Data Teknisi
            </a>

            @if(
                auth()->user()->role === 'admin' ||
                auth()->user()->role === 'teknisi'
            )

                <a
                    href="{{ route('maintenances.index') }}"
                    class="{{ request()->routeIs('maintenances.*') ? 'active' : '' }}"
                >
                    🛠 Maintenance
                </a>

            @endif

        </div>

        @if(
            auth()->user()->role === 'admin' ||
            auth()->user()->role === 'supervisor'
        )

            <div class="menu-title">
                Laporan
            </div>

            <div class="menu">

                <a
                    href="{{ route('reports.maintenance') }}"
                    class="{{ request()->routeIs('reports.*') ? 'active' : '' }}"
                >
                    📊 Laporan Maintenance
                </a>

            </div>

        @endif

        @if(auth()->user()->role === 'admin')

            <div class="menu-title">
                Admin
            </div>

            <div class="menu">

                <a
                    href="{{ route('users.index') }}"
                    class="{{ request()->routeIs('users.*') ? 'active' : '' }}"
                >
                    👤 Data Akun
                </a>

            </div>

        @endif

        <div class="menu-title">
            Akun
        </div>

        <div class="menu">

            <form
                method="POST"
                action="{{ route('logout') }}"
            >

                @csrf

                <button
                    type="submit"
                    class="logout-button"
                >
                    🚪 Logout
                </button>

            </form>

        </div>

    </aside>

    {{-- =========================
         CONTENT
    ========================= --}}

    <main class="app-main">

        <section class="page-shell">

            @yield('content')

        </section>

        <div class="page-footer">

            <div>
                🔄
                Terakhir diperbarui:
                {{ now()->format('d F Y H:i') }} WIB
            </div>

            <div>
                © {{ date('Y') }}
                Access Maintenance - PT Wilmar
            </div>

        </div>

    </main>

</div>

</body>
</html>
