<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Component;
use App\Models\Maintenance;
class Gate extends Model
{
    protected $fillable = [
        'kode_gate',
        'nama_gate',
        'lokasi',
        'jenis_gate',
        'status',
        'keterangan',
    ];
    
    public function components()
    {
        return $this->hasMany(Component::class);
    }
    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }
}