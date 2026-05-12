<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengurus extends Model {
    protected $table = 'pengurus'; // ← tambahkan ini
    protected $fillable = ['kepengurusan_id', 'jabatan', 'nama', 'foto', 'urutan'];

    public function kepengurusan() {
        return $this->belongsTo(Kepengurusan::class);
    }
}
