{{-- Layout'u extend et (genişlet) --}}
@extends('layouts.app')

{{-- Sayfa başlığını belirle --}}
@section('title', 'Ana Sayfa - Kütüphane Yönetimi')

{{-- İçerik bölümü --}}
@section('content')
    {{-- Hero Section (Karşılama Bölümü) --}}
    <div class="jumbotron bg-light p-5 rounded-3 mb-4">
        <h1 class="display-4">
            <i class="fas fa-book-reader"></i> Kütüphane Yönetim Sistemine Hoş Geldiniz!
        </h1>
        <p class="lead">Kitaplarınızı, yazarlarınızı ve kategorilerinizi kolayca yönetin.</p>
        <hr class="my-4">
        <p>Laravel ile geliştirilmiş modern bir kütüphane yönetim uygulaması.</p>
        <a class="btn btn-primary btn-lg" href="{{ route('books.index') }}" role="button">
            <i class="fas fa-book"></i> Kitapları Görüntüle
        </a>
    </div>

    {{-- İstatistikler (4 kart) --}}
    <div class="row mb-4">
        {{-- $stats: HomeController'dan gelen veri --}}
        <div class="col-md-3">
            <div class="card text-center bg-primary text-white">
                <div class="card-body">
                    <i class="fas fa-book fa-3x mb-3"></i>
                    <h3>{{ $stats['total_books'] }}</h3>
                    <p class="mb-0">Toplam Kitap</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center bg-success text-white">
                <div class="card-body">
                    <i class="fas fa-user-edit fa-3x mb-3"></i>
                    <h3>{{ $stats['total_authors'] }}</h3>
                    <p class="mb-0">Toplam Yazar</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center bg-info text-white">
                <div class="card-body">
                    <i class="fas fa-tags fa-3x mb-3"></i>
                    <h3>{{ $stats['total_categories'] }}</h3>
                    <p class="mb-0">Toplam Kategori</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center bg-warning text-white">
                <div class="card-body">
                    <i class="fas fa-check-circle fa-3x mb-3"></i>
                    <h3>{{ $stats['books_in_stock'] }}</h3>
                    <p class="mb-0">Stokta Kitap</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Son Eklenen Kitaplar --}}
    <h2 class="mb-4">
        <i class="fas fa-clock"></i> Son Eklenen Kitaplar
    </h2>
    <div class="row">
        {{-- @foreach: Döngü (her kitap için) --}}
        @foreach($recentBooks as $book)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    {{-- Kapak resmi varsa göster --}}
                    @if($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}" class="card-img-top" alt="{{ $book->title }}">
                    @else
                        {{-- Varsayılan resim --}}
                        <div class="card-img-top bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="fas fa-book fa-4x"></i>
                        </div>
                    @endif

                    <div class="card-body">
                        <h5 class="card-title">{{ $book->title }}</h5>
                        
                        {{-- $book->author: İlişkili yazar modelini getirir --}}
                        <p class="card-text">
                            <small class="text-muted">
                                <i class="fas fa-user"></i> {{ $book->author->name }}
                            </small>
                        </p>
                        
                        <p class="card-text">
                            <small class="text-muted">
                                <i class="fas fa-tag"></i> {{ $book->category->name }}
                            </small>
                        </p>

                        {{-- $book->short_description: Model'deki accessor --}}
                        <p class="card-text">{{ $book->short_description }}</p>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-success">{{ $book->formatted_price }}</span>
                            <span class="badge bg-info">Stok: {{ $book->stock }}</span>
                        </div>
                    </div>

                    <div class="card-footer">
                        {{-- route('books.show', $book): Parametreli route --}}
                        <a href="{{ route('books.show', $book) }}" class="btn btn-primary btn-sm w-100">
                            <i class="fas fa-eye"></i> Detayları Gör
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Hızlı Erişim Butonları --}}
    <div class="row mt-5">
        <div class="col-md-12">
            <h2 class="mb-4"><i class="fas fa-bolt"></i> Hızlı İşlemler</h2>
        </div>

        <div class="col-md-4 mb-3">
            <a href="{{ route('books.create') }}" class="btn btn-success btn-lg w-100">
                <i class="fas fa-plus-circle"></i> Yeni Kitap Ekle
            </a>
        </div>

        <div class="col-md-4 mb-3">
            <a href="{{ route('authors.create') }}" class="btn btn-info btn-lg w-100">
                <i class="fas fa-user-plus"></i> Yeni Yazar Ekle
            </a>
        </div>

        <div class="col-md-4 mb-3">
            <a href="{{ route('categories.create') }}" class="btn btn-warning btn-lg w-100">
                <i class="fas fa-folder-plus"></i> Yeni Kategori Ekle
            </a>
        </div>
    </div>
@endsection