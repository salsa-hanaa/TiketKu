# TIKETKU — Online Ticket Booking & Management System

Aplikasi web pemesanan dan pengelolaan tiket acara berbasis **CodeIgniter 4**, **PHP 8.2+**, **MySQL/MariaDB**, dan **Bootstrap 5**, dibangun sesuai *PRD TIKETIN v1.0* (cakupan MVP bagian 15.1).  
Nama: Salsabila Hana Adniah  
NRP: 5025251191  
Kelas: PBKK C  

<p align="center">
  <a href="https://www.youtube.com/watch?v=lMBqbSR7R0Q">
    <img src="https://img.youtube.com/vi/lMBqbSR7R0Q/maxresdefault.jpg" width="600" alt="Video Demonstrasi">
  </a>
  <br>
  <em>Klik gambar di atas untuk menonton video demonstrasi di <a href="https://www.youtube.com/watch?v=lMBqbSR7R0Q">YouTube</a>.</em>
</p>

----------------------------------------------------------------------------------------------------------------------------------------------------

## Tampilan User
<img width="1814" height="957" alt="image" src="https://github.com/user-attachments/assets/1e5a9559-4228-4b2f-95d0-50de1ea871b2" />
<img width="1814" height="957" alt="image" src="https://github.com/user-attachments/assets/39571e4c-4a2f-42b2-8117-adcd6dc1ad5a" />
<img width="1814" height="957" alt="image" src="https://github.com/user-attachments/assets/25c07044-4bfc-46da-bea6-a0999bec3722" />
<img width="1814" height="957" alt="image" src="https://github.com/user-attachments/assets/2964a6b3-4b72-4e46-9b4d-226138d6e4f4" />
<img width="1814" height="957" alt="image" src="https://github.com/user-attachments/assets/18cd2c8c-0bec-421e-b57f-9fffa775ebeb" />
<img width="1814" height="957" alt="image" src="https://github.com/user-attachments/assets/5ec9626a-ca87-40ca-baf8-31c571588e76" />

## Tampilan Admin
<img width="1814" height="957" alt="image" src="https://github.com/user-attachments/assets/f0d6fd2f-fa06-4644-8c94-8bd4e6bbea83" />
<img width="1814" height="957" alt="image" src="https://github.com/user-attachments/assets/d680f261-572b-4603-8da8-25285a7a239f" />
<img width="1814" height="957" alt="image" src="https://github.com/user-attachments/assets/7e019dc9-fdd2-4c22-9317-fe3e0c1a1517" />
<img width="1814" height="957" alt="image" src="https://github.com/user-attachments/assets/664e8d26-306a-42d2-b092-22856c46dbf5" />



---

## 1. Fitur

| Modul | Yang tersedia |
|---|---|
| **Authentication** | Registrasi, login, logout, lupa & reset password (token 1 jam), pembatasan percobaan login, RBAC 4 role |
| **Event Management** | CRUD acara, upload poster (aman), kategori acara, jadwal, lokasi, status (draft → menunggu persetujuan → published → arsip/batal), pencarian & filter |
| **Ticket Management** | Kategori tiket (Early Bird/Regular/VIP), harga, kuota, periode jual, maks. per pesanan, aktif/nonaktif, sisa stok real-time |
| **Booking** | Pilih tiket → checkout (data pemesan & peserta) → nomor booking unik, reservasi stok atomik, batas bayar 15 menit, pembatalan, kedaluwarsa otomatis |
| **Payment** | VA BCA/BNI/Mandiri, QRIS, e-wallet, transfer manual; webhook ber-signature HMAC, idempotensi, verifikasi manual, refund, bukti transaksi |
| **E-Ticket** | Kode tiket unik, QR token acak 160-bit, tampilan di akun, unduh PDF (per tiket / per booking), kirim email (jika SMTP diatur) |
| **QR Validation** | Kamera pemindai di browser + input manual, cek keaslian/pembayaran/penggunaan, check-in atomik, riwayat & rekap kehadiran |
| **Reporting** | 7 laporan (acara, penjualan, pembayaran, pendapatan per acara, per kategori tiket, peserta, kehadiran) → PDF & Excel; dashboard statistik + grafik |
| **Audit** | Log aktivitas pengguna & log callback pembayaran |

## 2. Akun Demo

Semua akun memakai password **`password123`**.

| Role | Email | Catatan |
|---|---|---|
| Super Admin | `admin@tiketin.test` | Akses penuh |
| Event Organizer | `organizer@tiketin.test` | Pemilik 4 acara |
| Event Organizer | `organizer2@tiketin.test` | Pemilik 2 acara + 1 acara menunggu persetujuan |
| Ticket Officer | `officer@tiketin.test` | Ditugaskan di 3 acara |
| Customer | `customer@tiketin.test` | Sudah punya tiket & 1 booking pending |
| Customer | `siti@tiketin.test` | Sudah punya tiket |

## 3. Instalasi

### Kebutuhan
- PHP **8.2+** dengan ekstensi `intl`, `mbstring`, `mysqli`, `gd`, `zip`, `xml`, `fileinfo`, `curl`
- MySQL 8 / MariaDB 10.4+
- Composer (hanya jika folder `vendor/` belum ada)

> **XAMPP:** pastikan `extension=intl`, `extension=gd`, dan `extension=zip` tidak dikomentari di `php.ini`, lalu restart Apache.

### Langkah
```bash
# 1. (Lewati jika folder vendor/ sudah ada di paket ini)
composer install

# 2. Konfigurasi
cp env .env                 # Windows: copy env .env
php spark key:generate      # mengisi encryption.key di .env
#    lalu edit .env: database.default.username / password, tiketin.webhookSecret

# 3. Buat database kosong bernama "tiketin" (utf8mb4), lalu:
php spark migrate
php spark db:seed DatabaseSeeder

# 4. Jalankan
php spark serve             # buka http://localhost:8080
```

**Alternatif tanpa terminal (phpMyAdmin):** buat database `tiketin`, impor `database/tiketin.sql` (skema + data demo), salin `env` menjadi `.env` dan isi kredensial database.

**Memakai Apache/XAMPP langsung:** arahkan DocumentRoot / virtual host ke folder `public/` (bukan ke root proyek), lalu sesuaikan `app.baseURL` di `.env`.

### Cron (disarankan di server)
Booking yang lewat batas bayar sudah dikedaluwarsakan otomatis saat ada kunjungan, tetapi di produksi tambahkan cron tiap menit:
```
* * * * * cd /path/tiketin && php spark bookings:expire >> /dev/null 2>&1
```

## 4. Cara Mencoba Alur Lengkap

1. Login sebagai **customer** → buka acara → pilih jumlah tiket → **Pesan Sekarang**.
2. Isi data pemesan/peserta → **Buat Pesanan** (stok dikunci 15 menit).
3. Pilih metode pembayaran (mis. Virtual Account) → di halaman instruksi klik **Simulasikan Bayar Berhasil** (mode sandbox).
4. E-ticket langsung terbit → buka **Tiket Saya** → lihat QR atau unduh PDF.
5. Login sebagai **officer** → **Scan / Validasi QR** → pilih acara → nyalakan kamera (atau tempel token QR) → check-in. Scan kedua kalinya akan **ditolak**.
6. Login sebagai **admin/organizer** → lihat dashboard, laporan PDF/Excel, rekap kehadiran.

Untuk **transfer manual**: customer memilih "Transfer Bank", lalu admin/organizer menekan **Verifikasi** di menu Pembayaran.

## 5. Payment Gateway & Webhook

Bawaan memakai driver **sandbox** yang meniru gateway sungguhan:

- Endpoint: `POST /webhooks/payment` (tanpa sesi, dikecualikan dari CSRF)
- Header `X-Signature` = `HMAC-SHA256(raw_body, tiketin.webhookSecret)`
- Body: `{"event_id":"evt_..","reference":"PAY-..","status":"paid|failed|expired","amount":505000}`

Validasi yang dilakukan (PRD 11.5): signature, referensi & nominal harus cocok, transisi status sah, **idempotensi** per `event_id` (callback berulang tidak menerbitkan tiket ganda), dan semua callback dicatat di `payment_logs`.

Untuk gateway riil (Midtrans, Xendit, dll.) cukup sesuaikan `createCharge()` dan format/verifikasi notifikasi di `app/Services/PaymentService.php`; alur penerbitan tiket tidak perlu diubah.

## 6. Arsitektur

```
app/
├── Config/Tiketin.php        # konfigurasi bisnis (biaya admin, timeout, approval, gateway)
├── Config/Routes.php         # semua route (PRD bagian 10)
├── Controllers/              # portal publik & customer
│   └── Admin/                # portal manajemen (admin, organizer, officer)
├── Services/                 # LOGIKA BISNIS (bukan di controller)
│   ├── BookingService.php    # harga, reservasi stok atomik, expire/cancel
│   ├── PaymentService.php    # pembayaran, webhook, verifikasi, refund
│   ├── TicketService.php     # penerbitan e-ticket & check-in atomik
│   ├── QRCodeService.php     # gambar QR
│   ├── ETicketPdfService.php # PDF e-ticket (Dompdf)
│   ├── ReportService.php     # laporan + ekspor PDF/Excel + statistik dashboard
│   └── NotificationService.php
├── Filters/                  # AuthFilter, GuestFilter, RoleFilter (RBAC)
├── Models/                   # 13 model sesuai tabel PRD
├── Database/Migrations/      # 13 migrasi dengan FK, unique index, soft delete
├── Database/Seeds/           # data awal + demo (dibuat lewat Service Layer)
├── Commands/ExpireBookings.php
└── Views/                    # Bootstrap 5, responsif
database/
├── tiketin.sql               # skema + data demo (impor phpMyAdmin)
└── tiketin_schema.sql        # DDL saja
tests/                        # 45 test PHPUnit (unit, database, feature)
```

### ERD

```mermaid
erDiagram
    roles ||--o{ users : has
    users ||--o{ events : organizes
    event_categories ||--o{ events : groups
    events ||--o{ ticket_categories : offers
    users ||--o{ bookings : makes
    events ||--o{ bookings : receives
    bookings ||--o{ booking_items : contains
    ticket_categories ||--o{ booking_items : sold_as
    bookings ||--o{ payments : paid_by
    payments ||--o{ payment_logs : logs
    booking_items ||--o{ e_tickets : issues
    e_tickets ||--o{ check_ins : validated_by
    users ||--o{ check_ins : scans
    users ||--o{ activity_logs : performs
    events ||--o{ event_officers : staffed_by
    users ||--o{ event_officers : assigned
```

## 7. Keamanan & Integritas Data

- Password di-hash `password_hash()` (bcrypt), rehash otomatis; sesi diregenerasi saat login.
- CSRF aktif global (kecuali webhook), validasi input di server, query builder/parameter binding (anti SQL injection), `esc()` di semua view (anti XSS), *secure headers*.
- **Stok:** `UPDATE ... WHERE quota - reserved_qty - sold_qty >= qty` di dalam transaksi DB → tidak bisa oversell walau request bersamaan (diuji 20 proses paralel untuk kuota 5 → tepat 5 berhasil).
- **Check-in:** `UPDATE e_tickets SET status='used' WHERE id=? AND status='valid'` → hanya satu petugas yang berhasil walau scan bersamaan.
- **Otorisasi berbasis kepemilikan:** organizer hanya melihat acaranya, officer hanya acara yang ditugaskan, customer hanya booking/tiketnya sendiri.
- **Upload poster:** validasi MIME + ekstensi + `getimagesize()`, nama file acak dengan ekstensi dari whitelist, folder `uploads/` diblokir dari eksekusi script (`.htaccess`).
- Snapshot harga di `booking_items`; soft delete untuk data master; acara yang sudah punya transaksi diarsipkan, bukan dihapus.

## 8. Pengujian

Buat database kosong `tiketin_test` (akan di-reset setiap test), sesuaikan kredensial di `phpunit.dist.xml` bila perlu, lalu:

```bash
composer install            # memasang phpunit (require-dev)
vendor/bin/phpunit --testdox
```

Cakupan test: perhitungan harga & stok, booking/reservasi/expire/anti-oversell, callback pembayaran (signature, nominal, replay, expired, refund), e-ticket & QR, check-in & pencegahan penggunaan ulang, laporan & ekspor, autentikasi & RBAC.

## 9. Deployment Produksi (ringkas)

- `CI_ENVIRONMENT = production`, `app.forceGlobalSecureRequests = true` (HTTPS wajib).
- Ganti `tiketin.webhookSecret` dengan string acak panjang; isi konfigurasi SMTP agar e-ticket terkirim via email.
- DocumentRoot ke `public/`; `writable/` dapat ditulis web server; aktifkan cron `bookings:expire`.
- Backup database terjadwal (mis. `mysqldump` harian) dan uji pemulihannya.

## 10. Pengembangan Berikutnya (PRD 15.2)

Promo/voucher (kolom `discount` sudah tersedia), integrasi gateway riil, notifikasi WhatsApp, refund otomatis, seating plan, aplikasi mobile.
# TiketKu
