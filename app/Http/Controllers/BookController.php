<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// BookController: Kitap CRUD işlemlerini yönetir
class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     * Tüm kitapları listeler
     * Route: GET /books
     */
    public function index()
    {
        // with(): Eager Loading - N+1 sorgusunu önler
        // paginate(12): Sayfa başına 12 kayıt göster
        // orderBy: Yeni eklenenler önce gelsin
        $books = Book::with(['author', 'category'])
                     ->orderBy('created_at', 'desc')
                     ->paginate(12);
        
        // view(): Blade dosyasını döndürür
        // compact(): Değişkenleri view'a gönderir
        return view('books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     * Yeni kitap ekleme formu
     * Route: GET /books/create
     */
    public function create()
    {
        // Form için gerekli verileri hazırla
        // all(): Tüm kayıtları getir
        $authors = Author::all();
        $categories = Category::where('is_active', true)->get();
        
        return view('books.create', compact('authors', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     * Yeni kitabı veritabanına kaydet
     * Route: POST /books
     */
    public function store(Request $request)
    {
        // validate(): Form verilerini doğrula
        // Kurallar sağlanmazsa otomatik hata döner
        $validated = $request->validate([
            'title' => 'required|string|max:255',  // Zorunlu, string, max 255 karakter
            'isbn' => 'nullable|string|max:20|unique:books,isbn',  // Opsiyonel, benzersiz
            'author_id' => 'required|exists:authors,id',  // Zorunlu, authors tablosunda var olmalı
            'category_id' => 'required|exists:categories,id',
            'published_date' => 'nullable|date',  // Tarih formatında olmalı
            'pages' => 'nullable|integer|min:1',  // Pozitif tam sayı
            'language' => 'nullable|string|max:50',
            'publisher' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',  // Sayısal, negatif olamaz
            'stock' => 'required|integer|min:0',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',  // Resim, max 2MB
            'is_available' => 'boolean',
        ]);

        // Eğer kapak resmi yüklendiyse
        if ($request->hasFile('cover_image')) {
            // store(): Dosyayı public/storage/covers klasörüne kaydet
            // Otomatik benzersiz isim verir
            $validated['cover_image'] = $request->file('cover_image')
                                                 ->store('covers', 'public');
        }

        // create(): Yeni kayıt oluştur
        $book = Book::create($validated);

        // redirect(): Başka bir sayfaya yönlendir
        // with(): Flash mesaj gönder (bir sonraki sayfada görünür)
        return redirect()->route('books.index')
                         ->with('success', 'Kitap başarıyla eklendi!');
    }

    /**
     * Display the specified resource.
     * Tek bir kitabın detaylarını göster
     * Route: GET /books/{book}
     */
    public function show(Book $book)
    {
        // Route Model Binding: Laravel otomatik olarak Book'u bulur
        // Eğer bulamazsa 404 hatası döner
        
        // load(): İlişkili verileri yükle (lazy loading)
        $book->load(['author', 'category']);
        
        return view('books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     * Kitap düzenleme formu
     * Route: GET /books/{book}/edit
     */
    public function edit(Book $book)
    {
        $authors = Author::all();
        $categories = Category::where('is_active', true)->get();
        
        return view('books.edit', compact('book', 'authors', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     * Kitabı güncelle
     * Route: PUT/PATCH /books/{book}
     */
    public function update(Request $request, Book $book)
    {
        // Validasyon (isbn unique kontrolü mevcut kaydı hariç tutar)
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'isbn' => 'nullable|string|max:20|unique:books,isbn,' . $book->id,  // Kendi kaydını hariç tut
            'author_id' => 'required|exists:authors,id',
            'category_id' => 'required|exists:categories,id',
            'published_date' => 'nullable|date',
            'pages' => 'nullable|integer|min:1',
            'language' => 'nullable|string|max:50',
            'publisher' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_available' => 'boolean',
        ]);

        // Yeni resim yüklendiyse
        if ($request->hasFile('cover_image')) {
            // Eski resmi sil
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            
            // Yeni resmi kaydet
            $validated['cover_image'] = $request->file('cover_image')
                                                 ->store('covers', 'public');
        }

        // update(): Mevcut kaydı güncelle
        $book->update($validated);

        return redirect()->route('books.show', $book)
                         ->with('success', 'Kitap başarıyla güncellendi!');
    }

    /**
     * Remove the specified resource from storage.
     * Kitabı sil (soft delete)
     * Route: DELETE /books/{book}
     */
    public function destroy(Book $book)
    {
        // Kapak resmini sil
        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }

        // delete(): Kaydı sil (SoftDelete kullanıyoruz, deleted_at doldurulur)
        $book->delete();

        return redirect()->route('books.index')
                         ->with('success', 'Kitap başarıyla silindi!');
    }

    /**
     * Arama fonksiyonu
     * Route: GET /books/search
     */
    public function search(Request $request)
    {
        // $request->query('q'): URL'den parametre al (?q=orhan)
        $query = $request->query('q');

        // where(): Koşul ekle
        // orWhere(): VEYA koşulu
        // like '%keyword%': Kelime içeren kayıtları bul
        $books = Book::with(['author', 'category'])
                     ->where('title', 'like', "%{$query}%")
                     ->orWhereHas('author', function($q) use ($query) {
                         // whereHas: İlişkili tabloda arama yap
                         $q->where('name', 'like', "%{$query}%");
                     })
                     ->paginate(12);

        return view('books.index', compact('books', 'query'));
    }
}