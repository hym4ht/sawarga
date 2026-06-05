<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UmkmProduct extends Model
{
    protected $fillable = [
        'user_id',
        'nama_produk',
        'kategori_id',
        'no_whatsapp',
        'harga',
        'stock',
        'lokasi',
        'deskripsi',
        'gambar',
        'status',
        'admin_id',
    ];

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

    public function getWaLinkAttribute()
    {
        $wa = $this->no_whatsapp;
        $wa = preg_replace('/[^0-9]/', '', $wa);
        if (substr($wa, 0, 1) === '0') {
            $wa = '62' . substr($wa, 1);
        }
        return 'https://wa.me/' . $wa;
    }
}
