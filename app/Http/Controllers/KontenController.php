<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProfilDesa;
use App\Models\Misi;
use App\Models\PerangkatDesa;
use Illuminate\Support\Facades\Storage;

class KontenController extends Controller
{
    public function beranda()
    {
        $profil = ProfilDesa::first();
        if (!$profil) {
            $profil = ProfilDesa::create([]);
        }
        
        $perangkats = PerangkatDesa::orderBy('urutan', 'asc')->get();
        $misis = Misi::orderBy('urutan', 'asc')->get();

        return view('dashboard admin.beranda', compact('profil', 'perangkats', 'misis'));
    }

    public function kontak()
    {
        $profil = ProfilDesa::first();
        if (!$profil) {
            $profil = ProfilDesa::create([]);
        }

        return view('dashboard admin.kontak', compact('profil'));
    }

    public function updateVisi(Request $request)
    {
        $profil = ProfilDesa::first();
        $profil->visi = $request->visi;
        $profil->save();

        return redirect()->back()->with('success', 'Visi berhasil diperbarui.');
    }

    public function storeMisi(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
        ]);

        $maxUrutan = Misi::max('urutan') ?? 0;

        Misi::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'urutan' => $maxUrutan + 1
        ]);

        return redirect()->back()->with('success', 'Misi berhasil ditambahkan.');
    }

    public function updateMisi(Request $request, $id)
    {
        $misi = Misi::findOrFail($id);
        $misi->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->back()->with('success', 'Misi berhasil diperbarui.');
    }

    public function destroyMisi($id)
    {
        Misi::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Misi berhasil dihapus.');
    }

    public function storePerangkat(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'jabatan' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('perangkat_desa', 'public');
        }

        $maxUrutan = PerangkatDesa::max('urutan') ?? 0;

        PerangkatDesa::create([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'foto' => $fotoPath,
            'urutan' => $maxUrutan + 1
        ]);

        return redirect()->back()->with('success', 'Perangkat Desa berhasil ditambahkan.');
    }

    public function destroyPerangkat($id)
    {
        $perangkat = PerangkatDesa::findOrFail($id);
        if ($perangkat->foto) {
            Storage::disk('public')->delete($perangkat->foto);
        }
        $perangkat->delete();

        return redirect()->back()->with('success', 'Perangkat Desa berhasil dihapus.');
    }

    public function reorderPerangkat(Request $request)
    {
        $urutan = $request->input('urutan'); // Array of IDs
        foreach ($urutan as $index => $id) {
            PerangkatDesa::where('id', $id)->update(['urutan' => $index + 1]);
        }
        return response()->json(['success' => true]);
    }

    public function updateKontak(Request $request)
    {
        $profil = ProfilDesa::first();
        if (!$profil) {
            $profil = new ProfilDesa();
        }

        $profil->deskripsi = $request->deskripsi;
        $profil->alamat = $request->alamat;
        $profil->telepon = $request->telepon;
        $profil->email = $request->email;
        $profil->latitude = $request->latitude;
        $profil->longitude = $request->longitude;
        $profil->instagram = $request->instagram;
        $profil->facebook = $request->facebook;
        $profil->youtube = $request->youtube;
        $profil->kepala_desa = $request->kepala_desa;
        $profil->nip_kepala_desa = $request->nip_kepala_desa;
        $profil->save();

        return redirect()->back()->with('success', 'Informasi Kontak & Footer berhasil diperbarui.');
    }
}
