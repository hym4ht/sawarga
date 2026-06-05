<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom kepala_desa dan nip_kepala_desa ke tabel profil_desas.
     * Digunakan pada fitur Ekspor Laporan (header & tanda tangan dokumen).
     */
    public function up(): void
    {
        Schema::table('profil_desas', function (Blueprint $table) {
            $table->string('kepala_desa')->nullable()->after('email');
            $table->string('nip_kepala_desa')->nullable()->after('kepala_desa');
        });
    }

    public function down(): void
    {
        Schema::table('profil_desas', function (Blueprint $table) {
            $table->dropColumn(['kepala_desa', 'nip_kepala_desa']);
        });
    }
};
