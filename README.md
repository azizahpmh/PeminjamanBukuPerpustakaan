# Librarium – Aplikasi Peminjaman Buku Perpustakaan Malang

Librarium adalah aplikasi web peminjaman buku perpustakaan yang dibangun menggunakan *PHP (Laravel 12)* dan *MySQL*.  
Aplikasi ini mendukung proses pencarian buku, peminjaman, pengelolaan data buku, serta pemantauan status peminjaman oleh admin dan pengguna.

---

## 🎯 Tujuan Aplikasi

- Mempermudah pengguna dalam mencari dan meminjam buku perpustakaan secara terstruktur.
- Membantu admin dalam mengelola data buku dan peminjaman.
- Menerapkan konsep:
  - Autentikasi & otorisasi berbasis role
  - Relational database (minimal 3 tabel saling berelasi)
  - Session & cookies
  - CRUD pada resource utama (buku & peminjaman)

---

## 🧱 Tech Stack

- *Bahasa*      : PHP 8.2
- *Framework*   : Laravel 12
- *Database*    : MySQL
- *Frontend*    : Blade Template + CSS (Bootstrap / custom)
- *Versioning*  : Git & GitHub

---

## 👥 Role & Hak Akses

### 1. User
- Registrasi & login.
- Mengelola profil & password.
- Melihat daftar buku & detail buku.
- Mencari buku berdasarkan kata kunci (judul buku/penulis).
- Menambahkan buku ke keranjang (cart).
- Mengajukan peminjaman buku dari keranjang.
- Melihat riwayat peminjaman & memperpanjang (extend) 1 kali.
- Memberi ulasan (review) & rating pada buku.

### 2. Admin
- Login sebagai admin.
- Melihat *dashboard* ringkasan:
  - Total buku
  - Total peminjaman
  - Peminjaman aktif (diajukan / dipinjam)
- Mengelola profil admin.
- *CRUD buku* (tambah, lihat, edit, hapus).
- Mengelola status peminjaman:
  - menyetujui / menolak pengajuan,
  - mengubah status (diajukan → dipinjam → dikembalikan).

---

## 📊 Skema Basis Data (Ringkas)

Database yang digunakan: *MySQL* dengan tabel utama:

1. *users*
   - Menyimpan data pengguna & admin.
   - Kolom penting: id, name, email, password, role, remember_token, created_at, updated_at.
   - Relasi:  
     - hasMany → loans  
     - hasMany → reviews

2. *books*
   - Menyimpan data buku.
   - Kolom penting:  
     id, title, author, synopsis, published_at, quantity, genres (JSON/array), cover_path, rating_avg, rating_count, borrow_count, created_at, updated_at.
   - Relasi:  
     - hasMany → loan_items  
     - hasMany → reviews

3. *loans*
   - Menyimpan data peminjaman per transaksi.
   - Kolom penting:  
     id, user_id, loan_code, loan_date, due_date, return_date, status (diajukan, dipinjam, dikembalikan, dll), is_extended, created_at, updated_at.
   - Relasi:  
     - belongsTo → users  
     - hasMany → loan_items

4. *loan_items*
   - Menyimpan detail buku per peminjaman.
   - Kolom penting: id, loan_id, book_id, quantity, created_at, updated_at.
   - Relasi:  
     - belongsTo → loans  
     - belongsTo → books

5. *carts*
   - Keranjang buku milik user sebelum diajukan jadi peminjaman.
   - Kolom penting: id, user_id, book_id, quantity, created_at, updated_at.

6. *reviews*
   - Menyimpan ulasan dan rating buku dari user.
   - Kolom penting: id, user_id, book_id, rating, comment, created_at, updated_at.

> *Catatan:* Skema lengkap dapat dilihat pada folder database/migrations di dalam project.

---

## 🔐 Autentikasi & Otorisasi

- Autentikasi manual menggunakan *Auth* Laravel.
- Login & register dipisah untuk user dan admin.
- *Role-based auth* menggunakan field role pada tabel users dan middleware role.
- Middleware:
  - auth → memastikan user sudah login.
  - role:user → membatasi akses hanya untuk user biasa.
  - role:admin → membatasi akses hanya untuk admin.

---

## 🍪 Session & Cookies

- *Session* digunakan untuk menyimpan status login dan data user yang sedang aktif.
- *Cookies* digunakan, antara lain untuk:
  - Menyimpan token autologin (librarium_autologin).
  - Menyimpan statistik genre yang sering dipinjam user (librarium_genre_stats) agar sistem bisa memberikan rekomendasi buku.

---

## ✨ Fitur Utama

- Register & Login (user & admin).
- Dashboard admin dengan ringkasan data.
- Halaman Home:
  - Top buku berdasarkan jumlah peminjaman.
  - Rekomendasi buku berdasarkan genre favorit user (dari riwayat peminjaman & cookies).
  - Pengingat (reminder) peminjaman mendekati jatuh tempo.
- Manajemen profil & ganti password.
- Manajemen buku (Admin):
  - List buku
  - Tambah buku baru
  - Edit buku
  - Hapus buku
- Pencarian buku (search).
- Keranjang buku (cart) untuk user.
- Pengajuan peminjaman dari cart.
- Riwayat peminjaman + fitur perpanjang (extend) satu kali.
- Review & rating buku oleh user.

---


<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
