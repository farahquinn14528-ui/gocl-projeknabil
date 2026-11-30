# UI segar dan gambar rapi Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Ubah tampilan enam halaman GOCL ke gaya segar dan terbuka serta perbaiki gambar yang terpotong dan tinggi gambar yang tidak seragam, lalu publish ke hosting dan GitHub.

**Architecture:** Pengaturan visual ditulis ke `_elementor_data` halaman 4–8 supaya kelihatan di editor Elementor: lebar konten, padding bagian, warna latar, warna judul, ukuran huruf, tombol, dan ukuran gambar. `functions.php` menjaga galeri tetap memakai `large`. `style.css` hanya menyimpan aturan yang tidak disediakan Elementor: garis bawah judul, tinggi gambar, dan grid galeri. CSS Elementor diregenerasi setelah data berubah.

**Tech Stack:** WordPress, tema `gocl-pemula`, Elementor Flexbox Container, CSS, filter PHP `shortcode_atts_gallery`.

**Spec:** `docs/superpowers/specs/2026-11-27-ui-segar-gambar-design.md`

## Global Constraints

- Teks situs dan balasan dalam Bahasa Indonesia.
- Warna biru utama `#1c6bb0`, aksen hijau laut `#147d76`, latar `#eef8f5`, border `#e1ece8`, radius kartu/gambar 14 px, radius tombol 10 px, jarak bagian 64 px, lebar konten 1120 px.
- Tidak menambah gambar baru; semua berkas sudah ada di `wp-content/uploads/2026/11/`.
- Susunan dan teks blok Elementor tidak diubah; hanya pengaturan tampilan yang ditulis ke `_elementor_data`.
- Enam halaman: `/`, `/about-us/`, `/products/`, `/clients/`, `/portfolio/`, `/contact/`.
- Aman di 1280×900 dan 390×844 tanpa overflow horizontal, HTTP 200, tanpa error console/PHP.
- `http://localhost/wordpress/` dan `http://localhost/gocl/` tidak diubah.
- Kredensial hosting tidak ditulis ke file, config, atau log.

## Review Focus

- Logo klien yang sekarang dipotong jadi 150×150 harus memakai berkas full-size dan `object-fit: contain`.
- Gambar produk dengan tinggi tampil 52–300 px harus seragam tanpa meregang.
- Galeri proyek harus seragam dan tidak overflow di layar 390 px.
- Warna Elementor (judul biru muda `#6ec1e4`, tombol hijau `#61ce70`) harus kalah dengan gaya baru.
- Footer dan header tetap terbaca di kedua breakpoint.

---

### Task 1: Ukuran gambar galeri

**Files:**
- Modify: `wp-content/themes/gocl-pemula/functions.php`

**Interfaces:**
- Produces: filter `shortcode_atts_gallery` yang mengembalikan `size = large` untuk semua galeri.

- [x] **Step 1: Tambah filter ukuran galeri**

Tambahkan fungsi pendek setelah `gocl_assets()` yang menerima array `$out` dan mengembalikan `$out` dengan `$out['size'] = 'large'`, lalu daftarkan lewat `add_filter( 'shortcode_atts_gallery', ... )`.

- [x] **Step 2: Periksa sintaks PHP**

Run: `php -l wp-content/themes/gocl-pemula/functions.php`
Expected: `No syntax errors detected`.

### Task 2: Gaya segar dan kotak gambar seragam

**Files:**
- Modify: `wp-content/themes/gocl-pemula/style.css`

**Interfaces:**
- Consumes: galeri sekarang memakai berkas `large` dari Task 1.
- Produces: aturan CSS untuk header, menu, footer, garis bawah judul, tinggi gambar, dan grid galeri; warna, jarak, dan radius konten berada di pengaturan Elementor.

- [x] **Step 1: Perbarui deklarasi tema yang dipakai**

Ubah warna, radius, dan jarak pada `body`, `a`, `h1..h4`, `.topbar`, `.site-header`, `.site-logo`, `.site-nav`, `.btn`, `.page-wrap`, `.site-footer`, `.footer-bottom`, dan media query sesuai spec. Hapus blok `.grid*`, `.client-grid`, `.card`, `.value-list`, `.portfolio-grid`, `.team-img`, `.cta`, `.info-grid`, `.info-box`, `.section*`, `.hero`, `.section-title` yang tidak dipakai DOM.

- [x] **Step 2: Pindahkan gaya ke pengaturan Elementor**

Tulis pengaturan Elementor lewat `update_metadata` pada `_elementor_data` halaman 4–8, lalu regenerasi CSS Elementor. Hapus dari `style.css` semua override warna, padding, radius tombol, dan ukuran huruf yang kini ada di panel Elementor. Sisa aturan tema hanya garis bawah `h2`, tinggi gambar hero/produk/tim, dan grid galeri. `functions.php` tetap menormalkan `src` galeri yang tersimpan sebagai thumbnail di cache Elementor.

- [x] **Step 3: Pratinjau tanpa menyentuh hosting**

Cek enam halaman lokal di 1280×900 dan 390×844 setelah data Elementor dan CSS berubah. Expected: HTTP 200, tidak ada overflow, 0 gambar rusak, 0 error console, judul dan tombol memakai nilai dari CSS Elementor, tinggi gambar seragam.

### Task 3: Publish dan verifikasi

**Files:**
- Modify: `docs/superpowers/specs/2026-11-27-ui-segar-gambar-design.md` (tanda selesai bila perlu)
- Remote: FTP `wp-content/themes/gocl-pemula/style.css`, `functions.php`, dan `wp-content/uploads/elementor/css/post-4.css` sampai `post-8.css`; `_elementor_data` halaman 4–8 diubah lewat helper sementara; GitHub `main`.

**Interfaces:**
- Consumes: hasil Task 1 dan Task 2.

- [x] **Step 1: Unggah berkas dan data ke hosting** (dijalankan via FTP ke `public_html/projeknabil/`)

Run: backup `_elementor_data` remote, jalankan helper transformasi dengan token sekali pakai, hapus helper, lalu `curl -T` untuk `style.css`, `functions.php`, dan `post-4.css` sampai `post-8.css`. Kredensial dibaca dari environment variable dan tidak ditulis ke file atau log.

Expected: backup remote valid, transformasi balas `elementor_css: regenerated`, helper tidak lagi bisa diakses (404), hash lokal sama dengan berkas remote, enam halaman balas HTTP 200.

- [x] **Step 2: Verifikasi enam halaman live** (dijalankan di `https://gocl-projeknabil.vercel.app`)

Run: browser pada 1280×900 dan 390×844 untuk enam URL.
Expected: HTTP 200, tidak ada overflow horizontal, console bersih, semua gambar termuat, galeri memakai berkas `large`, kotak gambar seragam.

- [x] **Step 3: Commit dan push**

Run: `git add` untuk `style.css`, `functions.php`, spec, plan, dan `post-4.css` sampai `post-8.css`; `git commit`; `git push origin main`.
Expected: commit baru terlihat di `origin/main`.

- [x] **Step 4: Review akhir**

Jalankan review mandiri terhadap diff dan bandingkan hasil live dengan spec.

- [x] **Step 5: Publish link yang mengikuti perubahan**

Run: `hosting-deploy.ps1 -Mode full -Project ...\gocl-projeknabil\static -Provider vercel -Approve` setelah mirror statis disinkronkan dengan CSS lokal dan berkas gambar ukuran penuh.
Expected: Production `https://gocl-projeknabil.vercel.app` balas HTTP 200 dan enam halaman lolos cek desktop serta mobile. Domain lama `https://projeknabil.latihanwebdesain.my.id/` juga sudah diperbarui lewat FTP dan lolos verifikasi yang sama.
