<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kepengurusan;
use App\Models\Pengurus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KepengurusanController extends Controller
{
    // List semua kepengurusan
    public function index() {
        $data = Kepengurusan::orderBy('tahun', 'desc')->get();
        return view('admin.kepengurusan.index', compact('data'));
    }

    // Form tambah
    public function create() {
        return view('admin.kepengurusan.create');
    }

    // Simpan kepengurusan baru
    public function store(Request $request) {
        $request->validate([
            'tahun' => 'required|string',
            'visi_ketua' => 'nullable|string',
            'misi_ketua' => 'nullable|string',
            'foto_struktur' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['tahun', 'visi_ketua', 'misi_ketua']);
        $data['aktif'] = $request->has('aktif');

        if ($request->hasFile('foto_struktur')) {
            $data['foto_struktur'] = $request->file('foto_struktur')->store('kepengurusan', 'public');
        }

        Kepengurusan::create($data);
        return redirect()->route('admin.kepengurusan.index')->with('success', 'Kepengurusan berhasil ditambahkan!');
    }

    // Form edit
    public function edit(Kepengurusan $kepengurusan) {
        $jabatanList = $this->jabatanList();
        return view('admin.kepengurusan.edit', compact('kepengurusan', 'jabatanList'));
    }

    // Update
    public function update(Request $request, Kepengurusan $kepengurusan) {
        $request->validate([
            'tahun' => 'required|string',
            'foto_struktur' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['tahun', 'visi_ketua', 'misi_ketua']);
        $data['aktif'] = $request->has('aktif');

        if ($request->hasFile('foto_struktur')) {
            if ($kepengurusan->foto_struktur) Storage::disk('public')->delete($kepengurusan->foto_struktur);
            $data['foto_struktur'] = $request->file('foto_struktur')->store('kepengurusan', 'public');
        }

        $kepengurusan->update($data);
        return redirect()->route('admin.kepengurusan.index')->with('success', 'Berhasil diupdate!');
    }

    // Hapus
    public function destroy(Kepengurusan $kepengurusan) {
        if ($kepengurusan->foto_struktur) Storage::disk('public')->delete($kepengurusan->foto_struktur);
        $kepengurusan->delete();
        return redirect()->route('admin.kepengurusan.index')->with('success', 'Berhasil dihapus!');
    }

    // Tambah/update pengurus per anggota
    public function storePengurus(Request $request, Kepengurusan $kepengurusan) {
        $request->validate([
            'jabatan' => 'required|string',
            'nama' => 'required|string',
            'foto' => 'nullable|image|max:10000',
            'urutan' => 'nullable|integer',
        ]);

        $data = $request->only(['jabatan', 'nama', 'urutan']);
        $data['kepengurusan_id'] = $kepengurusan->id;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('pengurus', 'public');
        }

        Pengurus::create($data);
        return back()->with('success', 'Pengurus berhasil ditambahkan!');
    }

    public function destroyPengurus(Pengurus $pengurus) {
        if ($pengurus->foto) Storage::disk('public')->delete($pengurus->foto);
        $pengurus->delete();
        return back()->with('success', 'Pengurus dihapus!');
    }

    private function jabatanList() {
        return [
            'Ketua Pengawas',
            'Anggota Pengawas',
            'Ketua Umum',
            'Sekretaris Umum',
            'Bendahara Umum',
            'Bendahara Usaha',
            'Kepala Bidang Usaha',
            'Bidang Toko Tamansari',
            'Bidang Toko Lengkong Besar',
            'Bidang Green Cafe',
            'Bidang Toko Setiabudhi',
            'Bidang Perdagangan Umum',
            'Kepala Bidang Humas',
            'Bidang Humas',
            'Kepala Bidang Personalia',
            'Bidang Personalia',
            'Kepala Bidang PSDA',
            'Bidang PSDA',
        ];
    }
}
