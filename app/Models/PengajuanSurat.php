<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanSurat extends Model
{
    protected $fillable = [
        'user_id',
        'jenis_surat_id',
        'nomor_surat',
        'keperluan',
        'data_custom',
        'dokumen_lampiran',
        'status',
        'file_hasil',
        'admin_id'
    ];

    protected $casts = [
        'data_custom' => 'array',
        'dokumen_lampiran' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jenisSurat()
    {
        return $this->belongsTo(JenisSurat::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
}
