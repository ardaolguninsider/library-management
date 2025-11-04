<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

// Category modeli - 'categories' tablosunu temsil eder
class Category extends Model
{
    use HasFactory;

    // Toplu atamaya izin verilen kolonlar
    protected $fillable = [
        'name',          // Kategori adı
        'slug',          // URL dostu ad
        'description',   // Açıklama
        'is_active',     // Aktif mi?
    ];

    // Tip dönüşümleri
    protected $casts = [
        'is_active' => 'boolean',  // 0/1 değerini true/false'a çevir
    ];

    /**
     * İlişki: Bir kategorinin birden fazla kitabı olabilir
     * 
     * Kullanım: $category->books
     */
    public function books()
    {
        // Category has many Books
        return $this->hasMany(Book::class);
    }

    /**
     * Boot metodu: Model olayları (events)
     * Model kaydedilmeden önce otomatik çalışır
     */
    protected static function boot()
    {
        parent::boot();

        // Kategori oluşturulurken otomatik slug oluştur
        static::creating(function ($category) {
            // Eğer slug boşsa, name'den oluştur
            if (empty($category->slug)) {
                // Str::slug(): "Bilim Kurgu" -> "bilim-kurgu"
                $category->slug = Str::slug($category->name);
            }
        });
    }

    /**
     * Scope: Sadece aktif kategorileri getir
     * 
     * Kullanım: Category::active()->get()
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Accessor: Kategori adını başlık formatında göster
     * 
     * Kullanım: $category->name_title
     */
    public function getNameTitleAttribute()
    {
        // "bilim kurgu" -> "Bilim Kurgu"
        return ucwords($this->name);
    }
}