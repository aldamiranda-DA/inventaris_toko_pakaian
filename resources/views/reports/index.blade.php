
@extends('layouts.app')

@section('title', 'Laporan Stok Barang')
@section('heading', 'Laporan Stok Barang')

@section('content')

<style>
    .report-header {
        margin-bottom: 25px;
    }

    .report-header h2 {
        color: #172b4d;
        font-family: Georgia, serif;
        font-size: 25px;
        margin-bottom: 8px;
    }

    .report-header p {
        color: #8992a3;
        font-size: 13px;
    }

    .report-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .report-card {
        background: white;
        padding: 21px;
        border-radius: 16px;
        border: 1px solid #f5dce8;
        box-shadow: 0 5px 18px rgba(23, 43, 77, 0.05);
        transition: 0.2s;
    }

    .report-card:hover {
        transform: translateY(-3px);
    }

    .report-card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .report-card h3 {
        font-size: 12px;
        color: #8992a3;
        font-weight: 600;
    }

    .report-icon {
        width: 37px;
        height: 37px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff0f6;
        border-radius: 11px;
        font-size: 18px;
    }

    .report-card p {
        font-size: 27px;
        font-weight: 700;
        color: #172b4d;
    }

    .report-card.low-card p {
        color: #d96f9b;
    }

    .report-section {
        background: white;
        padding: 25px;
        border-radius: 17px;
        border: 1px solid #f5dce8;
        box-shadow: 0 5px 20px rgba(23, 43, 77, 0.05);
        margin-bottom: 20px;
    }

    .report-section-header {
        margin-bottom: 22px;
    }

    .report-section-header h3 {
        color: #172b4d;
        font-family: Georgia, serif;
        font-size: 19px;
        margin-bottom: 7px;
    }

    .report-section-header p {
        color: #9299a8;
        font-size: 12px;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .report-table {
        width: 100%;
        min-width: 950px;
        border-collapse: collapse;
    }

    .report-table thead {
        background: #fff0f6;
    }

    .report-table th {
        padding: 14px 12px;
        text-align: left;
        color: #263956;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .report-table td {
        padding: 14px 12px;
        border-bottom: 1px solid #f3edf0;
        color: #58657a;
        font-size: 12px;
    }

    .report-table tbody tr:hover {
        background: #fffafd;
    }

    .product-name {
        color: #263956;
        font-weight: 700;
    }

    .stock-number {
        color: #172b4d;
        font-weight: 700;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-low {
        background: #fff0f2;
        color: #cf5870;
    }

    .status-available {
        background: #e7f7ed;
        color: #328052;
    }

    .empty-data {
        text-align: center;
        padding: 35px !important;
        color: #a0a6b2 !important;
    }

    @media (max-width: 600px) {
        .report-section {
            padding: 17px;
        }

        .report-cards {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .report-card {
            padding: 15px;
        }

        .report-card p {
            font-size: 23px;
        }
    }
</style>

<div class="report-header">
    <h2>Laporan Inventaris Barang 🎀</h2>
    <p>Ringkasan dan informasi persediaan barang toko pakaian.</p>
</div>

<div class="report-cards">

    <div class="report-card">
        <div class="report-card-top">
            <h3>Total Jenis Barang</h3>
            <div class="report-icon">👕</div>
        </div>
        <p>{{ $totalBarang }}</p>
    </div>

    <div class="report-card">
        <div class="report-card-top">
            <h3>Total Stok Barang</h3>
            <div class="report-icon">📦</div>
        </div>
        <p>{{ $totalStok }}</p>
    </div>

    <div class="report-card">
        <div class="report-card-top">
            <h3>Total Kategori</h3>
            <div class="report-icon">🗂️</div>
        </div>
        <p>{{ $totalKategori }}</p>
    </div>

    <div class="report-card">
        <div class="report-card-top">
            <h3>Total Lokasi</h3>
            <div class="report-icon">📍</div>
        </div>
        <p>{{ $totalLokasi }}</p>
    </div>

    <div class="report-card low-card">
        <div class="report-card-top">
            <h3>Stok Menipis (≤ 5)</h3>
            <div class="report-icon">⚠️</div>
        </div>
        <p>{{ $stokMenipis }}</p>
    </div>

    <div class="report-card">
        <div class="report-card-top">
            <h3>Barang Masuk</h3>
            <div class="report-icon">📥</div>
        </div>
        <p>{{ $totalBarangMasuk }}</p>
    </div>

    <div class="report-card">
        <div class="report-card-top">
            <h3>Barang Keluar</h3>
            <div class="report-icon">📤</div>
        </div>
        <p>{{ $totalBarangKeluar }}</p>
    </div>

</div>

<div class="report-section">

    <div class="report-section-header">
        <h3>Detail Laporan Stok Barang</h3>
        <p>Informasi lengkap persediaan barang berdasarkan kategori dan lokasi penyimpanan.</p>
    </div>

    <div class="table-wrapper">

        <table class="report-table">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Ukuran</th>
                    <th>Warna</th>
                    <th>Stok</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($products as $product)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $product->code }}</td>

                        <td>
                            <span class="product-name">
                                {{ $product->name }}
                            </span>
                        </td>

                        <td>{{ $product->category->name ?? '-' }}</td>

                        <td>{{ $product->location->name ?? '-' }}</td>

                        <td>{{ $product->size ?? '-' }}</td>

                        <td>{{ $product->color ?? '-' }}</td>

                        <td>
                            <span class="stock-number">
                                {{ $product->stock }}
                            </span>
                        </td>

                        <td>
                            @if ($product->stock <= 5)
                                <span class="status-badge status-low">
                                    Stok Menipis
                                </span>
                            @else
                                <span class="status-badge status-available">
                                    Tersedia
                                </span>
                            @endif
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="9" class="empty-data">
                            🎀 Belum ada data barang.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
