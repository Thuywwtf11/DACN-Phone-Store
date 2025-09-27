<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>{{ $product->name }} - Phone Store</title>
    <style>
        body { margin: 0; font-family: 'Poppins', sans-serif; background: #f8f9fa; color: #333; }
        header { background: linear-gradient(45deg, #ff416c, #ff4b2b); padding: 15px 50px; color: white; display: flex; justify-content: space-between; align-items: center; }
        header h1 { margin: 0; font-size: 24px; }
        nav a { color: white; margin-left: 20px; text-decoration: none; font-weight: 500; }
        nav a:hover { text-decoration: underline; }
        .container { width: 1000px; max-width: 95%; margin: 40px auto; }
        .product-detail { display: flex; gap: 40px; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .product-detail img { width: 400px; border-radius: 10px; }
        .info h2 { margin-top: 0; color: #ff416c; }
        .price { font-size: 22px; font-weight: bold; color: #ff4b2b; margin: 15px 0; }
        .btn { display: inline-block; padding: 10px 20px; border-radius: 6px; border: none; cursor: pointer; font-weight: 600; text-decoration: none; }
        .btn-add { background: #ff4b2b; color: white; }
        .btn-back { background: #ccc; color: #333; margin-left: 10px; }
        footer { margin-top: 40px; background: #222; color: #aaa; text-align: center; padding: 20px; }
        footer a { color: #ff416c; text-decoration: none; }
    </style>
</head>
<body>

<header>
    <h1>📱 Phone Store</h1>
    <nav>
        <a href="{{ url('/') }}">Trang chủ</a>
        <a href="{{ route('products.index') }}">Sản phẩm</a>
        <a href="#">Liên hệ</a>
        <a href="#">Giỏ hàng</a>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" style="margin-left:20px; background:#ff4b2b; border:none; padding:8px 15px; border-radius:5px; color:white; cursor:pointer;">
                Đăng xuất
            </button>
        </form>
    </nav>
</header>

<div class="container">
    <div class="product-detail">
        {{-- Hình ảnh --}}
        <div class="image">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
            @else
                <img src="https://via.placeholder.com/400x400?text=No+Image" alt="No Image">
            @endif
        </div>

        {{-- Thông tin sản phẩm --}}
        <div class="info">
            <h2>{{ $product->name }}</h2>
            <div class="price">{{ number_format($product->price, 0, ',', '.') }} đ</div>
            <p>{{ $product->description }}</p>

            <form action="#" method="POST">
                @csrf
                <label for="qty">Số lượng:</label>
                <input type="number" id="qty" name="qty" value="1" min="1" style="width:60px; margin-left:10px;">
                <br><br>
                <button class="btn btn-add">Thêm vào giỏ</button>
                <a href="{{ route('products.index') }}" class="btn btn-back">Quay lại</a>
            </form>
        </div>
    </div>
</div>

<footer>
    <p>&copy; 2025 Phone Store. All rights reserved. | Liên hệ: <a href="mailto:support@phonestore.com">support@phonestore.com</a></p>
</footer>

</body>
</html>
