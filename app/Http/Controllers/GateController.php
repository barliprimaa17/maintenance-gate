<?php

namespace App\Http\Controllers;

use App\Models\Gate;
use Illuminate\Http\Request;

class GateController extends Controller
{
    public function index()
    {
        $gates = Gate::latest()->get();

        return view('gates.index', compact('gates'));
    }

    public function create()
    {
        return view('gates.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_gate' => 'required|unique:gates,kode_gate',
            'nama_gate' => 'required',
            'lokasi' => 'required',
            'jenis_gate' => 'required',
            'status' => 'required',
            'keterangan' => 'nullable',
        ]);

        Gate::create($request->all());

        return redirect()
            ->route('gates.index')
            ->with('success', 'Data gate berhasil ditambahkan.');
    }

    public function show(Gate $gate)
    {
        $gate->load([
            'components',
            'maintenances.component',
            'maintenances.technician',
        ]);

        return view('gates.show', compact('gate'));
    }

    public function edit(Gate $gate)
    {
        return view('gates.edit', compact('gate'));
    }

    public function update(Request $request, Gate $gate)
    {
        $request->validate([
            'kode_gate' => 'required|unique:gates,kode_gate,' . $gate->id,
            'nama_gate' => 'required',
            'lokasi' => 'required',
            'jenis_gate' => 'required',
            'status' => 'required',
            'keterangan' => 'nullable',
        ]);

        $gate->update($request->all());

        return redirect()
            ->route('gates.index')
            ->with('success', 'Data gate berhasil diperbarui.');
    }

    public function destroy(Gate $gate)
    {
        $gate->delete();

        return redirect()
            ->route('gates.index')
            ->with('success', 'Data gate berhasil dihapus.');
    }
}