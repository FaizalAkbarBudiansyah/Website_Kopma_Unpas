<?php
namespace App\Http\Controllers;

use App\Models\KritikSaran;
use Illuminate\Http\Request;

class KritikSaranController extends Controller {
    public function index() {
        return view('pages.kritik-saran');
    }

    public function store(Request $request) {
        $request->validate([
            'nama'     => 'required|string|max:100',
            'email'    => 'nullable|email|max:100',
            'kategori' => 'required|in:kritik,saran,pertanyaan',
            'pesan'    => 'required|string|max:2000',
        ]);

        KritikSaran::create($request->only(['nama', 'email', 'kategori', 'pesan']));

        return back()->with('success', 'Terima kasih! Pesan kamu sudah kami terima.');
    }
}
