<?php

namespace App\Http\Controllers;

use App\Models\Technician;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TechnicianController extends Controller
{
    public function index()
    {
        $technicians = Technician::latest()->get();

        return view('technicians.index', compact('technicians'));
    }

    public function create()
    {
        return view('technicians.create');
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'nama' => [
            'required',
            'string',
            'max:255',
        ],

        'no_telepon' => [
            'nullable',
            'string',
            'max:25',
        ],

        'status' => [
            'required',
            Rule::in(['Aktif', 'Tidak Aktif']),
        ],

        'keterangan' => [
            'nullable',
            'string',
        ],
    ], [
        'nama.required' => 'Nama teknisi wajib diisi.',
        'status.required' => 'Status teknisi wajib dipilih.',
        'status.in' => 'Status teknisi tidak valid.',
    ]);


    // Cari kode teknisi terakhir
    $lastTechnician = Technician::whereNotNull('kode_teknisi')
        ->orderByDesc('id')
        ->first();


    $nextNumber = 1;


    if (
        $lastTechnician &&
        preg_match(
            '/TKN-(\d+)/',
            $lastTechnician->kode_teknisi,
            $matches
        )
    ) {
        $nextNumber = ((int) $matches[1]) + 1;
    }


    // Bentuk kode baru
    do {

        $kodeTeknisi = 'TKN-' . str_pad(
            $nextNumber,
            3,
            '0',
            STR_PAD_LEFT
        );

        $nextNumber++;

    } while (
        Technician::where(
            'kode_teknisi',
            $kodeTeknisi
        )->exists()
    );


    // Masukkan kode otomatis
    $validated['kode_teknisi'] = $kodeTeknisi;


    Technician::create($validated);


    return redirect()
        ->route('technicians.index')
        ->with(
            'success',
            "Data teknisi berhasil ditambahkan dengan kode {$kodeTeknisi}."
        );
}

    public function show(Technician $technician)
    {
        return view('technicians.show', compact('technician'));
    }

    public function edit(Technician $technician)
    {
        return view('technicians.edit', compact('technician'));
    }

    public function update(Request $request, Technician $technician)
    {
        $validated = $request->validate([
            'kode_teknisi' => [
                'required',
                'string',
                'max:50',
                Rule::unique('technicians', 'kode_teknisi')
                    ->ignore($technician->id),
            ],

            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            'no_telepon' => [
                'nullable',
                'string',
                'max:25',
            ],

            'status' => [
                'required',
                Rule::in(['Aktif', 'Tidak Aktif']),
            ],

            'keterangan' => [
                'nullable',
                'string',
            ],
        ], [
            'kode_teknisi.required' => 'Kode teknisi wajib diisi.',
            'kode_teknisi.unique' => 'Kode teknisi sudah digunakan.',

            'nama.required' => 'Nama teknisi wajib diisi.',

            'status.required' => 'Status teknisi wajib dipilih.',
            'status.in' => 'Status teknisi tidak valid.',
        ]);

        $technician->update($validated);

        return redirect()
            ->route('technicians.index')
            ->with('success', 'Data teknisi berhasil diperbarui.');
    }

    public function destroy(Technician $technician)
    {
        $technician->delete();

        return redirect()
            ->route('technicians.index')
            ->with('success', 'Data teknisi berhasil dihapus.');
    }
}