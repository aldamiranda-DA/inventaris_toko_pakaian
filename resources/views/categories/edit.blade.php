
@extends('layouts.app')

@section('title', 'Edit Kategori')
@section('heading', 'Edit Kategori')

@section('content')

<style>
    .form-banner {
        background: linear-gradient(120deg, #172b4d, #30496d);
        padding: 23px 26px;
        border-radius: 15px;
        color: white;
        margin-bottom: 22px;
        position: relative;
        overflow: hidden;
    }

    .form-banner h2 {
        font-family: 'Playfair Display', serif;
        font-size: 23px;
        margin-bottom: 7px;
        color: white;
    }

    .form-banner p {
        color: #f5dce7;
        font-size: 13px;
    }

    .decoration {
        position: absolute;
        right: 25px;
        top: 5px;
        font-size: 65px;
        opacity: .18;
    }

    .form-card {
        background: white;
        padding: 27px;
        border-radius: 15px;
        max-width: 750px;
        border: 1px solid #f3e3eb;
        box-shadow: 0 4px 15px rgba(23, 43, 77, .05);
    }

    .form-title {
        color: #172b4d;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .form-subtitle {
        color: #9299a5;
        font-size: 12px;
        margin-bottom: 23px;
    }

    .form-group {
        margin-bottom: 19px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 600;
        color: #34445e;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px 13px;
        border: 1px solid #eadde4;
        border-radius: 8px;
        box-sizing: border-box;
        font-family: inherit;
        font-size: 13px;
        color: #34445e;
        background: #fffafd;
        outline: none;
        transition: .2s;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #d979a0;
        box-shadow: 0 0 0 3px rgba(217, 121, 160, .12);
        background: white;
    }

    .form-group textarea {
        resize: vertical;
    }

    .required-mark {
        color: #d66d98;
    }

    .error-box {
        background: #fff0f1;
        color: #bd526d;
        padding: 14px 17px;
        border-radius: 9px;
        margin-bottom: 20px;
        font-size: 13px;
        border: 1px solid #f5d6df;
    }

    .error-box ul {
        margin: 8px 0 0 20px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 8px;
        padding-top: 20px;
        border-top: 1px solid #f2e7ed;
    }

    .btn-simpan {
        background: #d979a0;
        color: white;
        padding: 11px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    .btn-simpan:hover {
        background: #c7658d;
    }

    .btn-kembali {
        background: #edf0f5;
        color: #34445e;
        padding: 11px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-kembali:hover {
        background: #e1e6ed;
    }

    @media(max-width: 600px) {
        .form-card {
            padding: 19px;
        }

        .form-banner h2 {
            font-size: 20px;
        }

        .form-actions {
            flex-wrap: wrap;
        }
    }
</style>

<div class="form-banner">
    <div class="decoration">🎀</div>
    <h2>Edit Kategori Barang</h2>
    <p>Perbarui informasi kategori inventaris toko pakaian.</p>
</div>

<div class="form-card">

    <div class="form-title">♡ Perbarui Data Kategori</div>

    <div class="form-subtitle">
        Silakan periksa dan ubah informasi kategori yang diperlukan.
    </div>

    @if ($errors->any())
        <div class="error-box">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>
                Nama Kategori <span class="required-mark">*</span>
            </label>

            <input
                type="text"
                name="name"
                value="{{ old('name', $category->name) }}"
                required>
        </div>

        <div class="form-group">
            <label>Deskripsi Kategori</label>

            <textarea
                name="description"
                rows="4"
                placeholder="Masukkan deskripsi kategori">{{ old('description', $category->description) }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-simpan">
                ♡ Simpan Perubahan
            </button>

            <a href="{{ route('categories.index') }}" class="btn-kembali">
                Kembali
            </a>
        </div>

    </form>
</div>

@endsection
