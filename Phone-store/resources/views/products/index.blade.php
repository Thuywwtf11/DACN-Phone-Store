{{-- resources/views/products/index.blade.php --}}
    <!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Phone Store - Danh sách sản phẩm</title>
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
        .container {
            width: 1200px;
            max-width: 95%;
            margin: 40px auto;
        }
        h2 {
            margin-bottom: 20px;
            color: #ff416c;
            text-align: center;
        }
        .products {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }
        .product {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
            display: flex;
            flex-direction: column;
        }
        .product:hover {
            transform: translateY(-5px);
        }
        .product img {
            width: 100%;
            height: 200px;
            object-fit: contain;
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
        .btn {
            margin-top: auto;
            display: inline-block;
            padding: 8px 15px;
            border: 1px solid #ff4b2b;
            border-radius: 5px;
            color: #ff4b2b;
            text-decoration: none;
            transition: all 0.3s;
        }
        .btn:hover {
            background: #ff4b2b;
            color: white;
        }
        footer {
            margin-top: 40px;
            background: #222;
            color: #aaa;
            text-align: center;
            padding: 20px;
            position: relative;
            bottom: 0;
            left: 0;
            width: 100%;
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

<div class="container">
    <h2>📱 Danh sách sản phẩm</h2>

    <div class="products">
        @forelse($products as $product)
            <div class="product">
                {{-- Ảnh sản phẩm --}}
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                @else
                    <img src="https://via.placeholder.com/250x200?text=No+Image" alt="No Image">
                @endif

                {{-- Tên sản phẩm --}}
                <h3>{{ $product->name }}</h3>

                {{-- Giá --}}
                <div class="price">{{ number_format($product->price, 0, ',', '.') }} đ</div>

                {{-- Dung lượng / thông tin thêm --}}
                @if(!empty($product->capacity))
                    <p>{{ $product->capacity }}</p>
                @endif

                {{-- Nút chi tiết --}}
                <a href="{{ route('products.show', $product->id) }}" class="btn">Xem chi tiết</a>
            </div>
        @empty
            <p class="text-center">⚠️ Chưa có sản phẩm nào!</p>
        @endforelse
    </div>
</div>

<footer>
    <p>&copy; 2025 Phone Store. All rights reserved. | Liên hệ:
        <a href="mailto:support@phonestore.com">support@phonestore.com</a>
    </p>
</footer>

</body>
</html>
