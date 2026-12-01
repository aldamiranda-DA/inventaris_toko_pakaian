
@extends('layouts.app')

@section('title', 'Data Stok Barang')
@section('heading', 'Data Barang Masuk & Keluar')

@section('content')

<style>
    .stock-page {
        padding: 10px 0;
    }

    .stock-header {
        margin-bottom: 25px;
    }

    .stock-header h2 {
        color: #172b4d;
        font-family: Georgia, serif;
        font-size: 25px;
        margin-bottom: 8px;
    }

    .stock-header p {
        color: #8992a3;
        font-size: 13px;
    }

    .success-message {
        background: #f0faf4;
        color: #27734a;
        padding: 14px 18px;
        border: 1px solid #ccebd9;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .stock-card {
        background: white;
        padding: 25px;
        border-radius: 17px;
        border: 1px solid #f5dce8;
        box-shadow: 0 5px 20px rgba(23, 43, 77, 0.05);
    }

    .stock-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 23px;
    }

    .stock-card-header h3 {
        color: #172b4d;
        font-family: Georgia, serif;
        font-size: 19px;
        margin-bottom: 7px;
    }

    .stock-card-header p {
        color: #9299a8;
        font-size: 12px;
    }

    .btn-add-stock {
        display: inline-block;
        background: #e985ad;
        color: white;
        padding: 12px 19px;
        text-decoration: none;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        transition: 0.2s;
    }

    .btn-add-stock:hover {
        background: #d96f9b;
        transform: translateY(-1px);
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .stock-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .stock-table thead {
        background: #fff0f6;
    }

    .stock-table th {
        padding: 15px 13px;
        text-align: left;
        color: #263956;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .stock-table td {
        padding: 15px 13px;
        color: #58657a;
        font-size: 13px;
        border-bottom: 1px solid #f3edf0;
    }

    .stock-table tbody tr:hover {
        background: #fffafd;
    }

    .transaction-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .badge-in {
        background: #e7f7ed;
        color: #328052;
    }

    .badge-out {
        background: #fff0f2;
        color: #cf5870;
    }

    .quantity-value {
        color: #172b4d;
        font-weight: 700;
    }

    .empty-data {
        padding: 35px 15px !important;
        text-align: center;
        color: #a0a6b2 !important;
    }

    @media (max-width: 600px) {
        .stock-card {
            padding: 17px;
        }

        .stock-card-header {
            align-items: flex-start;
        }

        .btn-add-stock {
            width: 100%;
            text-align: center;
            box-sizing: border-box;
        }
    }
</style>

<div class="stock-page">

    <div class="stock-header">
        <h2>Data Stok Barang 🎀</h2>
        <p>Kelola transaksi barang masuk dan barang keluar pada toko pakaian.</p>
    </div>

    @if(session('success'))
        <div class="success-message">
            ♡ {{ session('success') }}
        </div>
    @endif

    <div class="stock-card">

        <div class="stock-card-header">

            <div>
                <h3>Riwayat Transaksi Stok</h3>
                <p>Daftar seluruh transaksi barang masuk dan keluar.</p>
            </div>

            <a href="{{ route('stock-movements.create') }}" class="btn-add-stock">
                + Tambah Stok
            </a>

        </div>

        <div class="table-wrapper">

            <table class="stock-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Jenis Transaksi</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($stockMovements as $item)
                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong style="color: #263956;">
                                    {{ $item->product->name ?? '-' }}
                                </strong>
                            </td>

                            <td>
                                @if($item->type == 'masuk')
                                    <span class="transaction-badge badge-in">
                                        ↑ Masuk
                                    </span>
                                @else
                                    <span class="transaction-badge badge-out">
                                        ↓ Keluar
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="quantity-value">
                                    {{ $item->quantity }}
                                </span>
                            </td>

                            <td>{{ $item->date }}</td>

                            <td>{{ $item->description ?? '-' }}</td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="empty-data">
                                <div style="font-size: 30px; margin-bottom: 10px;">🎀</div>
                                Belum ada data stok barang.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
