<?php

namespace App\Http\Controllers;

use App\Models\Gate;
use App\Models\Component;
use App\Models\Technician;
use App\Models\Maintenance;

class DashboardController extends Controller
{
    public function index()
    {
        $totalGates = Gate::count();

        $gateRusak = Gate::where('status', 'Rusak')->count();

        $totalComponents = Component::count();

        $componentBermasalah = Component::whereIn('status', [
            'Maintenance',
            'Rusak'
        ])->count();

        $totalTechnicians = Technician::count();

        $totalMaintenance = Maintenance::count();

        $preventive = Maintenance::where(
            'jenis_maintenance',
            'Preventive'
        )->count();

        $corrective = Maintenance::where(
            'jenis_maintenance',
            'Corrective'
        )->count();

        $maintenanceTerbaru = Maintenance::with([
            'gate',
            'component',
            'technician'
        ])
        ->latest('tanggal_maintenance')
        ->take(5)
        ->get();

        return view('dashboard', compact(
            'totalGates',
            'gateRusak',
            'totalComponents',
            'componentBermasalah',
            'totalTechnicians',
            'totalMaintenance',
            'preventive',
            'corrective',
            'maintenanceTerbaru'
        ));
    }
}