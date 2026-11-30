# Konten dan struktur GOCL mengikuti referensi Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Samakan teks, susunan bagian, label navigasi, kategori, CTA, kontak, footer, dan perilaku bahasa enam halaman GOCL dengan `https://gocl.co.id/`, tanpa mengubah tampilan, lalu publish ke WordPress lama dan Vercel.

**Architecture:** Konten Elementor post 4–8 ditulis ulang lewat `_elementor_data` dengan menyalin semua key gaya apa adanya; hanya key konten (`title`, `editor`, `text`, `link`, `alt`, `caption`, `css_classes`) yang berubah. Post 9 memakai `post_content`. Enam halaman Bahasa Indonesia dibuat sebagai child dari halaman induk `id` dengan menyalin data Elementor versi Inggris lalu menerjemahkan field konten. Tema memilih menu dan footer dari awalan `/id/`, memuat switcher `ID | EN`, canonical/hreflang, redirect `/lang/*`, dan filter produk. Mirror statis diregenerasi dari halaman lokal.

**Tech Stack:** WordPress 6.x, tema `gocl-pemula`, Elementor Flexbox Container, PHP bootstrap sementara, FTP, Vercel.

**Spec:** `docs/superpowers/specs/2026-11-30-konten-struktur-gocl-design.md`

## Global Constraints

- Balasan dan konten situs memakai Bahasa Indonesia; teks referensi Inggris dan Indonesia dipakai persis seperti di `gocl.co.id`.
- Tema tetap `gocl-pemula`. Elementor tetap dipakai di post 4–8; post 9 tanpa Elementor.
- Warna `#1c6bb0`, `#147d76`, latar `#eef8f5`, border `#e1ece8`, radius gambar `14 px`, radius tombol `10 px`, jarak bagian `64 px`, lebar konten `1120 px` tidak diubah.
- Tidak menambah berkas gambar. Tinggi hero 420 px, produk 200 px, tim 320 px, dan galeri full-size tetap seperti sekarang.
- Enam halaman EN: `/`, `/about-us/`, `/products/`, `/clients/`, `/portfolio/`, `/contact/`. Enam halaman ID: `/id/beranda/`, `/id/tentang-kami/`, `/id/produk/`, `/id/klien/`, `/id/portofolio/`, `/id/kontak/`.
- Kategori produk: `All / Floor / Carpet / Furniture` dan `All / Lantai / Karpet / Furniture`.
- Project Portal tetap `https://smmp.gocl.co.id/`; telepon `+628-1234-8989-98`, WhatsApp `https://wa.me/6281234898998`, email `contact@gocl.co.id`.
- Tidak ada URL `localhost` di `_elementor_data` maupun HTML mirror.
- Kredensial FTP hanya dari env var `GOCL_FTP_USER` dan `GOCL_FTP_PASS`; tidak ditulis ke file, config, atau log.
- Uji wajib di `1280×900` dan `390×844`: HTTP 200, tanpa overflow horizontal, console bersih, gambar tidak rusak.

## Review Focus

- Widget dengan field gaya tidak boleh berubah: bandingkan key selain konten sebelum/sesudah migrasi dan pastikan JSON key sama persis untuk tiap widget lama (Task 2 Step 3).
- Halaman ID memakai hero yang sama dengan halaman EN: pastikan body class `gocl-home` menggantikan `.page-id-4` sehingga tinggi hero 420 px tetap berlaku (Task 4 Step 4, Task 5 Step 2).
- Tanpa JavaScript semua produk tetap tampil: uji dengan JS dimatikan atau sebelum inline script dimuat (Task 5 Step 3).
- Switcher dan breadcrumb harus mengikuti bahasa halaman, termasuk contact yang tidak memakai Elementor (Task 4 Step 2, Task 5 Step 4).
- Tautan internal tidak boleh menunjuk ke `localhost` di lokal maupun mirror; uji canonical dan hreflang di dua pasangan halaman (Task 5 Step 4, Task 6 Step 3).

---

### Task 1: Backup dan helper migrasi sekali pakai

**Files:**
- Create: `.superpowers/sdd/2026-11-30-konten-struktur/backups/gocl_db-<timestamp>.sql`
- Create: `C:\Users\ASUS A416JA\AppData\Local\Temp\opencode\gocl-content-map.php`
- Create: `gocl-content-migrate.php` (root WordPress, temporary, dihapus sebelum commit akhir)

**Interfaces:**
- Produces: helper dengan query `?token=<token>&mode=check|apply|verify&home=<base URL>`; `check` dan `verify` hanya membaca, `apply` menulis. Token dibuat saat eksekusi dan tidak disimpan di repo.
- Produces: peta konten EN/ID dan pasangan slug untuk canonical/hreflang di `gocl-content-map.php`.

- [x] **Step 1: Backup database lokal**

Run: `C:\xampp\mysql\bin\mysqldump.exe -u root gocl_db > .superpowers\sdd\2026-11-30-konten-struktur\backups\gocl_db-<timestamp>.sql`

Expected: berkas SQL ada, berisi `CREATE TABLE `wp_posts``, dan berisi enam baris page ID 4–9.

- [x] **Step 2: Tulis peta konten**

Buat `gocl-content-map.php` berisi array PHP: `en` dan `id`, masing-masing memuat `hero.tagline`, `hero.cta`, `clients`, `about`, `about.body1`, `about.body2`, `about.values`, `about.read_more`, `cta.title`, `cta.body`, `cta.button`, `products.body1`, `products.body2`, `products.filter`, `team.body`, `contact.title`, `contact.intro1`, `contact.intro2`, `contact.labels`, `contact.hours`, `vision`, `mission`, `breadcrumb`, `footer`. Isi dengan teks referensi persis dari `C:\Users\ASUS A416JA\AppData\Local\Temp\opencode\gocl-ref\*.txt`. Tulis berkas ini sebelum helper dibuat.

- [x] **Step 3: Tulis helper dan jalankan mode check**

Helper mem-bootstrap `wp-load.php`, menolak request tanpa token yang cocok (HTTP 404), lalu:
- `check`: hitung dan kembalikan JSON `{pages: 6, menus_existing: 1, widget_keys_stable: true}` tanpa menulis DB.
- `apply`: backup `_elementor_data` post 4–8 ke temp, lalu jalankan Task 2 dan 3.
- `verify`: kembalikan JSON berisi slug, judul, `hreflang`, dan jumlah URL `localhost`.

Run: `Invoke-WebRequest 'http://127.0.0.1/gocl/gocl-content-migrate.php?token=<token>&mode=check' -UseBasicParsing`

Expected: HTTP 200, JSON `pages: 6`, `widget_keys_stable: true`, tanpa perubahan DB.

- [x] **Step 4: Amankan helper**

Simpan token hanya di memori proses eksekutor. Sebelum commit akhir, hapus helper lokal dan remote, lalu pastikan URL helper balas 404.

### Task 2: Konten Inggris pada enam halaman root

**Files:**
- Modify via helper: `_elementor_data` post 4–8 dan `post_content` post 9 di DB `gocl_db`
- Modify via helper: option `gocl_page_pairs` (pasangan slug EN/ID)

**Interfaces:**
- Consumes: peta `en` dari Task 1 Step 2.
- Produces: judul dan teks Inggris persis referensi; semua link internal memakai base URL dari parameter `home`.

- [x] **Step 1: Tulis field konten post 4–8**

Untuk setiap widget, ubah hanya key konten. Nilai key lain disalin utuh dari data lama. Pemetaan berdasarkan widget dan judul yang ada, bukan index global:

- Post 4: hero heading `GRAHA OPTIMA CIPTA LESTARI`, tagline `Professional consulting, construction and finishing material selection services`, tombol `Contact Now` ke `/contact/`; `Klien Kami` → `Our Clients`; `Tentang Kami` → `About Us` dengan body1, body2, nilai `Professional / Quality / Integrity`, tombol `Read More` ke `/about-us/`; CTA → `Build with the Best Quality with GOCL` + `cta.body` + `Contact Now`; `Produk` → `Products` lalu sisipkan satu `text-editor` untuk filter `All / Floor / Carpet / Furniture` dengan gaya disalin dari text-editor terdekat; `Tim Kami` → `Our Team` + `team.body`; `Portfolio` tetap; bagian kontak → `Contact Us` + `contact.intro1` + `contact.intro2` + detail `contact.labels` + tombol `Send Message` ke `https://wa.me/6281234898998`.
- Post 5: tambah text-editor breadcrumb `Home / About Us` dengan gaya disalin dari widget pertama; `Siapa Kami?` → `Who We Are?` + body1/body2 + nilai; `Visi dan Misi` → `Our Vision & Mission`, `Visi` → vision, `Misi` → enam baris mission; `Tim Kami` → `Our Team` + `team.body`; CTA seperti post 4.
- Post 6: breadcrumb `Home / Products`; intro `products.body1` dan `products.body2`; filter `All / Floor / Carpet / Furniture`; CTA.
- Post 7: breadcrumb `Home / Clients`; heading `Clients`; intro tetap satu text-editor; galeri tidak diubah; CTA.
- Post 8: breadcrumb `Home / Portfolio`; heading `Portfolio`; intro `Showing 1 – 8 of 14 results` dengan penanda halaman `1` dan `2` sebagai teks saja; galeri delapan proyek tidak diubah; CTA.

- [x] **Step 2: Tandai kategori produk**

Tambahkan `settings.css_classes` pada enam widget image produk di post 4 dan post 6 tanpa mengubah key lain: `gocl-product gocl-category-floor` untuk Polyflor, Tarkett, LX Hausys, Suminoe; `gocl-product gocl-category-carpet` untuk Tandus; `gocl-product gocl-category-furniture` untuk VOX. Filter memakai elemen dengan `data-category="floor|carpet|furniture|all"`.

- [x] **Step 3: Periksa key gaya tidak berubah**

Run helper `mode=verify`; bandingkan JSON key setiap widget lama dari `C:\Users\ASUS A416JA\AppData\Local\Temp\opencode\gocl-widget-settings.json` dengan data baru.

Expected: `widget_keys_stable: true`, selisih key hanya boleh berisi `css_classes` pada enam widget produk dan key konten pada widget lain.

- [x] **Step 4: Tulis konten contact Inggris**

Ganti `post_content` post 9 dengan blok memakai class yang sudah ada di `style.css`: `.entry`, `.page-title`, `.info-grid`, `.info-box`, `.btn`. Isi: breadcrumb `Home / Contact`, judul `Contact Us`, subtitle `Contact Us`, `contact.intro1`, `contact.intro2`, empat info box (`Call Us`, `Email Us`, `Location`, `Working Hours`), tombol `Send Message` ke WhatsApp, lalu CTA `Build with the Best Quality with GOCL` + `cta.body` + `Contact Now`.

Expected: `http://127.0.0.1/gocl/contact/` balas HTTP 200 dan mengandung `+628-1234-8989-98` serta jam `Monday to Friday: 08:00 AM – 05:00 PM`.

### Task 3: Halaman Indonesia, menu, redirect, dan pasangan bahasa

**Files:**
- Modify via helper: tabel `wp_posts`, `wp_terms`, `wp_term_taxonomy`, `wp_term_relationships`, option `gocl_id_parent`, `gocl_page_pairs`
- Modify: `wp-content/themes/gocl-pemula/functions.php`

**Interfaces:**
- Consumes: peta `id` dari Task 1 Step 2 dan data Elementor post 4–8 dari Task 2.
- Produces: tujuh post baru (induk `id` + enam child), dua menu (`utama-en`, `utama-id`), dua rewrite rule `lang/(id|en)`, pasangan canonical/hreflang.

- [x] **Step 1: Buat halaman Indonesia**

Buat satu halaman induk `id` (`post_title` `ID`, `post_name` `id`, `post_status` `publish`, `post_content` kosong) dan enam child dengan slug `beranda`, `tentang-kami`, `produk`, `klien`, `portofolio`, `kontak`. Salin `_elementor_data` dari post 4–8 ke child yang bersangkutan, lalu terapkan peta `id` pada field konten yang sama seperti Task 2. Child kontak memakai `post_content` hasil Task 2 Step 4 yang diterjemahkan ke peta `id`. Simpan ID induk ke option `gocl_id_parent` dan pasangan ID ke option `gocl_page_pairs`.

Expected: `wp post list` melalui helper menampilkan 13 halaman publish; enam child memiliki `post_parent` sama dengan ID induk `id`.

- [x] **Step 2: Buat dua menu**

Buat menu `utama-en` dan `utama-id` lewat `wp_create_nav_menu()`, lalu tambahkan enam item tiap menu dengan `wp_update_nav_menu_item()` bertipe `post_type` dan `menu-item-object-id` mengacu ID halaman terkait. Menu `utama` tetap ada. Di `functions.php`, daftarkan tiga location: `utama`, `utama-en`, `utama-id`, lalu set `nav_menu_locations` memakai `set_theme_mod()`.

Expected: helper `mode=verify` mengembalikan dua menu dengan enam item dan tidak ada item yang URL-nya mengandung `localhost`.

- [x] **Step 3: Tambah redirect dan rewrite rule**

Di `functions.php`, daftarkan rewrite rule `^lang/(id|en)/?$` ke `index.php?gocl_lang=$matches[1]`, flush rewrite rules sekali dari helper, lalu pada `template_redirect` arahkan `id` ke `/id/beranda/` dan `en` ke `/` memakai `wp_safe_redirect(..., 301)`. Halaman induk `id` juga dialihkan ke `/id/beranda/`.

Expected: `/lang/id/` → 301 ke `/id/beranda/`, `/lang/en/` → 301 ke `/`, `/id/` → 301 ke `/id/beranda/`.

- [x] **Step 4: Simpan canonical dan hreflang**

Tulis pasangan URL dari option `gocl_page_pairs` ke header lewat `wp_head`: `<link rel="canonical">`, `alternate hreflang="en"`, `alternate hreflang="id"`, dan `alternate hreflang="x-default"`.

Expected: halaman EN memuat canonical dirinya dan alternate `/id/...`; halaman ID sebaliknya.

- [x] **Step 5: Regenerasi CSS Elementor lokal**

Jalankan prosedur regenerasi CSS Elementor yang dipakai di `.superpowers/sdd/2026-11-27-ui-segar-gambar/progress.md` untuk post 4–8 dan enam post ID baru.

Expected: `wp-content/uploads/elementor/css/post-*.css` bertimestamp baru dan berisi teks referensi yang baru ditulis.

### Task 4: Tema — switcher, menu, footer, filter, dan selector hero

**Files:**
- Modify: `wp-content/themes/gocl-pemula/functions.php`
- Modify: `wp-content/themes/gocl-pemula/header.php`
- Modify: `wp-content/themes/gocl-pemula/footer.php`
- Modify: `wp-content/themes/gocl-pemula/style.css`

**Interfaces:**
- Consumes: `gocl_id_parent`, `gocl_page_pairs`, dan dua menu dari Task 3.
- Produces: fungsi `gocl_is_id()` dan `gocl_pair_url()`, body class `gocl-home`, inline JS filter produk.

- [x] **Step 1: Tambah pembantu bahasa**

Di `functions.php`, tambah `gocl_is_id()` yang bernilai benar bila halaman saat ini memiliki `post_parent` sama dengan option `gocl_id_parent`, dan `gocl_pair_url()` yang mengembalikan `get_permalink()` pasangan dari option `gocl_page_pairs`.

Expected: `php -l wp-content/themes/gocl-pemula/functions.php` menghasilkan `No syntax errors detected`.

- [x] **Step 2: Perbarui header**

Di `header.php`, pilih `theme_location` `utama-id` bila `gocl_is_id()`, jika tidak `utama-en`. Di `.topbar`, tampilkan tautan Project Portal dan switcher teks `ID | EN` yang mengacu ke `gocl_pair_url()`. Tambahkan output canonical/hreflang dari Task 3 Step 4 di dalam `<head>`.

Expected: setiap halaman EN menampilkan `ID | EN` dengan `ID` mengarah ke pasangan `/id/...`; halaman ID sebaliknya.

- [x] **Step 3: Perbarui footer**

Ganti tiga kolom footer menjadi `Sitemap / Our Products / Contact Us` untuk EN dan `Panduan Navigasi / Produk Kami / Kontak Kami` untuk ID. Deskripsi GOCL memakai teks referensi. Kolom kontak memuat alamat, telepon, email, tautan Instagram `https://www.instagram.com/gocl.co.id/`, dan tautan WhatsApp. Copyright persis `Copyright © GOCL | Graha Optima Cipta Lestari. Developed by Siskoala`.

Expected: teks `Developed by Siskoala` tampil di enam halaman EN dan enam halaman ID.

- [x] **Step 4: Perbaiki selector hero dan filter**

Tambah filter `body_class` yang menyisipkan `gocl-home` untuk halaman beranda EN dan ID, lalu ubah selector `.page-id-4 .elementor > .e-con.e-parent:first-child ...` di `style.css` menjadi `.gocl-home .elementor > .e-con.e-parent:first-child ...` dengan nilai `height: 420px` dan `object-fit: cover` tetap. Enqueue inline JS dari `functions.php`: klik `[data-category]` menyembunyikan widget `.gocl-product` yang tidak cocok lewat `style.display`, dan `all` menampilkan semua. Tanpa JS semua produk tampil.

Expected: `php -l` bersih; `style.css` tidak mengandung `.page-id-4`; tinggi hero ID sama dengan hero EN di `1280×900`.

### Task 5: Verifikasi lokal

**Files:**
- Modify: `docs/superpowers/plans/2026-11-30-konten-struktur-gocl.md` (centang task yang selesai)

**Interfaces:**
- Consumes: Task 2, 3, dan 4.

- [x] **Step 1: Uji HTTP dua belas halaman**

Run: `Invoke-WebRequest` untuk dua belas URL lokal pada `http://127.0.0.1/gocl/`, plus `/lang/id/`, `/lang/en/`, `/id/`.

Expected: dua belas halaman balas 200; tiga route tambahan balas 301 ke tujuan yang benar.

- [x] **Step 2: Uji browser dua breakpoint**

Pakai Chrome DevTools MCP: `resize_page` ke `1280×900` dan `390×844`, `navigate_page` ke dua belas URL, lalu `evaluate_script` untuk `document.documentElement.scrollWidth <= window.innerWidth`, `list_console_messages`, dan `take_screenshot`.

Expected: tidak ada overflow horizontal, 0 error console, tidak ada gambar naturalWidth = 0, hero tinggi 420 px, galeri klien memakai berkas full-size.

- [x] **Step 3: Uji filter produk**

Klik `Floor`, `Carpet`, `Furniture`, lalu `All` di halaman produk EN dan ID; hitung widget `.gocl-product` yang terlihat.

Expected: `Floor = 4`, `Carpet = 1`, `Furniture = 1`, `All = 6` pada kedua bahasa. Matikan JS lalu muat ulang: enam produk tetap tampil.

- [x] **Step 4: Uji switcher, canonical, dan breadcrumb**

Kunjungi pasangan EN/ID untuk home dan contact; klik tautan `ID` dan `EN`; baca `<link rel="canonical">` dan `<link rel="alternate">`.

Expected: switcher mengarah ke pasangan yang benar, breadcrumb memakai label bahasa halaman, canonical dan hreflang saling merujuk, tidak ada `localhost` di atribut `href`.

### Task 6: Publish ke WordPress lama, mirror Vercel, dan verifikasi akhir

**Files:**
- Remote: FTP `wp-content/themes/gocl-pemula/{functions.php,header.php,footer.php,style.css}` dan `wp-content/uploads/elementor/css/post-*.css`
- Remote: helper sementara `gocl-content-migrate.php` untuk DB WordPress lama, lalu dihapus
- Mirror: `C:\Users\ASUS A416JA\.config\opencode\hosting\projects\gocl-projeknabil\static`
- Modify: `docs/superpowers/plans/2026-11-30-konten-struktur-gocl.md` (centang task yang selesai)

**Interfaces:**
- Consumes: hasil Task 5 yang hijau.

- [ ] **Step 1: Sinkron WordPress lama**

Jalankan `hosting-test.ps1`, lalu unggah berkas tema dan CSS Elementor lewat FTP memakai `GOCL_FTP_USER` dan `GOCL_FTP_PASS`. Unggah helper, jalankan `mode=backup`, `mode=apply`, `mode=verify` dengan `home=https://projeknabil.latihanwebdesain.my.id`, lalu hapus helper.

Expected: backup `_elementor_data` remote valid, helper balas 404 setelah dihapus, verify tidak menemukan `localhost`, dua belas halaman remote balas 200.

- [x] **Step 2: Regenerasi dan deploy mirror**

Untuk dua belas route lokal, simpan HTML yang sudah dirender ke direktori mirror yang bersesuaian; ganti base URL lokal dengan root-relative `/`, salin `wp-content/uploads/elementor/css/post-*.css` untuk semua post ID yang dipakai, dan buat `id/index.html`, `lang/id/index.html`, `lang/en/index.html` berisi meta refresh ke tujuan masing-masing. Jalankan `hosting-deploy.ps1 -Mode full -Project ...\gocl-projeknabil\static -Provider vercel -Approve` setelah perubahan disetujui.

Expected: Vercel balas 200 untuk dua belas route dan tiga redirect; tidak ada string `localhost` di HTML mirror.

- [ ] **Step 3: Verifikasi tiga target**

Ulangi Task 5 Step 1–4 untuk `https://projeknabil.latihanwebdesain.my.id/` dan `https://gocl-projeknabil.vercel.app/`.

Expected: hasil identik dengan lokal: HTTP 200, tanpa overflow di dua breakpoint, console bersih, gambar utuh, filter benar, switcher dan hreflang benar.

- [ ] **Step 4: Commit dan review akhir**

Hapus helper sementara, lalu `git add` spec, plan, tema, dan artefak CSS yang berubah; `git commit`; `git push origin main`. Review diff terhadap spec dan pastikan tidak ada kredensial atau token di repo.

Expected: commit baru ada di `origin/main`, `git status` bersih kecuali berkas yang memang diabaikan, dan tidak ada helper migrasi di repo.
