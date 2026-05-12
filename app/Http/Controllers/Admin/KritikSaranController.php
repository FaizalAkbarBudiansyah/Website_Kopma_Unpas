<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KritikSaran;
use Illuminate\Http\Request;

class KritikSaranController extends Controller {
    public function index() {
        $data = KritikSaran::orderBy('created_at', 'desc')->get();
        $belumDibaca = KritikSaran::where('status', 'belum_dibaca')->count();
        return view('admin.kritik-saran.index', compact('data', 'belumDibaca'));
    }

    public function show(KritikSaran $kritikSaran) {
        if ($kritikSaran->status === 'belum_dibaca') {
            $kritikSaran->update(['status' => 'sudah_dibaca']);
        }
        return view('admin.kritik-saran.show', compact('kritikSaran'));
    }

    public function destroy(KritikSaran $kritikSaran) {
        $kritikSaran->delete();
        return redirect()->route('admin.kritik-saran.index')->with('success', 'Pesan berhasil dihapus!');
    }

    public function updateStatus(Request $request, KritikSaran $kritikSaran) {
        $request->validate(['status' => 'required|in:belum_dibaca,sudah_dibaca']);
        $kritikSaran->update(['status' => $request->status]);
        return back()->with('success', 'Status berhasil diupdate!');
    }
}
