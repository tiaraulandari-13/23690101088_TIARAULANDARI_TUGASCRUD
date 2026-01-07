# 📦 Inventory System (CRUD)

Aplikasi simpel buat kelola stok barang. Sudah aman dari SQL Injection dan XSS sesuai standar tugas.

## 🚀 Fitur
* **CRUD**: Tambah, lihat, edit, dan hapus data produk.
* **Keamanan**: Pakai *Prepared Statements* dan sanitasi HTML biar nggak gampang dijebol.
* **Safety**: Ada konfirmasi pop-up sebelum hapus barang.

## 🛠️ Cara Pakai
1. **Database**: Buat database `inventory_db` di phpMyAdmin, lalu import file `schema.sql`.
2. **Koneksi**: Atur user & password database kamu di `src/db/connection.php`.
3. **Jalankan**: Taruh folder di `htdocs`, lalu buka `localhost/NIM_Nama_TugasCRUD/` di browser.

## 📂 Struktur File
* `index.php`: Tabel utama produk.
* `tambah_view.php` & `edit_view.php`: Form input data.
* `src/`: Folder pusat logika (koneksi, simpan, update, hapus).
* `schema.sql`: Query buat bikin tabel.

---
Tugas Pemrograman Web.