# Eco-Recycle

Platform pengelolaan sampah berbasis poin dan kolaborasi mitra untuk warga Kota Surabaya. Eco-Recycle memudahkan masyarakat memilah sampah dari rumah, menjadwalkan penjemputan kurir atau drop-off di Eco-Hub Surabaya Barat menuju TPA Benowo, menukarkan poin menjadi voucher Eco-Cup, serta menikmati promo Bring Your Own Tumbler (BYOT) di kafe mitra.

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

### A. Menjelajahi Landing Page (`eco-recycle.my.id`)
Saat pertama kali membuka [https://eco-recycle.my.id](https://eco-recycle.my.id), pengguna akan langsung diarahkan ke halaman utama dengan urutan fitur sebagai berikut:

1. **Beranda (Hero) & Titik Drop-Off:**  
   Lihat ringkasan layanan, informasi lokasi **Eco-Hub Surabaya Barat** (`Jl. Raya Lontar No. 128, Kec. Sambikerep`, operasional `07.00 – 17.00 WIB`), kontribusi komunitas secara *live*, serta deretan logo mitra resmi Eco-Cup (*Fore Coffee, Titik Koma, Kopi Kenangan, Tomoro Coffee, Janji Jiwa, Point Coffee*). Klik **`Mulai Setor Sekarang`** untuk langsung mulai, **`Daftar Warga`** untuk membuat akun baru, atau **`Masuk`** jika sudah memiliki akun.
2. **Apa itu Eco-Recycle & Kalkulator Pengurangan Emisi Karbon:**  
   Geser slider berat untuk **Plastik PET**, **Kardus & Kertas**, **Kaleng & Logam**, dan **Botol Kaca** untuk melihat simulasi total sampah (kg), pengurangan emisi karbon ($\text{CO}_2\text{e}$), estimasi setara serapan pohon, penghematan emisi motor, dan bonus poin secara *real-time*.
3. **Program 3R (Recycle, Reduce, Reuse):**  
   Pelajari tiga aksi nyata yang tersedia: penjemputan terjadwal (*Pickup Rumah* `7–20 kg` / *Drop-off Eco-Hub* `0.1–100 kg`), promo **Eco-Cup & Voucher Kafe** (akses **Bronze Tier** & **Silver Tier** untuk `5.000+ Pts`), serta tips penggunaan ulang kemasan.
4. **Estimasi Poin per Kilogram & 3 Langkah Setor Sampah:**  
   Cek tarif penukaran poin transparan per kategori:
   * **Plastik:** `500 Pts / kg`
   * **Kertas & Kardus:** `300 Pts / kg`
   * **Logam & Kaleng:** `800 Pts / kg`
   * **Kaca / Botol:** `400 Pts / kg`
5. **Leaderboard (Top 3 Pahlawan Lingkungan Surabaya):**  
   Pantau peringkat warga dengan kontribusi poin tertinggi beserta status tier mereka (**Bronze Tier** atau **Silver Tier**).
6. **Kemitraan Kafe Mitra Eco-Cup:**  
   Bagi pemilik kafe yang ingin bergabung, gulir ke bagian bawah dan klik **`Ajukan Kerja Sama Kafe →`** untuk mendaftar sebagai mitra Eco-Cup.

---

### B. Alur Penggunaan Berdasarkan Role

#### 1. Warga (Customer)
1. **Login / Daftar:** Klik **`Masuk`** atau **`Daftar Warga`** di navbar landing page.
2. **Cek Saldo Poin & Status Tier:** Di bagian atas dashboard warga, pengguna dapat melihat total **Saldo Poin Eco-Recycle** dan status tier saat ini (**Bronze Tier** di bawah `5.000 Pts` lengkap dengan *progress bar*, atau **Silver Tier** untuk `5.000+ Pts` dengan akses penuh ke semua voucher). Tersedia juga tombol cepat **`+ Jadwalkan Setor`**, **`+ Setor Sampah`**, dan **`Tukar Poin`**.
3. **Pilih Aksi Ramah Lingkungan:**
   * **Penjemputan Sampah (Recycle):** Klik **`+ Setor Sekarang`** untuk memilah sampah anorganik dan memilih metode pengantaran ke **Eco-Hub Surabaya Barat (Drop-off)** atau penjemputan oleh kurir keliling **(Pickup)**. Klik **`Riwayat`** untuk memantau status dan histori setoran.
   * **Eco-Cup & Reward (Reduce):** Klik **`Katalog Voucher`** untuk menukarkan poin dengan voucher potongan harga minuman di kafe mitra (tersedia fitur **Filter Kafe**), atau klik **`Scan QR`** di kasir kafe mitra untuk langsung mendapatkan voucher saat membawa tumbler sendiri (*BYOT*).
4. **Pantau Leaderboard Warga:** Gulir ke bawah untuk melihat **Papan Peringkat Pahlawan Lingkungan** bulanan (lengkap dengan filter bulan & tahun, peringkat pribadi saat ini, daftar 3 besar, serta tabel klasemen warga).

#### 2. Mitra Kurir
1. **Login Sesuai Wilayah (5 Akun Terpisah):** Sistem menyediakan **5 akun kurir berbeda** berdasarkan zona tugas yang sudah terkunci otomatis: **Surabaya Pusat**, **Surabaya Barat**, **Surabaya Timur**, **Surabaya Selatan**, dan **Surabaya Utara**. Setiap pesanan warga otomatis masuk ke akun kurir yang sesuai dengan wilayahnya.
2. **Cek Jadwal & Ringkasan Tugas:** Pilih **Tanggal** serta sesi penjemputan (**Sesi Pagi** `08:00 – 11:00` atau **Sesi Sore** `13:30 – 16:30`). Dashboard akan langsung menampilkan jumlah titik jemput, total perkiraan muatan (kg), estimasi jarak rute (km), dan tujuan akhir armada (**TPA Benowo**).
3. **Lihat Peta & Urutan Rute:** Pantau lokasi warga pada peta (berangkat dari *Pos Start* `Eco-Hub Surabaya Barat — Jl. Raya Lontar No. 128, Kec. Sambikerep` hingga **TPA Benowo**). Daftar penjemputan otomatis diurutkan dari titik terdekat. Klik **`Navigasi Maps`** untuk membuka arah ke rumah warga, atau klik **`Rute TPA →`** setelah semua titik selesai dijemput.
4. **Timbang & Selesaikan Pesanan:** Setelah tiba di lokasi dan menimbang sampah, masukkan berat aktual (kg) pada kartu pesanan lalu klik **`✓ Selesai`**. Poin akan otomatis masuk ke saldo warga.
5. **Ajukan Pindah Jadwal (*Reschedule*):** Jika ada kendala saat penjemputan, klik **`Reschedule / Pindah Jadwal`**, pilih **Tanggal Baru**, **Sesi**, dan **Alasan**, lalu klik **`Kirim Permintaan`**. Warga diberi waktu `24 jam` untuk menyetujui atau memilih sesi lain (jika tidak direspons, pesanan dibatalkan otomatis).

#### 3. Mitra Kafe
1. **Pendaftaran & Persetujuan Admin:** Setelah mendaftarkan email dan data kafe melalui form pengajuan kerja sama, tunggu persetujuan (*acc*) dari **Admin** terlebih dahulu. Setelah disetujui, silakan login menggunakan **email dan password yang sama** seperti saat mendaftar.
2. **Pantau Statistik Kafe:** Di bagian atas dashboard tersedia ringkasan **Dampak Zero-Waste Kafe**, **Klaim Eco-Cup Hari Ini**, **Total Voucher Terverifikasi**, dan **Cup Plastik Terselamatkan**.
3. **Verifikasi Kode Voucher:** Masukkan kode unik voucher pelanggan (format `ECO-XXXXXX` atau `BYOT-XXXXXX`). Untuk kode `BYOT-XXXXXX`, kasir wajib memastikan pelanggan membawa tumbler pribadi, mencentang kotak konfirmasi kasir, lalu klik **`Verifikasi & Klaim Voucher`**.
4. **QR Bawa Tumbler Sendiri:** Untuk pelanggan yang langsung membawa tumbler tanpa menukar poin terlebih dahulu, klik **`Atur Promo`** untuk mengatur promo aktif, lalu klik **`Tampilkan QR`** agar pelanggan dapat memindai (QR otomatis berubah setiap `60 detik` / `1x scan`).
5. **Kelola Voucher Katalog Kafe:** Klik **`+ Tambah Voucher`** untuk mempublikasikan promo khusus kafe yang nantinya bisa ditukar warga dengan poin di halaman Katalog Voucher.
6. **Cek Riwayat Klaim Voucher:** Gulir ke bagian bawah untuk melihat tabel catatan transaksi klaim pelanggan (Waktu Klaim, Pelanggan, Nama Promo/Voucher, Kode Voucher, dan Status).

#### 4. Admin — `/admin/dashboard`
1. **Login & Analitik Ringkasan:** Masuk menggunakan akun Admin untuk memantau **Sampah Terkelola (kg)**, **Emisi Karbon Dicegah (kg CO₂e)**, **Permintaan Customer** (selesai & antrean), serta ringkasan **Ekosistem Surabaya** (jumlah warga, 5 armada kurir, dan kafe mitra).
2. **Input Drop-off Mendadak:** Klik tombol **`+ Input Drop-off`** di bagian kanan atas untuk mencatat warga yang mengantar sampah langsung ke **Eco-Hub Surabaya Barat (`Jl. Raya Lontar No. 128, Kec. Sambikerep`)** tanpa membuat janji. Admin bisa memilih warga terdaftar (poin otomatis masuk ke akun) atau mengetik nama baru sebagai tamu, menambahkan jenis sampah & berat (kg), lalu klik **`Simpan & Tambah Poin`**.
3. **Pantau Grafik & Komposisi Sampah:** Lihat grafik **Tren Permintaan & Volume Setor Sampah (7 Hari Terakhir)** serta diagram **Komposisi Kategori Sampah** (*Plastik, Kertas & Kardus, Logam & Kaleng, Kaca*).
4. **Monitoring Lokasi Kurir & Distribusi Wilayah:** Pantau **Lokasi Terakhir Penjemputan Kurir** di peta (bisa difilter untuk **Semua Armada** atau per kurir: *Kurir A Pusat, Kurir B Timur, Kurir C Barat, Kurir D Selatan, Kurir E Utara*), grafik **Distribusi Permintaan per Wilayah Surabaya**, serta **Log Keterlambatan Kurir**.
5. **Kelola Permintaan Customer:** Gulir ke bagian **Daftar Lengkap Permintaan Customer** (dilengkapi kolom pencarian nama/alamat dan filter status) untuk memantau tanggal, kategori, berat, metode, lokasi, serta status penyelesaian.
6. **Verifikasi Pengajuan Kemitraan Kafe:** Di bagian **Pengajuan Kerja Sama Kafe (Mitra Eco-Cup)**, Admin memverifikasi data pendaftar kafe (PIC, kontak, zona/alamat, usulan promo) untuk menyetujui (*approve*) pengajuan sehingga akun mitra kafe tersebut dapat digunakan untuk login.
```[cite: 21, 22, 23, 24, 25]

## Fitur Utama
* **Scan QR BYOT (*Bring Your Own Tumbler*) Dinamis 60 Detik:** Pelanggan dapat langsung memindai QR di kasir kafe mitra untuk klaim voucher saat membawa tumbler pribadi. Kode QR otomatis berubah setiap `60 detik` (atau `1x scan`) sehingga aman dari penyalahgunaan seperti penyebaran *screenshot*.
* **Urutan Rute Penjemputan Otomatis:** Daftar tugas kurir diurutkan secara otomatis dari titik terdekat antar rumah warga menuju **TPA Benowo** agar rute lebih efisien dan tidak berputar-putar.
* **Pembagian 5 Zona Kurir Otomatis:** Pesanan penjemputan warga otomatis masuk ke akun kurir sesuai wilayah yang terkunci (*Surabaya Pusat, Barat, Timur, Selatan, dan Utara*) tanpa perlu pembagian manual.
* **Tukar Sampah Jadi Poin & Voucher Eco-Cup:** Setiap sampah terpilah yang berhasil ditimbang akan dikonversi menjadi poin yang bisa ditukar dengan voucher potongan harga minuman di kafe mitra (dilengkapi **Filter Kafe**).
* **Terintegrasi Navigasi Google Maps:** Kurir dapat langsung menekan tombol **`Navigasi Maps`** untuk membuka panduan arah ke lokasi warga maupun **`Rute TPA →`** menuju TPA Benowo.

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
   * **macOS / Linux / Git Bash:**
     ```bash
     composer install
     npm install
     ```
   * **Windows (PowerShell):**
     ```powershell
     composer install
     npm.cmd install
     ```
     *(Gunakan `npm.cmd` jika PowerShell menampilkan error blokir script / Execution Policy).*

3. **Konfigurasi file `.env`:**
   * **macOS / Linux / Git Bash / PowerShell:**
     ```bash
     cp .env.example .env
     php artisan key:generate
     ```
   * **Windows (CMD):**
     ```cmd
     copy .env.example .env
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
   * **macOS / Linux / Git Bash:**
     ```bash
     npm run build
     ```
   * **Windows (PowerShell):**
     ```powershell
     npm.cmd run build
     ```

6. **Bersihkan cache (opsional jika tampilan belum berubah):**
   ```bash
   php artisan optimize:clear
   ```

7. **Akses aplikasi:**
   Buka melalui Laravel Herd (`http://eco-recycle.test`) atau jalankan:
   ```bash
   php artisan serve
   ```
