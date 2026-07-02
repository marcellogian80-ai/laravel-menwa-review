<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
        {
            Schema::create('pengumuman_views', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pengumuman_id')->constrained('pengumumans')->onDelete('cascade');
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->timestamp('viewed_at')->useCurrent();
                $table->timestamps();
                $table->unique(['pengumuman_id', 'user_id']);
            });
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengumuman_views');
    }
};