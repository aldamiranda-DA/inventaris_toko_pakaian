
@extends('layouts.app')

@section('title', 'Data Kategori')
@section('heading', 'Data Kategori')

@section('content')

<style>
    .category-banner {
        background: linear-gradient(120deg, #172b4d, #30496d);
        padding: 23px 26px;
        border-radius: 15px;
        color: white;
        margin-bottom: 22px;
        position: relative;
        overflow: hidden;
    }

    .category-banner h2 {
        font-family: 'Playfair Display', serif;
        font-size: 23px;
        margin-bottom: 7px;
        color: white;
    }

    .category-banner p {
        color: #f5dce7;
        font-size: 13px;
    }

    .category-banner .decoration {
        position: absolute;
        right: 25px;
        top: 5px;
        font-size: 65px;
        opacity: .18;
    }

    .category-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        border: 1px solid #f3e3eb;
        box-shadow: 0 4px 15px rgba(23, 43, 77, .05);
    }

    .category-heading {
        color: #172b4d;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .category-subtitle {
        color: #9299a5;
        font-size: 12px;
        margin-bottom: 22px;
    }

    .category-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
    }

    .btn-tambah {
        display: inline-block;
        background: #d979a0;
        color: white;
        padding: 11px 17px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    .btn-tambah:hover {
        background: #c7658d;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .category-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }

    .category-table th {
        background: #fff0f6;
        color: #34445e;
        padding: 14px 13px;
        text-align: left;
        font-size: 12px;
        font-weight: 700;
        border-bottom: 1px solid #f3e3eb;
    }

    .category-table td {
        padding: 14px 13px;
        border-bottom: 1px solid #f3edf1;
        color: #596579;
        font-size: 13px;
    }

    .category-table tr:hover td {
        background: #fffafd;
    }

    .category-name {
        color: #172b4d;
        font-weight: 600;
    }

    .btn-edit {
        display: inline-block;
        color: #bd6388;
        background: #fff0f6;
        padding: 7px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        margin-right: 5px;
    }

    .btn-edit:hover {
        background: #f9dce8;
    }

    .btn-hapus {
        background: #fcebed;
        color: #bd526d;
        border: none;
        padding: 7px 12px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-hapus:hover {
        background: #f5d6df;
    }

    .empty-data {
        text-align: center !important;
        color: #9299a5 !important;
        padding: 30px !important;
    }

    .alert-success {
        background: #edf8f1;
        color: #38845a;
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 17px;
        font-size: 13px;
    }

    .alert-error {
        background: #fff0f1;
        color: #bd526d;
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 17px;
        font-size: 13px;
    }

    @media(max-width: 600px) {
        .category-card {
            padding: 17px;
        }

        .category-toolbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .category-banner h2 {
            font-size: 20px;
        }
    }
</style>

<div class="category-banner">
    <div class="decoration">🎀</div>
    <h2>Data Kategori Barang</h2>
    <p>Kelola dan atur kategori pakaian pada inventaris toko.</p>
</div>

<div class="category-card">

    <div class="category-heading">♡ Daftar Kategori</div>
    <div class="category-subtitle">
        Informasi kategori barang yang tersedia dalam sistem.
    </div>

    @if (session('success'))
        <div class="alert-success">
            ♡ {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    <div class="category-toolbar">
        <span style="font-size:13px; color:#9299a5;">
            Daftar seluruh kategori barang
        </span>

        <a href="{{ route('categories.create') }}" class="btn-tambah">
            + Tambah Kategori
        </a>
    </div>

    <div class="table-wrapper">
        <table class="category-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="category-name">
                            {{ $category->name }}
                        </td>
                        <td>{{ $category->description ?: '-' }}</td>
                        <td>
                            <a class="btn-edit"
                               href="{{ route('categories.edit', $category->id) }}">
                                Edit
                            </a>

                            <form action="{{ route('categories.destroy', $category->id) }}"
                                  method="POST"
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="btn-hapus"
                                    onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-data">
                            Belum ada data kategori.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
