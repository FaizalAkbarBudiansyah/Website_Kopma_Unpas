<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UnitUsaha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UnitUsahaController extends Controller
{
    public function index() {
        $data = UnitUsaha::orderBy('urutan')->get();
        return view('admin.unit-usaha.index', compact('data'));
    }

    public function create() {
        return view('admin.unit-usaha.create');
    }

    public function store(Request $request) {
        $request->validate([
            'nama' => 'required|string',
            'deskripsi' => 'nullable|string',
            'lokasi' => 'nullable|string',
            'foto' => 'nullable|image|max:5120',
            'urutan' => 'nullable|integer',
        ]);

        $data = $request->only(['nama', 'deskripsi', 'lokasi', 'urutan']);
        $data['aktif'] = $request->has('aktif');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('unit-usaha', 'public');
        }

        UnitUsaha::create($data);
        return redirect()->route('admin.unit-usaha.index')->with('success', 'Unit usaha berhasil ditambahkan!');
    }

    public function edit(UnitUsaha $unitUsaha) {
        return view('admin.unit-usaha.edit', compact('unitUsaha'));
    }

    public function update(Request $request, UnitUsaha $unitUsaha) {
        $request->validate([
            'nama' => 'required|string',
            'foto' => 'nullable|image|max:5120',
        ]);

        $data = $request->only(['nama', 'deskripsi', 'lokasi', 'urutan']);
        $data['aktif'] = $request->has('aktif');

        if ($request->hasFile('foto')) {
            if ($unitUsaha->foto) Storage::disk('public')->delete($unitUsaha->foto);
            $data['foto'] = $request->file('foto')->store('unit-usaha', 'public');
        }

        $unitUsaha->update($data);
        return redirect()->route('admin.unit-usaha.index')->with('success', 'Berhasil diupdate!');
    }

    public function destroy(UnitUsaha $unitUsaha) {
        if ($unitUsaha->foto) Storage::disk('public')->delete($unitUsaha->foto);
        $unitUsaha->delete();
        return redirect()->route('admin.unit-usaha.index')->with('success', 'Berhasil dihapus!');
    }
}
