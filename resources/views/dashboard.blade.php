<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Maintenance</title>

    <style>

        /* =========================================================
           FINAL DASHBOARD UI
           Sesuai desain dashboard yang sudah dibuat
        ========================================================= */

        /* CSS mulai dari sini */

body {
    background: #f6f8fb;
    color: #1f2937;
    font-family: Arial, Helvetica, sans-serif;
}

.layout {
    min-height: 100vh;
}


/* =========================
   SIDEBAR
========================= */

.sidebar {
    width: 200px;
    background: linear-gradient(
        180deg,
        #0f9d8a 0%,
        #078b7b 100%
    );

    padding: 24px 15px;

    position: fixed;
    top: 0;
    bottom: 0;
    left: 0;

    overflow-y: auto;

    box-shadow: 3px 0 15px rgba(0,0,0,.06);

    z-index: 100;
}

.brand {
    text-align: center;
    margin-bottom: 38px;
}

.brand h2 {
    margin: 0;
    font-size: 21px;
    line-height: 1.15;
    font-weight: 700;
    color: white;
}

.brand p {
    margin-top: 10px;
    font-size: 12px;
    color: rgba(255,255,255,.85);
}

/* =========================
   SIDEBAR MENU
========================= */

.menu-title {
    font-size: 11px;
    color: rgba(255,255,255,.78);

    margin: 25px 6px 10px;

    text-transform: uppercase;
    font-weight: 500;
}

.menu a {
    display: flex;
    align-items: center;

    min-height: 42px;

    padding: 10px 12px;

    margin-bottom: 5px;

    border-radius: 8px;

    color: white;

    text-decoration: none;

    font-size: 13px;
    font-weight: 500;

    transition: .2s ease;
}

.menu a:hover {
    background: rgba(255,255,255,.12);
}

.menu a.active {
    background: rgba(0,0,0,.15);
    font-weight: 700;
}


/* =========================
   MAIN
========================= */

.main {
    margin-left: 200px;

    width: auto;
    flex: 1 1 auto;
    min-width: 0;

    min-height: 100vh;

    padding: 22px 26px 20px;
}


/* =========================
   TOP BAR
========================= */

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;

    margin-bottom: 18px;
}

.topbar h1 {
    margin: 0;

    font-size: 29px;
    line-height: 1.2;

    font-weight: 700;

    color: #1f2937;
}

.topbar p {
    margin: 7px 0 0;

    color: #64748b;

    font-size: 14px;
}


/* =========================
   USER BOX
========================= */

.user-box {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 18px;

    width: 215px;
    height: 56px;

    background: white;

    padding: 0 18px;

    border-radius: 10px;

    box-shadow: 0 4px 16px rgba(0,0,0,.07);

    color: #334155;

    font-size: 13px;
}

.logout-btn {
    border: none;
    background: transparent;

    color: #dc3545;

    font-size: 12px;
    font-weight: 600;

    cursor: pointer;

    margin: 0;
    padding: 4px 0;

    white-space: nowrap;
}


/* =========================
   WELCOME BANNER
========================= */

.welcome-banner {
    width: 100%;
    max-width: none;
    margin: 0 0 18px;

    background: linear-gradient(
        135deg,
        #10a992 0%,
        #0f8f91 100%
    );

    color: white;

    border-radius: 14px;

    padding: 14px 20px;

    display: flex;
    align-items: center;
    justify-content: space-between;

    box-shadow: 0 5px 18px rgba(15,157,138,.18);
}

.welcome-text h2 {
    margin: 0;

    font-size: 19px;

    font-weight: 700;
}

.welcome-text p {
    margin: 6px 0 0;

    font-size: 12px;

    color: rgba(255,255,255,.92);
}

.welcome-role {
    background: rgba(0,0,0,.15);

    padding: 11px 23px;

    border-radius: 30px;

    font-size: 13px;

    font-weight: 700;

    letter-spacing: .5px;
}


/* =========================
   STATISTIC CARDS
========================= */

.cards {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 11px;
    margin-bottom: 15px;
}

.card {
    background: white;
    border-radius: 10px;
    padding: 13px 15px;
    min-height: 92px;

    box-shadow: 0 3px 10px rgba(0,0,0,.05);

    border-left: 3px solid #0f9d8a;

    box-sizing: border-box;
}

.card:hover {
    transform: translateY(-2px);

    box-shadow:
        0 8px 22px rgba(0,0,0,.09);
}

.card-top {
    display: flex;

    justify-content: space-between;

    align-items: center;

    gap: 20px;

    height: 100%;
}

.card-title {
    font-size: 12px;
    color: #64748b;
    margin-bottom: 5px;
}

.card-number {
    font-size: 22px;
    line-height: 1;
    font-weight: 700;
    color: #0f9d8a;
    margin-bottom: 5px;
}

.card-description {
    font-size: 10px;
    color: #94a3b8;
}


/* =========================
   CARD COLORS
========================= */

.card:nth-child(1) {
    border-left-color: #0f9d8a;
}

.card:nth-child(2) {
    border-left-color: #f59e0b;
}

.card:nth-child(3) {
    border-left-color: #2878d8;
}

.card:nth-child(4) {
    border-left-color: #dc3545;
}

.card:nth-child(5) {
    border-left-color: #7048c8;
}

.card:nth-child(6) {
    border-left-color: #20a05a;
}

.card:nth-child(7) {
    border-left-color: #16a8c7;
}

.card:nth-child(8) {
    border-left-color: #e52d55;
}


/* =========================
   ICON CARD
========================= */
.visual-icon,
.gate-visual {
    width: 46px;
    height: 46px;
    min-width: 46px;
    border-radius: 50%;

    display: flex;
    align-items: center;
    justify-content: center;
}

.visual-icon svg {
    width: 27px;
    height: 27px;
}

.gate-visual svg {
    width: 31px;
    height: 31px;
}

/* =========================
   STATISTIC ICON COLORS
========================= */

.visual-icon,
.gate-visual {
    background: #e8f7f4;
}

.visual-icon.icon-blue { background: #e8f0ff; }
.visual-icon.icon-red { background: #fdebed; }
.visual-icon.icon-purple { background: #f0eaff; }
.visual-icon.icon-green { background: #e7f7ee; }
.visual-icon.icon-cyan { background: #e5f8fc; }
.gate-visual.danger { background: #fff0e2; }

.gate-icon-wrapper {
    position: relative;
    flex-shrink: 0;
}

.gate-warning {
    position: absolute;
    right: -2px;
    bottom: -1px;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: #f59e0b;
    color: white;
    font-size: 11px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid white;
}


.cards,
.maintenance-card,
.welcome-banner {
    width: 100%;
    box-sizing: border-box;
}

/* =========================
   MAINTENANCE
========================= */

.maintenance-card {
    margin-top: 0;

    background: white;

    border-radius: 14px;

    padding: 16px 18px;

    box-shadow:
        0 4px 18px rgba(0,0,0,.06);
}

.content-card-header {
    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 20px;
}

.content-card-header h2 {
    margin: 0;

    font-size: 16px;

    font-weight: 700;

    color: #1f2937;
}

.section-description {
    margin: 5px 0 0;

    font-size: 12px;

    color: #94a3b8;
}

.view-all {
    color: #0f9d8a;

    text-decoration: none;

    font-size: 12px;

    font-weight: 700;
}

.view-all:hover {
    color: #087f71;
}


/* =========================
   MAINTENANCE TABLE
========================= */

.maintenance-table-wrapper {
    width: 100%;
    max-width: 100%;

    overflow-x: auto;
}

.maintenance-table {
    width: 100%;

    border-collapse: collapse;
}

.maintenance-table thead th {
    background: #0f9d8a;

    color: white;

    padding: 10px 9px;

    font-size: 11px;

    font-weight: 600;

    text-align: left;

    white-space: nowrap;
}

.maintenance-table tbody td {
    padding: 10px 9px;

    border-bottom:
        1px solid #edf0f2;

    font-size: 11px;

    color: #374151;

    vertical-align: middle;
}

.maintenance-table tbody tr:hover {
    background: #f7fffd;
}


/* =========================
   TABLE GATE
========================= */

.gate-cell {
    display: flex;
    align-items: center;
    gap: 9px;
    font-weight: 600;
}

.gate-mini-icon {
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 7px;
    background: #e6f7f4;
    font-size: 15px;
}



/* =========================
   BADGES
========================= */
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
/* =========================
   FOOTER
========================= */

.dashboard-footer {
    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-top: 16px;

    padding: 0 3px;

    color: #64748b;

    font-size: 12px;
}

.dashboard-footer .copyright {
    text-align: right;
}
.condition-after {
    color: #0F9D8A !important;
    font-size: 12px;
    font-weight: 700;
}

/* =========================
   RESPONSIVE
========================= */

@media (max-width: 1200px) {

    .cards {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }

}

@media (max-width: 800px) {

    .sidebar {
        width: 170px;
    }

    .main {
        margin-left: 170px;

        width: auto;
        flex: 1 1 auto;
        min-width: 0;

        padding: 22px 18px;
    }

    .cards {
        grid-template-columns: 1fr;
    }

    .welcome-banner {
        flex-direction: column;

        align-items: flex-start;

        gap: 15px;
    }

    .topbar h1 {
        font-size: 27px;
    }

}

@media (max-width: 600px) {

    .sidebar {
        width: 150px;
    }

    .main {
        margin-left: 150px;

        width: auto;
        flex: 1 1 auto;
        min-width: 0;

        padding: 18px 12px;
    }

    .topbar {
        align-items: flex-start;
    }

    .user-box {
        display: none;
    }

    .dashboard-footer {
        flex-direction: column;

        align-items: flex-start;

        gap: 8px;
    }

}
    </style>

</head>


<body>


<div class="layout">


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
                class="active"
            >
                🏠 Dashboard
            </a>


            <a href="{{ route('gates.index') }}">
                🚪 Data Gate
            </a>


            <a href="{{ route('components.index') }}">
                🔧 Data Komponen
            </a>


            <a href="{{ route('technicians.index') }}">
                👷 Data Teknisi
            </a>


            <a href="{{ route('maintenances.index') }}">
                🛠 Maintenance
            </a>

        </div>


        <div class="menu-title">
            Laporan
        </div>


        <div class="menu">

            <a href="{{ route('reports.maintenance') }}">
                📊 Laporan Maintenance
            </a>

        </div>


    </aside>



    {{-- =========================
         MAIN CONTENT
    ========================= --}}

    <main class="main">


        {{-- TOP BAR --}}

        <div class="topbar">


            <div>

                <h1>
                    Dashboard
                </h1>

                <p>
                    Sistem Informasi Manajemen Maintenance Sistem Akses Pintu Masuk
                </p>

            </div>


            <div class="user-box">

                👤 {{ auth()->user()->name }}


                <form
                    method="POST"
                    action="{{ route('logout') }}"
                    style="display:inline;"
                >

                    @csrf

                    <button
                        type="submit"
                        class="logout-btn"
                    >
                        Logout
                    </button>

                </form>

            </div>


        </div>
        <div class="welcome-banner">

            <div class="welcome-text">

                <h2>
                    Selamat datang, {{ auth()->user()->name }}! 👋
                </h2>

                <p>
                    Pantau kondisi access gate dan aktivitas maintenance dari dashboard.
                </p>

            </div>

            <div class="welcome-role">
                {{ strtoupper(auth()->user()->role) }}
            </div>

        </div>


        {{-- =========================
             STATISTIK
        ========================= --}}

        <div class="cards">

        <div class="card">

                <div class="card-top">

                    <div>
                        <div class="card-title">
                            Total Gate
                        </div>

                        <div class="card-number">
                            {{ $totalGates }}
                        </div>

                        <div class="card-description">
                            Semua Gate
                        </div>
                    </div>

                    <div class="gate-visual">

                        <svg
                            viewBox="0 0 100 100"
                            xmlns="http://www.w3.org/2000/svg"
                        >

                            <!-- Tiang kiri -->
                            <rect
                                x="18"
                                y="25"
                                width="9"
                                height="55"
                                rx="2"
                                fill="#0F9D8A"
                            />

                            <!-- Tiang kanan -->
                            <rect
                                x="73"
                                y="25"
                                width="9"
                                height="55"
                                rx="2"
                                fill="#0F9D8A"
                            />

                            <!-- Palang atas -->
                            <rect
                                x="18"
                                y="20"
                                width="64"
                                height="8"
                                rx="3"
                                fill="#0F9D8A"
                            />

                            <!-- Lampu -->
                            <circle
                                cx="30"
                                cy="16"
                                r="4"
                                fill="#198754"
                            />

                            <circle
                                cx="43"
                                cy="16"
                                r="4"
                                fill="#ffc107"
                            />

                            <!-- Lengan portal -->
                            <rect
                                x="25"
                                y="43"
                                width="53"
                                height="7"
                                rx="3"
                                transform="rotate(-18 25 43)"
                                fill="#6c757d"
                            />

                            <!-- Garis merah putih -->
                            <rect
                                x="48"
                                y="39"
                                width="9"
                                height="7"
                                transform="rotate(-18 48 39)"
                                fill="#dc3545"
                            />

                            <rect
                                x="62"
                                y="35"
                                width="9"
                                height="7"
                                transform="rotate(-18 62 35)"
                                fill="#ffffff"
                            />

                            <!-- Dasar kiri -->
                            <rect
                                x="12"
                                y="78"
                                width="21"
                                height="5"
                                rx="2"
                                fill="#6c757d"
                            />

                            <!-- Dasar kanan -->
                            <rect
                                x="68"
                                y="78"
                                width="21"
                                height="5"
                                rx="2"
                                fill="#6c757d"
                            />

                        </svg>

                    </div>

                </div>

            </div>


            <div class="card">

                <div class="card-top">

                    <div>
                        <div class="card-title">
                            Gate Rusak
                        </div>

                        <div class="card-number">
                            {{ $gateRusak }}
                        </div>

                        <div class="card-description">
                            Perlu Penanganan
                        </div>
                    </div>

                    <div class="gate-icon-wrapper">

                        <div class="gate-visual danger">

                            <svg
                                viewBox="0 0 100 100"
                                xmlns="http://www.w3.org/2000/svg"
                            >

                                <!-- Tiang kiri -->
                                <rect
                                    x="18"
                                    y="25"
                                    width="9"
                                    height="55"
                                    rx="2"
                                    fill="#d97706"
                                />

                                <!-- Tiang kanan -->
                                <rect
                                    x="73"
                                    y="25"
                                    width="9"
                                    height="55"
                                    rx="2"
                                    fill="#d97706"
                                />

                                <!-- Palang -->
                                <rect
                                    x="18"
                                    y="20"
                                    width="64"
                                    height="8"
                                    rx="3"
                                    fill="#d97706"
                                />

                                <!-- Lengan portal rusak -->
                                <rect
                                    x="25"
                                    y="43"
                                    width="50"
                                    height="7"
                                    rx="3"
                                    transform="rotate(12 25 43)"
                                    fill="#6c757d"
                                />

                                <!-- Garis -->
                                <rect
                                    x="46"
                                    y="45"
                                    width="9"
                                    height="7"
                                    transform="rotate(12 46 45)"
                                    fill="#dc3545"
                                />

                                <rect
                                    x="60"
                                    y="48"
                                    width="9"
                                    height="7"
                                    transform="rotate(12 60 48)"
                                    fill="#ffffff"
                                />

                                <!-- Dasar -->
                                <rect
                                    x="12"
                                    y="78"
                                    width="21"
                                    height="5"
                                    rx="2"
                                    fill="#6c757d"
                                />

                                <rect
                                    x="68"
                                    y="78"
                                    width="21"
                                    height="5"
                                    rx="2"
                                    fill="#6c757d"
                                />

                            </svg>

                        </div>

                        <span class="gate-warning">
                            !
                        </span>

                    </div>

                </div>

            </div>

            <div class="card">

                <div class="card-top">

                    <div>
                        <div class="card-title">
                            Total Komponen
                        </div>

                        <div class="card-number">
                            {{ $totalComponents }}
                        </div>

                        <div class="card-description">
                            Semua Komponen
                        </div>
                    </div>

                    <div class="visual-icon icon-blue">

                        <svg viewBox="0 0 100 100"
                            xmlns="http://www.w3.org/2000/svg">

                            <!-- Gear -->
                            <path
                                d="M50 24
                                C35 24 24 35 24 50
                                C24 65 35 76 50 76
                                C65 76 76 65 76 50
                                C76 35 65 24 50 24Z"
                                fill="#2878d8"
                            />

                            <circle
                                cx="50"
                                cy="50"
                                r="12"
                                fill="white"
                            />

                            <!-- Gear teeth -->
                            <rect x="46" y="12" width="8" height="18" rx="2"
                                fill="#2878d8"/>

                            <rect x="46" y="70" width="8" height="18" rx="2"
                                fill="#2878d8"/>

                            <rect x="12" y="46" width="18" height="8" rx="2"
                                fill="#2878d8"/>

                            <rect x="70" y="46" width="18" height="8" rx="2"
                                fill="#2878d8"/>

                        </svg>

                    </div>

                </div>

            </div>
            <div class="card">

                <div class="card-top">

                    <div>
                        <div class="card-title">
                            Komponen Bermasalah
                        </div>

                        <div class="card-number">
                            {{ $componentBermasalah }}
                        </div>

                        <div class="card-description">
                            Perlu Penanganan
                        </div>
                    </div>

                    <div class="visual-icon icon-red">

                        <svg viewBox="0 0 100 100"
                            xmlns="http://www.w3.org/2000/svg">

                            <circle
                                cx="50"
                                cy="50"
                                r="32"
                                fill="#dc3545"
                            />

                            <rect
                                x="46"
                                y="30"
                                width="8"
                                height="29"
                                rx="4"
                                fill="white"
                            />

                            <circle
                                cx="50"
                                cy="69"
                                r="5"
                                fill="white"
                            />

                        </svg>

                    </div>

                </div>

            </div>
            <div class="card">

                <div class="card-top">

                    <div>
                        <div class="card-title">
                            Total Teknisi
                        </div>

                        <div class="card-number">
                            {{ $totalTechnicians }}
                        </div>

                        <div class="card-description">
                            Teknisi Aktif
                        </div>
                    </div>

                    <div class="visual-icon icon-purple">

                        <svg viewBox="0 0 100 100"
                            xmlns="http://www.w3.org/2000/svg">

                            <!-- Kepala -->
                            <circle
                                cx="50"
                                cy="31"
                                r="13"
                                fill="#7048c8"
                            />

                            <!-- Badan -->
                            <path
                                d="M27 77
                                C28 57 37 48 50 48
                                C63 48 72 57 73 77Z"
                                fill="#7048c8"
                            />

                            <!-- Helm -->
                            <path
                                d="M36 30
                                C36 20 42 14 50 14
                                C58 14 64 20 64 30
                                Z"
                                fill="#8b63df"
                            />

                            <rect
                                x="34"
                                y="28"
                                width="32"
                                height="5"
                                rx="2"
                                fill="#7048c8"
                            />

                        </svg>

                    </div>

                </div>

            </div>

            {{-- Total Maintenance --}}
            <div class="card">

                <div class="card-top">

                    <div>
                        <div class="card-title">
                            Total Maintenance
                        </div>

                        <div class="card-number">
                            {{ $totalMaintenance }}
                        </div>

                        <div class="card-description">
                            Semua Aktivitas
                        </div>
                    </div>

                    <div class="visual-icon icon-green">

                        <svg viewBox="0 0 100 100"
                             xmlns="http://www.w3.org/2000/svg">

                            <!-- Clipboard -->
                            <rect
                                x="27"
                                y="22"
                                width="46"
                                height="62"
                                rx="6"
                                fill="#20a05a"
                            />

                            <rect
                                x="38"
                                y="15"
                                width="24"
                                height="13"
                                rx="4"
                                fill="#198754"
                            />

                            <!-- Checklist -->
                            <path
                                d="M37 43 L42 48 L50 39"
                                fill="none"
                                stroke="white"
                                stroke-width="4"
                            />

                            <line
                                x1="54"
                                y1="44"
                                x2="65"
                                y2="44"
                                stroke="white"
                                stroke-width="4"
                            />

                            <path
                                d="M37 58 L42 63 L50 54"
                                fill="none"
                                stroke="white"
                                stroke-width="4"
                            />

                            <line
                                x1="54"
                                y1="59"
                                x2="65"
                                y2="59"
                                stroke="white"
                                stroke-width="4"
                            />

                        </svg>

                    </div>

                </div>

            </div>


            {{-- Preventive Maintenance --}}
            <div class="card">

                <div class="card-top">

                    <div>
                        <div class="card-title">
                            Preventive
                        </div>

                        <div class="card-number">
                            {{ $preventive }}
                        </div>

                        <div class="card-description">
                            Perawatan Rutin
                        </div>
                    </div>

                    <div class="visual-icon icon-cyan">

                        <svg viewBox="0 0 100 100"
                             xmlns="http://www.w3.org/2000/svg">

                            <!-- Shield -->
                            <path
                                d="M50 14
                                   L76 24
                                   V48
                                   C76 66 64 79 50 86
                                   C36 79 24 66 24 48
                                   V24Z"
                                fill="#16a8c7"
                            />

                            <!-- Check -->
                            <path
                                d="M36 49 L46 59 L65 39"
                                fill="none"
                                stroke="white"
                                stroke-width="7"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />

                        </svg>

                    </div>

                </div>

            </div>


            {{-- Corrective Maintenance --}}
            <div class="card">

                <div class="card-top">

                    <div>
                        <div class="card-title">
                            Corrective
                        </div>

                        <div class="card-number">
                            {{ $corrective }}
                        </div>

                        <div class="card-description">
                            Perbaikan Kerusakan
                        </div>
                    </div>

                    <div class="visual-icon icon-red">

                        <svg viewBox="0 0 100 100"
                             xmlns="http://www.w3.org/2000/svg">

                            <!-- Shield -->
                            <path
                                d="M50 14
                                   L76 24
                                   V48
                                   C76 66 64 79 50 86
                                   C36 79 24 66 24 48
                                   V24Z"
                                fill="#e52d55"
                            />

                            <!-- Warning -->
                            <path
                                d="M50 31 L64 58 H36 Z"
                                fill="white"
                            />

                            <rect
                                x="48"
                                y="40"
                                width="4"
                                height="10"
                                fill="#e52d55"
                            />

                            <circle
                                cx="50"
                                cy="54"
                                r="2"
                                fill="#e52d55"
                            />

                        </svg>

                    </div>

                </div>

            </div>


        </div>
        {{-- =========================
            MAINTENANCE TERBARU
        ========================= --}}

        <div class="content-card maintenance-card">

            <div class="content-card-header">

    <div>
        <h2>
            Maintenance Terbaru
        </h2>

        <p class="section-description">
            Aktivitas maintenance terbaru pada access gate
        </p>
    </div>

    @if(
        auth()->user()->role === 'admin' ||
        auth()->user()->role === 'supervisor'
    )

        <a
            href="{{ route('reports.maintenance') }}"
            class="view-all"
        >
            Lihat Laporan →
        </a>

    @endif

</div>


            @if($maintenanceTerbaru->count() > 0)

                <div class="maintenance-table-wrapper">

                    <table class="maintenance-table">

                        <thead>

                            <tr>

                                <th>No</th>

                                <th>Tanggal</th>

                                <th>Gate</th>

                                <th>Komponen</th>

                                <th>Teknisi</th>

                                <th>Jenis</th>

                                <th>Kondisi</th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach($maintenanceTerbaru as $maintenance)

                                <tr>

                                    <td class="number-cell">
                                        {{ $loop->iteration }}
                                    </td>


                                    <td>

                                        <div class="date-cell">

                                            <strong>
                                                {{ \Carbon\Carbon::parse($maintenance->tanggal)->format('d/m/Y') }}
                                            </strong>

                                        </div>

                                    </td>


                                    <td>
                                        {{ $maintenance->gate->kode_gate ?? '-' }}
                                    </td>


                                    <td>
                                        {{ $maintenance->component->nama_komponen ?? '-' }}
                                    </td>


                                    <td>
                                        {{ $maintenance->technician->nama ?? '-' }}
                                    </td>


                                    <td>

                                        @if($maintenance->jenis_maintenance == 'Preventive')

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
                                        <span class="condition-after">
                                            {{ $maintenance->kondisi_sesudah }}
                                        </span>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="maintenance-empty">

                    <div class="empty-icon">
                        🛠
                    </div>

                    <h3>
                        Belum ada aktivitas maintenance
                    </h3>

                    <p>
                        Data maintenance yang baru ditambahkan akan muncul di sini.
                    </p>

                </div>

            @endif

        </div>
        <div class="dashboard-footer">

    <div>
        🔄
        Terakhir diperbarui:
        {{ now()->format('d F Y H:i') }} WIB
    </div>

    <div class="copyright">
        © {{ date('Y') }}
        Access Maintenance - PT Wilmar
    </div>

</div>

</body>

</html>