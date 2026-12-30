<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ركن الجوال') | ركن الجوال</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container py-2 flex-wrap gap-2">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">ركن الجوال</a>
            <div class="navbar-nav flex-row flex-wrap gap-3">
                <a @class(['nav-link', 'active' => request()->routeIs('home')]) href="{{ route('home') }}">الرئيسية</a>
                <a @class(['nav-link', 'active' => request()->routeIs('about')]) href="{{ route('about') }}">من نحن</a>
                <a @class(['nav-link', 'active' => request()->routeIs('products.*')]) href="{{ route('products.index') }}">المنتجات</a>
                <a @class(['nav-link', 'active' => request()->routeIs('services')]) href="{{ route('services') }}">خدماتنا</a>
                <a @class(['nav-link', 'active' => request()->routeIs('contact')]) href="{{ route('contact') }}">تواصل معنا</a>
            </div>
        </div>
    </nav>

    <main class="container py-5 flex-grow-1">
        @yield('content')
    </main>

    <footer class="bg-dark text-white text-center py-3">
        جميع الحقوق محفوظة لمتجر ركن الجوال &copy; {{ date('Y') }}
    </footer>
</body>
</html>
