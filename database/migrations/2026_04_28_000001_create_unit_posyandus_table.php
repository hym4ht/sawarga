<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_posyandus', function (Blueprint $table) {
            $table->id();
            $table->string('nama_unit');
            $table->text('alamat_lengkap');
            $table->string('latitude');
            $table->string('longitude');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_posyandus');
    }
};
