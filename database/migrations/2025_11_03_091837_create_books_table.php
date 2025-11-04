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
        // 'books' tablosunu oluştur
        Schema::create('books', function (Blueprint $table) {
            
            // id: Benzersiz kimlik
            $table->id();
            
            // title: Kitap başlığı (zorunlu)
            $table->string('title');
            
            // isbn: Uluslararası Standart Kitap Numarası
            // unique(): Her kitabın benzersiz ISBN'i olmalı
            $table->string('isbn', 20)->unique()->nullable();
            
            // author_id: Yazar tablosuna bağlantı (Foreign Key)
            // foreignId: Başka bir tablonun id'sine referans
            // constrained('authors'): 'authors' tablosundaki 'id' kolonuna bağla
            // onDelete('cascade'): Yazar silinirse, kitapları da sil
            // Cascade: Silme işlemi zincirleme olarak devam eder
            $table->foreignId('author_id')
                  ->constrained('authors')
                  ->onDelete('cascade');
            
            // category_id: Kategori tablosuna bağlantı
            $table->foreignId('category_id')
                  ->constrained('categories')
                  ->onDelete('cascade');
            
            // published_date: Yayınlanma tarihi
            $table->date('published_date')->nullable();
            
            // pages: Sayfa sayısı (INTEGER, tam sayı)
            $table->integer('pages')->nullable();
            
            // language: Kitabın dili (örn: Türkçe, İngilizce)
            $table->string('language', 50)->default('Türkçe');
            
            // publisher: Yayınevi
            $table->string('publisher')->nullable();
            
            // description: Kitap açıklaması (uzun metin)
            $table->text('description')->nullable();
            
            // price: Kitap fiyatı (DECIMAL: 8 basamak, 2 ondalık)
            // decimal('price', 8, 2): Örnek: 12345.67
            $table->decimal('price', 8, 2)->default(0);
            
            // stock: Stok adedi (varsayılan 0)
            $table->integer('stock')->default(0);
            
            // cover_image: Kapak resmi yolu (VARCHAR)
            $table->string('cover_image')->nullable();
            
            // is_available: Kitap mevcut mu? (BOOLEAN)
            // true: Stokta var, false: Stokta yok
            $table->boolean('is_available')->default(true);
            
            // Zaman damgaları (created_at, updated_at)
            $table->timestamps();
            
            // softDeletes: Soft delete özelliği (deleted_at kolonu)
            // Kayıt silinmez, sadece deleted_at'e tarih yazılır
            // Böylece "silinmiş" kayıtları geri getirilebilir
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};