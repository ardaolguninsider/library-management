<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration sınıfımız - Veritabanı değişikliklerini yönetir
return new class extends Migration
{
    /**
     * Run the migrations.
     * php artisan migrate komutu çalıştırıldığında bu metod çalışır
     */
    public function up(): void
    {
        // Schema: Veritabanı şemasını yönetir
        // create(): Yeni tablo oluşturur
        Schema::create('authors', function (Blueprint $table) {
            
            // id: Otomatik artan birincil anahtar (Primary Key)
            // BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
            $table->id();
            
            // name: Yazarın adı (VARCHAR(255), zorunlu alan)
            $table->string('name');
            
            // biography: Yazarın biyografisi (TEXT, uzun metin)
            // nullable(): Bu alan boş bırakılabilir (NULL olabilir)
            $table->text('biography')->nullable();
            
            // birth_date: Doğum tarihi (DATE formatında)
            $table->date('birth_date')->nullable();
            
            // country: Yazarın ülkesi (VARCHAR(255))
            $table->string('country')->nullable();
            
            // email: Yazarın e-posta adresi (VARCHAR(255), benzersiz)
            // unique(): Bu alanda aynı değer iki kez olamaz
            $table->string('email')->unique()->nullable();
            
            // timestamps: created_at ve updated_at kolonlarını ekler
            // Laravel bu kolonları otomatik yönetir
            // Kayıt eklendiğinde created_at, güncellendiğinde updated_at güncellenir
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     * php artisan migrate:rollback komutu çalıştırıldığında bu metod çalışır
     * Migration'ı geri alır
     */
    public function down(): void
    {
        // dropIfExists: Tablo varsa siler
        Schema::dropIfExists('authors');
    }
};