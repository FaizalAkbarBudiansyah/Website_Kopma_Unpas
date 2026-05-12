<?php
namespace App\Http\Controllers;

use App\Models\PendaftaranAnggota;
use App\Models\PendaftaranTimKomisariat;
use App\Models\PendaftaranPbc;
use Illuminate\Http\Request;
use Carbon\Carbon;

class FormAnggotaController extends Controller
{
    private $fakultasMap = [
        '01' => 'Hukum',
        '02' => 'FISIP',
        '03' => 'FEB',
        '04' => 'FKIP',
        '05' => 'FT',
        '06' => 'FISS',
        '07' => 'Kedokteran',
    ];

    private $jurusanMap = [
        'Hukum'      => ['Ilmu Hukum'],
        'FISIP'      => ['Ilmu Administrasi Publik', 'Ilmu Komunikasi', 'Ilmu Pemerintahan', 'Hubungan Internasional'],
        'FEB'        => ['Manajemen', 'Akuntansi', 'Ekonomi Pembangunan'],
        'FKIP'       => ['Pendidikan Bahasa Indonesia', 'Pendidikan Bahasa Inggris', 'Pendidikan Matematika', 'Pendidikan Biologi', 'Pendidikan Ekonomi'],
        'FT'         => ['Teknik Informatika', 'Teknik Industri', 'Teknik Mesin', 'Teknik Sipil', 'Teknik Elektro'],
        'FISS'       => ['Psikologi', 'Ilmu Sejarah'],
        'Kedokteran' => ['Pendidikan Dokter'],
    ];

    public function index() {
        return view('pages.form-anggota');
    }

    // =====================
    // PENDAFTARAN ANGGOTA BARU
    // =====================
    public function formAnggotaBaru() {
        if (!PendaftaranAnggota::isPeriodeOpen()) {
            return view('pages.form-anggota-baru', [
                'periodeOpen' => false,
                'fakultasMap' => $this->fakultasMap,
                'jurusanMap'  => $this->jurusanMap,
            ]);
        }
        return view('pages.form-anggota-baru', [
            'periodeOpen' => true,
            'fakultasMap' => $this->fakultasMap,
            'jurusanMap'  => $this->jurusanMap,
            'angkatan'    => PendaftaranAnggota::getAngkatan(),
        ]);
    }

    public function storeAnggotaBaru(Request $request) {
        if (!PendaftaranAnggota::isPeriodeOpen()) {
            return back()->with('error', 'Periode pendaftaran sudah ditutup.');
        }

        $request->validate([
            'nama'            => 'required|string',
            'tempat_lahir'    => 'required|string',
            'tanggal_lahir'   => 'required|date',
            'jenis_kelamin'   => 'required|in:Laki-laki,Perempuan',
            'fakultas'        => 'required|string',
            'jurusan'         => 'required|string',
            'alamat_asal'     => 'required|string',
            'alamat_sekarang' => 'required|string',
            'no_hp'           => 'required|string',
            'email'           => 'required|email',
            'foto'            => 'required|image|max:5120',
            'kode_fakultas'   => 'required|string',
        ]);

        $nta  = PendaftaranAnggota::generateNta($request->kode_fakultas);
        $foto = $request->file('foto')->store('anggota/foto', 'public');

        PendaftaranAnggota::create([
            'nta'             => $nta,
            'nama'            => $request->nama,
            'tempat_lahir'    => $request->tempat_lahir,
            'tanggal_lahir'   => $request->tanggal_lahir,
            'jenis_kelamin'   => $request->jenis_kelamin,
            'fakultas'        => $request->fakultas,
            'jurusan'         => $request->jurusan,
            'alamat_asal'     => $request->alamat_asal,
            'alamat_sekarang' => $request->alamat_sekarang,
            'no_hp'           => $request->no_hp,
            'foto'            => $foto,
            'email'           => $request->email,
            'angkatan'        => PendaftaranAnggota::getAngkatan(),
            'tahun_daftar'    => Carbon::now()->format('y'),
            'status'          => 'pending',
        ]);

        return redirect()->route('form.anggota.baru')->with('success', "Pendaftaran berhasil! NTA kamu: {$nta}. Simpan NTA ini untuk validasi!");
    }

    // =====================
    // REGISTRASI ULANG
    // =====================
    public function formRegistrasiUlang() {
        return view('pages.form-registrasi-ulang');
    }

    public function storeRegistrasiUlang(Request $request) {
        $request->validate([
            'nta'              => 'required|string',
            'bukti_pembayaran' => 'required|image|max:5120',
        ]);

        $anggota = PendaftaranAnggota::where('nta', $request->nta)->first();
        if (!$anggota) {
            return back()->with('error', 'NTA tidak ditemukan. Pastikan NTA kamu benar.');
        }

        $anggota->update([
            'bukti_pembayaran' => $request->file('bukti_pembayaran')->store('anggota/pembayaran', 'public'),
        ]);

        return back()->with('success', 'Registrasi ulang berhasil dikirim!');
    }

    // =====================
    // VALIDASI PENDAFTARAN
    // =====================
    public function formValidasi() {
        return view('pages.form-validasi');
    }

    public function storeValidasi(Request $request) {
        $request->validate([
            'nta'              => 'required|string',
            'bukti_pembayaran' => 'required|image|max:5120',
        ]);

        $anggota = PendaftaranAnggota::where('nta', $request->nta)->first();
        if (!$anggota) {
            return back()->with('error', 'NTA tidak ditemukan.');
        }

        $anggota->update([
            'bukti_pembayaran' => $request->file('bukti_pembayaran')->store('anggota/pembayaran', 'public'),
            'status'           => 'validated',
        ]);

        return back()->with('success', 'Validasi berhasil dikirim! Menunggu konfirmasi admin.');
    }

    // =====================
    // TIM KOMISARIAT
    // =====================
    public function formTimKomisariat() {
        return view('pages.form-tim-komisariat', [
            'fakultasMap' => $this->fakultasMap,
            'jurusanMap'  => $this->jurusanMap,
        ]);
    }

    public function storeTimKomisariat(Request $request) {
        $request->validate([
            'nama'              => 'required|string',
            'email'             => 'required|email',
            'nta'               => 'required|string',
            'fakultas'          => 'required|string',
            'jurusan'           => 'required|string',
            'pilihan_1'         => 'required|string',
            'alasan_1'          => 'required|string',
            'pilihan_2'         => 'required|string',
            'alasan_2'          => 'required|string',
            'sertifikat'        => 'required|mimes:pdf|max:10240',
            'bertanggung_jawab' => 'required|in:ya,tidak',
        ]);

        PendaftaranTimKomisariat::create([
            'nama'              => $request->nama,
            'email'             => $request->email,
            'nta'               => $request->nta,
            'fakultas'          => $request->fakultas,
            'jurusan'           => $request->jurusan,
            'pilihan_1'         => $request->pilihan_1,
            'alasan_1'          => $request->alasan_1,
            'pilihan_2'         => $request->pilihan_2,
            'alasan_2'          => $request->alasan_2,
            'sertifikat'        => $request->file('sertifikat')->store('komisariat/sertifikat', 'public'),
            'bertanggung_jawab' => $request->bertanggung_jawab === 'ya',
        ]);

        return back()->with('success', 'Pendaftaran Tim Komisariat berhasil dikirim!');
    }

    // =====================
    // PBC (Pasundan Business Club)
    // =====================
    public function formPbc() {
        return view('pages.form-pbc', [
            'fakultasMap' => $this->fakultasMap,
            'jurusanMap'  => $this->jurusanMap,
        ]);
    }

    public function storePbc(Request $request) {
        $request->validate([
            'nama'              => 'required|string',
            'email'             => 'required|email',
            'nta'               => 'required|string',
            'fakultas'          => 'required|string',
            'jurusan'           => 'required|string',
            'pilihan_1'         => 'required|string',
            'alasan_1'          => 'required|string',
            'pilihan_2'         => 'required|string',
            'alasan_2'          => 'required|string',
            'sertifikat'        => 'required|mimes:pdf|max:10240',
            'bertanggung_jawab' => 'required|in:ya,tidak',
        ]);

        PendaftaranPbc::create([
            'nama'              => $request->nama,
            'email'             => $request->email,
            'nta'               => $request->nta,
            'fakultas'          => $request->fakultas,
            'jurusan'           => $request->jurusan,
            'pilihan_1'         => $request->pilihan_1,
            'alasan_1'          => $request->alasan_1,
            'pilihan_2'         => $request->pilihan_2,
            'alasan_2'          => $request->alasan_2,
            'sertifikat'        => $request->file('sertifikat')->store('pbc/sertifikat', 'public'),
            'bertanggung_jawab' => $request->bertanggung_jawab === 'ya',
        ]);

        return back()->with('success', 'Pendaftaran PBC berhasil dikirim!');
    }
}
