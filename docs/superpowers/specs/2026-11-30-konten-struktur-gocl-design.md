# Desain konten dan struktur GOCL mengikuti referensi

## Intent

User minta situs GOCL lokal mengikuti `https://gocl.co.id/` untuk semua hal kecuali tampilan. Artinya teks, susunan bagian, label navigasi, kategori, CTA, detail kontak, footer, dan perilaku bahasa mengikuti referensi. Warna, radius, jarak, lebar konten, dan ukuran gambar tetap seperti kondisi sekarang.

Pendekatan dipilih: perbarui sumber yang sudah ada. Elementor tetap sumber gaya untuk lima halaman pertama, tema tetap `gocl-pemula`, halaman contact tetap tanpa Elementor, dan mirror statis Vercel ikut disinkronkan.

## Goals

- Enam jenis halaman memakai konten dan struktur referensi: home, about-us, products, clients, portfolio, contact.
- Tersedia versi Bahasa Indonesia dan Inggris dengan pilihan bahasa yang jelas.
- Kategori produk memakai label referensi: `All`, `Floor`, `Carpet`, `Furniture` dan `All`, `Lantai`, `Karpet`, `Furniture`.
- CTA, judul hero, visi dan misi, tim, portofolio, detail kontak, jam kerja, dan footer mengikuti teks referensi.
- Project Portal tetap menunjuk ke `https://smmp.gocl.co.id/`.
- Hasil tetap tampil di lokal, WordPress lama, dan Vercel.

## Non-goals

- Mengubah tampilan. Properti gaya Elementor, warna `#1c6bb0` dan `#147d76`, latar `#eef8f5`, border `#e1ece8`, radius gambar `14 px`, radius tombol `10 px`, jarak bagian `64 px`, dan lebar konten `1120 px` tidak disentuh.
- Menambah berkas gambar baru. Semua gambar memakai aset yang sudah ada di `wp-content/uploads/2026/11/` dan tema.
- Mengganti tema, framework CSS, atau struktur direktori WordPress.
- Membuat form kontak baru. Referensi memakai detail kontak dan tautan WhatsApp, bukan form.
- Menyimpan kredensial FTP, wp-admin, atau database ke file, config, dan log.

## Constraints

- Database lokal: `gocl_db`, prefix `wp_`, enam halaman existing ber-ID 4 sampai 9.
- Permalink: `/%postname%/`. Halaman depan adalah post ID 4.
- Elementor aktif di post 4 sampai 8. Post 9 memakai `post_content` biasa.
- Tidak ada kredensial wp-admin. Perubahan Elementor lokal lewat bootstrap WordPress dan `update_metadata`. Perubahan remote memakai pola helper sementara yang sama, lalu helper dihapus.
- FTP memakai env var `GOCL_FTP_USER` dan `GOCL_FTP_PASS`.
- Mirror statis untuk Vercel ada di `C:\Users\ASUS A416JA\.config\opencode\hosting\projects\gocl-projeknabil\static`.
- Pengujian wajib pada `1280×900` dan `390×844`: HTTP 200, tanpa overflow horizontal, console bersih, gambar tidak rusak.

## Approaches

1. **Perbarui sumber existing (dipilih).** Mengubah `post_title`, `post_name`, `post_content`, dan `_elementor_data` di DB, menu, header/footer tema, lalu menyalin HTML mirror statis ke Vercel. Elementor tetap menjadi sumber gaya, sehingga batas tampilan terjaga.
2. **Template HTML referensi.** Meniru halaman dari HTML `gocl.co.id` memakai template tema. Teks paling dekat, tetapi sumber gaya berpindah ke CSS baru dan berisiko mengubah tampilan. Ditolak.
3. **Redirect atau iframe ke situs referensi.** Paling cepat, tetapi WordPress lokal, Elementor, dan mirror Vercel bukan lagi sumber konten. Ditolak.

## Keputusan implementasi

### Halaman dan bahasa

- Enam halaman root existing dipakai sebagai versi Inggris dengan slug tetap: `/`, `/about-us/`, `/products/`, `/clients/`, `/portfolio/`, `/contact/`. Ini menjaga tautan lama tetap hidup.
- Enam halaman Bahasa Indonesia dibuat sebagai child dari halaman induk `id`: `/id/beranda/`, `/id/tentang-kami/`, `/id/produk/`, `/id/klien/`, `/id/portofolio/`, `/id/kontak/`.
- Halaman induk `id` hanya dipakai sebagai induk permalink dan tidak ditampilkan di menu.
- Dua menu navigasi dibuat: `utama-en` untuk label Home, About Us, Products, Clients, Portfolio, Contact dan `utama-id` untuk Beranda, Tentang Kami, Produk, Klien, Portofolio, Kontak. Tema memilih menu berdasarkan awalan `/id/`. Menu `utama` tetap terdaftar untuk kompatibilitas.
- Topbar memuat Project Portal dan switcher teks `ID | EN`. Tidak memakai gambar bendera karena tidak ada aset baru.
- `/lang/id/` dialihkan ke `/id/beranda/` dan `/lang/en/` dialihkan ke `/`. Tiap halaman juga memuat canonical dan `alternate` hreflang ke pasangannya.

### Konten per halaman

- **Home.** Hero `GRAHA OPTIMA CIPTA LESTARI`, tagline EN `Professional consulting, construction and finishing material selection services`, tagline ID `Layanan konsultasi profesional, pemilihan material konstruksi, dan finishing`, CTA `Contact Now` atau `Hubungi Sekarang`. Ditambah bagian Our Clients/Klien Kami, ringkasan About Us/Tentang Kami dengan poin Professional/Quality/Integrity atau Profesional/Kualitas/Integritas, CTA build quality, ringkasan Products/Produk dengan filter, Our Team/Team Kami, dan Portfolio.
- **About Us.** Breadcrumb, Who We Are?/Siapa Kami?, visi dan misi lengkap enam poin, Our Team/Team Kami, lalu CTA build quality. Teks tim versi Inggris memuat garansi pemasangan 1 tahun.
- **Products.** Breadcrumb, intro referensi, filter kategori, enam produk dengan kategori: Polyflor, Tarkett, LX Hausys, Suminoe sebagai Floor/Lantai, Tandus sebagai Carpet/Karpet, VOX sebagai Furniture, lalu CTA.
- **Clients.** Breadcrumb, judul Clients/Klien, logo klien existing, lalu CTA.
- **Portfolio.** Breadcrumb, judul Portfolio/Portofolio, delapan proyek existing, lalu CTA. Tidak menambah halaman pagination baru.
- **Contact.** Breadcrumb, judul Contact Us/Kami Siap Membantu, Telepon/Kontak Kami, Email/Email Kami, Lokasi/Alamat, Jam Kerja, tombol WhatsApp, lalu CTA build quality jika struktur halaman referensi memerlukannya.

### Detail yang ikut referensi

- Telepon tampil `+628-1234-8989-98`, tautan `https://wa.me/6281234898998`.
- Email `contact@gocl.co.id`.
- Alamat `Menara 165, Lantai 14, Unit E, Jl. Tb Simatupang No.Kav. 1`.
- Jam EN: `Monday to Friday: 08:00 AM – 05:00 PM` dan `Saturday: 08:00 AM – 11:00 PM`.
- Jam ID: `Senin - Jumat: 08:00 pagi – 05:00 sore` dan `Sabtu: 08:00 pagi – 11:00 siang`.
- Footer memuat tiga kolom `Sitemap/Panduan Navigasi`, `Our Products/Produk Kami`, `Contact Us/Kontak Kami`, deskripsi GOCL, tautan Instagram, tautan WhatsApp, dan `Copyright © GOCL | Graha Optima Cipta Lestari. Developed by Siskoala`.

### Cara mengubah tanpa mengubah tampilan

- Untuk widget yang sudah ada, hanya ubah field konten: `title`, `text`, `button_text`, `link`, `alt`. Semua field yang mengandung warna, ukuran, padding, margin, border, radius, dan background disalin utuh dari nilai lama.
- Widget baru untuk breadcrumb dan filter memakai widget bertipe `heading` atau `text-editor` dengan settings gaya yang disalin dari widget sejenis terdekat di halaman yang sama. Tidak ada CSS baru untuk komponen baru.
- Switcher `ID | EN` tinggal di `header.php`, bukan widget Elementor. Ini membuatnya tampil di contact dan di halaman statis. Breadcrumb mengikuti konten masing-masing halaman: `_elementor_data` untuk post 4 sampai 8 dan `post_content` untuk contact.
- Filter produk memakai atribut `data-category` pada tiap item dan JavaScript kecil dari tema untuk menyembunyikan item yang tidak cocok. Tanpa JavaScript, semua produk tetap tampil.
- Halaman induk `id` dipublish dengan konten kosong dan dialihkan ke `/id/beranda/` lewat `template_redirect`. Di mirror statis, `/id/index.html` memakai meta refresh ke `/id/beranda/`.
- `/lang/id/` dan `/lang/en/` memakai `template_redirect` di WordPress. Di mirror statis, kedua route memakai direktori berisi `index.html` dengan meta refresh, tanpa `vercel.json` baru.
- Semua tautan internal memakai `home_url()` atau URL relatif yang benar untuk lokal dan remote. Tidak ada URL `localhost` yang tersisa di data Elementor maupun HTML mirror.
- CSS Elementor diregenerasi setelah perubahan `_elementor_data`. Artefak `post-4.css` sampai `post-8.css` tetap mengikuti proses yang sudah dipakai proyek.

## Publishing

- Jalankan verifikasi lokal sebelum publish.
- Sinkronkan tema dan artefak CSS ke WordPress lama lewat FTP dengan kredensial dari env var.
- Terapkan perubahan DB remote lewat helper bootstrap sementara, lalu hapus helper dan pastikan URL helper balas 404.
- Regenerasi mirror statis dari halaman lokal, lalu deploy Vercel.
- Ulangi verifikasi HTTP, overflow, console, gambar, tautan switcher, dan filter di lokal, WordPress lama, dan Vercel.

## Left to builder

- Penentuan ID post baru untuk halaman `id` dan child pages.
- Penulisan skrip migrasi satu kali di luar repo atau di direktori sementara, termasuk backup DB sebelum eksekusi.
- Detail teknis regenerasi CSS Elementor dan urutan publish mengikuti prosedur yang sudah dipakai di `progress.md`.
