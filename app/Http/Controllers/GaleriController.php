<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use App\Models\Kategori;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    // ── Admin: list all ──
    public function index(Request $request)
    {
        $query = Galeri::with('kategori')->latest();

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        $galeris    = $query->paginate(10)->withQueryString();
        $kategoris  = Kategori::byType('galeri')->get();

        return view('dashboard admin.datagaleri', compact('galeris', 'kategoris'));
    }

    // ── Admin: show create form ──
    public function create()
    {
        $kategoris = Kategori::byType('galeri')->get();
        return view('dashboard admin.inputgaleri', compact('kategoris'));
    }

    // ── Admin: store new ──
    public function store(Request $request)
    {
        $request->validate([
            'judul'      => 'required|string|max:255',
            'kategori_id'=> 'nullable|exists:kategoris,id',
            'foto'       => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $path = $request->file('foto')->store('galeri', 'public');

        Galeri::create([
            'judul'      => $request->judul,
            'kategori_id'=> $request->kategori_id,
            'foto'       => $path,
        ]);

        return redirect()->route('admin.galeri')->with('success', 'Foto berhasil diunggah dan dipublikasikan ke halaman Galeri.');
    }

    // ── Admin: show edit form ──
    public function edit($id)
    {
        $galeri    = Galeri::findOrFail($id);
        $kategoris = Kategori::byType('galeri')->get();
        return view('dashboard admin.inputgaleri', compact('galeri', 'kategoris'));
    }

    // ── Admin: update ──
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul'      => 'required|string|max:255',
            'kategori_id'=> 'nullable|exists:kategoris,id',
            'foto'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $galeri = Galeri::findOrFail($id);

        $data = [
            'judul'      => $request->judul,
            'kategori_id'=> $request->kategori_id,
        ];

        if ($request->hasFile('foto')) {
            // Delete old file
            if ($galeri->foto && \Storage::disk('public')->exists($galeri->foto)) {
                \Storage::disk('public')->delete($galeri->foto);
            }
            $data['foto'] = $request->file('foto')->store('galeri', 'public');
        }

        $galeri->update($data);

        return redirect()->route('admin.galeri')->with('success', 'Data galeri berhasil diperbarui.');
    }

    // ── Admin: delete ──
    public function destroy($id)
    {
        $galeri = Galeri::findOrFail($id);

        if ($galeri->foto && \Storage::disk('public')->exists($galeri->foto)) {
            \Storage::disk('public')->delete($galeri->foto);
        }

        $galeri->delete();

        return redirect()->route('admin.galeri')->with('success', 'Foto berhasil dihapus dari galeri.');
    }

    // ── Guest: public gallery page ──
    public function publicIndex(Request $request)
    {
        $kategoris = Kategori::byType('galeri')->get();

        $query = Galeri::with('kategori')->latest();

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        $galeris = $query->paginate(12)->withQueryString();

        return view('website.galeri', compact('galeris', 'kategoris'));
    }
}
