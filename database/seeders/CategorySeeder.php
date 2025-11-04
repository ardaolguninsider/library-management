<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

// CategorySeeder: Kategoriler tablosuna örnek veri ekler
class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Örnek kategori verileri
        $categories = [
            [
                'name' => 'Roman',
                'slug' => 'roman',  // URL için: /categories/roman
                'description' => 'Kurgu ve gerçek olaylardan esinlenen uzun anlatılar.',
                'is_active' => true,
            ],
            [
                'name' => 'Hikaye',
                'slug' => 'hikaye',
                'description' => 'Kısa, öz ve etkili anlatılar.',
                'is_active' => true,
            ],
            [
                'name' => 'Şiir',
                'slug' => 'siir',
                'description' => 'Nazım ve nesir türünde yazılmış edebi eserler.',
                'is_active' => true,
            ],
            [
                'name' => 'Deneme',
                'slug' => 'deneme',
                'description' => 'Yazarın düşüncelerini özgürce anlattığı kısa metinler.',
                'is_active' => true,
            ],
            [
                'name' => 'Tarih',
                'slug' => 'tarih',
                'description' => 'Geçmiş olayları, dönemleri anlatan eserler.',
                'is_active' => true,
            ],
            [
                'name' => 'Felsefe',
                'slug' => 'felsefe',
                'description' => 'Varoluş, bilgi, ahlak gibi temel soruları ele alan eserler.',
                'is_active' => true,
            ],
            [
                'name' => 'Bilim Kurgu',
                'slug' => 'bilim-kurgu',
                'description' => 'Bilim ve teknolojiye dayalı hayali eserler.',
                'is_active' => true,
            ],
        ];

        // Her kategori için döngü
        foreach ($categories as $categoryData) {
            // firstOrCreate: Eğer yoksa oluştur, varsa mevcut kaydı getir
            // name'e göre kontrol eder, aynı isimde kategori eklenmesini önler
            Category::firstOrCreate(
                ['name' => $categoryData['name']],  // Arama kriteri
                $categoryData  // Oluşturulacak veri
            );
        }

        $this->command->info('✅ ' . count($categories) . ' kategori eklendi!');
    }
}