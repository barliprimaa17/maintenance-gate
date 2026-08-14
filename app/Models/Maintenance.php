<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    protected $fillable = [
        'gate_id',
        'component_id',
        'technician_id',
        'tanggal_maintenance',
        'jenis_maintenance',
        'kondisi_sebelum',
        'masalah',
        'tindakan',
        'kondisi_sesudah',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_maintenance' => 'date',
    ];

    public function gate()
    {
        return $this->belongsTo(Gate::class);
    }

    public function component()
    {
        return $this->belongsTo(Component::class);
    }

    public function technician()
    {
        return $this->belongsTo(Technician::class);
    }
}