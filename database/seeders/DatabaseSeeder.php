<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// DatabaseSeeder: Tüm seeder'ları çalıştıran ana sınıf
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * php artisan db:seed komutuyla çalışır
     */
    public function run(): void
    {
        // call(): Diğer seeder'ları sırayla çalıştırır
        // ÖNEMLI: Sıralama önemli! 
        // Önce yazarlar ve kategoriler, sonra kitaplar oluşturulmalı
        // Çünkü kitaplar, yazar ve kategori ID'lerine ihtiyaç duyar
        
        $this->call([
            AuthorSeeder::class,      // 1. Yazarları ekle
            CategorySeeder::class,    // 2. Kategorileri ekle
            BookSeeder::class,        // 3. Kitapları ekle (yazarlara ve kategorilere bağlı)
        ]);

        // Konsola genel bilgi mesajı
        $this->command->info('');
        $this->command->info('🎉 Tüm test verileri başarıyla eklendi!');
        $this->command->info('📚 Artık uygulamanızı test edebilirsiniz.');
    }
}