<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Ruangan RS
        Schema::create('ruangans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_ruang')->unique();
            $table->string('nama_ruang');
            $table->string('gedung')->nullable();
            $table->timestamps();
        });

        // 2. Tambah kolom role & ruangan_id pada tabel users
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin_it', 'pengurus_bmd', 'direktur', 'staf_ruangan'])
                  ->default('staf_ruangan')
                  ->after('email');
            $table->foreignId('ruangan_id')->nullable()->constrained('ruangans')->nullOnDelete();
        });

        // 3. Tabel Kategori BMD KIB B
        Schema::create('kategoris', function (Blueprint $table) {
            $table->id();
            $table->string('kode_bmd');
            $table->string('nama_kategori');
            $table->timestamps();
        });

        // 4. Tabel Utama Aset IT (Standar Juknis BMD Jabar)
        Schema::create('asets', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang');
            $table->string('nomor_register');
            $table->string('nama_aset');
            $table->string('merk_tipe');
            $table->year('tahun_perolehan');
            $table->enum('asal_usul', ['APBD', 'Hibah', 'APBN'])->default('APBD');
            $table->enum('kondisi', ['B', 'KB', 'RB'])->default('B');
            $table->foreignId('kategori_id')->constrained('kategoris')->cascadeOnDelete();
            $table->foreignId('ruangan_id')->constrained('ruangans')->cascadeOnDelete();
            $table->timestamps();
        });

        // 5. Tabel Riwayat Mutasi Aset
        Schema::create('mutasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aset_id')->constrained('asets')->cascadeOnDelete();
            $table->foreignId('ruangan_asal_id')->constrained('ruangans')->cascadeOnDelete();
            $table->foreignId('ruangan_tujuan_id')->constrained('ruangans')->cascadeOnDelete();
            $table->date('tanggal_mutasi');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });

        // 6. Tabel Laporan Kerusakan & Maintenance Log
        Schema::create('laporan_kerusakans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aset_id')->constrained('asets')->cascadeOnDelete();
            $table->foreignId('ruangan_id')->constrained('ruangans')->cascadeOnDelete();
            $table->foreignId('pelapor_id')->constrained('users')->cascadeOnDelete();
            $table->text('keluhan');
            $table->enum('status', ['Menunggu', 'Diperbaiki', 'Selesai'])->default('Menunggu');
            $table->text('tindakan_it')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_kerusakans');
        Schema::dropIfExists('mutasis');
        Schema::dropIfExists('asets');
        Schema::dropIfExists('kategoris');
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['ruangan_id']);
            $table->dropColumn(['role', 'ruangan_id']);
        });
        Schema::dropIfExists('ruangans');
    }
};