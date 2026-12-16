<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'ruangan_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreignId('ruangan_id')
                    ->nullable()
                    ->after('role')
                    ->constrained('ruangans')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'ruangan_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropConstrainedForeignId('ruangan_id');
            });
        }
    }
};