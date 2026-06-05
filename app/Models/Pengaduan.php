<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kategori_id',
        'kode_laporan',
        'subjek',
        'deskripsi',
        'foto',
        'status',
        'tampil_publik',
        'catatan_admin',
        'admin_id',
    ];

    protected $casts = [
        'tampil_publik' => 'boolean',
    ];

    // ── Relations ──────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    // ── Helpers ────────────────────────────────────────────────

    /** Generate a unique report code like BGL-2026-0001 */
    public static function generateKode(): string
    {
        $year = date('Y');
        $last = static::where('kode_laporan', 'like', "BGL-{$year}-%")
            ->orderBy('id', 'desc')
            ->first();

        if ($last) {
            // Extract the sequence number from BGL-YYYY-XXXX
            $lastSequence = (int) substr($last->kode_laporan, -4);
            $nextSequence = $lastSequence + 1;
        } else {
            $nextSequence = 1;
        }

        // Format: BGL-YYYY-0001
        return 'BGL-' . $year . '-' . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);
    }

    /** Human-readable status label */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => 'Menunggu',
            'diproses' => 'Diproses',
            'selesai' => 'Selesai',
            'ditolak' => 'Ditolak',
            default => ucfirst($this->status),
        };
    }

    /** CSS class for status badge */
    public function getStatusClassAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => 'status-menunggu',
            'diproses' => 'status-diproses',
            'selesai' => 'status-selesai',
            'ditolak' => 'status-ditolak',
            default => '',
        };
    }

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeTampilPublik($query)
    {
        return $query->where('tampil_publik', true);
    }
}
