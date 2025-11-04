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
        // 'categories' tablosunu oluştur
        Schema::create('categories', function (Blueprint $table) {
            
            // id: Benzersiz kimlik
            $table->id();
            
            // name: Kategori adı (örn: Roman, Bilim Kurgu, Tarih, Felsefe)
            $table->string('name');
            
            // slug: URL dostu kategori adı (örn: bilim-kurgu)
            // unique(): Her kategori için tek bir slug olmalı
            // Slug: URL'de kullanılmak için düzenlenmiş metin
            $table->string('slug')->unique();
            
            // description: Kategori açıklaması
            $table->text('description')->nullable();
            
            // is_active: Kategori aktif mi? (BOOLEAN, 0 veya 1)
            // default(true): Varsayılan değer true (1)
            $table->boolean('is_active')->default(true);
            
            // Zaman damgaları
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};