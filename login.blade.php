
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
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f5f6fa;
        }

        .login-box {
            width: 380px;
            background: white;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .login-box h2 {
            color: #243247;
            text-align: center;
            margin-bottom: 10px;
        }

        .login-box p {
            color: #777;
            text-align: center;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #243247;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
        }

        input:focus {
            outline: none;
            border-color: #e84393;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #e84393;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #d63384;
        }

        .error {
            color: #d63031;
            font-size: 13px;
            margin-top: 6px;
        }

        .success {
            background: #e8f8ee;
            color: #247a43;
            padding: 10px;
            border-radius: 7px;
            margin-bottom: 15px;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h2>INVENTARIS TOKO</h2>

    <p>Sistem Informasi Inventaris Barang pada Toko Pakaian</p>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Email</label>
            <input type="email"
                   name="email"
                   placeholder="Masukkan email"
                   value="{{ old('email') }}"
                   required>

            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password"
                   name="password"
                   placeholder="Masukkan password"
                   required>

            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit">LOGIN</button>

    </form>

</div>

</body>
</html>
