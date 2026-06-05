<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Admin;
use App\Models\Kategori;
use Carbon\Carbon;
use Illuminate\Support\Str;

class UmkmSeeder extends Seeder
{
    public function run()
    {
        $users = User::pluck('id');
        $admins = Admin::pluck('id');
        $kategoris = Kategori::where('type', 'umkm')->pluck('id');

        if ($users->isEmpty()) {
            $this->command->warn('Tabel users kosong, tidak bisa membuat seeder UMKM.');
            return;
        }

        if ($kategoris->isEmpty()) {
            $kategoris = collect([
                Kategori::create(['nama' => 'Makanan', 'type' => 'umkm'])->id,
                Kategori::create(['nama' => 'Minuman', 'type' => 'umkm'])->id,
                Kategori::create(['nama' => 'Kerajinan', 'type' => 'umkm'])->id,
                Kategori::create(['nama' => 'Pakaian', 'type' => 'umkm'])->id,
            ]);
        }

        $statuses = ['menunggu', 'disetujui', 'ditolak'];
        $data = [];

        for ($i = 0; $i < 30; $i++) {
            $status = $statuses[array_rand($statuses)];
            $admin_id = in_array($status, ['disetujui', 'ditolak']) && $admins->isNotEmpty()
                ? $admins->random()
                : null;
            
            // Generate random date within the last 12 months
            $date = Carbon::now()->subDays(rand(0, 365))->subMinutes(rand(0, 1440));

            $data[] = [
                'user_id' => $users->random(),
                'kategori_id' => $kategoris->random(),
                'admin_id' => $admin_id,
                'nama_produk' => 'Produk UMKM Dummy ' . Str::random(5),
                'deskripsi' => 'Deskripsi untuk produk UMKM dummy ini sangat panjang dan menjelaskan detail produknya. Kualitas terjamin dan dibuat dengan bahan pilihan.',
                'harga' => rand(10, 500) * 1000,
                'stock' => rand(1, 100),
                'lokasi' => 'Desa Bogares Lor, RT 0' . rand(1,9) . '/RW 0' . rand(1,5),
                'no_whatsapp' => '0812' . rand(10000000, 99999999),
                'gambar' => 'umkm/dummy-image.png',
                'status' => $status,
                'created_at' => $date,
                'updated_at' => clone $date->addHours(rand(1, 48)),
            ];
        }

        DB::table('umkm_products')->insert($data);

        $this->command->info('30 Dummy Data Produk UMKM Berhasil Ditambahkan!');
    }
}
