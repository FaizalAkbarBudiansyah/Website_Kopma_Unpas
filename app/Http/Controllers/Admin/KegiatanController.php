<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\FotoKegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KegiatanController extends Controller
{
    public function index() {
        $data = Kegiatan::orderBy('tanggal', 'desc')->get();
        return view('admin.kegiatan.index', compact('data'));
    }

    public function create() {
        $kategoriList = $this->kategoriList();
        return view('admin.kegiatan.create', compact('kategoriList'));
    }

    public function store(Request $request) {
        $request->validate([
            'judul' => 'required|string',
            'deskripsi' => 'nullable|string',
            'fotos.*' => 'nullable|image|max:5120',
            'tanggal' => 'required|date',
            'kategori' => 'required|string',
        ]);

        $data = $request->only(['judul', 'deskripsi', 'tanggal', 'kategori']);
        $kegiatan = Kegiatan::create($data);

        // Simpan multiple foto
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $i => $foto) {
                FotoKegiatan::create([
                    'kegiatan_id' => $kegiatan->id,
                    'foto' => $foto->store('kegiatan', 'public'),
                    'urutan' => $i,
                ]);
            }
        }

        return redirect()->route('admin.kegiatan.index')->with('success', 'Kegiatan berhasil ditambahkan!');
    }

    public function edit(Kegiatan $kegiatan) {
        $kategoriList = $this->kategoriList();
        $kegiatan->load('fotos');
        return view('admin.kegiatan.edit', compact('kegiatan', 'kategoriList'));
    }

    public function update(Request $request, Kegiatan $kegiatan) {
        $request->validate([
            'judul' => 'required|string',
            'tanggal' => 'required|date',
            'kategori' => 'required|string',
            'fotos.*' => 'nullable|image|max:5120',
        ]);

        $data = $request->only(['judul', 'deskripsi', 'tanggal', 'kategori']);
        $kegiatan->update($data);

        // Tambah foto baru (tidak hapus yang lama)
        if ($request->hasFile('fotos')) {
            $lastUrutan = $kegiatan->fotos()->max('urutan') ?? 0;
            foreach ($request->file('fotos') as $i => $foto) {
                FotoKegiatan::create([
                    'kegiatan_id' => $kegiatan->id,
                    'foto' => $foto->store('kegiatan', 'public'),
                    'urutan' => $lastUrutan + $i + 1,
                ]);
            }
        }

        return redirect()->route('admin.kegiatan.index')->with('success', 'Berhasil diupdate!');
    }

    public function destroy(Kegiatan $kegiatan) {
        foreach ($kegiatan->fotos as $foto) {
            Storage::disk('public')->delete($foto->foto);
        }
        $kegiatan->delete();
        return redirect()->route('admin.kegiatan.index')->with('success', 'Berhasil dihapus!');
    }

    public function destroyFoto(FotoKegiatan $foto) {
        Storage::disk('public')->delete($foto->foto);
        $foto->delete();
        return back()->with('success', 'Foto dihapus!');
    }

    private function kategoriList() {
        return [
            'Ketua Umum',
            'Sekretaris Umum',
            'Tim Keuangan',
            'Tim Usaha',
            'Tim Humas',
            'Tim Personalia',
            'Tim PSDA',
        ];
    }
}
