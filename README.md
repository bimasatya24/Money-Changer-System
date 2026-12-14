# Sistem Informasi Money Changer & Pemesanan Valas

Aplikasi web untuk **PT Bina Sukses Valasindo** yang menampilkan informasi kurs valuta asing, menerima pemesanan valas secara online (pengambilan di kantor), dan mendukung operasional kasir serta back-office.

Dibangun dengan Laravel 12.

## Fitur

### Untuk pelanggan
- Melihat kurs beli/jual per mata uang dan pecahan di beranda, beserta grafik riwayat kurs 30 hari terakhir.
- Halaman `/display` untuk menampilkan papan kurs.
- Registrasi dan login pelanggan.
- Pengisian data identitas KTP (NIK 16 digit dan unik). Data tersimpan, sehingga pemesanan berikutnya tidak perlu mengisi ulang.
- Pemesanan valas beli/jual, baik langsung maupun lewat keranjang (tambah, ubah jumlah, hapus item) dengan beberapa mata uang sekaligus.
- Halaman konfirmasi yang menghitung total rupiah otomatis berdasarkan kurs per pecahan.
- Pengambilan valuta di Kantor Tanjung Karang.
- Pilihan bahasa Indonesia dan Inggris.

### Untuk admin dan kasir
- **Pembaruan kurs:** unggah file Excel kurs harian. Kurs aktif diperbarui dan riwayat harian disimpan.
- **Pesanan online:** daftar pesanan dengan pagination, filter (status, jenis transaksi, mata uang, rentang tanggal), pencarian (nama, NIK, no. HP, ID pesanan), konfirmasi pengambilan, pembatalan konfirmasi, dan cetak bukti.
- **Notifikasi WhatsApp:** pesanan baru dikirim otomatis ke nomor admin melalui WhatsApp Cloud API (opsional, dapat dimatikan).
- **Transaksi kasir:** pembelian dan penjualan valas, riwayat transaksi, struk, dan verifikasi pembayaran.
- **Stok dan laporan:** stok per mata uang dan laporan stok.

### Khusus admin
- Edit dan hapus transaksi.
- Koreksi stok manual dan reset laporan stok harian.
- Laporan laba rugi.
- Manajemen akun kasir.
- Penambahan mata uang baru.

## Hak akses

| Peran | Akses |
| --- | --- |
| Pelanggan | Pemesanan valas, data KTP, keranjang |
| Kasir | Dashboard, transaksi, pesanan online, stok dan laporan stok |
| Admin | Semua akses kasir, ditambah unggah kurs, laporan laba rugi, koreksi stok, manajemen user |

Akses dibatasi dengan middleware `staff` dan Gate `is-admin`, `is-kasir`, `is-staff`.

## Teknologi

- PHP 8.2+, Laravel 12
- Blade, Tailwind CSS 4 (via Vite), Alpine.js, Chart.js
- Laravel Excel (`maatwebsite/excel`) untuk impor kurs
- WhatsApp Cloud API (Meta Graph API) untuk notifikasi
- Database: SQLite secara default (dapat diganti lewat `.env`)

## Instalasi

Kebutuhan: PHP 8.2+, Composer, Node.js dan npm.

```bash
git clone <url-repositori>
cd <nama-folder>

composer install
cp .env.example .env
php artisan key:generate

# database SQLite (default)
touch database/database.sqlite
php artisan migrate --seed

npm install
npm run build        # atau: npm run dev saat pengembangan

php artisan serve
```

Aplikasi berjalan di `http://localhost:8000`.

`php artisan migrate --seed` membuat akun staf awal (`admin@gmail.com` dan `kasir@gmail.com`, kata sandinya ada di `database/seeders/UserSeeder.php`) serta data contoh mata uang, stok, dan transaksi. **Ganti kata sandi tersebut sebelum aplikasi dipakai di luar lingkungan pengembangan.**

## Konfigurasi WhatsApp (opsional)

Notifikasi pesanan dimatikan secara default. Untuk mengaktifkannya, isi di `.env`:

```env
WHATSAPP_ENABLED=true
WHATSAPP_PHONE_NUMBER_ID=
WHATSAPP_ACCESS_TOKEN=
WHATSAPP_ADMIN_PHONE=
```

Nilai diperoleh dari akun WhatsApp Business Cloud API di Meta. `WHATSAPP_ADMIN_PHONE` adalah nomor penerima notifikasi, ditulis dengan kode negara. Jangan pernah meng-commit file `.env`.

## Memperbarui kurs lewat Excel

1. Login sebagai admin di `/admin/login`.
2. Unggah file `.xlsx` atau `.xls` (maksimal 2 MB) di halaman admin.

Format yang dibaca saat ini:

- Sheet `23.KURS VALAS SENIN, 29 Juni 20`: data mulai baris 6, kolom A berisi mata uang dan kolom B berisi pecahan.
- Sheet `UPDATE WEB`: data mulai baris 6, kolom M berisi kurs beli dan kolom N berisi kurs jual.

Setiap unggahan **mengganti seluruh kurs aktif** (tabel `uploads` dikosongkan lebih dulu), sedangkan riwayat harian disimpan di tabel `rate_histories`.

## Rute utama

| Rute | Keterangan |
| --- | --- |
| `/` | Beranda, kurs, dan grafik riwayat |
| `/display` | Papan kurs |
| `/api/rate-history` | Data riwayat kurs 30 hari (JSON) |
| `/register`, `/login` | Registrasi dan login pelanggan |
| `/pemesanan-valas` | Alur pemesanan valas |
| `/admin/login` | Login staf (admin dan kasir) |
| `/dashboard` | Dashboard staf |
| `/admin/pemesanan-valas` | Pengelolaan pesanan online |

## Batasan saat ini

- Lokasi pengambilan masih tetap ke "Kantor Tanjung Karang".
- Nama sheet pada file Excel kurs masih ditulis tetap di kode (`app/Imports/UploadExcelImport.php`), jadi file Excel harus memakai nama sheet yang sama.
- Pemesanan bersifat pengambilan di kantor, belum ada pembayaran online.

## Tangkapan layar

### Halaman pelanggan

![Beranda dengan kalkulator konversi valas, menu navigasi, dan pilihan bahasa ID/EN](public/images/Halaman%20Beranda.png)

![Formulir registrasi akun pelanggan dengan kolom nama dan password](public/images/Buat%20Akun.png)

![Halaman login pelanggan](public/images/Masuk%20Akun.png)

![Formulir data identitas KTP pelanggan yang tersimpan untuk pemesanan berikutnya](public/images/Data%20KTP.png)

![Formulir pemesanan valas: jenis transaksi, mata uang, nominal, dan ringkasan pesanan](public/images/Mata%20Uang%20Pesanan.png)

![Keranjang pesanan dengan fitur ubah jumlah dan hapus item](public/images/Keranjang%20Pesanan.png)

![Konfirmasi pesanan dengan kurs acuan, total rupiah, lokasi pengambilan, dan data pemesan](public/images/Konfirmasi%20Pesanan.png)

![Halaman pesanan berhasil dikirim beserta informasi pengambilan di kantor](public/images/Pesanan%20Berhasil.png)

### Panel admin

![Panel admin dengan fitur unggah file Excel kurs](public/images/Upload%20Data%20Kurs.png)

![Ringkasan jumlah pesanan serta filter status, pencarian, jenis valas, mata uang, dan tanggal](public/images/Data%20Pemesanan.png)

![Daftar pesanan valas dengan status pengambilan, konfirmasi diambil, lihat detail, dan cetak bukti](public/images/Data%20Pesanan%20Valas.png)


## Pengembang

[Bima Satya Nugraha, Bagian Sistem Informasi dan Pemesanan Valas]