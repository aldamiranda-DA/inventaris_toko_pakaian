
@extends('layouts.app')

@section('title', 'Dashboard Inventaris')
@section('heading', 'Dashboard')

@section('content')

<style>
    .dash-welcome {
        position: relative;
        overflow: hidden;
        background: linear-gradient(120deg, #172b4d, #30496d);
        padding: 30px;
        border-radius: 18px;
        margin-bottom: 25px;
        color: white;
        box-shadow: 0 8px 22px rgba(23, 43, 77, .12);
    }

    .dash-welcome h2 {
        font-family: 'Playfair Display', serif;
        font-size: 27px;
        margin-bottom: 9px;
        color: white;
    }

    .dash-welcome p {
        color: #f5dce7;
        font-size: 14px;
        line-height: 1.7;
        max-width: 600px;
    }

    .welcome-decoration {
        position: absolute;
        right: 35px;
        top: 10px;
        font-size: 85px;
        opacity: .16;
    }

    .dash-label {
        color: #172b4d;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 27px;
    }

    .dashboard-card {
        background: #fff;
        padding: 21px;
        border: 1px solid #f3e3eb;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(23, 43, 77, .045);
        transition: .2s ease;
    }

    .dashboard-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(23, 43, 77, .08);
    }

    .card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 17px;
    }

    .card-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #fff0f6;
        color: #d66d98;
        font-size: 21px;
    }

    .card-number {
        font-size: 29px;
        font-weight: 700;
        color: #172b4d;
    }

    .card-title {
        font-size: 13px;
        color: #89909d;
        margin-bottom: 5px;
    }

    .card-note {
        font-size: 11px;
        color: #d17a9e;
    }

    .dashboard-bottom {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 18px;
    }

    .info-card {
        background: white;
        padding: 23px;
        border-radius: 15px;
        border: 1px solid #f3e3eb;
        box-shadow: 0 4px 15px rgba(23, 43, 77, .04);
    }

    .info-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 13px;
    }

    .info-heading span {
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff0f6;
        border-radius: 10px;
        color: #d66d98;
    }

    .info-heading h3 {
        color: #172b4d;
        font-size: 16px;
    }

    .info-card p {
        color: #777f8e;
        font-size: 13px;
        line-height: 1.9;
    }

    .info-highlight {
        color: #d16f98;
        font-weight: 600;
    }

    @media(max-width: 950px) {
        .dashboard-cards {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 600px) {
        .dashboard-cards,
        .dashboard-bottom {
            grid-template-columns: 1fr;
        }

        .dash-welcome {
            padding: 23px;
        }

        .dash-welcome h2 {
            font-size: 22px;
        }

        .welcome-decoration {
            right: 15px;
            font-size: 60px;
        }
    }
</style>

<div class="dash-welcome">
    <div class="welcome-decoration">🎀</div>

    <h2>Selamat Datang di Sistem Inventaris</h2>

    <p>
        Sistem Informasi Inventaris Barang pada Toko Pakaian.
        Kelola data barang, pantau persediaan, dan catat setiap
        aktivitas stok dengan lebih mudah dan teratur.
    </p>
</div>

<h3 class="dash-label">Ringkasan Inventaris</h3>

<div class="dashboard-cards">

    <div class="dashboard-card">
        <div class="card-top">
            <div class="card-icon">♧</div>
            <span class="card-note">Data inventaris</span>
        </div>

        <div class="card-title">Total Barang</div>
        <div class="card-number">
            {{ \App\Models\Product::count() }}
        </div>
    </div>

    <div class="dashboard-card">
        <div class="card-top">
            <div class="card-icon">♡</div>
            <span class="card-note">Jenis barang</span>
        </div>

        <div class="card-title">Total Kategori</div>
        <div class="card-number">
            {{ \App\Models\Category::count() }}
        </div>
    </div>

    <div class="dashboard-card">
        <div class="card-top">
            <div class="card-icon">⌂</div>
            <span class="card-note">Penyimpanan</span>
        </div>

        <div class="card-title">Total Lokasi</div>
        <div class="card-number">
            {{ \App\Models\Location::count() }}
        </div>
    </div>

    <div class="dashboard-card">
        <div class="card-top">
            <div class="card-icon">↗</div>
            <span class="card-note">Aktivitas stok</span>
        </div>

        <div class="card-title">Total Transaksi</div>
        <div class="card-number">
            {{ \App\Models\StockMovement::count() }}
        </div>
    </div>

</div>

<div class="dashboard-bottom">

    <div class="info-card">
        <div class="info-heading">
            <span>♡</span>
            <h3>Informasi Sistem</h3>
        </div>

        <p>
            Sistem Informasi Inventaris Barang pada Toko Pakaian
            Berbasis Web merupakan aplikasi untuk membantu pengelolaan
            <span class="info-highlight">
                data barang, kategori, lokasi penyimpanan,
                barang masuk, barang keluar, dan laporan stok barang.
            </span>
            Seluruh data dikelola secara terstruktur agar lebih mudah dipantau.
        </p>
    </div>

    <div class="info-card">
        <div class="info-heading">
            <span>♧</span>
            <h3>Informasi Stok</h3>
        </div>

        <p>
            Stok barang akan bertambah melalui pencatatan
            <span class="info-highlight">barang masuk</span>
            dan berkurang melalui pencatatan
            <span class="info-highlight">barang keluar.</span>
            Pastikan setiap transaksi dicatat agar jumlah persediaan
            tetap sesuai dengan data sistem.
        </p>
    </div>

</div>

@endsection
