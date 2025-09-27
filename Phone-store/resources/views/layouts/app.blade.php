<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Phone Store')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
{{-- Header --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/home') }}">📱 Phone Store</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a href="{{ route('products.index') }}" class="nav-link">Sản phẩm</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Giỏ hàng</a></li>
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button class="btn btn-sm btn-danger">Đăng xuất</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- Nội dung --}}
<div class="container mt-4">
    @yield('content')
</div>

{{-- Footer --}}
<footer class="bg-dark text-light text-center py-3 mt-4">
    <p>&copy; 2025 Phone Store</p>
</footer>
</body>
</html>
