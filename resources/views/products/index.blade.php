
@extends('layouts.app')

@section('title', 'Data Barang')
@section('heading', 'Data Barang')

@section('content')

<style>
    .product-header {
        background: linear-gradient(120deg, #172b4d, #30496d);
        padding: 25px;
        border-radius: 16px;
        color: white;
        margin-bottom: 22px;
        position: relative;
        overflow: hidden;
    }

    .product-header h2 {
        font-family: 'Playfair Display', serif;
        font-size: 24px;
        margin-bottom: 7px;
        color: white;
    }

    .product-header p {
        color: #f5dce7;
        font-size: 13px;
    }

    .product-header .decoration {
        position: absolute;
        right: 25px;
        top: 5px;
        font-size: 65px;
        opacity: .17;
    }

    .product-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }

    .product-count {
        color: #172b4d;
        font-size: 14px;
        font-weight: 600;
    }

    .btn-add {
        display: inline-block;
        background: #d979a0;
        color: white;
        padding: 11px 18px;
        text-decoration: none;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    .btn-add:hover {
        background: #c7658d;
        color: white;
    }

    .table-card {
        background: white;
        padding: 18px;
        border-radius: 15px;
        border: 1px solid #f3e3eb;
        box-shadow: 0 4px 15px rgba(23, 43, 77, .04);
    }

    .table-wrapper {
        overflow-x: auto;
        border-radius: 10px;
    }

    .product-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
        background: white;
    }

    .product-table th {
        background: #172b4d;
        color: white;
        padding: 14px 12px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .product-table td {
        padding: 13px 12px;
        border-bottom: 1px solid #f1e8ed;
        color: #596273;
        font-size: 12px;
        white-space: nowrap;
    }

    .product-table tbody tr:hover {
        background: #fff8fb;
    }

    .product-code {
        color: #c66d92;
        font-weight: 700;
    }

    .product-name {
        color: #172b4d;
        font-weight: 600;
    }

    .stock-badge {
        display: inline-block;
        background: #fff0f6;
        color: #c7658d;
        padding: 5px 10px;
        border-radius: 20px;
        font-weight: 700;
    }

    .btn-edit {
        display: inline-block;
        background: #f4e5c8;
        color: #8b672c;
        padding: 7px 11px;
        text-decoration: none;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        border: none;
        cursor: pointer;
    }

    .btn-delete {
        background: #f9e1e7;
        color: #bd526d;
        padding: 7px 11px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 11px;
        font-weight: 600;
    }

    .btn-delete:hover {
        background: #f2ccd7;
    }

    .btn-edit:hover {
        background: #eddbb8;
    }

    .success {
        background: #e8f5ed;
        color: #28764b;
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 15px;
        font-size: 13px;
    }

    .error {
        background: #fff0f1;
        color: #bd526d;
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 15px;
        font-size: 13px;
    }

    .empty-data {
        text-align: center;
        padding: 30px !important;
        color: #999 !important;
    }

    @media(max-width: 600px) {
        .product-header {
            padding: 22px;
        }

        .product-header h2 {
            font-size: 20px;
        }

        .product-toolbar {
            align-items: flex-start;
        }
    }
</style>

<div class="product-header">
    <div class="decoration">🎀</div>
    <h2>Daftar Barang Toko Pakaian</h2>
    <p>Kelola dan pantau seluruh data inventaris barang toko dengan mudah.</p>
</div>

@if(session('success'))
    <div class="success">
        ✓ {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="error">
        ! {{ session('error') }}
    </div>
@endif

<div class="product-toolbar">
    <div class="product-count">
        ♡ Data Barang Inventaris
    </div>

    <a href="{{ route('products.create') }}" class="btn-add">
        + Tambah Barang
    </a>
</div>

<div class="table-card">

    <div class="table-wrapper">
        <table class="product-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Ukuran</th>
                    <th>Warna</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td class="product-code">
                            {{ $product->code }}
                        </td>

                        <td class="product-name">
                            {{ $product->name }}
                        </td>

                        <td>
                            {{ $product->category->name ?? '-' }}
                        </td>

                        <td>
                            {{ $product->location->name ?? '-' }}
                        </td>

                        <td>{{ $product->size ?? '-' }}</td>

                        <td>{{ $product->color ?? '-' }}</td>

                        <td>
                            Rp {{ number_format($product->purchase_price, 0, ',', '.') }}
                        </td>

                        <td>
                            Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                        </td>

                        <td>
                            <span class="stock-badge">
                                {{ $product->stock }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('products.edit', $product->id) }}"
                               class="btn-edit">
                                Edit
                            </a>

                            <form action="{{ route('products.destroy', $product->id) }}"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus barang ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-delete">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="11" class="empty-data">
                            ♡ Belum ada data barang.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
