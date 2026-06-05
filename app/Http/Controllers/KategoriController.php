<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $query = Kategori::query();

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Search by name / slug
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $kategoris = $query->latest()->paginate(10)->withQueryString();

        return view('dashboard admin.datakategori', compact('kategoris'));
    }

    public function create()
    {
        return view('dashboard admin.inputkategori');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'type' => 'required|in:berita,galeri,umkm,pengaduan',
        ]);

        $slug = Str::slug($request->nama);
        // Ensure slug uniqueness
        $count = Kategori::where('slug', 'like', $slug . '%')->count();
        if ($count > 0) {
            $slug = $slug . '-' . ($count + 1);
        }

        Kategori::create([
            'nama' => $request->nama,
            'slug' => $slug,
            'type' => $request->type,
        ]);

        return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('dashboard admin.inputkategori', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'type' => 'required|in:berita,galeri,umkm,pengaduan',
        ]);

        $kategori = Kategori::findOrFail($id);

        // Only re-generate slug if name changed
        $slug = $kategori->slug;
        if ($request->nama !== $kategori->nama) {
            $slug = Str::slug($request->nama);
            $count = Kategori::where('slug', 'like', $slug . '%')->where('id', '!=', $id)->count();
            if ($count > 0) {
                $slug = $slug . '-' . ($count + 1);
            }
        }

        $kategori->update([
            'nama' => $request->nama,
            'slug' => $slug,
            'type' => $request->type,
        ]);

        return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil diperbarui. Semua konten yang menggunakan kategori ini ikut terupdate otomatis.');
    }

    public function destroy(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();
        return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil dihapus.');
    }
}
