
# DOKUMENTASI POSTMAN
# DATA BARANG

**Penanggung Jawab: ALDA MIRANDA**

## 1. Pengertian
Data Barang merupakan fitur untuk mengelola informasi barang yang tersedia pada toko pakaian.

## 2. Tujuan
- Menampilkan seluruh data barang.
- Menambahkan barang baru.
- Melihat detail barang.
- Mengubah informasi barang.
- Menghapus data barang.

## 3. Endpoint API

| Metode | Endpoint | Fungsi |
|---|---|---|
| GET | /api/products | Menampilkan semua barang |
| GET | /api/products/{id} | Menampilkan detail barang |
| POST | /api/products | Menambahkan barang |
| PUT | /api/products/{id} | Mengubah barang |
| DELETE | /api/products/{id} | Menghapus barang |

## 4. Penjelasan Metode HTTP

- GET: Mengambil data barang dari database.
- POST: Mengirim data barang baru ke server.
- PUT: Memperbarui informasi barang.
- DELETE: Menghapus data barang berdasarkan ID.

## 5. Contoh Pengujian Postman

Untuk menampilkan seluruh barang:
- Method: GET
- URL: http://127.0.0.1:8000/api/products

Untuk menambahkan barang:
- Method: POST
- URL: http://127.0.0.1:8000/api/products
- Body: raw
- Format: JSON

Contoh data:
{
  "code": "BRG010",
  "name": "Blouse Wanita",
  "category_id": 1,
  "location_id": 1,
  "size": "M",
  "color": "Pink",
  "purchase_price": 75000,
  "selling_price": 100000,
  "description": "Blouse wanita casual"
}

Catatan: Sesuaikan ID kategori dan lokasi dengan data database serta aturan validasi aplikasi.

## 6. Hasil Pengujian
Respons API ditampilkan dalam bentuk JSON. Respons tersebut berisi informasi keberhasilan atau pesan kesalahan dari server.

## 7. Kesimpulan
Fitur Data Barang membantu admin dan petugas mengelola informasi inventaris pakaian melalui API.
