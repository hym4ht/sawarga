<?php

namespace App\Http\Controllers;

use App\Models\UnitPosyandu;
use Illuminate\Http\Request;

class UnitPosyanduController extends Controller
{
    public function index(Request $request)
    {
        $query = UnitPosyandu::query();
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_unit', 'like', "%{$search}%")
                  ->orWhere('alamat_lengkap', 'like', "%{$search}%");
        }

        $units = $query->paginate(10)->withQueryString();
        return view('dashboard admin.unitposyandu', compact('units'));
    }

    public function create()
    {
        return view('dashboard admin.inputunit');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_unit' => 'required|string|max:255',
            'alamat_lengkap' => 'required|string',
            'latitude' => 'required|string',
            'longitude' => 'required|string',
        ]);

        UnitPosyandu::create($request->all());
        return redirect()->route('admin.unitposyandu')->with('success', 'Unit Posyandu berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $unit = UnitPosyandu::findOrFail($id);
        return view('dashboard admin.inputunit', compact('unit'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_unit' => 'required|string|max:255',
            'alamat_lengkap' => 'required|string',
            'latitude' => 'required|string',
            'longitude' => 'required|string',
        ]);

        $unit = UnitPosyandu::findOrFail($id);
        $unit->update($request->all());
        return redirect()->route('admin.unitposyandu')->with('success', 'Unit Posyandu berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $unit = UnitPosyandu::findOrFail($id);
        $unit->delete();
        return redirect()->route('admin.unitposyandu')->with('success', 'Unit Posyandu berhasil dihapus.');
    }
}
