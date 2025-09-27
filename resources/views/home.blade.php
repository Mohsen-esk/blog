<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> وبلاگ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .logout{
            margin-right:0px;
        }
        .navbar-brand {
            font-size: 1.8rem;
        }
        .navbar-nav .nav-link {
            font-size: 1.2rem;
        }
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?ixlib=rb-4.0.3');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            text-align: center;
            margin-bottom: 40px;
        }
        .hero-section h1 {
            font-size: 3.5rem;
            font-weight: bold;
        }
        .hero-section p {
            font-size: 1.5rem;
            margin-bottom: 30px;
        }
        .search-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-top: -50px;
            position: relative;
            z-index: 100;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            font-size: 1.1rem;
        }
        .article-card {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .article-card:hover {
            transform: translateY(-5px);
        }
        .category-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            z-index: 10;
        }
        .article-content {
            padding: 20px;
        }
        .footer {
            background: #343a40;
            color: white;
            text-align: center;
            padding: 20px 0;
            margin-top: 40px;
        }
        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2.5rem;
            }
            .hero-section p {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <!-- هدر -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-journal-bookmark-fill me-2"></i>  وبلاگ
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('home') }}">خانه</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">درباره ما</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}">تماس با ما</a>
                    </li>
                </ul>
                <div class="d-flex">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-light me-2">پنل کاربری</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-light logout">خروج</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light me-2">ورود</a>
                        <a href="{{ route('register') }}" class="btn btn-light">ثبت‌نام</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- بخش هیرو -->
    <div class="hero-section">
        <div class="container">
            <h1>به سایت مقالات خوش آمدید</h1>
            <p>مجموعه‌ای از بهترین مقالات در زمینه‌های مختلف</p>
            <a href="#search" class="btn btn-primary btn-lg">جستجوی مقالات</a>
        </div>
    </div>

    <div class="container">
        <!-- بخش جستجو -->
        <div id="search" class="search-section">
            <form action="{{ route('home') }}" method="GET">
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <input type="text" name="search" class="form-control form-control-lg" 
                               placeholder="جستجوی مقالات..." value="{{ $search }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <select name="category" class="form-select form-select-lg">
                            <option value="">همه دسته‌بندی‌ها</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $categoryFilter == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-1 mb-3">
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="row mt-5">
            <div class="col-lg-12">
                <h2 class="text-center mb-4">مقالات جدید</h2>
                <div class="row">
                    @if($articles->count() > 0)
                        @foreach($articles as $article)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="article-card">
                                <div class="position-relative">
                                    <img src="https://images.unsplash.com/photo-1581091226033-d5c48150dbaa?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                                         class="card-img-top" alt="{{ $article->title }}" style="height: 200px; object-fit: cover;">
                                    <span class="category-badge badge bg-primary">
                                        {{ $article->category->name }}
                                    </span>
                                </div>
                                <div class="article-content">
                                    <h5 class="card-title">{{ Str::limit($article->title, 50) }}</h5>
                                    <p class="card-text">{{ Str::limit(strip_tags($article->content), 100) }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            {{ $article->created_at->format('Y/m/d') }}
                                        </small>
                                        <a href="#" class="btn btn-sm btn-primary">مطالعه بیشتر</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="col-12 text-center py-5">
                            <i class="bi bi-journal-x" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3">مقاله‌ای یافت نشد.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- فوتر -->
    <footer class="footer">
        <div class="container">
            <p>© 2023 سایت مقالات. تمامی حقوق محفوظ است.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>