<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisSurat extends Model
{
    protected $fillable = [
        'nama_surat', 'kode_surat', 'deskripsi', 'template_path',
        'dokumen_wajib', 'parameter_custom', 'is_active', 'urutan'
    ];

    protected $casts = [
        'dokumen_wajib' => 'array',
        'parameter_custom' => 'array',
        'is_active' => 'boolean',
    ];
}
