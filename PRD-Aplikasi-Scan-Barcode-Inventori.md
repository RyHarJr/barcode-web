# Product Requirements Document (PRD)
## Aplikasi Manajemen Inventori Berbasis Scan Barcode

| | |
|---|---|
| **Versi Dokumen** | 1.0 (Draft) |
| **Tanggal** | 31 Juli 2026 |
| **Status** | Draft — menunggu detail tambahan halaman Login |
| **Tech Stack** | Laravel (Frontend + Backend, monolith) |

---

## 1. Latar Belakang

Saat ini pencatatan barang/inventori dilakukan secara manual, sehingga rawan duplikasi data, sulit dilacak lokasinya, dan sulit diketahui riwayat perubahannya. Aplikasi ini dibangun untuk mempermudah pencatatan barang menggunakan **barcode** sebagai identitas unik setiap entri barang di lokasi tertentu, yang bisa langsung dipindai (scan) menggunakan kamera perangkat untuk menampilkan informasi barang tersebut.

## 2. Tujuan Produk

1. Mempercepat proses pencatatan dan pencarian informasi barang melalui scan barcode.
2. Menyediakan data master lokasi yang konsisten (tidak perlu ketik manual berulang).
3. Mencegah duplikasi pencatatan — jika barang yang sama dimasukkan di lokasi yang sama, sistem otomatis menambah **jumlah (quantity)**, bukan membuat entri baru.
4. Menyediakan riwayat kapan barang dimasukkan dan terakhir diedit.

## 3. Target Pengguna

- **Admin/User Internal** — pengguna yang login untuk menginput dan mengelola data barang serta master data lokasi.
- **Petugas Lapangan / Siapapun dengan akses kamera** — memindai barcode untuk melihat detail barang (perlu dikonfirmasi apakah proses scan butuh login atau bisa diakses publik — lihat bagian 9 *Open Questions*).

## 4. Ruang Lingkup (Scope)

### Termasuk dalam scope v1:
- Halaman utama berisi **kamera untuk scan barcode**.
- Halaman **Login**.
- Halaman **Input Data Barang** (Create/Edit).
- Halaman **Master Data Lokasi** (CRUD lokasi, dipakai sebagai dropdown).
- Generate **barcode otomatis** dari data barang yang diinput.
- Halaman **Detail Barang** yang muncul setelah barcode discan.
- Logika **penghitungan otomatis (quantity)** saat ID/nama produk + lokasi sama diinput ulang.

### Di luar scope v1 (belum dibahas, akan menyusul):
- Detail alur & requirement halaman Login (role, hak akses, dsb.) — *menunggu info lebih lanjut dari user*.
- Multi-level approval, laporan/export data, notifikasi stok minimum, dsb.

## 5. Data yang Diinput User (Form Barang)

| Field | Keterangan |
|---|---|
| **ID** | ID unik barang (auto-generate atau diinput manual — perlu konfirmasi) |
| **Nama Produk** | Nama barang |
| **Created At** | Waktu saat data pertama kali diinput (`created_at`) |
| **Updated At** | Otomatis terisi/update oleh sistem setiap kali data diubah (`updated_at`) |
| **Lokasi** | Dropdown, sumber datanya dari Master Data Lokasi |
| **Jumlah (Quantity)** | Otomatis bertambah jika kombinasi ID/Nama Produk + Lokasi sama diinput lagi |

## 6. Fitur & Functional Requirements

### 6.1 Halaman Utama (Core Page) — Scan Barcode
- Menampilkan akses kamera (browser camera API) untuk memindai barcode.
- Saat barcode berhasil terbaca, sistem mencari data barang berdasarkan kode barcode tersebut.
- Menampilkan hasil pencarian dalam bentuk **halaman/detail info barang**: ID, Nama Produk, Created At, Updated At, Lokasi, dan Jumlah.
- Jika barcode tidak ditemukan di database, tampilkan pesan "Barang tidak ditemukan".

### 6.2 Halaman Login
- Form login (email/username + password).
- *(Detail lebih lanjut — role, lupa password, dsb. — menyusul sesuai info dari user)*

### 6.3 Halaman Input Data Barang
- Form input: ID, Nama Produk, Lokasi (dropdown dari master data) (`created_at` otomatis terisi waktu saat ini).
- Tombol submit akan:
  1. Mengecek apakah kombinasi **ID/Nama Produk + Lokasi** sudah ada di database.
     - **Jika sudah ada** → jumlah (quantity) pada entri tersebut ditambah +1, dan `updated_at` di-update ke waktu saat ini. Barcode yang sudah ada dipakai kembali (tidak generate barcode baru).
     - **Jika belum ada** → sistem membuat entri baru, generate barcode baru, dan set `created_at` = waktu saat ini.
  2. Menyimpan data ke database.
- Menampilkan barcode yang dihasilkan (bisa di-download/print — opsional, perlu konfirmasi).

### 6.4 Halaman Master Data Lokasi
- CRUD (Create, Read, Update, Delete) untuk data lokasi.
- Data lokasi ini menjadi sumber pilihan dropdown di form Input Data Barang.

### 6.5 Generate Barcode
- Barcode dibuat dari data barang (disarankan: barcode berisi ID unik barang, bukan seluruh data, agar mudah dipindai dan tetap valid meski data lain berubah).
- Format barcode disarankan: **Code 128** atau **QR Code** (QR lebih fleksibel jika ke depan ingin menyimpan lebih banyak data langsung di kode — perlu konfirmasi preferensi).

### 6.6 Halaman Detail Barang (Hasil Scan)
- Menampilkan seluruh informasi barang yang tersimpan berdasarkan barcode yang dipindai.

## 7. Non-Functional Requirements

- **Platform**: Web application, responsive (dapat diakses dari HP untuk fitur kamera).
- **Framework**: Laravel (Blade untuk frontend, atau Laravel + Livewire/Alpine.js untuk interaktivitas tanpa perlu SPA terpisah — direkomendasikan karena requirement tidak menyebutkan API terpisah/mobile app).
- **Kamera/Scan Barcode**: menggunakan library JS seperti `html5-qrcode` atau `QuaggaJS`/`ZXing` yang diintegrasikan ke Blade view, memanfaatkan `getUserMedia` browser API.
- **Database**: MySQL/MariaDB (default Laravel).
- **Autentikasi**: Laravel Breeze/Jetstream/Fortify untuk halaman Login.
- **Keamanan**: hanya user yang login yang bisa input/edit data barang & master lokasi.

## 8. Desain UI/UX

- **Color Palette**: Biru tua (dark blue) sebagai warna utama.
  - Primary: `#0B2447` / `#14213D` (biru tua gelap)
  - Secondary/Accent: `#1B3B6F` atau `#2C5F8A` (biru medium sebagai variasi)
  - Background: putih/abu terang untuk kontras teks
  - Text: putih di atas elemen biru tua, abu gelap di atas background terang
- Tampilan bersih, minimalis, mobile-friendly (mengingat fitur kamera akan sering dipakai lewat HP).

## 9. Struktur Data / Database (Draft Skema)

**Tabel `locations` (Master Data Lokasi)**
| Kolom | Tipe |
|---|---|
| id | bigint, PK |
| name | varchar |
| created_at, updated_at | timestamp |

**Tabel `items` (Data Barang)**
| Kolom | Tipe |
|---|---|
| id | bigint, PK |
| product_id | varchar (ID produk yang diinput user) |
| product_name | varchar |
| location_id | FK → locations.id |
| quantity | integer, default 1 |
| barcode_value | varchar, unique |
| created_at, updated_at | timestamp |

> Catatan: kombinasi `product_id` (atau `product_name`) + `location_id` sebaiknya dibuat **unique constraint**, agar logika "jika sama, tambah jumlah" berjalan konsisten di level database.

## 10. User Flow (Ringkas)

1. User login.
2. User buka Master Data Lokasi → tambah lokasi jika belum ada.
3. User buka form Input Data Barang → isi ID, Nama Produk, pilih Lokasi dari dropdown → submit.
4. Sistem cek apakah kombinasi ID/Nama + Lokasi sudah ada:
   - Ada → quantity +1, update `updated_at`.
   - Belum ada → buat entri baru + generate barcode baru.
5. Barcode ditampilkan/tersimpan.
6. Siapapun membuka Halaman Utama → scan barcode via kamera → sistem menampilkan detail barang (ID, Nama, Created At, Updated At, Lokasi, Jumlah).

## 11. Open Questions (Perlu Konfirmasi Lebih Lanjut)

1. Apakah Halaman Utama (scan barcode) bisa diakses **tanpa login**, atau tetap harus login?
2. Apakah **ID barang** diinput manual oleh user, atau digenerate otomatis oleh sistem?
3. Apakah barcode perlu bisa **di-print/download** sebagai stiker fisik?
4. Format barcode: **1D (Code128)** atau **QR Code**?
5. Detail halaman Login — apakah ada multi-role (misal admin vs staff biasa)?
6. Apakah histori perubahan (log setiap kali quantity bertambah) perlu disimpan, atau cukup field `updated_at` saja?

## 12. Future Enhancements (Opsional, di luar v1)

- Export data barang ke Excel/PDF.
- Notifikasi jika stok di lokasi tertentu di bawah ambang batas.
- Dashboard ringkasan jumlah barang per lokasi.
- Riwayat/log lengkap perubahan data barang.

---
*Dokumen ini akan diperbarui setelah detail halaman Login dan poin-poin di bagian Open Questions dikonfirmasi.*
