
# DOKUMENTASI API POSTMAN
## SISTEM INFORMASI INVENTARIS BARANG PADA TOKO PAKAIAN

BASE URL:
http://127.0.0.1:8000

========================================
1. DATA BARANG (PRODUCTS)
========================================

1. GET
http://127.0.0.1:8000/api/products
Keterangan: Menampilkan semua data barang.

2. GET
http://127.0.0.1:8000/api/products/1
Keterangan: Menampilkan detail barang berdasarkan ID.

3. POST
http://127.0.0.1:8000/api/products
Keterangan: Menambahkan data barang baru.

4. PUT
http://127.0.0.1:8000/api/products/1
Keterangan: Mengubah data barang berdasarkan ID.

5. DELETE
http://127.0.0.1:8000/api/products/1
Keterangan: Menghapus data barang berdasarkan ID.


========================================
2. DATA KATEGORI (CATEGORIES)
========================================

6. GET
http://127.0.0.1:8000/api/categories
Keterangan: Menampilkan semua kategori.

7. GET
http://127.0.0.1:8000/api/categories/1
Keterangan: Menampilkan detail kategori.

8. POST
http://127.0.0.1:8000/api/categories
Keterangan: Menambahkan kategori baru.

9. PUT
http://127.0.0.1:8000/api/categories/1
Keterangan: Mengubah data kategori.

10. DELETE
http://127.0.0.1:8000/api/categories/1
Keterangan: Menghapus kategori.


========================================
3. DATA LOKASI (LOCATIONS)
========================================

11. GET
http://127.0.0.1:8000/api/locations
Keterangan: Menampilkan semua lokasi penyimpanan.

12. GET
http://127.0.0.1:8000/api/locations/1
Keterangan: Menampilkan detail lokasi.

13. POST
http://127.0.0.1:8000/api/locations
Keterangan: Menambahkan lokasi baru.

14. PUT
http://127.0.0.1:8000/api/locations/1
Keterangan: Mengubah data lokasi.

15. DELETE
http://127.0.0.1:8000/api/locations/1
Keterangan: Menghapus lokasi.


========================================
4. BARANG MASUK DAN KELUAR
========================================

16. GET
http://127.0.0.1:8000/api/stock-movements
Keterangan: Menampilkan semua riwayat transaksi stok.

17. GET
http://127.0.0.1:8000/api/stock-movements/1
Keterangan: Menampilkan detail transaksi stok.

18. POST
http://127.0.0.1:8000/api/stock-movements
Keterangan: Mencatat transaksi barang masuk atau barang keluar.

========================================
KETERANGAN METHOD HTTP
========================================

GET    = Mengambil atau menampilkan data.
POST   = Menambahkan data baru.
PUT    = Mengubah data.
DELETE = Menghapus data.

CATATAN:
Angka 1 pada URL merupakan contoh ID data.
Untuk transaksi barang masuk dan keluar, gunakan
endpoint POST yang sama dengan nilai type berbeda.
