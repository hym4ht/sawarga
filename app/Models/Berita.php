<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Berita extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'slug',
        'kategori_id',
        'estimasi_baca',
        'foto',
        'konten',
        'status',
        'published_at',
        'admin_id',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    // ── Auto-slug ──────────────────────────────────────────────
    protected static function booted()
    {
        static::creating(function ($berita) {
            if (empty($berita->slug)) {
                $berita->slug = Str::slug($berita->judul) . '-' . uniqid();
            }
        });
    }

    // ── Relationships ──────────────────────────────────────────
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    // ── Scopes ────────────────────────────────────────────────
    public function scopePublished($query)
    {
        return $query->where('status', 'publik');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }
}
