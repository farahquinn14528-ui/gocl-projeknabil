# Desain: grid produk dan polish visual GOCL

## Maksud

User meminta tampilan sedikit lebih modern dan halus, dengan gambar pada halaman Products/Produk diperbaiki. Gambar produk yang ada berbentuk logo lebar, misalnya `450×107`, `950×263`, dan `926×162`. Kode theme memaksanya ke kotak `200×lebar sempit` memakai `object-fit: cover`, sehingga bagian tengah terpotong.

Perbaikan ini mengubah susunan produk menjadi grid responsif. Warna, teks, tautan, kategori filter, dan tinggi area gambar tetap mengikuti aturan yang sudah disetujui.

## Tujuan

- Enam produk tampil utuh tanpa memotong logo.
- Grid tiga kolom di desktop, dua kolom di tablet, satu kolom di ponsel.
- Halaman EN dan ID mendapat perlakuan yang sama.
- Transisi dan hover terasa halus tanpa mengubah identitas visual.
- Tidak menambah gambar, tidak mengubah teks, dan tidak menyentuh data Elementor.

## Bukan tujuan

- Mengganti warna utama, font, logo, atau foto.
- Mengubah tinggi hero `420/240px`, tim `320/180px`, klien `120px`, dan proyek `150px`.
- Menambah fitur filter baru atau mengubah label filter.
- Menyinkron WordPress lama. Kredensial FTP belum tersedia di proses ini.

## Batasan

- Tema aktif `gocl-pemula`; CSS Elementor tetap berasal dari `wp-content/uploads/elementor/css/post-*.css`.
- Kedua halaman produk memakai class `.gocl-product` pada tiap widget gambar, jadi perubahan cukup satu blok CSS tema.
- Tinggi area gambar tetap `200px` di desktop dan `180px` di ponsel sesuai spec sebelumnya.
- Mirror statis Vercel menyalin `style.css` dari theme, jadi deploy ulang perlu setelah CSS berubah.

## Pendekatan yang dipertimbangkan

1. **Poles dalam batas lama.** Gambar memakai `contain` di kotak `200/180px`, hover lembut, susunan tetap satu kolom. Paling aman, tetapi enam logo masih berdiri sendiri-sendiri dan terasa longgar di layar lebar.
2. **Kartu produk baru.** Tiap produk jadi kartu dengan rasio gambar tetap dan label kategori lebih jelas. Lebih rapi, tapi tinggi area berubah.
3. **Grid responsif.** Enam produk disusun `3/2/1` kolom memakai class yang sudah ada. Paling rapi dan tetap mempertahankan tinggi `200/180px`. Ini yang dipilih user.

## Desain

Desktop `1280×900`, lebar konten `1040px`, jarak antar kartu `18px`.

```text
[ produk 1 ][ produk 2 ][ produk 3 ]
[ produk 4 ][ produk 5 ][ produk 6 ]
```

Tablet `600–767px` memakai dua kolom. Ponsel di bawah `600px` memakai satu kolom dengan lebar penuh.

Tiap kartu:

```text
+--------------------------------+
|  area gambar putih, 200px     |
|  logo utuh, contain, padding  |
+--------------------------------+
| Polyflor - Floor              |
+--------------------------------+
```

Detail CSS:

- Induk widget produk memakai `display: grid`, `grid-template-columns: repeat(3, minmax(0, 1fr))`, `gap: 18px`.
- Tiap `.gocl-product` dapat `width: 100%`, latar `#ffffff`, border `1px solid #e1ece8`, radius `14px`, padding `12px`.
- Gambar memakai `width: 100%`, `height: 200px !important`, `object-fit: contain`, latar putih. Di bawah `600px` tinggi `180px`.
- Caption memakai warna `#3a5451`, ukuran `13px`, jarak atas `10px`, rata tengah.
- Hover kartu naik `2px` dan memakai bayang `0 8px 20px rgba(20, 125, 118, 0.08)`. Transisi `180ms ease`.
- `prefers-reduced-motion: reduce` mematikan transisi dan pergeseran hover.
- Tautan dan tombol mendapat transisi `180ms` untuk `color`, `background-color`, dan `box-shadow`. Warna awal tidak berubah.

## Pelaksanaan

- Ubah `wp-content/themes/gocl-pemula/style.css` saja.
- Jalankan `php -l` untuk berkas PHP yang tersentuh, lalu gate lokal `task-4` dan `task-5`.
- Periksa dua belas halaman lokal pada `1280×900` dan `390×844`: HTTP 200, tanpa overflow horizontal, gambar utuh, console bersih.
- Pastikan filter EN/ID tetap `All=6 Floor/Lantai=4 Carpet/Karpet=1 Furniture=1`.
- Bangun ulang mirror statis, deploy ke Vercel, lalu ulangi cek HTTP dan browser pada dua belas route.

## Yang masih terbuka

Kredensial FTP untuk `projeknabil.latihanwebdesain.my.id` belum tersedia. Setelah `GOCL_FTP_USER` dan `GOCL_FTP_PASS` ada di proses, `style.css` perlu diunggah supaya WordPress lama mengikuti perubahan ini.
