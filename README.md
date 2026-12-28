# Eco-Recycle

Aplikasi web pengelolaan sampah berbasis poin dan kolaborasi mitra yang dibangun untuk kompetisi Web Development bertema **"Empowering Innovation Through Technology"**. Platform ini mendorong masyarakat memilah sampah, menjadwalkan penjemputan atau drop-off, dan menukarkan poin menjadi voucher Eco-Cup di kafe mitra.

## Live Demo
* Website: [https://eco-recycle.my.id](https://eco-recycle.my.id)

## Akun Demo

Gunakan akun berikut untuk mencoba setiap peran (role) di aplikasi:

| Role | Email | Password |
| :--- | :--- | :--- |
| **Pribadi (Customer)** | `isi-email-customer` | `isi-password` |
| **Mitra Kurir** | `isi-email-kurir` | `isi-password` |
| **Mitra Kafe** | `isi-email-kafe` | `isi-password` |
| **Admin** | `isi-email-admin` | `isi-password` |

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
   *(Pengguna
