<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->string('id')->primary(); // contoh: kuta, bromo
            $table->string('nama');
            $table->string('lokasi');
            $table->string('kategori'); // Pantai/Gunung/Kota/Alam
            $table->string('durasi');
            $table->string('penginapan')->nullable();
            $table->json('fasilitas')->nullable();
            $table->integer('harga_mulai');
            $table->double('rating')->default(4.7);
            $table->string('image_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
