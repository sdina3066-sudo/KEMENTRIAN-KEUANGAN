# KEUWUWUW ♡
> *“little moments, big memories.”*  
> *“Collect the moments. Keep the memories.”*

**KEUWUWUW** adalah web app galeri foto digital kolaboratif dengan konsep visual **Feminine Editorial Scrapbook + Digital Memory Garden**. Aplikasi ini dirancang agar pengunjung dapat melihat kenangan bersama, mengunggah foto melalui perangkat seluler maupun desktop, membuka foto dalam penampil interaktif dengan bingkai artistik, mengunduh foto asli berkualitas tinggi, serta mengakses galeri melalui QR Code.

---

## ✨ Fitur Utama

1. **Aesthetic Landing / Home Page**:
   - Hero section dengan komposisi Scrapbook Polaroid (kartu polaroid miring dengan ornamen washi tape semi-transparan, pita, dan stiker doodle).
   - Live Memory Statistics: Total Photos, Total Contributors, dan waktu unggahan terakhir.
   - Quote Editorial: *“Every picture holds a little piece of a story.”*
   - Featured Memories section & CTA ke Upload Form.

2. **Collected Moments (Editorial Masonry Gallery)**:
   - Layout kartu foto dinamis bergaya Pinterest / Scrapbook dengan variasi tinggi natural tanpa cropping kaku.
   - Filter bar: *All Photos*, *Latest*, *Most Downloaded*, dan *Curator's Pick*.
   - Live Search bar berdasarkan uploader & caption.
   - State kosong (Empty State) berkarakter dengan ilustrasi kamera pastel.

3. **Interactive Photo Viewer (Modal & Standalone)**:
   - Tampilan foto beresolusi tinggi dengan bingkai matte bernuansa soft ivory / blush.
   - Informasi lengkap: avatar inisial, nama pengunggah, tanggal, dan kutipan caption.
   - Tombol **Download Photo** yang langsung mengunduh file asli foto.
   - Tombol **Share Moment** yang otomatis menyalin link foto ke clipboard dengan toast feedback.
   - Navigasi Previous / Next dengan tombol panah, keyboard (Arrow Left / Right, Escape), dan touch swipe pada perangkat mobile.

4. **Add a Little Moment (Upload Interface)**:
   - Area drag & drop estetik dengan ikon kamera ilustratif pastel.
   - Dukungan akses langsung ke galeri HP dan kamera HP (`capture="environment"`).
   - Instant image preview dengan ukuran file & tombol ganti foto.
   - Form ramah: nama pengunggah & caption opsional.
   - Upload progress bar animasi real-time (`XMLHttpRequest`).
   - Kartu ucapan sukses yang manis: *“Your moment is now part of our little collection ♡”*.

5. **Your Gallery QR Code**:
   - Halaman QR Code responsif untuk dicetak atau dipajang di meja pesta, scrapbook, atau undangan.
   - QR Code nyata yang digenerate langsung oleh aplikasi menggunakan library vector / PNG pure-PHP (`chillerlan/php-qrcode`).
   - Tombol unduh PNG kualitas tinggi dan tombol Print (dengan stylesheet cetak khusus `@media print`).

6. **Curator Admin Panel**:
   - Login terproteksi (`/admin/login`).
   - Dashboard analitik: Total Photos, Total Contributors, Storage Disk Usage (MB/GB), dan Latest Uploads.
   - Photo Management: daftar foto lengkap dengan status badge (*Approved*, *Pending*, *Rejected*), toggle featured (bintang kurasi), tombol approve/reject, dan hapus permanen dari storage & database.
   - Moderation Queue: antrean khusus foto yang menunggu persetujuan (jika mode moderasi diaktifkan).
   - QR Code Management: kustomisasi URL target QR Code (misal untuk domain khusus atau tunnel).
   - Gallery Settings: pengaturan judul, tagline, batas ukuran upload (MB), toggle aktivasi moderasi otomatis, pengumuman atas (announcement banner), serta ganti password admin.

---

## 🎨 Design System & Palette

- **Primary Background**:
  - Soft Ivory: `#FFF9F5`
  - Warm Cream: `#F8F1EB`
  - Paper White: `#FFFCFA`
- **Primary Accent**:
  - Dusty Rose: `#D5B6C5`
  - Soft Blush: `#F1DDE1`
  - Mauve: `#C6A0B2`
- **Secondary Accent**:
  - Dusty Plum: `#9C788D`
  - Deep Plum: `#725568`
  - Soft Lavender: `#E9D9E7`
- **Detail Accent**:
  - Champagne Gold: `#C5A56A`
  - Muted Brown: `#A18B80`
- **Typography**:
  - Headings: *Playfair Display* (Editorial Serif)
  - Body: *DM Sans* (Clean Modern Sans-Serif)
  - Handwritten Accents: *Caveat* (Cursive Scrapbook Touch)

---

## 🚀 Cara Menjalankan Aplikasi

### Opsi 1: Menjalankan dengan PHP Built-in Server
Buka terminal pada folder proyek (`c:\laragon\www\galeri keu`):
```bash
php artisan serve
```
Akses di browser:
👉 **http://localhost:8000**

### Opsi 2: Menggunakan Laragon (Apache)
Jika Anda menggunakan Laragon:
1. Pastikan server Apache di Laragon dalam status **Start All**.
2. Akses melalui browser pada URL:
👉 **http://localhost/galeri%20keu/public**  
atau (jika virtual host otomatis aktif):  
👉 **http://galeri-keu.test**

---

## 🔑 Akun Default Admin / Curator

- **URL Login**: `http://localhost:8000/admin/login` (atau klik *Sign In* di navbar/footer)
- **Email**: `admin@keuwuwuw.com`
- **Password**: `keuwuwuw123`

---

## 🧪 Menjalankan Automated Tests

Aplikasi dilengkapi dengan test suite lengkap (11 tests, 44 assertions):
```bash
php vendor/phpunit/phpunit/phpunit
```
Semua alur utama (Home, Gallery, Upload, Download, QR Generator, dan Admin Moderation) telah teruji dan lulus 100%.
