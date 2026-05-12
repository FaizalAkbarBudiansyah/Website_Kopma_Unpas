<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PendaftaranAnggota extends Model {
    protected $table = 'pendaftaran_anggota';
    protected $fillable = [
        'nta', 'nama', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin',
        'fakultas', 'jurusan', 'alamat_asal', 'alamat_sekarang',
        'no_hp', 'email', 'foto', 'status', 'foto_sp', 'foto_sw',
        'angkatan', 'tahun_daftar'
    ];

    // Cek apakah periode pendaftaran sedang buka
    public static function isPeriodeOpen(): bool {
        $bulan = (int) Carbon::now()->month;
        return $bulan >= 7 && $bulan <= 12;
    }

    // Hitung angkatan otomatis
    public static function getAngkatan(): int {
        $tahun = (int) Carbon::now()->format('y'); // 2 digit tahun, misal 26
        // Angkatan 42 = tahun 25, jadi angkatan = tahun - 25 + 42
        return $tahun - 25 + 42;
    }

    // Hitung tahun 2 digit untuk NTA
    public static function getTahunNta(): string {
        return Carbon::now()->format('y');
    }

    // Generate NTA berikutnya
    public static function generateNta(string $kodeFakultas): string {
        $angkatan = self::getAngkatan();
        $tahun = self::getTahunNta();
        $prefix = "{$angkatan}.{$kodeFakultas}.{$tahun}.";

        // Hitung nomor urut dari database
        $count = self::where('nta', 'like', $prefix . '%')
                     ->where('angkatan', $angkatan)
                     ->count();
        $nomor = str_pad($count + 1, 3, '0', STR_PAD_LEFT);

        return $prefix . $nomor;
    }
}
