<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Ruangan
        $anggrekId = DB::table('ruangans')->insertGetId([
            'kode_ruang' => 'R-01',
            'nama_ruang' => 'Ruang Anggrek',
            'gedung' => 'Gedung Rawat Inap A',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $igdId = DB::table('ruangans')->insertGetId([
            'kode_ruang' => 'R-02',
            'nama_ruang' => 'Instalasi Gawat Darurat (IGD)',
            'gedung' => 'Gedung Utama',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $itId = DB::table('ruangans')->insertGetId([
            'kode_ruang' => 'R-03',
            'nama_ruang' => 'Unit SIMRS / Ruang IT',
            'gedung' => 'Gedung Manajemen',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Seed Kategori BMD KIB B
        $katPcId = DB::table('kategoris')->insertGetId([
            'kode_bmd' => '02.06.01.01',
            'nama_kategori' => 'Alat Pengolah Data (PC/Laptop/Server)',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $katPrinterId = DB::table('kategoris')->insertGetId([
            'kode_bmd' => '02.06.01.02',
            'nama_kategori' => 'Alat Cetak & Pengganda (Printer/Scanner)',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Seed Contoh Aset IT
        $aset1Id = DB::table('asets')->insertGetId([
            'kode_barang' => '02.06.01.01',
            'nomor_register' => '0001',
            'nama_aset' => 'PC Desktop Admin Anggrek',
            'merk_tipe' => 'Lenovo ThinkCentre Core i5',
            'tahun_perolehan' => 2024,
            'asal_usul' => 'APBD',
            'kondisi' => 'B',
            'kategori_id' => $katPcId,
            'ruangan_id' => $anggrekId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $aset2Id = DB::table('asets')->insertGetId([
            'kode_barang' => '02.06.01.02',
            'nomor_register' => '0002',
            'nama_aset' => 'Printer Inkjet Anggrek',
            'merk_tipe' => 'Epson L3210',
            'tahun_perolehan' => 2023,
            'asal_usul' => 'APBD',
            'kondisi' => 'KB',
            'kategori_id' => $katPrinterId,
            'ruangan_id' => $anggrekId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('asets')->insert([
            'kode_barang' => '02.06.01.01',
            'nomor_register' => '0003',
            'nama_aset' => 'PC Registrasi IGD',
            'merk_tipe' => 'HP ProDesk 400 G7',
            'tahun_perolehan' => 2025,
            'asal_usul' => 'Hibah',
            'kondisi' => 'B',
            'kategori_id' => $katPcId,
            'ruangan_id' => $igdId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Seed 4 Akun Role (Password semua akun: password123)
        User::create([
            'name' => 'Rizki (Admin IT)',
            'email' => 'admin@sidawangi.go.id',
            'password' => Hash::make('password123'),
            'role' => 'admin_it',
        ]);

        User::create([
            'name' => 'Staf Pengurus Barang BMD',
            'email' => 'bmd@sidawangi.go.id',
            'password' => Hash::make('password123'),
            'role' => 'pengurus_bmd',
        ]);

        User::create([
            'name' => 'Direktur RS Paru Sidawangi',
            'email' => 'direktur@sidawangi.go.id',
            'password' => Hash::make('password123'),
            'role' => 'direktur',
        ]);

        $userRuangId = User::create([
            'name' => 'Kepala Ruang Anggrek',
            'email' => 'anggrek@sidawangi.go.id',
            'password' => Hash::make('password123'),
            'role' => 'staf_ruangan',
            'ruangan_id' => $anggrekId,
        ])->id;

        // 5. Seed Contoh Laporan Kerusakan
        DB::table('laporan_kerusakans')->insert([
            'aset_id' => $aset2Id,
            'ruangan_id' => $anggrekId,
            'pelapor_id' => $userRuangId,
            'keluhan' => 'Hasil cetak bergaris dan kertas sering macet saat menarik.',
            'status' => 'Menunggu',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}