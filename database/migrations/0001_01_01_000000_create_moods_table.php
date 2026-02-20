<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('moods', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: 'Fokus', 'Santai', 'Lelah'
            $table->string('color_hex'); // Simpan kode warna seperti '#FF5733'
            $table->string('icon')->nullable(); // Ikon mood
            $table->string('background_path')->nullable(); // Jika ingin ganti gambar BG
            $table->text('suggestion_text'); // Pesan penyemangat dari AI/Sistem
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('moods');
    }
};
