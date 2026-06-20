Berikut adalah dokumen **Product Requirement Document (PRD)** utuh, lengkap, dan final untuk aplikasi **Kliknik - Sehat Walafiat**.

Dokumen ini disusun dengan fokus penuh pada aspek **UI/UX yang futuristik, responsif, interaktif (SVG & Chart.js)**, serta disesuaikan dengan nama database Anda (`klinik`) tanpa menyertakan ulang kode SQL script-nya.

---

# PRODUCT REQUIREMENT DOCUMENT (PRD)

## Nama Proyek: Sistem Informasi Rekam Medis "Kliknik - Sehat Walafiat"

**Versi:** 3.0 (Final UI/UX Release)

**Status:** Ready for Development

---

## 1. Lingkasan Eksekutif & Konsep Desain

Sistem Informasi **Kliknik - Sehat Walafiat** adalah aplikasi manajemen internal (*back-office*) klinik berbasis web. Tujuan utama dari sistem ini adalah mendigitalisasi pencatatan rekam medis dan data master klinik dengan pendekatan visual yang **modern, bersih, futuristik, dan sepenuhnya responsif** di semua ukuran layar (Desktop, Tablet, & Smartphone).

### 🎨 Filosofi Desain (Futuristic & Clean Medical UI)

* **Palet Warna:** Dominan *Dark Mode/Glow Mode Options* atau *Clean Light Mode* dengan aksen **Emerald Green** (Hijau Medis Modern `#10b981`), **Slate/Zinc** (Abu-abu premium untuk teks & bodi), dan **Neon Cyan** untuk aksen status/grafik.
* **Tipografi:** Menggunakan font sans-serif modern yang bersih seperti *Inter* atau *Plus Jakarta Sans*.
* **Komponen Elemen:** Menggunakan efek *Glassmorphism* (latar belakang agak transparan dengan efek blur), sudut kartu yang melengkung halus (`rounded-2xl`), dan bayangan lembut (*soft ambient shadows*) untuk memberikan kesan premium dan futuristik.

---

## 2. Arsitektur Teknologi & Database

### 2.1. Tech Stack

* **Backend:** Native PHP (v8.2+) dengan arsitektur bersih (*clean procedural/OOP layout*).
* **Database:** MySQL / MariaDB (Nama Database: `klinik`).
* **Frontend CSS:** **Tailwind CSS** (untuk mikro-styling kustom, animasi, utilitas futuristik) hibrida dengan **Bootstrap 5** (untuk fungsionalitas struktur grid responsif dan komponen modal/tabel).
* **Interaktivitas:** Vanilla JavaScript (ES6+), **Chart.js** (Visualisasi data), dan **CSS Keyframes** (Animasi SVG).

### 2.2. Pemetaan Fitur terhadap Database `klinik`

Sistem akan melakukan operasi CRUD (*Create, Read, Update, Delete*) yang terikat langsung pada 5 tabel yang telah Anda buat:

1. `tabel_admin` $\rightarrow$ Digunakan untuk sesi login admin (Keamanan: enkripsi hash SHA-256).
2. `tabel_dokter` $\rightarrow$ Manajemen data dokter (Spesialis: Anak & Spesialis Dalam).
3. `tabel_pasien` $\rightarrow$ Manajemen data identitas pasien.
4. `tabel_obat` $\rightarrow$ Manajemen daftar inventaris obat klinik.
5. `tabel_rekam_medis` $\rightarrow$ Pusat transaksi riwayat medis yang menghubungkan ketiga tabel master di atas.

---

## 3. Spesifikasi Kebutuhan Fungsional (Modul Aplikasi)

### 3.1. Halaman Login Interaktif & Futuristik (`index.php`)

* **Layout:** *Centered Glassmorphic Card*. Kartu login mengapung di tengah layar dengan latar belakang gradasi dinamis bergerak lambat (*animated gradient background*).
* **Ikon SVG Animasi (Garda Depan):**
* **Logo Utama:** SVG Stetoskop + Detak Jantung dengan animasi CSS `@keyframes pulse` kontinu (seolah-olah berdetak).
* **Ikon Kolom Input:** Menggunakan SVG `icon-user.svg` dan `icon-lock.svg`. Ketika kolom password diklik, gembok SVG akan berputar halus 15 derajat (`transform: rotate(15deg)`) menandakan mode input aktif.


* **Tombol Login:** Saat ditekan, tombol memicu JavaScript untuk berubah menjadi *state* loading, teks berubah menjadi "Mengautentikasi...", dan memunculkan SVG *Spinning Loader* neon sebelum data dikirim ke PHP.

### 3.2. Dashboard Utama Admin (`admin/dashboard.php`)

* **Top Navigation Bar:**
* Menyertakan menu pencarian cepat global.
* Di pojok kanan, terdapat komponen **Profil Admin Melingkar Sempurna (`image circle src`)** menggunakan berkas `avatar-admin.svg` dengan bingkai bercahaya (*glow border* neon hijau) dan efek *scale-up* mikro saat kursor diarahkan.


* **Statistik Cepat (Futuristic Glass Cards):**
4 buah kartu statistik responsif yang menampilkan jumlah total Pasien, Dokter, Obat, dan Rekam Medis menggunakan query `COUNT()`. Kartu ini memiliki efek transisi melayang jika di-*hover*.
* **Grafik Tren Data Pasien (Visual Analytics):**
* **Komponen:** Memanfaatkan **Chart.js** terintegrasi.
* **Tampilan:** Grafik garis (*Line Chart*) atau batang (*Bar Chart*) interaktif yang menampilkan jumlah kunjungan pasien per bulan pada tahun berjalan.
* **Interaktivitas:** Memiliki fitur *glow lines*, *tooltips* interaktif yang muncul mulus saat titik data didekati, dan animasi *fade-in draw* saat halaman dashboard pertama kali dibuka.



### 3.3. Modul CRUD Manajemen Data Master

Semua modul data master (Dokter, Pasien, Obat) wajib menerapkan prinsip-prinsip UI/UX berikut:

* **Tabel Responsif:** Menggunakan kelas Bootstrap `table-responsive` yang dimodifikasi dengan Tailwind agar tabel tidak merusak layout saat dibuka di layar HP (bisa digeser horizontal secara halus).
* **Entri Data via Modal:** Proses *Create* (Tambah) dan *Update* (Edit) data menggunakan Bootstrap Modal yang muncul dengan animasi *pop-up smooth scaling*.
* **Validasi Real-time:** Input divalidasi oleh JavaScript sebelum dikirim ke backend PHP untuk mencegah data kosong/salah format.

### 3.4. Modul Utama: Lembar Rekam Medis (`admin/rekam-medis.php`)

* **Dropdown Integrasi Dinamis:** Saat menambah data rekam medis, input Dokter, Pasien, dan Obat berupa elemen `<select>` yang datanya ditarik dinamis dari database.
* **Relasi Data Otomatis:** Menampilkan tabel riwayat medis secara informatif yang menggabungkan nama pasien, dokter, dan obat menggunakan teknik SQL `JOIN`.

---

## 4. Kebutuhan Non-Fungsional (Responsivitas & Keamanan)

### 4.1. Responsivitas Sistem (Mobile-First Adaptability)

* **Sidebar Navigasi:** Pada layar Desktop, sidebar tampil permanen di sisi kiri. Pada layar Mobile (HP), sidebar otomatis tersembunyi dan berubah menjadi tombol *Hamburger Menu* (Tiga garis) di pojok kiri atas yang jika diklik akan memunculkan menu navigasi secara *sliding* dari samping kiri layar.
* **Otomatisasi Grid:** Layout dashboard wajib menggunakan sistem grid adaptif Bootstrap/Tailwind:
* Layar HP: 1 Kolom (`col-12` / `grid-cols-1`)
* Layar Tablet: 2 Kolom (`col-sm-6` / `grid-cols-2`)
* Layar Desktop: 4 Kolom (`col-lg-3` / `grid-cols-4`)



### 4.2. Keamanan Dasar Sistem

* **Proteksi Sesi (Session):** Memastikan file PHP di folder admin tidak dapat diakses langsung tanpa proses login melalui pengecekan variabel `$_SESSION`.
* **Celah SQL Injection:** Seluruh query pengambilan dan manipulasi data di PHP wajib menggunakan metode *Prepared Statements* (PDO atau MySQLi).

---

## 5. Cetak Biru Struktur Proyek (Arsitektur File)

Struktur folder yang telah kita buat sebelumnya lewat CMD sangat mendukung implementasi PRD futuristik ini:

```text
klinik/
│
├── config/
│   └── database.php        # Pengaturan koneksi database 'klinik'
│
├── assets/
│   ├── css/
│   │   └── style.css       # Pengaturan gaya futuristik, font, & glassmorphism
│   ├── js/
│   │   └── animation.js    # Logic animasi ikon SVG, tombol, & inisialisasi Chart.js
│   └── svg/
│       ├── logo-klinik-animated.svg
│       ├── avatar-admin.svg
│       ├── icon-user.svg
│       └── icon-lock.svg
│
├── includes/
│   ├── header.php          # Import Bootstrap, Tailwind CDN, Google Fonts (Inter)
│   ├── sidebar.php         # Menu navigasi samping responsif (Hamburger menu mobile)
│   └── footer.php          # Tag penutup & pemanggilan library Chart.js
│
├── admin/
│   ├── dashboard.php       # Grafik Chart.js & Stat Cards
│   ├── dokter.php          # CRUD Dokter
│   ├── pasien.php          # CRUD Pasien
│   ├── obat.php            # CRUD Obat
│   └── rekam-medis.php     # CRUD Utama Rekam Medis (SQL JOIN)
│
├── index.php               # Form Login Interaktif & Futuristik
└── logout.php              # Penghancuran sesi admin

```