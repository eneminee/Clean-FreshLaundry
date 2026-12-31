# Clean & Fresh Laundry

Sistem informasi pesanan laundry berbasis web untuk mencatat pesanan, mencetak nota, memantau status cucian, dan merekap pendapatan.

**Demo:** https://clean-freshlaundry-production.up.railway.app/

## Latar Belakang

Pencatatan dengan nota fisik membuat nota mudah hilang atau tertukar, dan pelanggan harus datang berulang kali untuk menanyakan status cucian.

## Fitur

**Admin**

- Login dan logout
- Kelola layanan (rentang harga dan durasi)
- Catat pesanan dengan pembayaran belum bayar, DP, atau lunas
- Cetak nota pelanggan dan label cucian
- Ubah status: diterima → diproses → selesai → diambil
- Kirim info pesanan lewat WhatsApp (manual)
- Laporan harian dan bulanan, ekspor CSV, simpan PDF

**Pelanggan**

- Cek status cucian dengan kode nota di `/cek`, tanpa login

## Tampilan

### Dashboard

![Dashboard](docs/screenshots/dashboard.png)

### Daftar Pesanan

![Pesanan](docs/screenshots/pesanan.png)

### Cetak Nota

![Nota](docs/screenshots/nota.png)

### Cek Status

![Cek Status](docs/screenshots/cek-status.png)

### Tampilan Ponsel

<img src="docs/screenshots/mobile.png" alt="Tampilan ponsel" width="300">

## Teknologi

| Bagian    | Teknologi                     |
| --------- | ----------------------------- |
| Bahasa    | PHP 8.4.1 atau lebih baru     |
| Framework | Laravel 13                    |
| Database  | MySQL                         |
| Tampilan  | Blade, Bootstrap 5, Chart.js  |
| Hosting   | Railway (Dockerfile, PHP 8.5) |

## Struktur Proyek

```
app/Http/Controllers   logika aplikasi
app/Models             User, Customer, Service, Order
database/migrations    struktur database
resources/views        tampilan Blade
routes/web.php         daftar route
docs/                  dokumentasi
```

## Database

```mermaid
erDiagram
    USERS ||--o{ ORDERS : mencatat
    CUSTOMERS ||--o{ ORDERS : memesan
    SERVICES ||--o{ ORDERS : dipilih
    USERS {
        bigint id PK
        string name
        string email UK
        string password
    }
    CUSTOMERS {
        bigint id PK
        string name
        string phone UK
    }
    SERVICES {
        bigint id PK
        string name
        string unit
        int price
        int price_max
        int duration_hours
    }
    ORDERS {
        bigint id PK
        string code UK
        bigint customer_id FK
        bigint service_id FK
        bigint user_id FK
        decimal quantity
        int unit_price
        int total
        int paid_amount
        string status
        string payment_status
        datetime estimated_at
        text condition_note
    }
```

## Instalasi Lokal

Kebutuhan: PHP, Composer, dan MySQL.

```bash
git clone https://github.com/eneminee/Clean-FreshLaundry.git
cd Clean-FreshLaundry
composer install
cp .env.example .env
php artisan key:generate
```

Buat database `laundry`, lalu atur `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laundry
DB_USERNAME=root
DB_PASSWORD=
ADMIN_PASSWORD=isi-password-anda
```

```bash
php artisan migrate
php artisan serve
```

Buka `http://127.0.0.1:8000` dan login dengan `admin@laundry.test` serta password pada `ADMIN_PASSWORD`.

## Deployment (Railway)

1. Buat proyek dari repositori ini, lalu tambahkan database MySQL.
2. Isi variabel pada layanan aplikasi:

| Variabel         | Nilai                                   |
| ---------------- | --------------------------------------- |
| `APP_KEY`        | hasil `php artisan key:generate --show` |
| `APP_ENV`        | `production`                            |
| `APP_DEBUG`      | `false`                                 |
| `APP_URL`        | domain aplikasi, diawali `https://`     |
| `DB_CONNECTION`  | `mysql`                                 |
| `DB_URL`         | `${{MySQL.MYSQL_URL}}`                  |
| `ADMIN_PASSWORD` | password admin                          |

3. Deploy, lalu buat domain di **Settings → Networking**. Migration berjalan otomatis.

## Cara Penggunaan

1. Admin login, lalu menambahkan layanan.
2. Admin memeriksa dan menimbang pakaian, mencatat pesanan, lalu mencetak nota.
3. Admin memperbarui status dan menerima pelunasan.
4. Pelanggan mengecek status dengan kode nota.
5. Admin melihat dan mengekspor laporan.

## Pengujian

Pengujian black-box TC01–TC19 di lingkungan lokal mencakup layanan, pesanan, pembayaran, cek status, dan laporan. Seluruh skenario lulus.

## Keterbatasan dan Rencana

- Satu nota hanya memuat satu layanan.
- Notifikasi WhatsApp belum otomatis.
- Baru ada satu akun admin.
- Server masih memakai `php artisan serve` pada masa uji coba Railway.

## Tim

| Nama                | Bagian                              |
| ------------------- | ----------------------------------- |
| Aulia Febriani      | Analisis masalah dan kebutuhan      |
| Dea Sandrawati      | Perancangan sistem                  |
| Fatma Setiawati     | Login dan layanan                   |
| Tri Okta Anggraini  | Pesanan, pembayaran, dan cek status |
| Moch Rifandi Husein | Laporan, tampilan, dan UAT          |

Tabel ini menunjukkan bagian yang menjadi tanggung jawab tiap anggota.

## Bantuan Pengembangan

- **Claude:** perencanaan, kode database dan login, perancangan, dan dokumentasi
- **Antigravity:** kode modul dan tampilan
- **Pihak kelompok:** instalasi, konfigurasi, dan pengujian
