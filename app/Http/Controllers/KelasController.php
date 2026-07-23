<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Prodi;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $kelas = Kelas::with('prodi')
            ->when($request->search, function ($query, $search) {
                $query->where('nama_kelas', 'like', "%{$search}%");
            })
            ->when($request->prodi, function ($query, $prodiId) {
                $query->where('prodi_id', $prodiId);
            })
            ->orderBy('nama_kelas')
            ->paginate(10)
            ->withQueryString();

        $prodiList = Prodi::where('status', true)->orderBy('nama_prodi')->get();

        return view('modules.Academic.kelas.index', compact('kelas', 'prodiList'));
    }

    public function create()
    {
        $prodiList = Prodi::where('status', true)->orderBy('nama_prodi')->get();

        return view('modules.Academic.kelas.create', compact('prodiList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:30|unique:kelas,nama_kelas',
            'prodi_id' => 'nullable|exists:prodi,id',
            'angkatan' => 'required|digits:4|integer|min:2000|max:2100',
            'kapasitas' => 'required|integer|min:1|max:200',
            'status' => 'required|boolean',
        ]);

        Kelas::create($validated);

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function show(Kelas $kelas)
    {
        $kelas->load('prodi');

        return view('modules.Academic.kelas.show', compact('kelas'));
    }

    public function edit(Kelas $kelas)
    {
        $prodiList = Prodi::where('status', true)->orderBy('nama_prodi')->get();

        return view('modules.Academic.kelas.edit', compact('kelas', 'prodiList'));
    }

    public function update(Request $request, Kelas $kelas)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:30|unique:kelas,nama_kelas,'.$kelas->id,
            'prodi_id' => 'nullable|exists:prodi,id',
            'angkatan' => 'required|digits:4|integer|min:2000|max:2100',
            'kapasitas' => 'required|integer|min:1|max:200',
            'status' => 'required|boolean',
        ]);

        $kelas->update($validated);

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kelas)
    {
        $kelas->delete();

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil dihapus.');
    }
}
