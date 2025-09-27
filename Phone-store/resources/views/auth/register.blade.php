{{-- resources/views/auth/register.blade.php --}}
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register #07</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #f8f9fa;
        }
        .container {
            width: 800px;
            height: 520px;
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
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn:hover {
            opacity: 0.9;
        }
        .right-box {
            flex: 1;
            background: linear-gradient(45deg, #28a745, #20c997);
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
            color: #28a745;
        }
        .error, .success {
            margin: 10px 0;
            padding: 10px;
            border-radius: 5px;
            font-size: 14px;
        }
        .error { background: #ffe5e5; color: #b30000; }
        .success { background: #e5ffe5; color: #008000; }
    </style>
</head>
<body>
<div class="container">
    {{-- Left Box - Register Form --}}
    <div class="form-box">
        <h2>Đăng kí nè</h2>

        {{-- Hiển thị lỗi --}}
        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Thông báo thành công --}}
        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="input-box">
                <label>Name</label>
                <input type="text" name="name" placeholder="Enter your name" required>
            </div>
            <div class="input-box">
                <label>Email</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="input-box">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
            <div class="input-box">
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation" placeholder="Re-enter your password" required>
            </div>
            <button type="submit" class="btn">O to ke</button>
        </form>
    </div>

    {{-- Right Box - Welcome --}}
    <div class="right-box">
        <h2>Đăng kí đi fen</h2>
        <p>Có acc rồi thì ấn đây nè fen?</p>
        <a href="{{ route('login') }}">
            <button class="btn-outline">Đăng nhập</button>
        </a>
    </div>
</div>
</body>
</html>
