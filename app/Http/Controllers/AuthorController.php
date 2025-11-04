<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

// AuthorController: Yazar CRUD işlemleri
class AuthorController extends Controller
{
    /**
     * Display a listing of the resource.
     * Tüm yazarları listele
     */
    public function index()
    {
        // withCount(): İlişkili kayıt sayısını getir
        // $author->books_count ile erişilebilir
        $authors = Author::withCount('books')
                         ->orderBy('name')
                         ->paginate(15);
        
        return view('authors.index', compact('authors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('authors.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'biography' => 'nullable|string',
            'birth_date' => 'nullable|date|before:today',  // Bugünden önce olmalı
            'country' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:authors,email',  // Geçerli email formatı
        ]);

        $author = Author::create($validated);

        return redirect()->route('authors.index')
                         ->with('success', 'Yazar başarıyla eklendi!');
    }

    /**
     * Display the specified resource.
     * Yazarın detayları ve kitapları
     */
    public function show(Author $author)
    {
        // Yazarın kitaplarını da yükle
        $author->load('books');
        
        return view('authors.show', compact('author'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Author $author)
    {
        return view('authors.edit', compact('author'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Author $author)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'biography' => 'nullable|string',
            'birth_date' => 'nullable|date|before:today',
            'country' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:authors,email,' . $author->id,
        ]);

        $author->update($validated);

        return redirect()->route('authors.show', $author)
                         ->with('success', 'Yazar başarıyla güncellendi!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Author $author)
    {
        // Yazarın kitapları varsa silme (cascade ile otomatik silinir ama kontrol edelim)
        if ($author->books()->count() > 0) {
            return redirect()->route('authors.index')
                             ->with('error', 'Bu yazarın kitapları var, silemezsiniz!');
        }

        $author->delete();

        return redirect()->route('authors.index')
                         ->with('success', 'Yazar başarıyla silindi!');
    }
}