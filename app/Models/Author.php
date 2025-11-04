<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Author modeli - 'authors' tablosunu temsil eder
class Author extends Model
{
    // HasFactory: Test verisi oluşturmak için factory kullanımını sağlar
    use HasFactory;

    // $fillable: Toplu atamaya (mass assignment) izin verilen kolonlar
    // Bu kolonlar form'dan gelen verilerle doldurulabilir
    // Güvenlik için sadece izin verilen alanları belirtiyoruz
    protected $fillable = [
        'name',          // Yazar adı
        'biography',     // Biyografi
        'birth_date',    // Doğum tarihi
        'country',       // Ülke
        'email',         // E-posta
    ];

    // $casts: Veritabanından gelen verilerin otomatik tip dönüşümü
    // Laravel bu kolonları belirtilen tiplere çevirir
    protected $casts = [
        'birth_date' => 'date',  // String'i Carbon tarih nesnesine çevir
    ];

    /**
     * İlişki: Bir yazarın birden fazla kitabı olabilir (One-to-Many)
     * hasMany: "Benim birden fazla ... var" anlamında
     * 
     * Kullanım: $author->books (Bu yazarın tüm kitaplarını getirir)
     */
    public function books()
    {
        // Author has many Books
        // "Bu yazarın birden fazla kitabı vardır"
        return $this->hasMany(Book::class);
        // Book::class = Book modeline referans
        // Laravel otomatik olarak 'author_id' kolonunu kullanır
    }

    /**
     * Accessor: name alanını otomatik büyük harfe çevirir
     * get + KolonAdı + Attribute şeklinde yazılır
     * 
     * Kullanım: $author->name_upper
     */
    public function getNameUpperAttribute()
    {
        return strtoupper($this->name);
    }

    /**
     * Scope: Sadece belirli ülkedeki yazarları getir
     * scope + İsim şeklinde yazılır
     * 
     * Kullanım: Author::fromCountry('Türkiye')->get()
     */
    public function scopeFromCountry($query, $country)
    {
        return $query->where('country', $country);
    }
}