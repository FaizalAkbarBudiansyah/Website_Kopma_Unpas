<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kepengurusan extends Model {
    protected $table = 'kepengurusan'; // ← tambahkan ini
    protected $fillable = ['tahun', 'foto_struktur', 'visi_ketua', 'misi_ketua', 'aktif'];

    public function pengurus() {
        return $this->hasMany(Pengurus::class)->orderBy('urutan');
    }
}
