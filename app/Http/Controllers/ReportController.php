<?php

namespace App\Http\Controllers;

use App\Models\Gate;
use App\Models\Maintenance;
use Illuminate\Http\Request;
use Carbon\Carbon;


class ReportController extends Controller
{
    public function maintenance(Request $request)
    {
        $gates = Gate::orderBy('kode_gate')->get();

        $query = Maintenance::with([
            'gate',
            'component',
            'technician'
        ]);

        // Filter tanggal mulai
        if ($request->filled('tanggal_mulai')) {

            $tanggalMulai = $request->tanggal_mulai;

            if (str_contains($tanggalMulai, '/')) {
                $tanggalMulai = Carbon::createFromFormat(
                    'd/m/Y',
                    $tanggalMulai
                )->format('Y-m-d');
            }

            $query->whereDate(
                'tanggal_maintenance',
                '>=',
                $tanggalMulai
            );
        }


        // Filter tanggal selesai
        if ($request->filled('tanggal_selesai')) {

            $tanggalSelesai = $request->tanggal_selesai;

            if (str_contains($tanggalSelesai, '/')) {
                $tanggalSelesai = Carbon::createFromFormat(
                    'd/m/Y',
                    $tanggalSelesai
                )->format('Y-m-d');
            }

            $query->whereDate(
                'tanggal_maintenance',
                '<=',
                $tanggalSelesai
            );
        }
        // Filter Gate
        if ($request->filled('gate_id')) {
            $query->where(
                'gate_id',
                $request->gate_id
            );
        }

        // Filter jenis maintenance
        if ($request->filled('jenis_maintenance')) {
            $query->where(
                'jenis_maintenance',
                $request->jenis_maintenance
            );
        }

        $maintenances = $query
            ->latest('tanggal_maintenance')
            ->get();

        return view('reports.maintenance', compact(
            'maintenances',
            'gates'
        ));
    }
}