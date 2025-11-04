<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;
use Carbon\Carbon;

// AuthorSeeder: Yazarlar tablosuna örnek veri ekler
class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * php artisan db:seed --class=AuthorSeeder komutuyla çalışır
     */
    public function run(): void
    {
        // Örnek yazar verileri dizisi
        $authors = [
            [
                'name' => 'Orhan Pamuk',
                'biography' => 'Nobel Edebiyat Ödülü sahibi Türk yazar. 1952 yılında İstanbul\'da doğdu.',
                'birth_date' => Carbon::create(1952, 6, 7),  // Carbon: Tarih işlemleri için
                'country' => 'Türkiye',
                'email' => 'orhan.pamuk@example.com',
            ],
            [
                'name' => 'Elif Şafak',
                'biography' => 'Türkiye\'nin en çok satan yazarlarından biri. Eserleri 50\'den fazla dile çevrildi.',
                'birth_date' => Carbon::create(1971, 10, 25),
                'country' => 'Türkiye',
                'email' => 'elif.safak@example.com',
            ],
            [
                'name' => 'Sabahattin Ali',
                'biography' => 'Türk hikaye ve roman yazarı, şair. 1907-1948 yılları arasında yaşadı.',
                'birth_date' => Carbon::create(1907, 2, 25),
                'country' => 'Türkiye',
                'email' => 'sabahattin.ali@example.com',
            ],
            [
                'name' => 'Yaşar Kemal',
                'biography' => 'İnce Memed romanıyla ünlü Türk yazar. Nobel\'e en yakın Türk yazarlardan.',
                'birth_date' => Carbon::create(1923, 10, 6),
                'country' => 'Türkiye',
                'email' => 'yasar.kemal@example.com',
            ],
            [
                'name' => 'Aziz Nesin',
                'biography' => 'Mizah ustası, hikaye ve roman yazarı. Toplumsal eleştiri içeren yapıtlarıyla tanınır.',
                'birth_date' => Carbon::create(1915, 12, 20),
                'country' => 'Türkiye',
                'email' => 'aziz.nesin@example.com',
            ],
        ];

        // Her bir yazar için döngü
        foreach ($authors as $authorData) {
            // create(): Yeni kayıt oluşturur ve veritabanına kaydeder
            Author::create($authorData);
        }

        // Alternatif yöntem: updateOrCreate
        // Eğer kayıt varsa günceller, yoksa oluşturur
        // Author::updateOrCreate(
        //     ['email' => 'orhan.pamuk@example.com'],  // Arama kriteri
        //     $authorData  // Güncellenecek/oluşturulacak veri
        // );

        // Konsola mesaj yazdır
        $this->command->info('✅ ' . count($authors) . ' yazar eklendi!');
    }
}