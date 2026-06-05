<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('kategori_id')->constrained('kategoris')->onDelete('restrict');
            $table->string('kode_laporan')->unique();        // SRG-YYYY-XXXX
            $table->string('subjek');
            $table->text('deskripsi');
            $table->string('foto')->nullable();              // path to uploaded photo
            $table->enum('status', ['menunggu', 'diproses', 'selesai', 'ditolak'])->default('menunggu');
            $table->boolean('tampil_publik')->default(false); // toggle "tampilkan di guest"
            $table->text('catatan_admin')->nullable();        // internal notes
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
