{{-- resources/views/home.blade.php --}}
    <!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Phone Store - Trang chủ</title>
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
            color: #333;
        }
        header {
            background: linear-gradient(45deg, #ff416c, #ff4b2b);
            padding: 15px 50px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h1 {
            margin: 0;
            font-size: 24px;
        }
        nav {
            display: flex;
            align-items: center;
        }
        nav a {
            color: white;
            margin-left: 20px;
            text-decoration: none;
            font-weight: 500;
        }
        nav a:hover {
            text-decoration: underline;
        }
        nav form {
            margin: 0;
        }
        nav button {
            margin-left: 20px;
            background: #ff4b2b;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }
        .banner {
            background: url("https://cdn.tgdd.vn/Products/Images/42/251192/Slider/vi-vn-samsung-galaxy-s23-ultra-5g-8.jpg") no-repeat center/cover;
            height: 350px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-shadow: 0px 3px 10px rgba(0,0,0,0.6);
            font-size: 36px;
            font-weight: bold;
        }
        .container {
            width: 1200px;
            max-width: 95%;
            margin: 40px auto;
        }
        h2 {
            margin-bottom: 20px;
            color: #ff416c;
        }
        .categories, .products {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }
        .category, .product {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }
        .category:hover, .product:hover {
            transform: translateY(-5px);
        }
        .category img, .product img {
            width: 100%;
            border-radius: 8px;
        }
        .product h3 {
            margin: 10px 0 5px;
            font-size: 18px;
        }
        .product p {
            margin: 5px 0;
            color: #777;
        }
        .price {
            font-size: 16px;
            font-weight: bold;
            color: #ff4b2b;
        }
        footer {
            margin-top: 40px;
            background: #222;
            color: #aaa;
            text-align: center;
            padding: 20px;
        }
        footer a {
            color: #ff416c;
            text-decoration: none;
        }
    </style>
</head>
<body>

<header>
    <h1>📱 Phone Store</h1>
    <nav>
        <a href="{{ route('home') }}">Trang chủ</a>
        <a href="{{ route('products.index') }}">Sản phẩm</a>
        <a href="{{ route('contact') }}">Liên hệ</a>
        <a href="{{ route('cart.index') }}">Giỏ hàng</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Đăng xuất</button>
        </form>
    </nav>
</header>

<div class="banner">
    Chào mừng bạn đến với Phone Store
</div>

<div class="container">
    <h2>Danh mục nổi bật</h2>
    <div class="categories">
        <div class="category">
            <img src="https://cdn.tgdd.vn/Brand/1/logo-iphone-220x48.png" alt="iPhone">
            <h3>iPhone</h3>
        </div>
        <div class="category">
            <img src="https://cdn.tgdd.vn/Brand/1/samsungnew-220x48-1.png" alt="Samsung">
            <h3>Samsung</h3>
        </div>
        <div class="category">
            <img src="https://cdn.tgdd.vn/Brand/1/oppo42-b_5.jpg" alt="Oppo">
            <h3>Oppo</h3>
        </div>
        <div class="category">
            <img src="https://cdn.tgdd.vn/Brand/1/xiaomi-redmi-logo-220x48-5.png" alt="Xiaomi">
            <h3>Xiaomi</h3>
        </div>
    </div>
</div>

<div class="container">
    <h2>Sản phẩm nổi bật</h2>
    <div class="products">
        <div class="product">
            <img src="https://cdn.tgdd.vn/Products/Images/42/299250/iphone-15-pro-max-blue-thumbnew-600x600.jpg" alt="iPhone 15 Pro Max">
            <h3>iPhone 15 Pro Max</h3>
            <p>128GB | 256GB</p>
            <div class="price">34.990.000đ</div>
        </div>
        <div class="product">
            <img src="https://cdn.tgdd.vn/Products/Images/42/306980/samsung-galaxy-z-fold5-256gb-den-600x600.jpg" alt="Samsung Z Fold5">
            <h3>Samsung Galaxy Z Fold5</h3>
            <p>512GB</p>
            <div class="price">41.990.000đ</div>
        </div>
        <div class="product">
            <img src="https://cdn.tgdd.vn/Products/Images/42/306983/oppo-find-n3-flip-den-600x600.jpg" alt="Oppo Find N3 Flip">
            <h3>Oppo Find N3 Flip</h3>
            <p>256GB</p>
            <div class="price">24.990.000đ</div>
        </div>
        <div class="product">
            <img src="https://cdn.tgdd.vn/Products/Images/42/309855/xiaomi-13t-pro-xanh-600x600.jpg" alt="Xiaomi 13T Pro">
            <h3>Xiaomi 13T Pro</h3>
            <p>256GB</p>
            <div class="price">15.990.000đ</div>
        </div>
    </div>
</div>

<footer>
    <p>&copy; 2025 Phone Store. All rights reserved. | Liên hệ:
        <a href="mailto:support@phonestore.com">support@phonestore.com</a>
    </p>
</footer>

</body>
</html>
