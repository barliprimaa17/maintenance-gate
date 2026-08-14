@extends('layouts.app')

@section('title', 'Edit Maintenance')

@section('content')

<div class="page-header">

    <div>

        <h1>
            Edit Data Maintenance
        </h1>

        <p>
            Perbarui data pemeriksaan dan perawatan sistem akses pintu masuk
        </p>

    </div>

</div>


<div class="content-box">


    @if($errors->any())

        <div
            class="success"
            style="
                background:#fdebed;
                color:#b42318;
                border-color:#f5c2c7;
            "
        >

            <strong>
                Data belum dapat diperbarui.
            </strong>

            <ul style="margin:8px 0 0 18px;">

                @foreach($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    <div
        style="
            background:#e7f7f2;
            color:#0f6f63;
            border:1px solid #b9e6dc;
            padding:12px 14px;
            border-radius:8px;
            margin-bottom:20px;
            font-size:13px;
        "
    >
        Pilih Gate terlebih dahulu. Daftar komponen akan menyesuaikan
        dengan komponen yang terpasang pada Gate tersebut.
    </div>


    <form
        action="{{ route('maintenances.update', $maintenance->id) }}"
        method="POST"
    >

        @csrf
        @method('PUT')


        {{-- GATE --}}

        <div style="margin-bottom:18px;">

            <label
                for="gate_id"
                style="
                    display:block;
                    margin-bottom:7px;
                    font-size:13px;
                    font-weight:700;
                    color:#374151;
                "
            >
                Gate <span style="color:#dc3545;">*</span>
            </label>

            <select
                id="gate_id"
                name="gate_id"
                required
            >

                <option value="">
                    -- Pilih Gate --
                </option>

                @foreach($gates as $gate)

                    <option
                        value="{{ $gate->id }}"
                        {{ old('gate_id', $maintenance->gate_id) == $gate->id ? 'selected' : '' }}
                    >
                        {{ $gate->kode_gate }} -
                        {{ $gate->nama_gate }}
                    </option>

                @endforeach

            </select>

        </div>


        {{-- KOMPONEN --}}

        <div style="margin-bottom:18px;">

            <label
                for="component_id"
                style="
                    display:block;
                    margin-bottom:7px;
                    font-size:13px;
                    font-weight:700;
                    color:#374151;
                "
            >
                Komponen <span style="color:#dc3545;">*</span>
            </label>

            <select
                id="component_id"
                name="component_id"
                required
                disabled
            >

                <option value="">
                    -- Pilih Gate terlebih dahulu --
                </option>

            </select>

        </div>


        {{-- TEKNISI --}}

        <div style="margin-bottom:18px;">

            <label
                for="technician_id"
                style="
                    display:block;
                    margin-bottom:7px;
                    font-size:13px;
                    font-weight:700;
                    color:#374151;
                "
            >
                Teknisi <span style="color:#dc3545;">*</span>
            </label>

            <select
                id="technician_id"
                name="technician_id"
                required
            >

                <option value="">
                    -- Pilih Teknisi --
                </option>

                @foreach($technicians as $technician)

                    <option
                        value="{{ $technician->id }}"
                        {{ old('technician_id', $maintenance->technician_id) == $technician->id ? 'selected' : '' }}
                    >
                        {{ $technician->kode_teknisi }} -
                        {{ $technician->nama }}
                    </option>

                @endforeach

            </select>

        </div>


        {{-- TANGGAL --}}

        <div style="margin-bottom:18px;">

            <label
                for="tanggal_maintenance"
                style="
                    display:block;
                    margin-bottom:7px;
                    font-size:13px;
                    font-weight:700;
                    color:#374151;
                "
            >
                Tanggal Maintenance
                <span style="color:#dc3545;">*</span>
            </label>

            <input
                id="tanggal_maintenance"
                type="date"
                name="tanggal_maintenance"
                value="{{ old(
                    'tanggal_maintenance',
                    $maintenance->tanggal_maintenance->format('Y-m-d')
                ) }}"
                required
            >

        </div>


        {{-- JENIS --}}

        <div style="margin-bottom:18px;">

            <label
                for="jenis_maintenance"
                style="
                    display:block;
                    margin-bottom:7px;
                    font-size:13px;
                    font-weight:700;
                    color:#374151;
                "
            >
                Jenis Maintenance
                <span style="color:#dc3545;">*</span>
            </label>

            <select
                id="jenis_maintenance"
                name="jenis_maintenance"
                required
            >

                <option value="">
                    -- Pilih Jenis --
                </option>

                <option
                    value="Preventive"
                    {{ old('jenis_maintenance', $maintenance->jenis_maintenance) == 'Preventive' ? 'selected' : '' }}
                >
                    Preventive
                </option>

                <option
                    value="Corrective"
                    {{ old('jenis_maintenance', $maintenance->jenis_maintenance) == 'Corrective' ? 'selected' : '' }}
                >
                    Corrective
                </option>

            </select>

        </div>


        {{-- KONDISI SEBELUM --}}

        <div style="margin-bottom:18px;">

            <label
                for="kondisi_sebelum"
                style="
                    display:block;
                    margin-bottom:7px;
                    font-size:13px;
                    font-weight:700;
                    color:#374151;
                "
            >
                Kondisi Sebelum
                <span style="color:#dc3545;">*</span>
            </label>

            <select
                id="kondisi_sebelum"
                name="kondisi_sebelum"
                required
            >

                <option value="">
                    -- Pilih Kondisi --
                </option>

                <option
                    value="Baik"
                    {{ old('kondisi_sebelum', $maintenance->kondisi_sebelum) == 'Baik' ? 'selected' : '' }}
                >
                    Baik
                </option>

                <option
                    value="Perlu Perawatan"
                    {{ old('kondisi_sebelum', $maintenance->kondisi_sebelum) == 'Perlu Perawatan' ? 'selected' : '' }}
                >
                    Perlu Perawatan
                </option>

                <option
                    value="Rusak"
                    {{ old('kondisi_sebelum', $maintenance->kondisi_sebelum) == 'Rusak' ? 'selected' : '' }}
                >
                    Rusak
                </option>

            </select>

        </div>


        {{-- MASALAH --}}

        <div style="margin-bottom:18px;">

            <label
                for="masalah"
                style="
                    display:block;
                    margin-bottom:7px;
                    font-size:13px;
                    font-weight:700;
                    color:#374151;
                "
            >
                Masalah / Temuan
            </label>

            <textarea
                id="masalah"
                name="masalah"
                rows="4"
                placeholder="Tuliskan masalah atau temuan saat pemeriksaan..."
            >{{ old('masalah', $maintenance->masalah) }}</textarea>

        </div>


        {{-- TINDAKAN --}}

        <div style="margin-bottom:18px;">

            <label
                for="tindakan"
                style="
                    display:block;
                    margin-bottom:7px;
                    font-size:13px;
                    font-weight:700;
                    color:#374151;
                "
            >
                Tindakan Maintenance
                <span style="color:#dc3545;">*</span>
            </label>

            <textarea
                id="tindakan"
                name="tindakan"
                rows="4"
                placeholder="Tuliskan tindakan yang dilakukan..."
                required
            >{{ old('tindakan', $maintenance->tindakan) }}</textarea>

        </div>


        {{-- KONDISI SESUDAH --}}

        <div style="margin-bottom:18px;">

            <label
                for="kondisi_sesudah"
                style="
                    display:block;
                    margin-bottom:7px;
                    font-size:13px;
                    font-weight:700;
                    color:#374151;
                "
            >
                Kondisi Sesudah
                <span style="color:#dc3545;">*</span>
            </label>

            <select
                id="kondisi_sesudah"
                name="kondisi_sesudah"
                required
            >

                <option value="">
                    -- Pilih Kondisi --
                </option>

                <option
                    value="Baik"
                    {{ old('kondisi_sesudah', $maintenance->kondisi_sesudah) == 'Baik' ? 'selected' : '' }}
                >
                    Baik
                </option>

                <option
                    value="Perlu Perawatan"
                    {{ old('kondisi_sesudah', $maintenance->kondisi_sesudah) == 'Perlu Perawatan' ? 'selected' : '' }}
                >
                    Perlu Perawatan
                </option>

                <option
                    value="Rusak"
                    {{ old('kondisi_sesudah', $maintenance->kondisi_sesudah) == 'Rusak' ? 'selected' : '' }}
                >
                    Rusak
                </option>

            </select>

        </div>


        {{-- KETERANGAN --}}

        <div style="margin-bottom:22px;">

            <label
                for="keterangan"
                style="
                    display:block;
                    margin-bottom:7px;
                    font-size:13px;
                    font-weight:700;
                    color:#374151;
                "
            >
                Keterangan
            </label>

            <textarea
                id="keterangan"
                name="keterangan"
                rows="4"
                placeholder="Keterangan tambahan..."
            >{{ old('keterangan', $maintenance->keterangan) }}</textarea>

        </div>


        {{-- TOMBOL --}}

        <button
            type="submit"
            class="btn"
        >
            Simpan Perubahan
        </button>

        <a
            href="{{ route('maintenances.index') }}"
            class="btn"
            style="background:#64748b;"
        >
            Kembali
        </a>

    </form>

</div>


<script>

    const gateSelect =
        document.getElementById('gate_id');

    const componentSelect =
        document.getElementById('component_id');

    const components =
        @json($components);


    function loadComponents(
        gateId,
        selectedComponent = ''
    ) {

        componentSelect.innerHTML = '';

        componentSelect.disabled = true;


        if (!gateId) {

            const option =
                document.createElement('option');

            option.value = '';

            option.textContent =
                '-- Pilih Gate terlebih dahulu --';

            componentSelect.appendChild(option);

            return;
        }


        const filteredComponents =
            components.filter(
                component =>
                    String(component.gate_id) ===
                    String(gateId)
            );


        const defaultOption =
            document.createElement('option');

        defaultOption.value = '';

        defaultOption.textContent =
            filteredComponents.length > 0
                ? '-- Pilih Komponen --'
                : '-- Belum ada komponen pada Gate ini --';

        componentSelect.appendChild(
            defaultOption
        );


        filteredComponents.forEach(
            component => {

                const option =
                    document.createElement('option');

                option.value =
                    component.id;

                option.textContent =
                    component.kode_komponen +
                    ' - ' +
                    component.nama_komponen +
                    ' (' +
                    component.status +
                    ')';


                if (
                    String(component.id) ===
                    String(selectedComponent)
                ) {

                    option.selected = true;

                }


                componentSelect.appendChild(
                    option
                );

            }
        );


        componentSelect.disabled =
            filteredComponents.length === 0;

    }


    gateSelect.addEventListener(
        'change',
        function () {

            loadComponents(
                this.value
            );

        }
    );


    const initialGate =
        @json(old(
            'gate_id',
            $maintenance->gate_id
        ));

    const initialComponent =
        @json(old(
            'component_id',
            $maintenance->component_id
        ));


    if (initialGate) {

        gateSelect.value =
            initialGate;

        loadComponents(
            initialGate,
            initialComponent
        );

    }

</script>

@endsection