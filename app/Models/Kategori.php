<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Kategori extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'slug', 'type'];

    // Auto-generate slug from nama
    protected static function booted()
    {
        static::creating(function ($kategori) {
            if (empty($kategori->slug)) {
                $kategori->slug = Str::slug($kategori->nama);
            }
        });

        static::updating(function ($kategori) {
            if ($kategori->isDirty('nama') && !$kategori->isDirty('slug')) {
                $kategori->slug = Str::slug($kategori->nama);
            }
        });
    }

    // Scope filter by type
    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }
}
