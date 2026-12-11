
# DOKUMENTASI POSTMAN
# DATA LOKASI

**Penanggung Jawab: SITTI ANIZYA AZILA BASO**

## 1. Pengertian
Lokasi merupakan fitur untuk mencatat tempat penyimpanan barang pada toko pakaian.

## 2. Tujuan
- Menampilkan lokasi penyimpanan.
- Menambahkan lokasi baru.
- Melihat detail lokasi jika tersedia.
- Mengubah lokasi jika tersedia.
- Menghapus lokasi jika tersedia.

## 3. Contoh Data Lokasi
- Gudang Utama
- Gudang Cabang
- Rak Pakaian

## 4. Endpoint API

Contoh endpoint yang perlu dicocokkan dengan routes/api.php:

| Metode | Endpoint | Fungsi |
|---|---|---|
| GET | /api/locations | Menampilkan lokasi |
| POST | /api/locations | Menambahkan lokasi |
| GET | /api/locations/{id} | Detail lokasi jika tersedia |
| PUT | /api/locations/{id} | Mengubah lokasi jika tersedia |
| DELETE | /api/locations/{id} | Menghapus lokasi jika tersedia |

## 5. Contoh Pengujian Postman

Menampilkan lokasi:
- Method: GET
- URL: http://127.0.0.1:8000/api/locations

Menambahkan lokasi:
- Method: POST
- URL: http://127.0.0.1:8000/api/locations
- Body: raw
- Format: JSON

Contoh data:
{
  "name": "Gudang Utama",
  "description": "Tempat penyimpanan utama barang"
}

## 6. Hasil Pengujian
Hasil pengujian ditampilkan dalam bentuk JSON. Data lokasi yang berhasil ditambahkan akan tersimpan dalam database.

## 7. Kesimpulan
Fitur lokasi membantu mengetahui tempat penyimpanan barang sehingga pengelolaan inventaris lebih teratur.
