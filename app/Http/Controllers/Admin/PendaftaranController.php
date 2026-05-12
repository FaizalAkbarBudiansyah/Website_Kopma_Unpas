<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranAnggota;
use App\Models\PendaftaranTimKomisariat;
use App\Models\PendaftaranPbc;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function anggota() {
        $data = PendaftaranAnggota::orderBy('created_at', 'desc')->get();
        return view('admin.pendaftaran.anggota', compact('data'));
    }

    public function timKomisariat() {
        $data = PendaftaranTimKomisariat::orderBy('created_at', 'desc')->get();
        return view('admin.pendaftaran.tim-komisariat', compact('data'));
    }

    public function pbc() {
        $data = PendaftaranPbc::orderBy('created_at', 'desc')->get();
        return view('admin.pendaftaran.pbc', compact('data'));
    }

    public function updateStatus(Request $request, PendaftaranAnggota $pendaftaran) {
        $pendaftaran->update(['status' => $request->status]);
        return back()->with('success', 'Status berhasil diupdate!');
    }

    public function destroyAnggota(PendaftaranAnggota $pendaftaran) {
    $pendaftaran->delete();
    return back()->with('success', 'Data berhasil dihapus!');
}

public function destroyTimKomisariat(PendaftaranTimKomisariat $pendaftaran) {
    $pendaftaran->delete();
    return back()->with('success', 'Data berhasil dihapus!');
}

public function destroyPbc(PendaftaranPbc $pendaftaran) {
    $pendaftaran->delete();
    return back()->with('success', 'Data berhasil dihapus!');
}
}
