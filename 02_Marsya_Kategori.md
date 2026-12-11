
# DOKUMENTASI POSTMAN
# DATA KATEGORI

**Penanggung Jawab: MARSYA**

## 1. Pengertian
Kategori merupakan fitur untuk mengelompokkan barang berdasarkan jenis pakaian.

## 2. Tujuan
- Menampilkan kategori pakaian.
- Menambahkan kategori baru.
- Melihat detail kategori jika tersedia.
- Mengubah kategori.
- Menghapus kategori jika endpoint tersedia.

## 3. Endpoint API

Contoh endpoint yang perlu dicocokkan dengan routes/api.php:

| Metode | Endpoint | Fungsi |
|---|---|---|
| GET | /api/categories | Menampilkan kategori |
| POST | /api/categories | Menambahkan kategori |
| GET | /api/categories/{id} | Detail kategori jika tersedia |
| PUT | /api/categories/{id} | Mengubah kategori jika tersedia |
| DELETE | /api/categories/{id} | Menghapus kategori jika tersedia |

## 4. Contoh Pengujian Postman

Menampilkan kategori:
- Method: GET
- URL: http://127.0.0.1:8000/api/categories

Menambahkan kategori:
- Method: POST
- URL: http://127.0.0.1:8000/api/categories
- Body: raw
- Format: JSON

Contoh data:
{
  "name": "Pakaian",
  "description": "Kategori pakaian toko"
}

## 5. Penjelasan
GET digunakan untuk mengambil data kategori, sedangkan POST digunakan untuk menambahkan kategori baru.

PUT dan DELETE hanya digunakan apabila route tersebut sudah tersedia di aplikasi.

## 6. Hasil Pengujian
Postman menampilkan respons JSON dari server. Jika berhasil, data kategori akan diproses dan disimpan sesuai permintaan.

## 7. Kesimpulan
Fitur kategori mempermudah pengelompokan barang sehingga data inventaris lebih teratur.
