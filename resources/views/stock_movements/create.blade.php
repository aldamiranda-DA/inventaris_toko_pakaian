
@extends('layouts.app')

@section('title', 'Tambah Stok Barang')
@section('heading', 'Tambah Barang Masuk & Keluar')

@section('content')

<style>
    .stock-form-wrapper {
        max-width: 700px;
        margin: 10px auto;
    }

    .stock-form-card {
        background: #ffffff;
        padding: 32px;
        border-radius: 18px;
        border: 1px solid #f5dce8;
        box-shadow: 0 8px 25px rgba(23, 43, 77, 0.06);
    }

    .form-header {
        margin-bottom: 28px;
        padding-bottom: 20px;
        border-bottom: 1px solid #f6e5ed;
    }

    .form-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff0f6;
        border-radius: 14px;
        font-size: 23px;
        margin-bottom: 15px;
    }

    .form-header h3 {
        color: #172b4d;
        font-family: Georgia, serif;
        font-size: 23px;
        margin-bottom: 8px;
    }

    .form-header p {
        color: #8992a3;
        font-size: 13px;
    }

    .form-group {
        margin-bottom: 21px;
    }

    .form-group label {
        display: block;
        margin-bottom: 9px;
        color: #263956;
        font-weight: 600;
        font-size: 13px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 13px 15px;
        border: 1px solid #eadde5;
        border-radius: 10px;
        background: #fffafd;
        color: #263956;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        box-sizing: border-box;
        transition: 0.2s;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #e985ad;
        box-shadow: 0 0 0 3px rgba(233, 133, 173, 0.12);
        background: #ffffff;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .form-group input::placeholder,
    .form-group textarea::placeholder {
        color: #b6aab1;
    }

    .error-text {
        color: #d63031;
        font-size: 12px;
        margin-top: 7px;
    }

    .form-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 28px;
        flex-wrap: wrap;
    }

    .btn-save {
        background: #e985ad;
        color: white;
        border: none;
        padding: 12px 22px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-save:hover {
        background: #d96f9b;
        transform: translateY(-1px);
    }

    .btn-back {
        display: inline-block;
        color: #53627a;
        background: #f5f6fa;
        text-decoration: none;
        padding: 12px 22px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-back:hover {
        background: #e9edf4;
    }

    @media (max-width: 600px) {
        .stock-form-card {
            padding: 22px;
        }

        .form-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .btn-save,
        .btn-back {
            text-align: center;
        }
    }
</style>

<div class="stock-form-wrapper">
    <div class="stock-form-card">

        <div class="form-header">
            <div class="form-icon">🎀</div>
            <h3>Form Transaksi Stok</h3>
            <p>Masukkan informasi barang masuk atau barang keluar toko pakaian.</p>
        </div>

        <form action="{{ route('stock-movements.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Barang</label>
                <select name="product_id" required>
                    <option value="">-- Pilih Barang --</option>

                    @foreach($products as $product)
                        <option value="{{ $product->id }}"
                            {{ old('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>

                @error('product_id')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Jenis Transaksi</label>
                <select name="type" required>
                    <option value="">-- Pilih Transaksi --</option>
                    <option value="masuk" {{ old('type') == 'masuk' ? 'selected' : '' }}>
                        Barang Masuk
                    </option>
                    <option value="keluar" {{ old('type') == 'keluar' ? 'selected' : '' }}>
                        Barang Keluar
                    </option>
                </select>

                @error('type')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Jumlah Barang</label>
                <input
                    type="number"
                    name="quantity"
                    min="1"
                    value="{{ old('quantity') }}"
                    placeholder="Masukkan jumlah barang"
                    required
                >

                @error('quantity')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Tanggal Transaksi</label>
                <input
                    type="date"
                    name="date"
                    value="{{ old('date') }}"
                    required
                >

                @error('date')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <textarea
                    name="description"
                    rows="4"
                    placeholder="Masukkan keterangan transaksi..."
                >{{ old('description') }}</textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-save">
                    ♡ Simpan Transaksi
                </button>

                <a href="{{ route('stock-movements.index') }}" class="btn-back">
                    Kembali
                </a>
            </div>

        </form>

    </div>
</div>

@endsection
