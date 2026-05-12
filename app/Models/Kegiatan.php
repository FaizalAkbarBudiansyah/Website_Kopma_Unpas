<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model {
    protected $table = 'kegiatan';
    protected $fillable = ['judul', 'deskripsi', 'foto', 'tanggal', 'kategori'];

    public function fotos() {
        return $this->hasMany(FotoKegiatan::class)->orderBy('urutan');
    }
}
