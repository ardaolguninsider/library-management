<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CategoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Burada uygulamanızın web rotalarını tanımlarsınız.
| RouteServiceProvider tarafından "web" middleware grubuna yüklenir.
*/

/**
 * Ana Sayfa Route'u
 * URL: http://localhost:8000/
 * Method: GET
 */
Route::get('/', [HomeController::class, 'index'])->name('home');

/**
 * Resource Routes: CRUD işlemleri için otomatik route'lar oluşturur
 * 
 * Route::resource() şu route'ları otomatik oluşturur:
 * 
 * GET    /books              -> index()   (Tüm kitapları listele)
 * GET    /books/create       -> create()  (Yeni kitap formu)
 * POST   /books              -> store()   (Yeni kitabı kaydet)
 * GET    /books/{book}       -> show()    (Tek kitap detayı)
 * GET    /books/{book}/edit  -> edit()    (Kitap düzenleme formu)
 * PUT    /books/{book}       -> update()  (Kitabı güncelle)
 * DELETE /books/{book}       -> destroy() (Kitabı sil)
 */

// Kitap route'ları
Route::resource('books', BookController::class);

// Yazar route'ları
Route::resource('authors', AuthorController::class);

// Kategori route'ları
Route::resource('categories', CategoryController::class);

/**
 * Özel Route: Kitap Arama
 * URL: http://localhost:8000/books/search?q=orhan
 */
Route::get('/books/search', [BookController::class, 'search'])->name('books.search');

/**
 * Test Route'u: Route'ların çalıştığını kontrol et
 */
Route::get('/test', function() {
    return "✅ Route'lar çalışıyor!";
});

// Test route'u - Controller'ları JSON olarak test et
Route::get('/test-books', function() {
    $books = App\Models\Book::with(['author', 'category'])
                             ->limit(3)
                             ->get();
    
    return response()->json([
        'success' => true,
        'count' => $books->count(),
        'books' => $books
    ]);
});

Route::get('/test-authors', function() {
    $authors = App\Models\Author::withCount('books')->get();
    
    return response()->json([
        'success' => true,
        'count' => $authors->count(),
        'authors' => $authors
    ]);
});

Route::get('/test-stats', function() {
    return response()->json([
        'total_books' => App\Models\Book::count(),
        'total_authors' => App\Models\Author::count(),
        'total_categories' => App\Models\Category::count(),
        'books_in_stock' => App\Models\Book::where('stock', '>', 0)->count(),
    ]);
});