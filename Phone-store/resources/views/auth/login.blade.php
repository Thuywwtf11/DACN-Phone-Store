{{-- resources/views/auth/login.blade.php --}}
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login #07</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #f8f9fa;
            margin: 0;
        }
        .container {
            width: 800px;
            height: 450px;
            display: flex;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            overflow: hidden;
            background: #fff;
        }
        .form-box {
            flex: 1;
            padding: 50px;
        }
        .form-box h2 {
            margin-bottom: 20px;
            font-weight: 600;
        }
        .input-box {
            margin-bottom: 20px;
        }
        .input-box label {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
            color: #555;
        }
        .input-box input {
            width: 100%;
            padding: 12px;
            border-radius: 30px;
            border: 1px solid #ddd;
            outline: none;
            background: #f9f9f9;
        }
        .btn {
            display: inline-block;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 30px;
            background: linear-gradient(45deg, #ff416c, #ff4b2b);
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn:hover {
            opacity: 0.9;
        }
        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            margin-top: 10px;
        }
        .options label {
            color: #ff416c;
            cursor: pointer;
        }
        .right-box {
            flex: 1;
            background: linear-gradient(45deg, #ff416c, #ff4b2b);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 50px;
        }
        .right-box h2 {
            font-size: 28px;
            margin-bottom: 15px;
        }
        .right-box p {
            margin-bottom: 20px;
        }
        .right-box .btn-outline {
            background: transparent;
            border: 2px solid white;
            border-radius: 30px;
            padding: 10px 30px;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }
        .right-box .btn-outline:hover {
            background: white;
            color: #ff416c;
        }

        /* Alert box */
        .alert {
            position: fixed;
            top: -100px;
            right: 20px;
            min-width: 280px;
            padding: 15px 20px;
            border-radius: 8px;
            font-weight: 500;
            color: #fff;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            transition: all 0.5s ease;
            z-index: 9999;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .alert.show { top: 20px; }
        .alert.success { background: #28a745; }
        .alert.error { background: #dc3545; }
        .alert.info { background: #17a2b8; }
        .alert.warning { background: #ffc107; color: #333; }

        .alert button {
            background: transparent;
            border: none;
            color: inherit;
            font-size: 18px;
            cursor: pointer;
            margin-left: 15px;
        }
    </style>
</head>
<body>

{{-- Hiển thị thông báo --}}
@if (session('success'))
    <div class="alert success show">
        {{ session('success') }}
        <button onclick="this.parentElement.remove()">✖</button>
    </div>
@endif
@if (session('error'))
    <div class="alert error show">
        {{ session('error') }}
        <button onclick="this.parentElement.remove()">✖</button>
    </div>
@endif

<div class="container">
    {{-- Left Box - Login Form --}}
    <div class="form-box">
        <h2>Đăng nhập</h2>
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="input-box">
                <label>Email</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="input-box">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
            <button type="submit" class="btn">Đăng nhập</button>
            <div class="options">
                <div>
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Remember Me</label>
                </div>
                <a href="#" style="color:#555;">Forgot Password</a>
            </div>
        </form>
    </div>

    {{-- Right Box - Welcome --}}
    <div class="right-box">
        <h2>Xin chào!</h2>
        <p>Bạn chưa có tài khoản?</p>
        <a href="{{ route('register') }}">
            <button class="btn-outline">Đăng ký</button>
        </a>
    </div>
</div>

<script>
    // Tự ẩn alert sau 3 giây
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(el => {
            el.classList.remove('show');
        });
    }, 3000);
</script>

</body>
</html>
