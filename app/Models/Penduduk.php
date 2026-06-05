<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penduduk extends Model
{
    use HasFactory;

    protected $fillable = [
        'nik', 'nama', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'golongan_darah',
        'no_kk', 'status_keluarga', 'alamat', 'rt', 'rw',
        'agama', 'pendidikan', 'pekerjaan', 'status_perkawinan',
        'no_hp',
        'status', 'user_id',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    // ── Relasi ke User ─────────────────────────────────────────
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ── Helper: format TTL ─────────────────────────────────────
    public function getTtlAttribute(): string
    {
        return $this->tempat_lahir . ', ' . $this->tanggal_lahir->translatedFormat('d F Y');
    }

    // ── Scope: hanya yg sudah aktif (linked ke user) ───────────
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
}
