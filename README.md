# Master Production Schedule EPS Department

Aplikasi web untuk membantu perencanaan dan pemantauan jadwal produksi di departemen EPS. Sistem menyatukan informasi pekerjaan produksi, mesin, material, maintenance, catatan operasional, dan jadwal yang telah dirilis.

> **Kerahasiaan konfigurasi:** README ini tidak memuat kredensial, alamat server, port, nama database operasional, maupun nilai konfigurasi internal. Simpan konfigurasi lokal di luar dokumentasi dan jangan commit file atau kredensial rahasia.

## Gambaran Umum

Aplikasi mendukung planner dalam menyusun urutan pekerjaan produksi dan memberikan akses kepada pengguna terkait untuk melihat jadwal yang sudah dipublikasikan. Data produksi dapat dihubungkan dengan master finish good, BOM, material, mesin, dan informasi mould. Jadwal dapat dilengkapi dengan catatan shift serta informasi maintenance.

Sistem menyediakan pengelolaan akun dan hak akses agar menu yang tersedia dapat disesuaikan dengan peran pengguna, seperti administrator, planner, dan karyawan.

## Fitur

- **Autentikasi dan sesi pengguna** — login, logout, serta pembatasan akses berdasarkan status akun dan hak akses.
- **Perencanaan produksi** — mengelola pekerjaan, route card, kuantitas, mesin, cavity, material, mould, dan urutan produksi.
- **Jadwal master dan sub-jadwal** — mengelompokkan pekerjaan, mengatur urutan, dan mengelola hubungan antarpekerjaan.
- **Referensi produksi** — menggunakan data finish good, BOM, revisi, material, mesin, dan cycle time.
- **Maintenance mesin** — mencatat, memperbarui, menghapus, dan mengatur visibilitas informasi maintenance.
- **Catatan operasional** — mengelola informasi produksi dan catatan shift.
- **Release jadwal** — memublikasikan jadwal berdasarkan tanggal, termasuk informasi catatan dan maintenance yang relevan.
- **Manajemen pengguna dan hak akses** — mengelola akun, role, posisi, menu, submenu, serta akses menu.

## Alur Kerja Singkat

1. Pengguna masuk dengan akun yang diberikan administrator.
2. Planner memilih referensi produk dan memasukkan detail pekerjaan produksi.
3. Pekerjaan disusun menurut mesin, kelompok, dan urutan yang diperlukan.
4. Informasi maintenance dan catatan operasional ditambahkan bila diperlukan.
5. Planner meninjau lalu merilis jadwal untuk tanggal yang ditentukan.
6. Karyawan melihat jadwal dan informasi yang telah dirilis.

## Teknologi

- PHP dan CodeIgniter 4
- PostgreSQL
- HTML, CSS, Bootstrap, dan JavaScript
- Pola aplikasi Model–View–Controller (MVC)

## Persyaratan

- PHP 7.4 atau lebih baru yang kompatibel dengan dependensi proyek.
- Composer.
- Ekstensi PHP yang dibutuhkan CodeIgniter, termasuk `intl`, `mbstring`, `curl`, `json`, dan `xml`.
- Driver PostgreSQL untuk PHP (`pgsql`/`pdo_pgsql`).
- Layanan PostgreSQL dan database yang sudah disiapkan oleh administrator.

Pastikan versi PHP CLI yang digunakan untuk menjalankan aplikasi memiliki ekstensi PostgreSQL aktif.

## Menjalankan Secara Lokal

1. Siapkan PHP, Composer, dan PostgreSQL sesuai lingkungan pengembangan.
2. Buat salinan konfigurasi lokal CodeIgniter dan isi pengaturan koneksi secara lokal menggunakan kredensial yang berwenang. Jangan menaruh nilai rahasia di README, source control, atau pesan publik.
3. Siapkan database dan skema menggunakan prosedur internal yang telah disetujui. Dump skema yang tersedia di `database/db_EPSproduction.sql` hanya boleh digunakan jika sesuai dan Anda berwenang mengaksesnya.
4. Pasang dependensi:

   ```sh
   composer install
   ```

5. Jalankan server pengembangan:

   ```sh
   php spark serve
   ```

   Alternatifnya, jalankan melalui Laragon atau web server lain dengan document root diarahkan ke folder `public`.

Langkah di atas merupakan panduan umum. Nama database, alamat host, port, username, password, dan nilai konfigurasi lainnya sengaja tidak dicantumkan; dapatkan pengaturan tersebut melalui kanal internal yang aman.

## Struktur Kode

| Direktori | Kegunaan |
|---|---|
| `app/Controllers/` | Mengatur request dan alur fitur aplikasi |
| `app/Models/` | Mengakses serta mengelola data |
| `app/Views/` | Halaman dan komponen antarmuka |
| `app/Config/` | Konfigurasi aplikasi |
| `app/Filters/` | Filter autentikasi dan akses |
| `app/Helpers/` | Fungsi pendukung |
| `database/` | Berkas terkait database |
| `public/` | Entry point dan aset publik |

## Keamanan dan Data

- Jangan menambahkan `.env`, kredensial database, dump data operasional, atau data pribadi ke commit.
- Jangan menyalin konfigurasi rahasia ke dokumentasi, tangkapan layar, atau kanal komunikasi publik.
- Batasi akses database dan file konfigurasi kepada pihak yang berwenang.
- Gunakan data operasional hanya sesuai kebijakan organisasi.
- Jika kredensial terlanjur terekspos, segera minta administrator menggantinya.

## Catatan

README ini menjelaskan fungsi aplikasi dan cara menjalankan lingkungan pengembangan secara umum. Prosedur akses database, deployment, kredensial, dan konfigurasi khusus organisasi harus mengikuti dokumentasi internal yang berwenang.
