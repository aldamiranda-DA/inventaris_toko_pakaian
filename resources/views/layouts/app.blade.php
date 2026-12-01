<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inventaris Toko Pakaian')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy: #172b4d;
            --pink: #e985ad;
            --pink-dark: #d96898;
            --pink-light: #fff0f6;
            --background: #fbf7fa;
            --text: #293750;
            --muted: #9299a9;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--background);
            color: var(--text);
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(160deg, #172b4d, #263f67);
            color: white;
            padding: 25px 17px;
            overflow-y: auto;
            z-index: 20;
            box-shadow: 5px 0 25px rgba(23,43,77,.10);
        }

        .brand {
            text-align: center;
            padding: 10px 5px 30px;
            border-bottom: 1px solid rgba(255,255,255,.12);
            margin-bottom: 25px;
        }

        .brand-bow {
            font-size: 39px;
            color: #f3a7c5;
        }

        .brand h2 {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            margin-top: 7px;
        }

        .brand h2 span {
            color: #f3a7c5;
        }

        .brand small {
            display: block;
            color: #c7d0df;
            font-size: 10px;
            letter-spacing: 2px;
            margin-top: 9px;
        }

        .menu-title {
            font-size: 10px;
            color: #aebbd0;
            letter-spacing: 2px;
            padding: 10px 13px;
            margin-bottom: 8px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 12px;
            color: #e3e9f2;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: .3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            color: white;
            background: linear-gradient(100deg, #df76a1, #f1a3c2);
            box-shadow: 0 6px 17px rgba(233,133,173,.25);
        }

        .menu-icon {
            width: 23px;
            text-align: center;
            font-size: 18px;
            color: #f3a7c5;
        }

        .sidebar a:hover .menu-icon,
        .sidebar a.active .menu-icon {
            color: white;
        }

        .sidebar-note {
            margin-top: 45px;
            padding: 20px 12px;
            text-align: center;
            border: 1px solid rgba(255,255,255,.15);
            background: rgba(255,255,255,.06);
            border-radius: 15px;
        }

        .sidebar-note .bow {
            font-size: 25px;
            color: #f3a7c5;
        }

        .sidebar-note p {
            color: #e3e9f2;
            font-size: 11px;
            line-height: 1.8;
            margin-top: 7px;
        }

        /* MAIN */
        .main {
            position: relative;
            z-index: 1;
            margin-left: 260px;
            min-height: 100vh;
            padding: 27px 32px;
        }

        /* TOPBAR */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 20px 25px;
            margin-bottom: 25px;
            background: white;
            border: 1px solid #f5e4ec;
            border-radius: 17px;
            box-shadow: 0 5px 22px rgba(40,45,70,.045);
        }

        .topbar h2 {
            font-family: 'Playfair Display', serif;
            color: var(--navy);
            font-size: 23px;
        }

        .user-info {
            margin-top: 6px;
            color: var(--muted);
            font-size: 12px;
        }

        .user-info strong {
            color: var(--pink-dark);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .fashion-decoration {
            width: 55px;
            height: 55px;
            border-radius: 16px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: var(--pink-light);
            color: var(--pink-dark);
            font-size: 30px;
        }

        .logout-button {
            padding: 11px 21px;
            background: linear-gradient(100deg, #dc709c, #ee9cba);
            border: none;
            border-radius: 10px;
            color: white;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        /* CONTENT */
        .content {
            position: relative;
            z-index: 2;
            min-height: 420px;
            padding: 27px;
            background: white;
            border: 1px solid #f5e6ed;
            border-radius: 18px;
            box-shadow: 0 5px 22px rgba(40,45,70,.045);
        }

        .content a,
        .content button {
            position: relative;
            z-index: 3;
            pointer-events: auto;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            padding: 25px 10px;
            color: #a1a2ad;
            font-size: 11px;
        }

        .footer span {
            color: var(--pink);
        }

        /* RESPONSIVE */
        @media(max-width: 850px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
                padding: 18px;
            }
        }

        @media(max-width: 600px) {
            .sidebar {
                width: 72px;
                padding: 20px 8px;
            }

            .brand h2,
            .brand small,
            .menu-title,
            .menu-text,
            .sidebar-note {
                display: none;
            }

            .brand {
                padding-bottom: 20px;
            }

            .brand-bow {
                font-size: 30px;
            }

            .sidebar a {
                justify-content: center;
                padding: 14px 5px;
            }

            .main {
                margin-left: 72px;
                padding: 12px;
            }

            .topbar {
                padding: 15px;
                align-items: flex-start;
            }

            .topbar h2 {
                font-size: 17px;
            }

            .fashion-decoration {
                display: none;
            }

            .content {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <div class="brand">
        <div class="brand-bow">🎀</div>
        <h2>Inventaris Toko<br><span>Pakaian</span></h2>
        <small>FASHION INVENTORY</small>
    </div>

    <div class="menu-title">MENU UTAMA</div>

    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <span class="menu-icon">⌂</span>
        <span class="menu-text">Dashboard</span>
    </a>

    <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
        <span class="menu-icon">♧</span>
        <span class="menu-text">Data Barang</span>
    </a>

    <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
        <span class="menu-icon">◇</span>
        <span class="menu-text">Kategori</span>
    </a>

    <a href="{{ route('locations.index') }}" class="{{ request()->routeIs('locations.*') ? 'active' : '' }}">
        <span class="menu-icon">⌖</span>
        <span class="menu-text">Lokasi Penyimpanan</span>
    </a>

    <a href="{{ route('stock-movements.index') }}" class="{{ request()->routeIs('stock-movements.*') ? 'active' : '' }}">
        <span class="menu-icon">⇄</span>
        <span class="menu-text">Barang Masuk & Keluar</span>
    </a>

    <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
        <span class="menu-icon">▤</span>
        <span class="menu-text">Laporan Stok Barang</span>
    </a>

    <div class="sidebar-note">
        <div class="bow">♡</div>
        <p>Kelola Stok dengan Mudah<br>Toko Pakaian Lebih Teratur</p>
    </div>
</div>

<div class="main">

    <div class="topbar">
        <div>
            <h2>@yield('heading', 'Dashboard')</h2>
            <div class="user-info">
                Selamat datang di Sistem Informasi Inventaris Toko Pakaian
                · <strong>{{ ucfirst(Auth::user()->role ?? 'Pengguna') }}</strong>
            </div>
        </div>

        <div class="topbar-right">
            <div class="fashion-decoration">♧</div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">Logout</button>
            </form>
        </div>
    </div>

    <div class="content">
        @yield('content')
    </div>

    <div class="footer">
        © 2026 Sistem Informasi Inventaris Barang
        <span>♡</span> Toko Pakaian
    </div>

</div>

</body>
</html>
