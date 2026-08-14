<?php

namespace App\Http\Controllers;

use App\Models\Component;
use App\Models\Gate;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ComponentController extends Controller
{
    public function index()
    {
        $components = Component::with('gate')
            ->latest()
            ->get();

        return view('components.index', compact('components'));
    }

    public function create()
    {
        $gates = Gate::orderBy('kode_gate')->get();

        return view('components.create', compact('gates'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'gate_id' => [
                'required',
                'exists:gates,id',
            ],

            'kode_komponen' => [
                'required',
                'string',
                'max:50',
                'unique:components,kode_komponen',
            ],

            'nama_komponen' => [
                'required',
                'string',
                'max:255',
            ],

            'jenis_komponen' => [
                'required',
                'string',
                'max:255',
            ],

            'merek' => [
                'nullable',
                'string',
                'max:255',
            ],

            'model_tipe' => [
                'nullable',
                'string',
                'max:255',
            ],

            'status' => [
                'required',
                Rule::in([
                    'Normal',
                    'Maintenance',
                    'Rusak',
                ]),
            ],

            'tanggal_pemasangan' => [
                'nullable',
                'date',
            ],
        ], [
            'gate_id.required' => 'Gate wajib dipilih.',
            'gate_id.exists' => 'Gate yang dipilih tidak valid.',

            'kode_komponen.required' => 'Kode komponen wajib diisi.',
            'kode_komponen.unique' => 'Kode komponen sudah digunakan.',

            'nama_komponen.required' => 'Nama komponen wajib diisi.',

            'jenis_komponen.required' => 'Jenis komponen wajib diisi.',

            'status.required' => 'Status komponen wajib dipilih.',
            'status.in' => 'Status komponen tidak valid.',
        ]);

        Component::create($validated);

        return redirect()
            ->route('components.index')
            ->with('success', 'Data komponen berhasil ditambahkan.');
    }

    public function show(Component $component)
    {
        $component->load('gate');

        return view('components.show', compact('component'));
    }

    public function edit(Component $component)
    {
        $gates = Gate::orderBy('kode_gate')->get();

        return view('components.edit', compact(
            'component',
            'gates'
        ));
    }

    public function update(Request $request, Component $component)
    {
        $validated = $request->validate([
            'gate_id' => [
                'required',
                'exists:gates,id',
            ],

            'kode_komponen' => [
                'required',
                'string',
                'max:50',
                Rule::unique('components', 'kode_komponen')
                    ->ignore($component->id),
            ],

            'nama_komponen' => [
                'required',
                'string',
                'max:255',
            ],

            'jenis_komponen' => [
                'required',
                'string',
                'max:255',
            ],

            'merek' => [
                'nullable',
                'string',
                'max:255',
            ],

            'model_tipe' => [
                'nullable',
                'string',
                'max:255',
            ],

            'status' => [
                'required',
                Rule::in([
                    'Normal',
                    'Maintenance',
                    'Rusak',
                ]),
            ],

            'tanggal_pemasangan' => [
                'nullable',
                'date',
            ],
        ], [
            'gate_id.required' => 'Gate wajib dipilih.',
            'gate_id.exists' => 'Gate yang dipilih tidak valid.',

            'kode_komponen.required' => 'Kode komponen wajib diisi.',
            'kode_komponen.unique' => 'Kode komponen sudah digunakan.',

            'nama_komponen.required' => 'Nama komponen wajib diisi.',

            'jenis_komponen.required' => 'Jenis komponen wajib diisi.',

            'status.required' => 'Status komponen wajib dipilih.',
            'status.in' => 'Status komponen tidak valid.',
        ]);

        $component->update($validated);

        return redirect()
            ->route('components.index')
            ->with('success', 'Data komponen berhasil diperbarui.');
    }

    public function destroy(Component $component)
    {
        $component->delete();

        return redirect()
            ->route('components.index')
            ->with('success', 'Data komponen berhasil dihapus.');
    }
}