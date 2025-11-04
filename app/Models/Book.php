<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

// Book modeli - 'books' tablosunu temsil eder
class Book extends Model
{
    use HasFactory;
    
    // SoftDeletes: Kayıtları kalıcı silmek yerine 'deleted_at' kolonunu doldurur
    // Böylece silinen kayıtlar geri getirilebilir
    use SoftDeletes;

    // Toplu atamaya izin verilen kolonlar
    protected $fillable = [
        'title',           // Kitap başlığı
        'isbn',            // ISBN numarası
        'author_id',       // Yazar ID
        'category_id',     // Kategori ID
        'published_date',  // Yayın tarihi
        'pages',           // Sayfa sayısı
        'language',        // Dil
        'publisher',       // Yayınevi
        'description',     // Açıklama
        'price',           // Fiyat
        'stock',           // Stok
        'cover_image',     // Kapak resmi
        'is_available',    // Mevcut mu?
    ];

    // Tip dönüşümleri
    protected $casts = [
        'published_date' => 'date',      // Tarih nesnesine çevir
        'price' => 'decimal:2',          // Ondalık sayıya çevir (örn: 99.99)
        'is_available' => 'boolean',     // Boolean'a çevir
        'deleted_at' => 'datetime',      // Soft delete tarihi
    ];

    /**
     * İlişki: Bir kitap bir yazara aittir (Many-to-One, Inverse of One-to-Many)
     * belongsTo: "Ben ... ait bir şeyim" anlamında
     * 
     * Kullanım: $book->author (Bu kitabın yazarını getirir)
     */
    public function author()
    {
        // Book belongs to Author
        // "Bu kitap bir yazara aittir"
        return $this->belongsTo(Author::class);
        // Laravel otomatik olarak 'author_id' kolonunu kullanır
    }

    /**
     * İlişki: Bir kitap bir kategoriye aittir
     * 
     * Kullanım: $book->category
     */
    public function category()
    {
        // Book belongs to Category
        return $this->belongsTo(Category::class);
    }

    /**
     * Scope: Sadece stokta olan kitapları getir
     * 
     * Kullanım: Book::inStock()->get()
     */
    public function scopeInStock($query)
    {
        // stock > 0 ve is_available = true olanları getir
        return $query->where('stock', '>', 0)
                     ->where('is_available', true);
    }

    /**
     * Scope: Belirli bir yazara ait kitapları getir
     * 
     * Kullanım: Book::byAuthor(1)->get()
     */
    public function scopeByAuthor($query, $authorId)
    {
        return $query->where('author_id', $authorId);
    }

    /**
     * Scope: Belirli bir kategoriye ait kitapları getir
     * 
     * Kullanım: Book::byCategory(2)->get()
     */
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Accessor: Kitabın kısa açıklamasını döndür (ilk 100 karakter)
     * 
     * Kullanım: $book->short_description
     */
    public function getShortDescriptionAttribute()
    {
        // Eğer description boşsa "Açıklama yok" döndür
        if (empty($this->description)) {
            return 'Açıklama yok';
        }
        
        // İlk 100 karakteri al ve sonuna ... ekle
        return substr($this->description, 0, 100) . '...';
    }

    /**
     * Accessor: Fiyatı para birimi ile göster
     * 
     * Kullanım: $book->formatted_price
     */
    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 2) . ' ₺';
    }

    /**
     * Accessor: Stok durumu mesajı
     * 
     * Kullanım: $book->stock_status
     */
    public function getStockStatusAttribute()
    {
        if ($this->stock == 0) {
            return 'Tükendi';
        } elseif ($this->stock < 5) {
            return 'Son ' . $this->stock . ' adet';
        } else {
            return 'Stokta var';
        }
    }

    /**
     * Mutator: Başlık her zaman büyük harfle başlasın
     * set + KolonAdı + Attribute şeklinde yazılır
     * 
     * Kayıt esnasında otomatik çalışır
     */
    public function setTitleAttribute($value)
    {
        // "php programlama" -> "Php Programlama"
        $this->attributes['title'] = ucfirst($value);
    }
}