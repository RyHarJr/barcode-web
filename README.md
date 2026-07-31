# Barcoventory

Aplikasi web manajemen inventaris dengan fitur pemindai (scanner) barcode pintar.

## 🛠️ Tech Stack

Aplikasi ini dibangun menggunakan teknologi berikut:
- **Backend:** Laravel 11 (PHP 8.2+)
- **Frontend:** HTML Blade, Tailwind CSS v3, Alpine.js
- **Scanner Library:** html5-qrcode (mengakses API kamera HP/Laptop)
- **Barcode Generator:** JsBarcode

## ⚙️ Fitur CRUD Terintegrasi

Aplikasi ini mengelola operasi CRUD (Create, Read, Update, Delete) pada entitas berikut:
- **Barang (Items):** Tambah, Edit, Hapus, dan Lihat data barang secara mendetail, termasuk stok kuantitas, lokasi rak, dan catatan (notes) instruksi khusus barang.
- **Lokasi Gudang (Locations):** Kelola titik lokasi gudang (Tambah, Edit, Hapus lokasi) tempat barang disimpan.
- **Profil Operator:** Mengubah data *profile* pengguna dan kata sandi.

Selain operasi CRUD di atas, terdapat fitur **Terminal Scanner** yang membaca hasil *barcode* (Read/Search) secara *real-time* dan menampilkannya dalam bentuk *pop-up* yang bersih.

## 🗄️ Struktur Database

Aplikasi menggunakan database relasional SQL (mendukung MySQL/MariaDB/SQLite). Skema inti tabel yang digunakan adalah sebagai berikut:

**1. Tabel `users`**
Menyimpan autentikasi operator sistem.

**2. Tabel `locations`**
- `id` (Primary Key)
- `name` (String) - Nama Gudang / Titik Rak
- `description` (Text, *nullable*) - Keterangan Lokasi

**3. Tabel `items`**
- `id` (Primary Key)
- `location_id` (Foreign Key -> lokasi)
- `product_name` (String) - Nama Produk
- `product_id` (String) - Kode SKU
- `barcode_value` (String) - Nilai Barcode Internal
- `entry_number` (Integer) - Urutan masuk/Siklus (*Entry*)
- `quantity` (Integer) - Jumlah ketersediaan barang
- `notes` (Text, *nullable*) - Catatan atau instruksi khusus untuk discan
