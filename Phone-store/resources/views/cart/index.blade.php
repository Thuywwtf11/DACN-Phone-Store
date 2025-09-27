<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng - Phone Store</title>
    <style>
        body { margin: 0; font-family: 'Poppins', sans-serif; background: #f8f9fa; }
        header { background: linear-gradient(45deg, #ff416c, #ff4b2b); padding: 15px 50px; color: white; display: flex; justify-content: space-between; align-items: center; }
        nav a { color: white; margin-left: 20px; text-decoration: none; font-weight: 500; }
        nav a:hover { text-decoration: underline; }
        .container { width: 1000px; max-width: 95%; margin: 40px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h2 { color: #ff416c; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: center; }
        th { background: #ff416c; color: white; }
        .price { color: #ff4b2b; font-weight: bold; }
        .btn { background: #ff4b2b; border: none; padding: 8px 15px; border-radius: 5px; color: white; cursor: pointer; }
        .btn:hover { background: #ff416c; }
        footer { margin-top: 40px; background: #222; color: #aaa; text-align: center; padding: 20px; }
        footer a { color: #ff416c; text-decoration: none; }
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
    </nav>
</header>

<div class="container">
    <h2>Giỏ hàng của bạn</h2>
    <table>
        <thead>
        <tr>
            <th>Sản phẩm</th>
            <th>Hình ảnh</th>
            <th>Số lượng</th>
            <th>Giá</th>
            <th>Tổng</th>
            <th>Thao tác</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>iPhone 15 Pro Max</td>
            <td><img src="https://cdn.tgdd.vn/Products/Images/42/299250/iphone-15-pro-max-blue-thumbnew-600x600.jpg" width="60"></td>
            <td>1</td>
            <td class="price">34.990.000đ</td>
            <td class="price">34.990.000đ</td>
            <td><button class="btn">Xóa</button></td>
        </tr>
        </tbody>
    </table>
    <div style="text-align:right; margin-top:20px;">
        <button class="btn">Thanh toán</button>
    </div>
</div>

<footer>
    <p>&copy; 2025 Phone Store. All rights reserved. | Liên hệ: <a href="mailto:support@phonestore.com">support@phonestore.com</a></p>
</footer>
</body>
</html>
