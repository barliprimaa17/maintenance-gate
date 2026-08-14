<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use App\Models\Gate;
use App\Models\Component;
use App\Models\Technician;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MaintenanceController extends Controller
{
    public function index()
    {
        $maintenances = Maintenance::with([
            'gate',
            'component',
            'technician'
        ])
        ->latest('tanggal_maintenance')
        ->get();

        return view('maintenances.index', compact('maintenances'));
    }


    public function create()
    {
        $gates = Gate::orderBy('nama_gate')->get();

        $components = Component::with('gate')
            ->orderBy('nama_komponen')
            ->get();

        $technicians = Technician::where('status', 'Aktif')
            ->orderBy('nama')
            ->get();

        return view('maintenances.create', compact(
            'gates',
            'components',
            'technicians'
        ));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([

            'gate_id' => [
                'required',
                'exists:gates,id',
            ],

            'component_id' => [
                'required',

                Rule::exists('components', 'id')
                    ->where(function ($query) use ($request) {
                        $query->where(
                            'gate_id',
                            $request->gate_id
                        );
                    }),
            ],

            'technician_id' => [
                'required',
                'exists:technicians,id',
            ],

            'tanggal_maintenance' => [
                'required',
                'date',
            ],

            'jenis_maintenance' => [
                'required',
                Rule::in([
                    'Preventive',
                    'Corrective',
                ]),
            ],

            'kondisi_sebelum' => [
                'required',
                Rule::in([
                    'Baik',
                    'Perlu Perawatan',
                    'Rusak',
                ]),
            ],

            'masalah' => [
                'nullable',
                'string',
            ],

            'tindakan' => [
                'required',
                'string',
            ],

            'kondisi_sesudah' => [
                'required',
                Rule::in([
                    'Baik',
                    'Perlu Perawatan',
                    'Rusak',
                ]),
            ],

            'keterangan' => [
                'nullable',
                'string',
            ],

        ], [

            'gate_id.required' =>
                'Gate wajib dipilih.',

            'component_id.required' =>
                'Komponen wajib dipilih.',

            'component_id.exists' =>
                'Komponen yang dipilih tidak terdaftar pada gate tersebut.',

            'technician_id.required' =>
                'Teknisi wajib dipilih.',

            'tanggal_maintenance.required' =>
                'Tanggal maintenance wajib diisi.',

            'jenis_maintenance.required' =>
                'Jenis maintenance wajib dipilih.',

            'kondisi_sebelum.required' =>
                'Kondisi sebelum wajib dipilih.',

            'tindakan.required' =>
                'Tindakan maintenance wajib diisi.',

            'kondisi_sesudah.required' =>
                'Kondisi sesudah wajib dipilih.',
        ]);


        Maintenance::create($validated);


        /*
         * Perbarui status komponen berdasarkan
         * kondisi sesudah maintenance.
         */

        $component = Component::findOrFail(
            $validated['component_id']
        );


        $statusKomponen = match (
            $validated['kondisi_sesudah']
        ) {

            'Baik' =>
                'Normal',

            'Perlu Perawatan' =>
                'Maintenance',

            'Rusak' =>
                'Rusak',

            default =>
                $component->status,
        };


        $component->update([
            'status' => $statusKomponen,
        ]);


        return redirect()
            ->route('maintenances.index')
            ->with(
                'success',
                'Data maintenance berhasil ditambahkan.'
            );
    }


    public function show(Maintenance $maintenance)
    {
        $maintenance->load([
            'gate',
            'component',
            'technician'
        ]);

        return view(
            'maintenances.show',
            compact('maintenance')
        );
    }


    public function edit(Maintenance $maintenance)
    {
        $gates = Gate::orderBy('nama_gate')->get();

        $components = Component::with('gate')
            ->orderBy('nama_komponen')
            ->get();

        $technicians = Technician::orderBy('nama')->get();

        return view('maintenances.edit', compact(
            'maintenance',
            'gates',
            'components',
            'technicians'
        ));
    }


    public function update(
        Request $request,
        Maintenance $maintenance
    ) {
        $validated = $request->validate([

            'gate_id' => [
                'required',
                'exists:gates,id',
            ],

            'component_id' => [
                'required',

                Rule::exists('components', 'id')
                    ->where(function ($query) use ($request) {
                        $query->where(
                            'gate_id',
                            $request->gate_id
                        );
                    }),
            ],

            'technician_id' => [
                'required',
                'exists:technicians,id',
            ],

            'tanggal_maintenance' => [
                'required',
                'date',
            ],

            'jenis_maintenance' => [
                'required',
                Rule::in([
                    'Preventive',
                    'Corrective',
                ]),
            ],

            'kondisi_sebelum' => [
                'required',
                Rule::in([
                    'Baik',
                    'Perlu Perawatan',
                    'Rusak',
                ]),
            ],

            'masalah' => [
                'nullable',
                'string',
            ],

            'tindakan' => [
                'required',
                'string',
            ],

            'kondisi_sesudah' => [
                'required',
                Rule::in([
                    'Baik',
                    'Perlu Perawatan',
                    'Rusak',
                ]),
            ],

            'keterangan' => [
                'nullable',
                'string',
            ],

        ], [

            'component_id.exists' =>
                'Komponen yang dipilih tidak terdaftar pada gate tersebut.',
        ]);


        $maintenance->update($validated);


        /*
         * Sinkronkan status komponen
         * dengan kondisi terakhir.
         */

        $component = Component::findOrFail(
            $validated['component_id']
        );


        $statusKomponen = match (
            $validated['kondisi_sesudah']
        ) {

            'Baik' =>
                'Normal',

            'Perlu Perawatan' =>
                'Maintenance',

            'Rusak' =>
                'Rusak',

            default =>
                $component->status,
        };


        $component->update([
            'status' => $statusKomponen,
        ]);


        return redirect()
            ->route('maintenances.index')
            ->with(
                'success',
                'Data maintenance berhasil diperbarui.'
            );
    }


    public function destroy(Maintenance $maintenance)
    {
        $maintenance->delete();

        return redirect()
            ->route('maintenances.index')
            ->with(
                'success',
                'Data maintenance berhasil dihapus.'
            );
    }
}