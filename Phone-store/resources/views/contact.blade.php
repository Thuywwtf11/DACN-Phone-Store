<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Liên hệ - Phone Store</title>
    <style>
        body { margin: 0; font-family: 'Poppins', sans-serif; background: #f8f9fa; }
        header { background: linear-gradient(45deg, #ff416c, #ff4b2b); padding: 15px 50px; color: white; display: flex; justify-content: space-between; align-items: center; }
        nav a { color: white; margin-left: 20px; text-decoration: none; font-weight: 500; }
        nav a:hover { text-decoration: underline; }
        .container { width: 800px; max-width: 95%; margin: 40px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h2 { color: #ff416c; margin-bottom: 20px; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input, textarea { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; }
        button { margin-top: 20px; background: #ff4b2b; border: none; padding: 10px 20px; border-radius: 5px; color: white; cursor: pointer; }
        button:hover { background: #ff416c; }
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
    <h2>Liên hệ với chúng tôi</h2>
    <form>
        <label for="name">Họ và tên</label>
        <input type="text" id="name" placeholder="Nhập họ tên...">

        <label for="email">Email</label>
        <input type="email" id="email" placeholder="Nhập email...">

        <label for="message">Nội dung</label>
        <textarea id="message" rows="5" placeholder="Viết lời nhắn..."></textarea>

        <button type="submit">Gửi liên hệ</button>
    </form>
</div>

<footer>
    <p>&copy; 2025 Phone Store. All rights reserved. | Liên hệ: <a href="mailto:support@phonestore.com">support@phonestore.com</a></p>
</footer>
</body>
</html>
