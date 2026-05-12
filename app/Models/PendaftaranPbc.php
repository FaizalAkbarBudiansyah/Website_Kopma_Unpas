<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendaftaranPbc extends Model {
    protected $table = 'pendaftaran_pbc';
    protected $fillable = [
        'nama', 'email', 'nta', 'fakultas', 'jurusan',
        'pilihan_1', 'alasan_1', 'pilihan_2', 'alasan_2',
        'sertifikat', 'bertanggung_jawab'
    ];
}
