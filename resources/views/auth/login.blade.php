
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inventaris Toko Pakaian</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f4f8;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-box {
            background: white;
            width: 100%;
            max-width: 400px;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        h2 {
            text-align: center;
            color: #263653;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            font-size: 14px;
            margin-bottom: 28px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            margin-bottom: 18px;
            outline: none;
        }

        input:focus {
            border-color: #263653;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #263653;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #394d70;
        }

        .error {
            color: #d33;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .footer {
            text-align: center;
            margin-top: 22px;
            color: #999;
            font-size: 12px;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h2>Inventaris Toko Pakaian</h2>

    <p class="subtitle">Silakan login untuk masuk ke sistem</p>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if (session('success'))
        <p style="color:green; margin-bottom:15px;">
            {{ session('success') }}
        </p>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <label>Email</label>
        <input type="email" name="email"
            value="{{ old('email') }}"
            placeholder="Masukkan email"
            required>

        <label>Password</label>
        <input type="password" name="password"
            placeholder="Masukkan password"
            required>

        <button type="submit">Login</button>
    </form>

    <div class="footer">
        Sistem Informasi Inventaris Barang
    </div>

</div>

</body>
</html>
