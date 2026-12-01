
@extends('layouts.app')

@section('title', 'Data Lokasi')
@section('heading', 'Data Lokasi Penyimpanan')

@section('content')

<style>
    .location-banner {
        background: linear-gradient(120deg, #172b4d, #30496d);
        padding: 23px 26px;
        border-radius: 15px;
        color: white;
        margin-bottom: 22px;
        position: relative;
        overflow: hidden;
    }

    .location-banner h2 {
        font-family: 'Playfair Display', serif;
        font-size: 23px;
        margin-bottom: 7px;
        color: white;
    }

    .location-banner p {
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

    .location-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        border: 1px solid #f3e3eb;
        box-shadow: 0 4px 15px rgba(23, 43, 77, .05);
    }

    .location-heading {
        color: #172b4d;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .location-subtitle {
        color: #9299a5;
        font-size: 12px;
        margin-bottom: 22px;
    }

    .location-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
    }

    .location-button {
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

    .location-button:hover {
        background: #c7658d;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .location-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }

    .location-table th {
        background: #fff0f6;
        color: #34445e;
        padding: 14px 13px;
        text-align: left;
        font-size: 12px;
        font-weight: 700;
        border-bottom: 1px solid #f3e3eb;
    }

    .location-table td {
        padding: 14px 13px;
        border-bottom: 1px solid #f3edf1;
        color: #596579;
        font-size: 13px;
    }

    .location-table tr:hover td {
        background: #fffafd;
    }

    .location-name {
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

    .success-message {
        background: #edf8f1;
        color: #38845a;
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 17px;
        font-size: 13px;
    }

    .error-message {
        background: #fff0f1;
        color: #bd526d;
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 17px;
        font-size: 13px;
    }

    @media(max-width: 600px) {
        .location-card {
            padding: 17px;
        }

        .location-toolbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .location-banner h2 {
            font-size: 20px;
        }
    }
</style>

<div class="location-banner">
    <div class="decoration">🎀</div>
    <h2>Data Lokasi Penyimpanan</h2>
    <p>Kelola tempat penyimpanan barang inventaris toko pakaian.</p>
</div>

<div class="location-card">

    <div class="location-heading">♡ Daftar Lokasi</div>
    <div class="location-subtitle">
        Informasi tempat penyimpanan barang yang tersedia.
    </div>

    @if(session('success'))
        <div class="success-message">
            ♡ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="error-message">
            {{ session('error') }}
        </div>
    @endif

    <div class="location-toolbar">
        <span style="font-size:13px; color:#9299a5;">
            Daftar seluruh lokasi penyimpanan
        </span>

        <a href="{{ route('locations.create') }}" class="location-button">
            + Tambah Lokasi
        </a>
    </div>

    <div class="table-wrapper">
        <table class="location-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Lokasi</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($locations as $location)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="location-name">
                            {{ $location->name }}
                        </td>
                        <td>{{ $location->description ?? '-' }}</td>
                        <td>
                            <a class="btn-edit"
                               href="{{ route('locations.edit', $location->id) }}">
                                Edit
                            </a>

                            <form action="{{ route('locations.destroy', $location->id) }}"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus lokasi ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-hapus">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-data">
                            Belum ada data lokasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
