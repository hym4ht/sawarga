<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class BeritaController extends Controller
{
    // ── Admin: Daftar semua berita ──────────────────────────────
    public function index(Request $request)
    {
        $query = Berita::with('kategori')->latest();

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        $beritas   = $query->paginate(10)->withQueryString();
        $kategoris = Kategori::byType('berita')->get();

        return view('dashboard admin.databerita', compact('beritas', 'kategoris'));
    }

    // ── Admin: Form tambah berita ───────────────────────────────
    public function create()
    {
        $kategoris = Kategori::byType('berita')->get();
        return view('dashboard admin.inputberita', compact('kategoris'));
    }

    // ── Admin: Simpan berita baru ───────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'judul'        => 'required|string|max:255',
            'kategori_id'  => 'nullable|exists:kategoris,id',
            'estimasi_baca'=> 'required|integer|min:1|max:999',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'konten'       => 'required|string|min:10',
            'status'       => 'required|in:draft,publik',
        ]);

        $data = [
            'judul'         => $request->judul,
            'kategori_id'   => $request->kategori_id,
            'estimasi_baca' => $request->estimasi_baca,
            'konten'        => $request->konten,
            'status'        => $request->status,
            'published_at'  => $request->status === 'publik' ? Carbon::now() : null,
            'admin_id'      => session('admin_id'),
        ];

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('berita', 'public');
        }

        Berita::create($data);

        $msg = $request->status === 'publik'
            ? 'Berita berhasil dipublikasikan dan telah tampil di halaman publik.'
            : 'Berita berhasil disimpan sebagai Draft.';

        return redirect()->route('admin.berita')->with('success', $msg);
    }

    // ── Admin: Form edit berita ─────────────────────────────────
    public function edit($id)
    {
        $berita    = Berita::findOrFail($id);
        $kategoris = Kategori::byType('berita')->get();
        return view('dashboard admin.inputberita', compact('berita', 'kategoris'));
    }

    // ── Admin: Update berita ────────────────────────────────────
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul'        => 'required|string|max:255',
            'kategori_id'  => 'nullable|exists:kategoris,id',
            'estimasi_baca'=> 'required|integer|min:1|max:999',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'konten'       => 'required|string|min:10',
            'status'       => 'required|in:draft,publik',
        ]);

        $berita = Berita::findOrFail($id);

        $data = [
            'judul'         => $request->judul,
            'kategori_id'   => $request->kategori_id,
            'estimasi_baca' => $request->estimasi_baca,
            'konten'        => $request->konten,
            'status'        => $request->status,
        ];

        // Set published_at saat pertama kali di-publish
        if ($request->status === 'publik' && $berita->status === 'draft') {
            $data['published_at'] = Carbon::now();
        }

        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($berita->foto && Storage::disk('public')->exists($berita->foto)) {
                Storage::disk('public')->delete($berita->foto);
            }
            $data['foto'] = $request->file('foto')->store('berita', 'public');
        }

        $berita->update($data);

        return redirect()->route('admin.berita')->with('success', 'Berita berhasil diperbarui.');
    }

    // ── Admin: Hapus berita ─────────────────────────────────────
    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);

        if ($berita->foto && Storage::disk('public')->exists($berita->foto)) {
            Storage::disk('public')->delete($berita->foto);
        }

        $berita->delete();

        return redirect()->route('admin.berita')->with('success', 'Berita berhasil dihapus.');
    }

    // ── Guest: Halaman publik berita ────────────────────────────
    public function publicIndex(Request $request)
    {
        $query = Berita::with('kategori')->published()->latest('published_at');

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        $beritas   = $query->paginate(9)->withQueryString();
        $kategoris = Kategori::byType('berita')->get();

        return view('website.berita', compact('beritas', 'kategoris'));
    }

    // ── Guest: Detail berita publik ─────────────────────────────
    public function publicShow($slug)
    {
        $berita = Berita::with('kategori')
            ->where('slug', $slug)
            ->where('status', 'publik')
            ->firstOrFail();

        $related = Berita::with('kategori')
            ->published()
            ->where('id', '!=', $berita->id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('website.detailberita', compact('berita', 'related'));
    }
}
