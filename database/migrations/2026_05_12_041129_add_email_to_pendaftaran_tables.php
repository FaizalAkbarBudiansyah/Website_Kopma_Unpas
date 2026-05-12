<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('pendaftaran_anggota', function (Blueprint $table) {
            $table->string('email')->nullable()->after('no_hp');
        });
        Schema::table('pendaftaran_tim_komisariat', function (Blueprint $table) {
            $table->string('email')->nullable()->after('nta');
        });
        Schema::table('pendaftaran_pbc', function (Blueprint $table) {
            $table->string('email')->nullable()->after('nta');
        });
    }
    public function down(): void {
        Schema::table('pendaftaran_anggota', function (Blueprint $table) {
            $table->dropColumn('email');
        });
        Schema::table('pendaftaran_tim_komisariat', function (Blueprint $table) {
            $table->dropColumn('email');
        });
        Schema::table('pendaftaran_pbc', function (Blueprint $table) {
            $table->dropColumn('email');
        });
    }
};
