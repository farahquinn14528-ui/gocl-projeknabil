# Produk grid dan polish visual Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Susun enam produk dalam grid responsif, tampilkan logo utuh, dan beri transisi halus tanpa mengganti gambar atau teks.

**Architecture:** Satu blok CSS di tema `gocl-pemula` mengubah induk widget produk menjadi grid dan tiap widget menjadi kartu. Tidak ada perubahan data Elementor. Mirror Vercel hanya perlu menyalin `style.css` yang baru.

**Tech Stack:** WordPress, Elementor, CSS, Chrome DevTools, PowerShell, Vercel mirror statis.

**Spec:** `docs/superpowers/specs/2026-11-30-produk-grid-dan-polish-design.md`

## Global Constraints

- Tema aktif `gocl-pemula`, PHP dan HTML tidak diubah.
- Tidak ada gambar baru dan tidak ada perubahan teks, tautan, atau kategori filter.
- Halaman EN `/products/` dan ID `/id/produk/` harus identik perlakuannya.
- Area gambar produk tetap `200px` di desktop dan `180px` di bawah `600px`.
- Grid memakai tiga kolom pada `>=768px`, dua kolom pada `600–767px`, satu kolom pada `<600px`.
- Jarak antar kartu `18px`.
- Warna yang dipakai hanya `#ffffff`, `#e1ece8`, `#3a5451`, dan bayang `rgba(20, 125, 118, 0.08)`.
- Radius kartu `14px`, durasi transisi `180ms`.
- Tidak ada `localhost` atau `127.0.0.1` di HTML mirror, canonical, hreflang, atau tautan internal.
- Satu canonical dan tiga tautan hreflang per halaman.
- Kredensial FTP hanya lewat `GOCL_FTP_USER` dan `GOCL_FTP_PASS`, tidak ditulis ke file, config, atau log.

## Review Focus

- Logo lebar yang dipaksa `cover` harus tampil utuh. Diuji Task 1 dengan `objectFit === 'contain'` pada gambar pertama EN dan ID.
- Grid harus benar-benar turun ke dua dan satu kolom. Diuji Task 1 dengan `gridTemplateColumns` pada `1280×900`, `700×900`, dan `390×844`.
- Perubahan CSS tidak boleh membuat EN dan ID berbeda. Diuji Task 1 dengan menjalankan pemeriksaan yang sama pada kedua halaman produk.
- Transisi harus mati saat `prefers-reduced-motion: reduce`. Diuji Task 2 dengan `emulate({ prefersReducedMotion: 'reduce' })`.
- Filter harus tetap menampilkan enam produk tanpa JS dan empat floor, satu carpet, satu furniture dengan JS. Diuji Task 3 lewat `task-5-http-check.ps1` dan hitungan DOM.

---

### Task 1: Grid produk dan gambar utuh

**Files:**
- Modify: `wp-content/themes/gocl-pemula/style.css:269-285`
- Modify: `wp-content/themes/gocl-pemula/style.css:326-358`

**Interfaces:**
- Consumes: class `.gocl-product` dan `.gocl-category-*` yang sudah ada di enam widget gambar pada post 6 dan post 68.
- Produces: selector `.elementor-6 .elementor-element-c412a70 .e-con-inner` dan `.elementor-68 .elementor-element-c412a70 .e-con-inner` sebagai grid, tiap `.gocl-product` sebagai kartu.

- [ ] **Step 1: Tulis pemeriksaan browser yang gagal**

Buka `http://127.0.0.1/gocl/products/?goclqa=grid` dan `http://127.0.0.1/gocl/id/produk/?goclqa=grid` di Chrome DevTools dengan viewport `1280x900x1`. Jalankan:

```js
() => {
  const cards = [...document.querySelectorAll('.gocl-product')];
  const parent = cards[0]?.parentElement;
  const img = cards[0]?.querySelector('img');
  const s = parent ? getComputedStyle(parent) : {};
  return {
    cards: cards.length,
    display: s.display,
    cols: (s.gridTemplateColumns || '').split(' ').filter(Boolean).length,
    fit: img ? getComputedStyle(img).objectFit : null,
    height: img ? getComputedStyle(img).height : null,
    overflow: document.documentElement.scrollWidth - innerWidth
  };
}
```

Expected sebelum perubahan: `display === 'flex'`, `fit === 'cover'`, dan `cols !== 3`. Catat sebagai RED.

- [ ] **Step 2: Terapkan CSS grid dan contain**

Di `style.css`, untuk kedua selector induk `.elementor-6 .elementor-element-c412a70 .e-con-inner` dan `.elementor-68 .elementor-element-c412a70 .e-con-inner`, set `display: grid`, `grid-template-columns: repeat(3, minmax(0, 1fr))`, dan `gap: 18px`. Untuk tiap `.gocl-product` di dalamnya, set lebar penuh, latar `#ffffff`, border `1px solid #e1ece8`, radius `14px`, dan padding `12px`. Ganti aturan gambar `produk-` menjadi `width: 100%`, `height: 200px !important`, `object-fit: contain`, latar `#ffffff`. Atur caption menjadi `color: #3a5451`, `font-size: 13px`, `margin-top: 10px`, `text-align: center`. Di media `max-width: 767px` pakai dua kolom. Di media `max-width: 599px` pakai satu kolom dan tinggi gambar `180px !important`. Jangan menyentuh aturan hero, tim, klien, atau proyek.

- [ ] **Step 3: Ulangi pemeriksaan desktop, tablet, dan ponsel**

Jalankan pemeriksaan Step 1 pada kedua halaman di `1280x900x1`, `700x900x1`, dan `390x844x1,mobile`.

Expected: `cards=6`, `display=grid`, `cols=3/2/1`, `fit=contain`, `height=200px/180px`, dan `overflow<=0` pada kedua bahasa.

- [ ] **Step 4: Commit**

```bash
git add wp-content/themes/gocl-pemula/style.css
git commit -m "style(gocl): susun produk dalam grid responsif"
```

---

### Task 2: Transisi halus dan reduced motion

**Files:**
- Modify: `wp-content/themes/gocl-pemula/style.css`

**Interfaces:**
- Consumes: selector `.gocl-product` dan `.elementor-button` dari Task 1 serta komponen tombol Elementor yang sudah ada.
- Produces: aturan transisi `180ms` dan blok `@media (prefers-reduced-motion: reduce)`.

- [ ] **Step 1: Tulis pemeriksaan transisi yang gagal**

Pada `/products/`, jalankan:

```js
() => ({
  button: getComputedStyle(document.querySelector('.elementor-button')).transitionDuration,
  card: getComputedStyle(document.querySelector('.gocl-product')).transitionDuration
})
```

Expected sebelum perubahan: kedua nilai `0s`. Catat sebagai RED.

- [ ] **Step 2: Terapkan transisi**

Tambahkan transisi `color`, `background-color`, dan `box-shadow` `180ms ease` pada `a`, `button`, dan `.elementor-button`. Tambahkan transisi `transform` dan `box-shadow` `180ms ease` pada `.gocl-product`. Hover kartu memakai `transform: translateY(-2px)` dan `box-shadow: 0 8px 20px rgba(20, 125, 118, 0.08)`. Warna dasar tidak diubah.

- [ ] **Step 3: Uji modo normal dan reduced motion**

Ulangi pemeriksaan Step 1 tanpa emulasi, lalu dengan `emulate({ pageId, prefersReducedMotion: 'reduce' })`.

Expected: modo normal mengandung `0.18s`; modo reduce menghasilkan `0s`. Dengan `take_snapshot`, hover kartu dan pastikan `transform` menjadi `matrix(1, 0, 0, 1, 0, -2)` pada modo normal dan `none` pada modo reduce.

- [ ] **Step 4: Commit**

```bash
git add wp-content/themes/gocl-pemula/style.css
git commit -m "style(gocl): haluskan transisi dan hormati reduced motion"
```

---

### Task 3: Verifikasi penuh dan publish mirror

**Files:**
- Modify: `docs/superpowers/plans/2026-11-30-produk-grid-dan-polish.md`
- Mirror: `C:\Users\ASUS A416JA\.config\opencode\hosting\projects\gocl-projeknabil\static\wp-content\themes\gocl-pemula\style.css`

**Interfaces:**
- Consumes: CSS dari Task 1 dan Task 2.
- Produces: mirror Vercel dengan `style.css` terbaru.

- [ ] **Step 1: Jalankan gate lokal**

```powershell
powershell -NoProfile -ExecutionPolicy Bypass -File .superpowers\sdd\2026-11-30-konten-struktur-gocl\task-4-check.ps1
powershell -NoProfile -ExecutionPolicy Bypass -File .superpowers\sdd\2026-11-30-konten-struktur-gocl\task-5-http-check.ps1
```

Expected: keduanya PASS. Lalu periksa dua belas halaman lokal pada `1280x900` dan `390x844`: HTTP 200, overflow 0, gambar tidak rusak, console bersih, dan hitungan filter masih `All=6 Floor/Lantai=4 Carpet/Karpet=1 Furniture=1`.

- [ ] **Step 2: Bangun ulang dan deploy mirror**

Jalankan `powershell -NoProfile -ExecutionPolicy Bypass -File "C:\Users\ASUS A416JA\AppData\Local\Temp\opencode\gocl-mirror-build.ps1"`, lalu deploy memakai `hosting-deploy.ps1 -Mode full -Provider vercel -Url https://gocl-projeknabil.vercel.app/ -Approve`.

Expected: `MIRROR_BUILD_OK`, `referenced=115 missing=0`, dan `DEPLOY OK`.

- [ ] **Step 3: Verifikasi Vercel**

Periksa dua belas route pada `1280x900` dan `390x844`: HTTP 200, canonical 1, bebas `localhost`/`127.0.0.1`, overflow 0, gambar produk utuh. Periksa kembali grid EN dan ID memakai pemeriksaan Task 1.

- [ ] **Step 4: Commit dokumen**

```bash
git add docs/superpowers/plans/2026-11-30-produk-grid-dan-polish.md docs/superpowers/specs/2026-11-30-produk-grid-dan-polish-design.md
git commit -m "docs(gocl): catat rencana grid produk dan polish visual"
git push origin main
```
