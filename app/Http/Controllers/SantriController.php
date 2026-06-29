<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use Illuminate\Http\Request;

class SantriController extends Controller
{
    public function index(Request $request)
    {
        $query = Santri::query();
        
        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('nis', 'like', '%' . $request->search . '%');
        }

        $santris = $query->latest()->paginate(10);
        return view('santris.index', compact('santris'));
    }

    public function create()
    {
        return view('santris.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:santris,nis',
            'nama' => 'required|string|max:255',
            'gender' => 'required|in:santriwan,santriwati',
            'kelas' => 'required|string|max:255',
            'status' => 'required|in:aktif,non_aktif',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        Santri::create($request->all());

        return redirect()->route('santris.index')->with('success', 'Data santri berhasil ditambahkan.');
    }

    public function edit(Santri $santri)
    {
        return view('santris.edit', compact('santri'));
    }

    public function update(Request $request, Santri $santri)
    {
        $request->validate([
            'nis' => 'required|unique:santris,nis,'.$santri->id,
            'nama' => 'required|string|max:255',
            'gender' => 'required|in:santriwan,santriwati',
            'kelas' => 'required|string|max:255',
            'status' => 'required|in:aktif,non_aktif',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        $santri->update($request->all());

        return redirect()->route('santris.index')->with('success', 'Data santri berhasil diperbarui.');
    }

    public function destroy(Santri $santri)
    {
        $santri->delete();
        return redirect()->route('santris.index')->with('success', 'Data santri berhasil dihapus.');
    }
}
