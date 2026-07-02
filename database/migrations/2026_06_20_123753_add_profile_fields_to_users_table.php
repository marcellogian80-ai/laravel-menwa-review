<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Profil tambahan
            $table->string('foto')->nullable()->after('no_hp');
            $table->text('hobi')->nullable()->after('foto');
            $table->string('asal_daerah')->nullable()->after('hobi');
            $table->date('tanggal_lahir')->nullable()->after('asal_daerah');
            $table->text('alamat')->nullable()->after('tanggal_lahir');
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable()->after('alamat');
            $table->string('jabatan_menwa')->nullable()->after('jenis_kelamin');
            $table->string('media_sosial_ig')->nullable()->after('jabatan_menwa');
            $table->text('bio')->nullable()->after('media_sosial_ig');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'foto',
                'hobi',
                'asal_daerah',
                'tanggal_lahir',
                'alamat',
                'jenis_kelamin',
                'jabatan_menwa',
                'media_sosial_ig',
                'bio'
            ]);
        });
    }
};