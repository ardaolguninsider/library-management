@extends('layouts.app')

@section('title', 'Kitaplar')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-book"></i> Kitaplar</h1>
        <a href="{{ route('books.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Yeni Kitap Ekle
        </a>
    </div>

    {{-- Arama formu --}}
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('books.search') }}" method="GET" class="row g-3">
                <div class="col-md-10">
                    <input type="text" name="q" class="form-control" placeholder="Kitap veya yazar ara..." value="{{ request('q') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Ara
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Kitaplar listesi --}}
    <div class="row">
        {{-- @forelse: Döngü + boş kontrol (veri yoksa @empty çalışır) --}}
        @forelse($books as $book)
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    @if($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}" class="card-img-top" alt="{{ $book->title }}" style="height: 300px; object-fit: cover;">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 300px;">
                            <i class="fas fa-book fa-4x"></i>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $book->title }}</h5>
                        <p class="card-text text-muted">
                            <i class="fas fa-user"></i> {{ $book->author->name }}<br>
                            <i class="fas fa-tag"></i> {{ $book->category->name }}
                        </p>
                        
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="badge bg-success">{{ $book->formatted_price }}</span>
                                
                                {{-- Stok durumuna göre renk --}}
                                @if($book->stock > 0)
                                    <span class="badge bg-info">Stok: {{ $book->stock }}</span>
                                @else
                                    <span class="badge bg-danger">Tükendi</span>
                                @endif
                            </div>

                            <a href="{{ route('books.show', $book) }}" class="btn btn-primary btn-sm w-100">
                                <i class="fas fa-eye"></i> Detay
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            {{-- Eğer hiç kitap yoksa --}}
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Henüz kitap eklenmemiş.
                </div>
            </div>
        @endforelse
    </div>

    {{-- Sayfalama (Pagination) --}}
    {{-- $books->links(): Laravel'in otomatik pagination'ı --}}
    <div class="d-flex justify-content-center">
        {{ $books->links() }}
    </div>
@endsection