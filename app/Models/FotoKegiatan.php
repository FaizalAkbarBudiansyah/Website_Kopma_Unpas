<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoKegiatan extends Model {
    protected $table = 'foto_kegiatan';
    protected $fillable = ['kegiatan_id', 'foto', 'urutan'];
}
