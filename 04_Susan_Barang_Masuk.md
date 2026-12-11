
# DOKUMENTASI POSTMAN
# BARANG MASUK

**Penanggung Jawab: SUSAN RISTINA**

## 1. Pengertian
Barang masuk merupakan proses pencatatan ketika barang baru diterima atau ditambahkan ke dalam persediaan toko.

## 2. Tujuan
- Mencatat barang yang masuk.
- Menentukan jumlah barang yang diterima.
- Menyimpan tanggal transaksi.
- Memperbarui jumlah stok barang.

## 3. Informasi Transaksi
Data barang masuk dapat mencakup:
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
  "type": "masuk",
  "quantity": 10,
  "date": "2026-12-11",
  "description": "Penambahan stok pakaian"
}

Catatan: product_id harus sesuai dengan ID barang yang benar-benar tersedia di database. Nama field dan endpoint harus mengikuti validasi API proyek.

## 6. Hasil Pengujian
Jika permintaan berhasil, server memberikan respons JSON. Transaksi barang masuk akan tercatat dan stok barang dapat bertambah sesuai proses yang diterapkan aplikasi.

## 7. Kesimpulan
Fitur barang masuk membantu mencatat penambahan persediaan barang secara terstruktur.
