<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Admin;
use App\Models\Kategori;
use Carbon\Carbon;
use Illuminate\Support\Str;

class PengaduanSeeder extends Seeder
{
    public function run()
    {
        $users = User::pluck('id');
        $admins = Admin::pluck('id');
        $kategoris = Kategori::where('type', 'pengaduan')->pluck('id');

        if ($users->isEmpty()) {
            $this->command->warn('Tabel users kosong, tidak bisa membuat seeder Pengaduan.');
            return;
        }

        if ($kategoris->isEmpty()) {
            // Create dummy categories if empty
            $kategoris = collect([
                Kategori::create(['nama' => 'Infrastruktur', 'type' => 'pengaduan'])->id,
                Kategori::create(['nama' => 'Keamanan', 'type' => 'pengaduan'])->id,
                Kategori::create(['nama' => 'Kebersihan', 'type' => 'pengaduan'])->id,
            ]);
        }

        $statuses = ['menunggu', 'diproses', 'selesai', 'ditolak'];
        $data = [];

        for ($i = 0; $i < 30; $i++) {
            $status = $statuses[array_rand($statuses)];
            $admin_id = in_array($status, ['diproses', 'selesai', 'ditolak']) && $admins->isNotEmpty()
                ? $admins->random()
                : null;
            
            // Generate random date within the last 12 months
            $date = Carbon::now()->subDays(rand(0, 365))->subMinutes(rand(0, 1440));

            $data[] = [
                'user_id' => $users->random(),
                'kategori_id' => $kategoris->random(),
                'admin_id' => $admin_id,
                'kode_laporan' => 'PGD' . date('Ymd', $date->timestamp) . rand(1000, 9999),
                'subjek' => 'Keluhan Infrastruktur / Layanan Dummy ' . ($i + 1),
                'deskripsi' => 'Ini adalah contoh laporan pengaduan dummy ke-' . ($i + 1) . '. Mohon segera ditindaklanjuti oleh aparat desa.',
                'foto' => null,
                'status' => $status,
                'tampil_publik' => rand(0, 1),
                'created_at' => $date,
                'updated_at' => clone $date->addHours(rand(1, 48)),
            ];
        }

        DB::table('pengaduans')->insert($data);

        $this->command->info('30 Dummy Data Pengaduan Berhasil Ditambahkan!');
    }
}
