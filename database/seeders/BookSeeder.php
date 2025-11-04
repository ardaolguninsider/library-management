<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Author;
use App\Models\Category;
use Carbon\Carbon;

// BookSeeder: Kitaplar tablosuna örnek veri ekler
class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Yazarları ve kategorileri al (daha önce seeder'lar çalıştırılmalı)
        $orhanPamuk = Author::where('name', 'Orhan Pamuk')->first();
        $elifSafak = Author::where('name', 'Elif Şafak')->first();
        $sabahattinAli = Author::where('name', 'Sabahattin Ali')->first();
        $yasarKemal = Author::where('name', 'Yaşar Kemal')->first();
        $azizNesin = Author::where('name', 'Aziz Nesin')->first();

        // Kategorileri al
        $roman = Category::where('slug', 'roman')->first();
        $hikaye = Category::where('slug', 'hikaye')->first();
        $siir = Category::where('slug', 'siir')->first();

        // Örnek kitap verileri
        $books = [
            // Orhan Pamuk'un kitapları
            [
                'title' => 'Kar',
                'isbn' => '978-975-08-0000-1',
                'author_id' => $orhanPamuk->id,  // İlişki kuruyoruz
                'category_id' => $roman->id,
                'published_date' => Carbon::create(2002, 1, 1),
                'pages' => 463,
                'language' => 'Türkçe',
                'publisher' => 'İletişim Yayınları',
                'description' => 'Kars\'ta geçen politik bir aşk hikayesi. Pamuk\'un en önemli eserlerinden.',
                'price' => 45.00,
                'stock' => 15,
                'is_available' => true,
            ],
            [
                'title' => 'Benim Adım Kırmızı',
                'isbn' => '978-975-08-0000-2',
                'author_id' => $orhanPamuk->id,
                'category_id' => $roman->id,
                'published_date' => Carbon::create(1998, 9, 1),
                'pages' => 512,
                'language' => 'Türkçe',
                'publisher' => 'İletişim Yayınları',
                'description' => '16. yüzyıl İstanbul\'unda geçen bir cinayet ve sanat hikayesi.',
                'price' => 48.50,
                'stock' => 20,
                'is_available' => true,
            ],
            [
                'title' => 'Masumiyet Müzesi',
                'isbn' => '978-975-08-0000-3',
                'author_id' => $orhanPamuk->id,
                'category_id' => $roman->id,
                'published_date' => Carbon::create(2008, 8, 29),
                'pages' => 592,
                'language' => 'Türkçe',
                'publisher' => 'İletişim Yayınları',
                'description' => '1970\'lerde İstanbul\'da geçen bir aşk hikayesi ve müze.',
                'price' => 52.00,
                'stock' => 10,
                'is_available' => true,
            ],

            // Elif Şafak'ın kitapları
            [
                'title' => 'Aşk',
                'isbn' => '978-975-08-0001-1',
                'author_id' => $elifSafak->id,
                'category_id' => $roman->id,
                'published_date' => Carbon::create(2009, 3, 1),
                'pages' => 488,
                'language' => 'Türkçe',
                'publisher' => 'Doğan Kitap',
                'description' => 'Mevlana ve Şems\'in dostluğunu anlatan etkileyici bir roman.',
                'price' => 42.00,
                'stock' => 25,
                'is_available' => true,
            ],
            [
                'title' => 'İstanbul İstanbul',
                'isbn' => '978-975-08-0001-2',
                'author_id' => $elifSafak->id,
                'category_id' => $roman->id,
                'published_date' => Carbon::create(2015, 2, 1),
                'pages' => 376,
                'language' => 'Türkçe',
                'publisher' => 'Doğan Kitap',
                'description' => 'İstanbul\'un farklı dönemlerinde geçen 4 paralel hikaye.',
                'price' => 38.00,
                'stock' => 18,
                'is_available' => true,
            ],

            // Sabahattin Ali'nin kitapları
            [
                'title' => 'Kürk Mantolu Madonna',
                'isbn' => '978-975-08-0002-1',
                'author_id' => $sabahattinAli->id,
                'category_id' => $roman->id,
                'published_date' => Carbon::create(1943, 1, 1),
                'pages' => 176,
                'language' => 'Türkçe',
                'publisher' => 'Yapı Kredi Yayınları',
                'description' => 'Türk edebiyatının en önemli aşk romanlarından biri.',
                'price' => 28.00,
                'stock' => 30,
                'is_available' => true,
            ],
            [
                'title' => 'Kuyucaklı Yusuf',
                'isbn' => '978-975-08-0002-2',
                'author_id' => $sabahattinAli->id,
                'category_id' => $roman->id,
                'published_date' => Carbon::create(1937, 1, 1),
                'pages' => 224,
                'language' => 'Türkçe',
                'publisher' => 'Yapı Kredi Yayınları',
                'description' => 'Anadolu\'da geçen sosyal eleştiri içeren bir aşk hikayesi.',
                'price' => 25.00,
                'stock' => 22,
                'is_available' => true,
            ],
            [
                'title' => 'Değirmen',
                'isbn' => '978-975-08-0002-3',
                'author_id' => $sabahattinAli->id,
                'category_id' => $hikaye->id,
                'published_date' => Carbon::create(1935, 1, 1),
                'pages' => 96,
                'language' => 'Türkçe',
                'publisher' => 'Yapı Kredi Yayınları',
                'description' => 'Anadolu insanının yaşamını anlatan hikayeler.',
                'price' => 20.00,
                'stock' => 12,
                'is_available' => true,
            ],

            // Yaşar Kemal'in kitapları
            [
                'title' => 'İnce Memed',
                'isbn' => '978-975-08-0003-1',
                'author_id' => $yasarKemal->id,
                'category_id' => $roman->id,
                'published_date' => Carbon::create(1955, 1, 1),
                'pages' => 448,
                'language' => 'Türkçe',
                'publisher' => 'Yapı Kredi Yayınları',
                'description' => 'Çukurova\'da geçen eşkıya romanı. 40\'tan fazla dile çevrildi.',
                'price' => 35.00,
                'stock' => 28,
                'is_available' => true,
            ],
            [
                'title' => 'Teneke',
                'isbn' => '978-975-08-0003-2',
                'author_id' => $yasarKemal->id,
                'category_id' => $roman->id,
                'published_date' => Carbon::create(1976, 1, 1),
                'pages' => 352,
                'language' => 'Türkçe',
                'publisher' => 'Yapı Kredi Yayınları',
                'description' => 'Göçle büyük şehre gelen Anadolu insanının hikayesi.',
                'price' => 32.00,
                'stock' => 15,
                'is_available' => true,
            ],

            // Aziz Nesin'in kitapları
            [
                'title' => 'Zübük',
                'isbn' => '978-975-08-0004-1',
                'author_id' => $azizNesin->id,
                'category_id' => $hikaye->id,
                'published_date' => Carbon::create(1972, 1, 1),
                'pages' => 128,
                'language' => 'Türkçe',
                'publisher' => 'Nesin Yayınevi',
                'description' => 'Fırsatçılığı ve riyakarlığı anlatan mizahi bir eser.',
                'price' => 22.00,
                'stock' => 20,
                'is_available' => true,
            ],
            [
                'title' => 'Toros Canavarı',
                'isbn' => '978-975-08-0004-2',
                'author_id' => $azizNesin->id,
                'category_id' => $hikaye->id,
                'published_date' => Carbon::create(1960, 1, 1),
                'pages' => 96,
                'language' => 'Türkçe',
                'publisher' => 'Nesin Yayınevi',
                'description' => 'Mizahi ve eleştirel hikayeler.',
                'price' => 18.00,
                'stock' => 0,  // Stokta yok
                'is_available' => false,
            ],
        ];

        // Her kitap için döngü
        foreach ($books as $bookData) {
            // firstOrCreate: ISBN'e göre kontrol et, yoksa oluştur
            Book::firstOrCreate(
                ['isbn' => $bookData['isbn']],
                $bookData
            );
        }

        $this->command->info('✅ ' . count($books) . ' kitap eklendi!');
    }
}