<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Category;
use Illuminate\Http\Request;

// HomeController: Ana sayfa işlemleri
class HomeController extends Controller
{
    /**
     * Ana sayfa
     */
    public function index()
    {
        // Son eklenen kitaplar
        $recentBooks = Book::with(['author', 'category'])
                           ->orderBy('created_at', 'desc')
                           ->limit(6)
                           ->get();

        // Stokta olan kitaplar
        $availableBooks = Book::inStock()
                              ->with(['author', 'category'])
                              ->limit(6)
                              ->get();

        // İstatistikler
        $stats = [
            'total_books' => Book::count(),
            'total_authors' => Author::count(),
            'total_categories' => Category::count(),
            'books_in_stock' => Book::where('stock', '>', 0)->count(),
        ];

        return view('welcome', compact('recentBooks', 'availableBooks', 'stats'));
    }
}