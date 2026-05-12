<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pendaftaran_tim_komisariat', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nta');
            $table->string('fakultas');
            $table->string('jurusan');
            $table->string('pilihan_1');
            $table->text('alasan_1');
            $table->string('pilihan_2');
            $table->text('alasan_2');
            $table->string('sertifikat'); // path file PDF
            $table->boolean('bertanggung_jawab')->default(false);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('pendaftaran_tim_komisariat');
    }
};
