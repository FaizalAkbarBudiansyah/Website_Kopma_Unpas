<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pendaftaran_anggota', function (Blueprint $table) {
            $table->id();
            $table->string('nta')->unique();
            $table->string('nama');
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('fakultas');
            $table->string('jurusan');
            $table->text('alamat_asal');
            $table->text('alamat_sekarang');
            $table->string('no_hp');
            $table->string('foto')->nullable();
            $table->enum('status', ['pending', 'validated'])->default('pending');
            $table->string('foto_sp')->nullable(); // bukti bayar SP (upload saat validasi)
            $table->string('foto_sw')->nullable(); // bukti bayar SW (upload saat validasi)
            $table->integer('angkatan');
            $table->string('tahun_daftar');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('pendaftaran_anggota');
    }
};
