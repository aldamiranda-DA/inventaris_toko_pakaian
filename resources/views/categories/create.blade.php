
@extends('layouts.app')

@section('title', 'Tambah Barang')
@section('heading', 'Tambah Barang')

@section('content')

<style>
    .form-banner {
        background: linear-gradient(120deg, #172b4d, #30496d);
        padding: 23px 26px;
        border-radius: 15px;
        color: white;
        margin-bottom: 22px;
    }

    .form-banner h2 {
        font-family: 'Playfair Display', serif;
        font-size: 23px;
        margin-bottom: 7px;
    }

    .form-banner p {
        color: #f5dce7;
        font-size: 13px;
    }

    .form-card {
        background: white;
        padding: 27px;
        border-radius: 15px;
        max-width: 750px;
        border: 1px solid #f3e3eb;
        box-shadow: 0 4px 15px rgba(23,43,77,.05);
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 600;
        color: #34445e;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #eadde4;
        border-radius: 8px;
        background: #fffafd;
        font-family: inherit;
        font-size: 13px;
        color: #34445e;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #d979a0;
        box-shadow: 0 0 0 3px rgba(217,121,160,.12);
    }

    .error-box {
        background: #fff0f1;
        color: #bd526d;
        padding: 14px;
        border-radius: 9px;
        margin-bottom: 20px;
    }

    .btn-simpan {
        background: #d979a0;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-kembali {
        background: #edf0f5;
        color: #34445e;
        padding: 12px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 22px;
    }
</style>

<div class="form-banner">
    <h2>🎀 Tambah Barang Toko Pakaian</h2>
    <p>Masukkan informasi barang inventaris dengan lengkap.</p>
</div>

<div class="form-card">

    <h3 style="color:#172b4d; margin-bottom:20px;">
        ♡ Form Data Barang
    </h3>

    @if ($errors->any())
        <div class="error-box">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Kode Barang *</label>
            <input type="text" name="code"
                value="{{ old('code') }}"
                placeholder="Contoh: BRG006" required>
        </div>

        <div class="form-group">
            <label>Nama Barang *</label>
            <input type="text" name="name"
                value="{{ old('name') }}"
                placeholder="Contoh: Kemeja Wanita" required>
        </div>

        <div class="form-group">
            <label>Kategori *</label>
            <select name="category_id" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Lokasi Penyimpanan *</label>
            <select name="location_id" required>
                <option value="">-- Pilih Lokasi --</option>
                @foreach($locations as $location)
                    <option value="{{ $location->id }}"
                        {{ old('location_id') == $location->id ? 'selected' : '' }}>
                        {{ $location->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Ukuran</label>
            <input type="text" name="size"
                value="{{ old('size') }}"
                placeholder="Contoh: M, L, XL">
        </div>

        <div class="form-group">
            <label>Warna</label>
            <input type="text" name="color"
                value="{{ old('color') }}"
                placeholder="Contoh: Hitam">
        </div>

        <div class="form-group">
            <label>Harga Beli *</label>
            <input type="number" name="purchase_price"
                value="{{ old('purchase_price') }}"
                min="0" placeholder="Contoh: 50000" required>
        </div>

        <div class="form-group">
            <label>Harga Jual *</label>
            <input type="number" name="selling_price"
                value="{{ old('selling_price') }}"
                min="0" placeholder="Contoh: 75000" required>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="description" rows="3"
                placeholder="Keterangan barang">{{ old('description') }}</textarea>
        </div>

        <div style="background:#fff0f6; padding:12px; border-radius:8px; color:#a94e77; font-size:12px;">
            ♡ Stok awal barang akan dimulai dari 0. Tambahkan stok melalui menu Barang Masuk.
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-simpan">
                ♡ Simpan Barang
            </button>

            <a href="{{ route('products.index') }}" class="btn-kembali">
                Kembali
            </a>
        </div>

    </form>
</div>

@endsection
