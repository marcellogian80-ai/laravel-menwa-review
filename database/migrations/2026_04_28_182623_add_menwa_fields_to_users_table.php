<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Menambahkan kolom role: admin atau anggota
            $table->enum('role', ['admin', 'anggota'])->default('anggota');
            
            // Data anggota MENWA
            $table->string('nim')->unique()->nullable();
            $table->string('prodi')->nullable();
            $table->string('no_hp')->nullable();
            $table->enum('status_keanggotaan', ['aktif', 'nonaktif'])->default('aktif');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'nim', 'prodi', 'no_hp', 'status_keanggotaan']);
        });
    }
};