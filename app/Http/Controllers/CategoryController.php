<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

// CategoryController: Kategori CRUD işlemleri
class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::withCount('books')
                              ->orderBy('name')
                              ->paginate(10);
        
        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        // Slug otomatik oluştur (Model'de boot() metodunda da yapıyoruz ama burada da yapalım)
        $validated['slug'] = Str::slug($validated['name']);

        $category = Category::create($validated);

        return redirect()->route('categories.index')
                         ->with('success', 'Kategori başarıyla eklendi!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        // Kategoriye ait kitapları getir
        $books = $category->books()
                          ->with('author')
                          ->paginate(12);
        
        return view('categories.show', compact('category', 'books'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        // Slug güncelle
        $validated['slug'] = Str::slug($validated['name']);

        $category->update($validated);

        return redirect()->route('categories.show', $category)
                         ->with('success', 'Kategori başarıyla güncellendi!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        // Kategoriye ait kitap varsa silme
        if ($category->books()->count() > 0) {
            return redirect()->route('categories.index')
                             ->with('error', 'Bu kategoriye ait kitaplar var, silemezsiniz!');
        }

        $category->delete();

        return redirect()->route('categories.index')
                         ->with('success', 'Kategori başarıyla silindi!');
    }
}