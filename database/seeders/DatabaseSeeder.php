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
        $now = now();

        // Helper kecil agar DB::table()->updateOrInsert() aman untuk insertGetId / ambil ID
        $upsertGetId = function (string $table, array $uniqueKeys, array $values) use ($now): int {
            $existing = DB::table($table)->where($uniqueKeys)->first();

            if ($existing) {
                DB::table($table)
                    ->where('id', $existing->id)
                    ->update(array_merge($values, ['updated_at' => $now]));

                return (int) $existing->id;
            }

            return (int) DB::table($table)->insertGetId(array_merge(
                $uniqueKeys,
                $values,
                [
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            ));
        };

        // 1. Seed Ruangan (aman jika dijalankan ulang, tidak duplikat kode_ruang)
        $anggrekId = $upsertGetId(
            'ruangans',
            ['kode_ruang' => 'R-01'],
            [
                'nama_ruang' => 'Ruang Anggrek',
                'gedung' => 'Gedung Rawat Inap A',
            ]
        );

        $igdId = $upsertGetId(
            'ruangans',
            ['kode_ruang' => 'R-02'],
            [
                'nama_ruang' => 'Instalasi Gawat Darurat (IGD)',
                'gedung' => 'Gedung Utama',
            ]
        );

        $itId = $upsertGetId(
            'ruangans',
            ['kode_ruang' => 'R-03'],
            [
                'nama_ruang' => 'Unit SIMRS / Ruang IT',
                'gedung' => 'Gedung Manajemen',
            ]
        );

        // 2. Seed Kategori BMD KIB B (aman jika dijalankan ulang)
        $katPcId = $upsertGetId(
            'kategoris',
            ['kode_bmd' => '02.06.01.01'],
            [
                'nama_kategori' => 'Alat Pengolah Data (PC/Laptop/Server)',
            ]
        );

        $katPrinterId = $upsertGetId(
            'kategoris',
            ['kode_bmd' => '02.06.01.02'],
            [
                'nama_kategori' => 'Alat Cetak & Pengganda (Printer/Scanner)',
            ]
        );

        // 3. Seed Contoh Aset IT (kunci unik berdasarkan kode_barang + nomor_register)
        $aset1Id = $upsertGetId(
            'asets',
            [
                'kode_barang' => '02.06.01.01',
                'nomor_register' => '0001',
            ],
            [
                'nama_aset' => 'PC Desktop Admin Anggrek',
                'merk_tipe' => 'Lenovo ThinkCentre Core i5',
                'tahun_perolehan' => 2024,
                'asal_usul' => 'APBD',
                'kondisi' => 'B',
                'kategori_id' => $katPcId,
                'ruangan_id' => $anggrekId,
            ]
        );

        $aset2Id = $upsertGetId(
            'asets',
            [
                'kode_barang' => '02.06.01.02',
                'nomor_register' => '0002',
            ],
            [
                'nama_aset' => 'Printer Inkjet Anggrek',
                'merk_tipe' => 'Epson L3210',
                'tahun_perolehan' => 2023,
                'asal_usul' => 'APBD',
                'kondisi' => 'KB',
                'kategori_id' => $katPrinterId,
                'ruangan_id' => $anggrekId,
            ]
        );

        $upsertGetId(
            'asets',
            [
                'kode_barang' => '02.06.01.01',
                'nomor_register' => '0003',
            ],
            [
                'nama_aset' => 'PC Registrasi IGD',
                'merk_tipe' => 'HP ProDesk 400 G7',
                'tahun_perolehan' => 2025,
                'asal_usul' => 'Hibah',
                'kondisi' => 'B',
                'kategori_id' => $katPcId,
                'ruangan_id' => $igdId,
            ]
        );

        // 4. Seed Akun Role (Password semua akun: password123)
        // Pakai firstOrCreate agar jika password/data di database sudah diubah admin, tidak tertimpa saat redeploy
        $defaultPasswordHash = Hash::make('password123');

        User::firstOrCreate(
            ['email' => 'admin@sidawangi.go.id'],
            [
                'name' => 'Rizki (Admin IT)',
                'password' => $defaultPasswordHash,
                'role' => 'admin_it',
            ]
        );

        User::firstOrCreate(
            ['email' => 'bmd@sidawangi.go.id'],
            [
                'name' => 'Staf Pengurus Barang BMD',
                'password' => $defaultPasswordHash,
                'role' => 'pengurus_bmd',
            ]
        );

        User::firstOrCreate(
            ['email' => 'direktur@sidawangi.go.id'],
            [
                'name' => 'Direktur RS Paru Sidawangi',
                'password' => $defaultPasswordHash,
                'role' => 'direktur',
            ]
        );

        $userRuang = User::firstOrCreate(
            ['email' => 'anggrek@sidawangi.go.id'],
            [
                'name' => 'Petugas Ruang Anggrek',
                'password' => $defaultPasswordHash,
                'role' => 'user_ruangan', // sesuaikan nama role jika di aplikasi Anda berbeda
            ]
        );

        // 5. Laporan Kerusakan
        DB::table('laporan_kerusakans')->updateOrInsert(
            [
                'aset_id' => $aset2Id,
                'pelapor_id' => $userRuang->id,
                'keluhan' => 'Hasil cetak bergaris dan kertas sering macet saat menarik.',
            ],
            [
                'ruangan_id' => $anggrekId,
                'status' => 'Menunggu',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
    }
}