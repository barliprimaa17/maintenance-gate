<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Technician extends Model
{
    protected $fillable = [
        'kode_teknisi',
        'nama',
        'no_telepon',
        'status',
        'keterangan',
    ];

    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }
}