# FP_5025251190_5025251070_Ticketing

| | |
|---|---|
| Kelompok | Pandutama Putra Difira - 5025251070<br>Sayyid Faiz Al Izzuddin - 5025251190 |
| Front end | React + Vite + Tailwind CSS (folder `hotel_frontend`) |
| Back end | PHP + MySQL, REST API berformat JSON (folder `hotel_backend`) |

---

## Pengertian 
**TCariHotel** adalah aplikasi web untuk mencari hotel berdasarkan kota, melihat kamar yang masih tersedia pada tanggal tertentu, lalu memesannya secara online. Aplikasi terdiri dari dua bagian:

- **Front end** berupa *single page application* (SPA) React yang dipakai pengguna dan admin.
- **Back end** berupa REST API PHP yang menyimpan data di MySQL dan mengelola autentikasi berbasis sesi.

Tersedia dua jenis akun: **user** (pemesan) dan **admin** (pengelola data hotel, kamar, dan booking).

## Tujuan 
- Memudahkan pengguna menemukan hotel di tiga kota (Jakarta, Surabaya, Yogyakarta) dan memesan kamar tanpa datang langsung.
- Menampilkan **ketersediaan kamar yang akurat per tanggal**, sehingga satu kamar tidak bisa dipesan melebihi kuotanya.
- Memberi admin alat untuk mengelola hotel, kamar, foto, dan status booking dalam satu tempat.

## Struktur Navigasi

```
TCariHotel
├── Navbar (selalu tampil)
│   ├── Logo -> Home
│   ├── Belum login : Masuk | Daftar
│   └── Sudah login : Pesanan saya | Admin (khusus admin) | Halo, {nama} | Keluar
│
├── Beranda (home) -> pilih kota, slide foto hotel
│   └── Daftar Hotel (hotels) -> hotel pada kota terpilih
│       └── Daftar Kamar (rooms) -> pilih tanggal, jumlah kamar, pesan
│           └── Pesanan Saya (orders)
├── Login (login)
├── Register (register)
└── Admin (admin) ->hanya untuk akun admin
    ├── Tab Booking
    ├── Tab Hotel
    └── Tab Kamar
```

| Halaman | Nama  | File |
|---|---|---|
| Home | `home` | `src/pages/Home.jsx` |
| Daftar hotel | `hotels` | `src/pages/Hotels.jsx` |
| Daftar kamar dan form booking | `rooms` | `src/pages/Rooms.jsx` |
| Pesanan saya | `orders` | `src/pages/Orders.jsx` |
| Masuk | `login` | `src/pages/Login.jsx` |
| Daftar akun | `register` | `src/pages/Register.jsx` |
| Admin | `admin` | `src/pages/Admin.jsx`, `src/pages/admin/*` |

## Fitur

### Pengguna
- **Pencarian berdasarkan kota** (Jakarta, Surabaya, Yogyakarta).
- **Daftar hotel** lengkap dengan bintang, deskripsi, dan foto.
- **Daftar kamar** dengan harga per malam, status, dan **sisa kuota sesuai tanggal** check-in dan lama menginap.
- **Booking kamar**: pilih tanggal, lama menginap, dan jumlah kamar. Total harga dihitung otomatis.
- **Registrasi, login, logout**. Booking hanya bisa dilakukan setelah login. Jika belum login, pengguna diarahkan ke halaman login lalu dikembalikan ke halaman kamar.
- **Pesanan saya**: daftar booking milik sendiri beserta status (`pending`, `confirmed`, `cancelled`) dan pembatalan booking.
- **Sesi tetap terjaga** saat halaman di refresh.

### Admin
- **Mengelola hotel**: tambah, ubah, hapus, dan unggah foto.
- **Mengelola kamar** per hotel: tipe, harga, kuota, status (`Tersedia`/`Terisi`), deskripsi, foto.
- **Mengelola booking**: melihat semua booking dari semua pengguna dan mengubah statusnya.

### Aspek tambahan
- **PWA / offline**: manifest, service worker, dan halaman offline.
- **Responsif**: tampilan menyesuaikan layar HP, tablet, dan desktop.
- **Aksesibilitas dasar**: label pada form, atribut `aria` pada pesan status, dan semua tombol dapat dijangkau keyboard.

## Alur User

```mermaid
flowchart TD
    A[Home] --> B[Pilih kota]
    B --> C[Daftar hotel]
    C --> D[Pilih hotel]
    D --> E[Daftar kamar]
    E --> F[Pilih tanggal dan lama menginap]
    F --> G{Sudah login?}
    G -- Belum --> H[Login atau Register]
    H --> E
    G -- Sudah --> I[Pilih jumlah kamar lalu Pesan]
    I --> J{Kuota cukup?}
    J -- Tidak --> K[Pesan error kuota]
    K --> F
    J -- Ya --> L[Booking dibuat, status pending, kode booking HTL-...]
    L --> M[Pesanan saya]
    M --> N[Admin mengonfirmasi atau user membatalkan]
```

**Langkah singkat (user):**
1. Buka home, pilih kota, klik `Ayo cari`.
2. Pilih hotel, lalu pilih tanggal check-in dan lama menginap.
3. Pilih kamar yang tersedia dan jumlahnya, lalu klik `Pesan sekarang` (login dulu kalo belum).
4. Booking tersimpan dengan status `pending` dan mendapat kode unik, misalnya `HTL-20261219-A1B2C3`.
5. Pantau atau batalkan booking di `Pesanan saya`.

**Langkah singkat (admin):** login dengan akun admin, buka menu **Admin**, lalu kelola data pada tab Booking, Hotel, dan Kamar.

## Rancangan Data

### ERD

```mermaid
erDiagram
    users {
        int id PK
        varchar nama
        varchar email UK
        varchar nomor_telp
        varchar sandi "hash password"
        enum hak "admin atau user"
        timestamp created_at
    }
    lokasi {
        int id PK
        varchar nama_kota
    }
    hotel {
        int id PK
        int lokasi_id FK
        varchar nama
        int jumlah_kamar
        tinyint bintang
        text deskripsi
        varchar foto
    }
    kamar {
        int id PK
        int hotel_id FK
        varchar tipe_kamar
        decimal harga "per malam"
        int kuota
        varchar status_kamar "Tersedia atau Terisi"
        varchar foto
        text deskripsi
    }
    bookings {
        int id PK
        int user_id FK
        varchar booking_code UK "HTL-YYYYMMDD-XXXXXX"
        date cek_in
        date cek_out
        decimal harga_total
        enum status_pembayaran "pending, confirmed, cancelled"
        timestamp created_at
    }
    booking_items {
        int id PK
        int booking_id FK
        int kamar_id FK
        int jumlah_kamar
        int durasi "jumlah malam"
        decimal subtotal
    }

    users ||--o{ bookings : membuat
    lokasi ||--o{ hotel : memiliki
    hotel ||--o{ kamar : memiliki
    bookings ||--|{ booking_items : berisi
    kamar ||--o{ booking_items : dipesan
```


## Keamanan dan Kepemilikan Data

### Kepemilikan data
| Data | Pemilik | Siapa yang boleh mengakses |
|---|---|---|
| Akun (`users`) | Pemilik akun | Diri sendiri (lewat `me.php`) |
| Booking | Pengguna yang membuatnya | Pemilik dapat melihat dan membatalkan. Admin dapat melihat semua dan mengubah status |
| Hotel, kamar, foto | Admin | Semua orang boleh **melihat**. Hanya admin yang boleh menambah, mengubah, dan menghapus |
| Daftar kota | Sistem | Semua orang boleh melihat |

### Mekanisme keamanan yang diterapkan
- **Password di-hash** dengan `password_hash()` dan diverifikasi dengan `password_verify()`. Sandi asli tidak pernah disimpan.
- **Autentikasi sesi PHP**. Cookie sesi bersifat `HttpOnly`, dan `Secure` bila memakai HTTPS.
- **Kontrol akses berbasis peran** di sisi server (`requireLogin()` dan `requireAdmin()`). Pembatasan di front end hanya untuk tampilan, sedangkan penegakannya ada di back end.
- **Isolasi data booking**: daftar booking difilter berdasarkan `user_id` sesi, dan pembatalan dicek terhadap pemilik booking.
- **Prepared statement (PDO)** pada semua query untuk mencegah SQL injection.
- **Validasi input**: format email, format dan urutan tanggal, jumlah kamar, dan kelengkapan field.
- **Transaksi dan penguncian baris** (`FOR UPDATE`) saat booking agar dua pemesan tidak mengambil kuota terakhir secara bersamaan.
- **Validasi upload foto**: hanya `jpg`, `jpeg`, `png`, `webp`, maksimal 2 MB, dan hanya admin.
- **Proxy Vite** membuat front end dan API terlihat satu origin sehingga cookie sesi ikut terkirim.
- Layanan offline **tidak menyimpan data pribadi** (daftar pesanan) di cache service worker.

## Teknologi

| Lapisan | Teknologi |
|---|---|
| Front end | React , Vite , Tailwind CSS |
| Offline / PWA | Web App Manifest, Service Worker (`public/sw.js`), Cache API |
| Back end | PHP (PDO), REST API JSON, sesi PHP |
| Database | MySQL |

## Kriteria Proyek

### Kriteria wajib
- Implement CRUD
- Modular
- Responsive
- Media Support
- Framework-based
- Interactivity
- Deployability

### Kriteria tambahan
- Offline-capability
- Accessibility-friendly
- Testability

## Endpoint API

**Format respons**
```json
{ "status": "success", "message": "pesan", "data": {} }
```
`status` bernilai `success` atau `error`. Kode HTTP yang dipakai: `200`, `201`, `400` (input salah), `401` (belum login), `403` (bukan admin atau bukan pemilik), `404`, `405`, `409` (konflik: email ganda atau kuota habis), `500`.

**Akses:** 
- `Publik` = tanpa login 
- `User` = harus login
- `Admin` = hanya admin.

### Autentikasi
| Method | Endpoint | Akses | Body / Parameter | Keterangan |
|---|---|---|---|---|
| POST | `/register.php` | Publik | `nama`, `email`, `nomor_telp`, `sandi` | Membuat akun user. `409` bila email sudah terdaftar |
| POST | `/login.php` | Publik | `email`, `sandi` | Membuat sesi, mengembalikan `id`, `nama`, `email`, `hak` |
| POST | `/logout.php` | Publik | - | Menghapus sesi |
| GET | `/me.php` | User | - | Data pengguna yang sedang login. `401` bila belum login |

### Lokasi dan Hotel
| Method | Endpoint | Akses | Body / Parameter | Keterangan |
|---|---|---|---|---|
| GET | `/locations.php` | Publik | - | Daftar kota |
| GET | `/hotel.php` | Publik | `?lokasi_id=` (opsional) | Daftar hotel, dapat difilter per kota |
| POST | `/hotel.php` | Admin | `lokasi_id`, `nama`, `jumlah_kamar`, `bintang`, `deskripsi`, `foto` | Tambah hotel (`201`) |
| PUT | `/hotel.php` | Admin | `id` + field di atas | Ubah hotel |
| DELETE | `/hotel.php` | Admin | `?id=` | Hapus hotel beserta kamarnya |

### Kamar
| Method | Endpoint | Akses | Body / Parameter | Keterangan |
|---|---|---|---|---|
| GET | `/kamar.php` | Publik | `?hotel_id=` `&cek_in=YYYY-MM-DD` `&cek_out=YYYY-MM-DD` | Daftar kamar. Bila tanggal diberikan, ditambah `terpakai`, `sisa_kuota`, `durasi`, `estimasi_harga`, `tersedia` |
| POST | `/kamar.php` | Admin | `hotel_id`, `tipe_kamar`, `harga`, `kuota`, `status_kamar`, `foto`, `deskripsi` | Tambah kamar (`201`) |
| PUT | `/kamar.php` | Admin | `id` + field di atas | Ubah kamar |
| DELETE | `/kamar.php` | Admin | `?id=` | Hapus kamar |

### Booking
| Method | Endpoint | Akses | Body / Parameter | Keterangan |
|---|---|---|---|---|
| GET | `/bookings.php` | User | `?status=` (opsional) | Daftar booking milik sendiri beserta item-nya |
| GET | `/bookings.php?all=1` | Admin | `?all=1` | Semua booking dari semua pengguna |
| GET | `/bookings.php?booking_code=` | Publik | `booking_code` | Detail satu booking (e-ticket). Lihat bagian keterbatasan keamanan |
| POST | `/bookings.php` | User | `cek_in`, `cek_out`, `items: [{ kamar_id, jumlah_kamar }]` | Membuat booking berstatus `pending`, mengembalikan detail beserta `booking_code`. `409` bila kuota tidak cukup, `400` bila tanggal tidak valid |
| PUT | `/bookings.php` | Pemilik / Admin | `id` atau `booking_code`, lalu `action: "cancel"` | Membatalkan booking |
| PUT | `/bookings.php` | Admin | `id`, `status_pembayaran` (`pending`/`confirmed`/`cancelled`) | Mengubah status. User biasa hanya boleh ke `cancelled` |

### Unggah foto
| Method | Endpoint | Akses | Body | Keterangan |
|---|---|---|---|---|
| POST | `/uploads.php` | Admin | `multipart/form-data`, field `foto` | `jpg`/`jpeg`/`png`/`webp`, maks 2 MB. Mengembalikan `{ "foto": "uploads/img_xxx.jpg" }` yang diisikan ke kolom `foto` hotel atau kamar |

## Struktur Folder
```
FP_5025251190_5025251070_Ticketing/
├── docs/
│   ├── asistensi/             sketsa dan checklist
│   └── testing/               hasil pengujian
├── hotel_backend/
│   ├── api/                   bookings, hotel, kamar, locations, login,
│   │                          logout, me, register, uploads (.php)
│   ├── config/                database.php, helpers.php
│   ├── database/              db_hotel.sql
│   ├── uploads/               foto hasil unggahan admin
│   └── .htaccess              konfigurasi Apache
├── hotel_frontend/
│   ├── public/                sw.js, manifest.json, icons/, image/
│   ├── src/
│   │   ├── pages/             satu file per halaman (+ admin/)
│   │   ├── components/        Status, Cover
│   │   ├── lib/               format, useLoad, ui (class Tailwind)
│   │   ├── api.js             semua pemanggilan API
│   │   ├── App.jsx            navbar dan routing berbasis state
│   │   ├── main.jsx           entry point dan pendaftaran service worker
│   │   └── styles.css
│   ├── index.html
│   ├── vite.config.js         proxy /api dan /uploads ke back end
│   └── package.json
├── index.php                  uji koneksi database
├── .gitignore
└── README.md
```

## Video Demo
https://drive.google.com/file/d/1YPgAq3ntCP4ZP8Q-RTCxOdwP7tRJiSZg/view?usp=sharing

## Penggunaan AI
Memakai Claude (https://claude.ai/share/25b76156-31f0-4008-9b46-8914d8921474)
