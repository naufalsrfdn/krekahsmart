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
        Schema::create('keluargas', function (Blueprint $table) {
            $table->id();
            $table->string('no_kk')->unique();
            $table->string('nama_kepala_keluarga');
            $table->string('alamat');
            $table->string('rt'); // RT 001-008
            $table->string('no_telepon_wa')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null'); // Setiap keluarga terhubung ke satu User
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keluargas');
    }
};