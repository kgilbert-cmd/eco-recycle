# Eco-Recycle

Aplikasi web pengelolaan sampah berbasis poin dan kolaborasi mitra yang dibangun untuk kompetisi Web Development bertema **"Empowering Innovation Through Technology"**. Platform ini mendorong masyarakat memilah sampah, menjadwalkan penjemputan atau drop-off, dan menukarkan poin menjadi voucher Eco-Cup di kafe mitra.

## Live Demo
* Website: [https://eco-recycle.my.id](https://eco-recycle.my.id)

## Akun Demo

Gunakan akun berikut untuk mencoba setiap peran (role) di aplikasi:

| Role | Email | Password |
| :--- | :--- | :--- |
| **Pribadi (Customer)** | `bryanhartono@gmail.com` | `password123` |
| **Mitra Kurir Pusat** | `kurir.pusat@ecorecycle.id` | `password` |
| **Mitra Kurir Timur** | `kurir.timur@ecorecycle.id` | `password` |
| **Mitra Kurir Barat** | `kurir.barat@ecorecycle.id` | `password` |
| **Mitra Kurir Selatan** | `kurir.selatan@ecorecycle.id` | `password` |
| **Mitra Kurir Utara** | `kurir.utara@ecorecycle.id` | `password` |
| **Mitra Kafe** | `maisonkafe@gmail.com` | `password123` |
| **Admin** | `admin@ecorecycle.id` | `password123` |

## Cara Menggunakan Website (Step-by-Step)

### 1. Pribadi (Customer)
1. **Login / Daftar:** Masuk menggunakan akun Customer di halaman login.
2. **Pilih Jenis & Jadwal Sampah:** Tentukan jenis sampah yang sudah dipilah, lalu jadwalkan penjemputan (*pickup*) atau pengantaran (*drop-off*).
3. **Kumpulkan Poin:** Setelah setoran sampah diverifikasi dan selesai, poin akan otomatis masuk ke saldo akunmu.
4. **Tukar Voucher:** Buka menu **Katalog Voucher & Reward**, pilih kafe mitra (bisa gunakan **Filter Kafe**), lalu klik **Tukar Voucher**.
5. **Gunakan Voucher:** Tunjukkan voucher yang sudah ditukar ke kasir kafe mitra saat membeli minuman dengan Eco-Cup.

### 2. Mitra Kurir
1. **Login:** Masuk menggunakan akun Mitra Kurir.
2. **Cek Tugas Jemput:** Lihat daftar permintaan penjemputan (*pickup*) sampah dari Customer.
3. **Proses & Verifikasi:** Datangi lokasi Customer, terima/timbang sampah yang sudah dipilah, lalu perbarui status pesanan hingga selesai agar poin masuk ke akun Customer.

### 3. Mitra Kafe
1. **Login:** Masuk menggunakan akun Mitra Kafe.
2. **Kelola Voucher:** Tambahkan atau atur voucher promo Eco-Cup beserta jumlah poin yang dibutuhkan dan masa berlakunya.
3. **Validasi Penukaran:** Verifikasi voucher yang ditunjukkan oleh Customer saat melakukan transaksi di kafe.

### 4. Admin
1. **Login:** Masuk menggunakan akun Admin.
2. **Monitoring Sistem:** Pantau aktivitas pengguna, mitra kurir, mitra kafe, serta transaksi penukaran voucher secara menyeluruh.
3. **Manajemen Data:** Kelola data pengguna, mitra, dan katalog reward agar ekosistem berjalan lancar.

## Fitur Utama
* **Multi-Role Dashboard:** Antarmuka terpisah untuk **Pribadi (Customer)**, **Mitra Kurir**, **Mitra Kafe**, dan **Admin**.
* **Pemilahan & Penjadwalan Sampah:** Pengguna dapat memilih jenis sampah serta menjadwalkan penjemputan (*pickup*) atau pengantaran (*drop-off*).
* **Sistem Poin & Voucher:** Setiap setoran sampah menghasilkan poin yang dapat ditukar menjadi voucher di kafe mitra.
* **Custom Global Cursor:** Menggunakan kursor maskot Beno (`cursor-beno-32.png`) di seluruh halaman melalui partial Blade (`resources/views/partials/cursor.blade.php`).

## Tech Stack
* **Backend:** Laravel (PHP), MySQL
* **Frontend:** Blade, Tailwind CSS, Alpine.js, Vite
* **Local Environment:** Laravel Herd, VS Code, Git & GitHub
* **Production:** cPanel (`eco-recycle.my.id`)

## Panduan Desain
* **Palet Warna:**
  * Dark Green: `#2E5339`
  * Light Green: `#8BB882`
  * Warm Off-White / Cream: `#F3EDE0`
* **Tipografi:** `Lora` / `Merriweather` (Heading), `Inter` (Body)

## Cara Menjalankan di Lokal
1. **Clone repository:**
   ```bash
   git clone [https://github.com/kgilbert-cmd/eco-recycle.git](https://github.com/kgilbert-cmd/eco-recycle.git)
   cd eco-recycle
   ```

2. **Install dependency PHP & Node:**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi file `.env`:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database MySQL di file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=eco_recycle
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Migrasi database & seeder:**
   ```bash
   php artisan migrate --seed
   ```

5. **Build asset frontend:**
   ```bash
   npm run build
   ```
   *(Pengguna Windows PowerShell yang terkena blokir script dapat memakai `npm.cmd run build`).*

6. **Bersihkan cache (opsional jika tampilan belum berubah):**
   ```bash
   php artisan optimize:clear
   ```

7. **Akses aplikasi:**
   Buka melalui Laravel Herd (`http://eco-recycle.test`) atau jalankan `php artisan serve`.
