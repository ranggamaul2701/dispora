<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->unsignedTinyInteger('bintang')->default(3);
            $table->unsignedInteger('harga')->default(400000);
            $table->string('harga_label')->nullable();
            $table->string('area')->nullable();
            $table->text('alamat');
            $table->string('kontak')->nullable();
            $table->unsignedSmallInteger('kamar')->nullable();
            $table->string('gambar')->nullable();
            $table->text('deskripsi')->nullable();
            $table->json('fasilitas')->nullable();
            $table->string('destinasi_terdekat')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotels');
    }
};
