<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use Illuminate\Http\Request;

class ProdiController extends Controller
{
    public function index(Request $request)
    {
        $prodi = Prodi::when($request->search, function ($query, $search) {
            $query->where('kode_prodi', 'like', "%{$search}%")
                  ->orWhere('nama_prodi', 'like', "%{$search}%");
        })
            ->withCount('kelas')
            ->orderBy('nama_prodi')
            ->paginate(10)
            ->withQueryString();

        return view('modules.Academic.prodi.index', compact('prodi'));
    }

    public function create()
    {
        return view('modules.Academic.prodi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_prodi' => 'required|string|max:10|unique:prodi,kode_prodi',
            'nama_prodi' => 'required|string|max:100',
            'jenjang' => 'required|string|max:5',
            'status' => 'required|boolean',
        ]);

        Prodi::create($validated);

        return redirect()->route('prodi.index')->with('success', 'Program Studi berhasil ditambahkan.');
    }

    public function show(Prodi $prodi)
    {
        $prodi->load(['kelas' => fn($q) => $q->withCount('mahasiswa')]);
        return view('modules.Academic.prodi.show', compact('prodi'));
    }

    public function edit(Prodi $prodi)
    {
        return view('modules.Academic.prodi.edit', compact('prodi'));
    }

    public function update(Request $request, Prodi $prodi)
    {
        $validated = $request->validate([
            'kode_prodi' => 'required|string|max:10|unique:prodi,kode_prodi,'.$prodi->id,
            'nama_prodi' => 'required|string|max:100',
            'jenjang' => 'required|string|max:5',
            'status' => 'required|boolean',
        ]);

        $prodi->update($validated);

        return redirect()->route('prodi.index')->with('success', 'Program Studi berhasil diperbarui.');
    }

    public function destroy(Prodi $prodi)
    {
        $prodi->delete();

        return redirect()->route('prodi.index')->with('success', 'Program Studi berhasil dihapus.');
    }
}
