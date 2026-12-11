
# DOKUMENTASI POSTMAN
# BARANG KELUAR

**Penanggung Jawab: TASYA**

## 1. Pengertian
Barang keluar merupakan proses pencatatan ketika barang dikeluarkan dari persediaan toko.

## 2. Tujuan
- Mencatat barang yang keluar.
- Menentukan jumlah barang yang dikeluarkan.
- Menyimpan tanggal transaksi.
- Memperbarui jumlah stok barang.

## 3. Informasi Transaksi
Data barang keluar dapat mencakup:
- ID barang.
- Jenis transaksi.
- Jumlah barang.
- Tanggal transaksi.
- Keterangan.

## 4. Endpoint API

Contoh endpoint. Periksa kembali nama route pada routes/api.php:

| Metode | Endpoint | Fungsi |
|---|---|---|
| GET | /api/stock-movements | Menampilkan transaksi |
| POST | /api/stock-movements | Mencatat transaksi jika tersedia |

## 5. Contoh Pengujian Postman

Jika aplikasi menggunakan endpoint tersebut:

- Method: POST
- URL: http://127.0.0.1:8000/api/stock-movements
- Body: raw
- Format: JSON

Contoh data:
{
  "product_id": 1,
  "type": "keluar",
  "quantity": 2,
  "date": "2026-12-11",
  "description": "Pengeluaran barang"
}

Catatan: product_id harus sesuai dengan ID barang yang tersedia. Pastikan jumlah barang yang dikeluarkan tidak melebihi stok sesuai aturan aplikasi.

## 6. Hasil Pengujian
Jika berhasil, server memberikan respons JSON. Transaksi barang keluar tercatat dan stok dapat berkurang sesuai proses yang diterapkan aplikasi.

## 7. Kesimpulan
Fitur barang keluar membantu memantau pengurangan persediaan barang dan menjaga pencatatan stok tetap teratur.
