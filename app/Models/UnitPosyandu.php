<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitPosyandu extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_unit',
        'alamat_lengkap',
        'latitude',
        'longitude',
        'keterangan',
    ];

    public function jadwal()
    {
        return $this->hasMany(JadwalPosyandu::class, 'unit_posyandu_id');
    }
}
