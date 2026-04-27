<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Cek dulu kalau kolom belum ada baru tambah
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('guru')->after('name');
            }
            if (!Schema::hasColumn('users', 'sekolah')) {
                $table->string('sekolah')->nullable()->after('role');
            }
            if (!Schema::hasColumn('users', 'nip')) {
                $table->string('nip')->nullable()->after('sekolah');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'sekolah', 'nip']);
        });
    }
};