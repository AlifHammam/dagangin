# 🛒 DagangIN
### Urus Dagang Jadi Gampang

**Pengembangan Aplikasi Manajemen Toko Kelontong Berbasis Web**

DagangIN merupakan aplikasi berbasis web yang dikembangkan untuk membantu pemilik atau pengelola toko kelontong dalam mengelola data barang, memantau persediaan, mencatat transaksi penjualan, serta melihat ringkasan dan riwayat penjualan.

Aplikasi ini dirancang dengan antarmuka sederhana agar mudah digunakan melalui komputer maupun handphone tanpa perlu memasang aplikasi khusus.

---

## 📌 Informasi Proyek

| Keterangan | Detail |
|---|---|
| Nama Produk | DagangIN |
| Slogan | Urus Dagang Jadi Gampang |
| Kategori | Aplikasi Web |
| Kelompok | 11 |
| Kelas | IF703 |
| Program Studi | Informatika PJJ S1 |
| Target Pengguna | Pemilik/Pengelola Toko Kelontong |

---

## 🚀 Teknologi dan Peralatan

| Teknologi | Penggunaan |
|---|---|
| PHP | Bahasa pemrograman |
| Laravel | Backend framework |
| MariaDB | Sistem database |
| phpMyAdmin | Pengelolaan database |
| Bootstrap | Framework antarmuka |
| HTML, CSS, JavaScript | Pengembangan tampilan |
| Laragon | Server lokal |
| Git & GitHub | Version control dan kolaborasi |
| Visual Studio Code | Code editor |
| Figma | Perancangan UI |

---

## 📋 Fitur Utama (MVP)

Pengembangan DagangIN memiliki empat prioritas fitur utama:

### 1. Autentikasi Pengguna
- Login dan logout.
- Validasi username dan password.
- Proteksi halaman agar tidak dapat diakses tanpa login.

### 2. Manajemen Data Barang
- Menambahkan barang.
- Mengubah data barang.
- Menghapus barang.
- Melihat daftar dan stok barang.

### 3. Transaksi Penjualan
- Mencatat transaksi penjualan.
- Menghitung total transaksi.
- Mengurangi stok barang secara otomatis.
- Menolak transaksi apabila jumlah penjualan melebihi stok.

### 4. Dashboard dan Laporan
- Menampilkan ringkasan penjualan.
- Menampilkan riwayat transaksi.
- Menampilkan laporan penjualan.
- Memberikan peringatan ketika stok mencapai batas minimum.

---

## ⚙️ Persyaratan Instalasi

Pastikan perangkat sudah memiliki:

- PHP
- Composer
- MariaDB / MySQL
- Git
- Laragon
- Web browser

---

## 💻 Panduan Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/AlifHammam/dagangin.git
```

### 2. Masuk ke Folder Proyek

```bash
cd dagangin
```

### 3. Install Dependencies

```bash
composer install
```

### 4. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Untuk Windows CMD:

```bash
copy .env.example .env
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Buat Database

1. Jalankan Laragon.
2. Aktifkan Apache dan MySQL/MariaDB.
3. Buka phpMyAdmin.
4. Buat database dengan nama `dagangin`.

Sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dagangin
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi database lokal masing-masing.

### 7. Import Database

Import berkas SQL database DagangIN melalui phpMyAdmin setelah berkas database tersedia di repository.

Langkah import:

1. Buka phpMyAdmin.
2. Pilih database `dagangin`.
3. Buka tab Import.
4. Pilih berkas SQL DagangIN.
5. Klik Import.

**Catatan:** Struktur tabel dan data contoh mengikuti berkas SQL yang disepakati tim. Tidak perlu menjalankan `php artisan migrate` pada prosedur instalasi ini.

### 8. Jalankan Aplikasi

```bash
php artisan serve
```

Akses aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

---

## 🌿 Git & Branch Management

Repository ini menggunakan dua branch utama:

| Branch | Fungsi |
|---|---|
| `main` | Versi stabil aplikasi |
| `development` | Integrasi dan pengembangan fitur |

### Aturan Pengembangan

1. Tidak melakukan perubahan langsung pada branch `main`.
2. Gunakan branch `development` sebagai dasar pengembangan fitur.
3. Setiap anggota membuat branch tersendiri sesuai tugas.
4. Gunakan Pull Request untuk menggabungkan perubahan.
5. Ketua kelompok melakukan review sebelum perubahan di-merge.
6. Perubahan struktur database harus disepakati oleh ketua kelompok dan penanggung jawab database.

### Membuat Branch Fitur

```bash
git checkout development
git pull origin development
git checkout -b feature/nama-fitur
```

### Mengirim Perubahan

```bash
git add .
git commit -m "feat: deskripsi perubahan"
git push -u origin feature/nama-fitur
```

Setelah itu, buat Pull Request menuju branch `development`.

---

## 👥 Tim Pengembang

| No. | Nama | NIM | Tanggung Jawab |
|---|---|---|---|
| 1 | Alif Hammam Multazam (Ketua) | 240401010043 | Penentuan teknologi, setup repository dan kerangka aplikasi, autentikasi, template UI, standar coding dan Git, review Pull Request |
| 2 | Abdul Zaki Al-Muttaqin | 240401010042 | Modul data barang: tambah, ubah, hapus, dan lihat stok |
| 3 | Rafa Hidayah | 240401010203 | Database: ERD, tabel dan relasi, data contoh, query laporan, dokumentasi struktur database |
| 4 | Devi Muawatul Mukaromah | 250401020056 | Modul transaksi penjualan: perhitungan total, pengurangan stok otomatis, dan riwayat transaksi |
| 5 | Liah Siti Komariah | 250401020065 | Dashboard, laporan, peringatan stok minimum, dan rancangan UI |

---

## 📅 Rencana Pengembangan

| Periode | Target |
|---|---|
| Minggu 2–4 | Kesepakatan kebutuhan dan teknologi, ERD, wireframe UI, repository, kerangka aplikasi, database, dan login |
| Minggu 5–8 (UTS) | Prototipe modul barang, transaksi, dan dashboard |
| Minggu 9–12 (Tugas 2) | Integrasi seluruh modul, pengujian, README, dan dokumentasi teknis |
| Minggu 13–16 (UAS) | Perbaikan bug, penyempurnaan tampilan, poster digital, video demo, dan pameran virtual |

---

## 🧪 Rencana Pengujian

| No. | Skenario | Hasil yang Diharapkan |
|---|---|---|
| 1 | Login menggunakan akun benar dan password salah | Login berhasil atau ditolak sesuai kredensial |
| 2 | Menjual 2 unit barang | Transaksi tersimpan dan stok berkurang 2 |
| 3 | Menjual barang melebihi stok | Transaksi ditolak dan stok tidak berubah |

---

## 🔒 Keamanan dan Ketentuan

- Menggunakan data contoh fiktif selama pengembangan.
- Password pengguna disimpan dalam bentuk hash.
- File konfigurasi rahasia `.env` tidak boleh diunggah ke GitHub.
- Akses halaman aplikasi dibatasi melalui autentikasi.
- Sumber dan lisensi template UI open source dicantumkan apabila digunakan.
- Perubahan struktur database harus melalui kesepakatan tim.

---

## 📍 Batasan Produk

Pada tahap pengembangan awal, DagangIN berfokus pada pengelolaan barang, stok, transaksi penjualan, dashboard, dan laporan.

Aplikasi belum mencakup:
- Pembayaran digital.
- Fitur cetak struk.
- Integrasi dengan toko lain.

---

## 📦 Luaran Proyek

Hasil akhir pengembangan meliputi:

1. Repository GitHub berisi kode aplikasi.
2. README dan dokumentasi teknis.
3. Berkas SQL database.
4. Aplikasi web yang dapat dijalankan secara lokal.
5. Poster digital dan video demonstrasi.

---

**Status Proyek:** Dalam Tahap Pengembangan

**Repository:** https://github.com/AlifHammam/dagangin

© 2026 DagangIN — Kelompok 11, IF703.