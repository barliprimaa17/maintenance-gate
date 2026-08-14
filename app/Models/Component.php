<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Component extends Model
{
    protected $fillable = [
        'gate_id',
        'kode_komponen',
        'nama_komponen',
        'jenis_komponen',
        'merek',
        'model_tipe',
        'status',
        'tanggal_pemasangan',
    ];

    protected $casts = [
        'tanggal_pemasangan' => 'date',
    ];

    public function gate()
    {
        return $this->belongsTo(Gate::class);
    }

    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }
}