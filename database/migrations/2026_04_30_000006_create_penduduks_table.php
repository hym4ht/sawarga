<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penduduks', function (Blueprint $table) {
            $table->id();

            // Identitas
            $table->string('nik', 16)->unique();
            $table->string('nama');
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->enum('golongan_darah', ['A', 'B', 'AB', 'O', 'Tidak Tahu'])->default('Tidak Tahu');

            // Keluarga & Wilayah
            $table->string('no_kk', 16);
            $table->string('status_keluarga');   // Kepala Keluarga, Istri, Anak, dll
            $table->text('alamat');
            $table->string('rt', 10);
            $table->string('rw', 10);

            // Sosial & Statistik
            $table->string('agama');
            $table->string('pendidikan');
            $table->string('pekerjaan');
            $table->string('status_perkawinan');

            // Status registrasi
            // 'pending' = data ada di DB tapi warga belum register akun
            // 'aktif'   = warga sudah register akun
            $table->enum('status', ['pending', 'aktif'])->default('pending');

            // Relasi ke users (nullable, terisi setelah warga register)
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penduduks');
    }
};
