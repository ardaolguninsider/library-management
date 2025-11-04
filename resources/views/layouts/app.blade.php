<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- title: Sayfa başlığı, varsayılan "Kütüphane Yönetimi" --}}
    <title>@yield('title', 'Kütüphane Yönetimi')</title>
    
    {{-- CDN üzerinden Bootstrap CSS (hazır stil framework'ü) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- Font Awesome: Icon kütüphanesi --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    {{-- Özel CSS dosyamız (opsiyonel) --}}
    <style>
        /* Navbar'a özel stil */
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        
        /* Card'lara hover efekti */
        .card:hover {
            transform: translateY(-5px);
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        
        /* Footer sayfanın altında sabit kalsın */
        html, body {
            height: 100%;
        }
        
        #app {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        main {
            flex: 1;
        }
        
        /* Flash mesajlar için animasyon */
        .alert {
            animation: slideDown 0.5s ease;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
    
    {{-- @stack: Alt sayfalardan CSS eklemek için --}}
    @stack('styles')
</head>
<body>
    <div id="app">
        {{-- Navbar (Üst Menü) --}}
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container">
                {{-- Logo/Başlık --}}
                <a class="navbar-brand" href="{{ route('home') }}">
                    <i class="fas fa-book"></i> Kütüphane Yönetimi
                </a>
                
                {{-- Mobil menü butonu --}}
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                {{-- Menü linkleri --}}
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        {{-- route('home'): route() fonksiyonu URL oluşturur --}}
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">
                                <i class="fas fa-home"></i> Ana Sayfa
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('books.index') }}">
                                <i class="fas fa-book"></i> Kitaplar
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('authors.index') }}">
                                <i class="fas fa-user-edit"></i> Yazarlar
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('categories.index') }}">
                                <i class="fas fa-tags"></i> Kategoriler
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        {{-- Ana içerik alanı --}}
        <main class="py-4">
            <div class="container">
                {{-- Flash mesajları göster --}}
                {{-- session('success'): Controller'dan gönderilen mesaj --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                        {{-- Kapatma butonu --}}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- @yield: Alt sayfalardan içerik gelecek yer --}}
                @yield('content')
            </div>
        </main>

        {{-- Footer (Alt kısım) --}}
        <footer class="bg-dark text-white py-4 mt-5">
            <div class="container text-center">
                <p class="mb-0">
                    &copy; {{ date('Y') }} Kütüphane Yönetimi Sistemi | 
                    Laravel {{ app()->version() }}
                </p>
                <p class="mb-0">
                    <small>İlk Laravel Projem 📚</small>
                </p>
            </div>
        </footer>
    </div>

    {{-- Bootstrap JavaScript (dropdown, modal vb. için gerekli) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    {{-- @stack: Alt sayfalardan JavaScript eklemek için --}}
    @stack('scripts')
</body>
</html>