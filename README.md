<p align="center">
    <img src="public/img/logo_technorid.png" width="220" alt="Logo Technorid">
</p>

# Technorid

Landing page untuk **Technorid**, software house yang membangun aplikasi web, aplikasi mobile, dan model AI.

Halaman ini berisi profil layanan, proses kerja, model kerja sama, teknologi yang dipakai, FAQ, dan ajakan untuk konsultasi.

## Teknologi

| Bagian | Versi |
|---|---|
| PHP | 8.3 |
| Laravel | 13 |
| Tailwind CSS | 4 (konfigurasi lewat `@theme` di CSS, tanpa `tailwind.config.js`) |
| Vite | 8, lewat `laravel-vite-plugin` |
| Pest | 4 |
| Font | Plus Jakarta Sans (judul) dan Instrument Sans (teks), dari Bunny Fonts |

Tidak ada framework JavaScript. Interaksi halaman ditulis dengan JavaScript biasa di `resources/js/app.js`.

## Menjalankan secara lokal

Yang perlu terpasang: PHP 8.3, Composer, dan Node.js. Proyek ini disiapkan untuk [Laravel Herd](https://herd.laravel.com), jadi halaman bisa dibuka di `https://technorid.test`.

1. Instal dependensi, siapkan `.env`, migrasi database, lalu build aset:

    ```bash
    composer run setup
    ```

2. Jalankan server pengembangan:

    ```bash
    composer run dev
    ```

    Kalau hanya butuh Vite (misalnya karena web server sudah dijalankan Herd):

    ```bash
    npm run dev
    ```

3. Build aset untuk production:

    ```bash
    npm run build
    ```

> Kalau halaman tampil tanpa gaya, pastikan `npm run dev` sedang berjalan, atau hapus file `public/hot` lalu jalankan `npm run build`.

## Struktur file

```
public/img/logo_technorid.png      Logo (juga dipakai sebagai favicon)
resources/views/landing.blade.php  Seluruh halaman landing beserta kontennya
resources/css/app.css              Token warna, font, dan utility kustom (grid, noise, spotlight, animasi)
resources/js/app.js                Menu mobile, menu aktif, progress bar, animasi scroll, tab layanan
resources/views/seo/               Template sitemap.xml dan robots.txt
resources/views/errors/            Halaman error (401, 402, 403, 404, 419, 429, 500, 503, serta cadangan 4xx dan 5xx)
config/technorid.php               Email dan nomor WhatsApp kontak
routes/web.php                     Route `/` (`home`), `/sitemap.xml` (`sitemap`), `/robots.txt` (`robots`)
vite.config.js                     Entry Vite dan daftar font
public/img/og-image.jpg            Gambar pratinjau saat link dibagikan (1200×630)
public/favicon.ico, apple-touch-icon.png, img/icon-*.png, site.webmanifest   Ikon situs
```

## SEO

- Title, meta description, canonical, Open Graph, dan Twitter Card diatur di array `$seo` pada `landing.blade.php`.
- Structured data JSON-LD (`Organization`, `WebSite`, `WebPage`, `FAQPage`) dibangun otomatis dari `$services` dan `$faqs`, jadi ikut berubah kalau kontennya diubah.
- `robots.txt` dan `<meta name="robots">` hanya mengizinkan indexing kalau `APP_ENV=production`. Di lingkungan lain halaman otomatis `noindex`.
- Semua URL (canonical, sitemap, gambar OG) mengikuti domain yang sedang diakses, jadi pastikan `APP_URL` di server production sudah benar.

## Halaman error

Halaman error ada di `resources/views/errors/` dan memakai satu layout bersama, `errors/layout.blade.php`.

- Kode yang punya halaman sendiri: 401, 402, 403, 404, 419, 429, 500, dan 503. Kode 4xx dan 5xx lain otomatis memakai `4xx.blade.php` atau `5xx.blade.php`.
- Layout ini sengaja tidak memakai Vite. Gayanya ditulis inline, sehingga halaman tetap tampil walaupun build aset belum ada atau aplikasi sedang bermasalah.
- Semua halaman error diberi `noindex`.
- Untuk mode maintenance, pakai halaman 503 yang sudah dirender lebih dulu:

    ```bash
    php artisan down --render="errors::503"
    ```

Untuk menambah halaman kode lain, buat `resources/views/errors/{kode}.blade.php` yang meng-extend `errors.layout`, lalu isi section `code`, `label`, `title`, dan `message`. Section opsional:
- `retry`: menampilkan tombol muat ulang.
- `links`: menampilkan tautan ke section landing page.
- `note`: menampilkan label kecil di bawah angka kode.

## Kontak

Email dan nomor WhatsApp diatur lewat `.env` dan dibaca dari `config/technorid.php`. Nilainya dipakai di landing page, halaman error, dan structured data.

```dotenv
TECHNORID_CONTACT_EMAIL=halo@technorid.id
TECHNORID_WHATSAPP=6281234567890
```

Nomor WhatsApp ditulis dalam format internasional tanpa `+`. Kosongkan nilainya untuk menyembunyikan tombol WhatsApp.

## Mengubah konten

Semua teks di halaman diambil dari array di blok `@php` bagian atas `resources/views/landing.blade.php`, jadi konten bisa diubah tanpa menyentuh markup.

| Variabel | Isi |
|---|---|
| `$navLinks` | Menu navigasi dan anchor section |
| `$highlights` | Empat keunggulan di bawah hero |
| `$services` | Layanan Web, Mobile, dan AI (isi tab layanan) |
| `$problems` | Kartu "Masalah yang sering kami temui" |
| `$steps` | Tahapan proses kerja |
| `$engagements` | Model kerja sama. `featured => true` menandai kartu yang disorot |
| `$stack` | Daftar teknologi per kategori, juga dipakai untuk teks berjalan di bawah hero |
| `$principles` | Komitmen kami |
| `$faqs` | Pertanyaan dan jawaban FAQ |

Info singkat di hero (konsultasi awal, respon pertama, versi pertama) ditulis langsung di markup section Hero.

> **Sebelum rilis:** isi `TECHNORID_CONTACT_EMAIL` dengan alamat yang aktif, isi `TECHNORID_WHATSAPP` kalau dipakai, dan pastikan klaim seperti waktu respon dan durasi proyek sesuai kenyataan.

## Warna dan tema

Warna diambil dari logo dan didefinisikan sebagai token di `resources/css/app.css`. Token ini otomatis bisa dipakai sebagai kelas Tailwind, misalnya `bg-ink`, `text-teal-bright`, atau `border-line`.

| Token | Nilai | Dipakai untuk |
|---|---|---|
| `ink` | `#0a131f` | Latar section gelap dan teks utama |
| `navy` | `#0f1d2e` | Kartu di atas latar gelap |
| `teal` | `#2e7c83` | Aksen di latar terang |
| `teal-bright` | `#5cc8c0` | Tombol utama dan aksen di latar gelap |
| `mist` | `#f4f6f8` | Latar section terang |
| `line` | `#e3e8ed` | Garis dan border |
| `muted` | `#5b6b7c` | Teks sekunder |
| `amber` | `#f2b84b` | Aksen kecil (status, grafik) |

## Aksesibilitas

- Tautan "Lewati ke konten" untuk pengguna keyboard.
- Tab layanan memakai `role="tab"` dan bisa dipindah dengan tombol panah.
- Semua animasi dimatikan kalau pengguna memilih *prefers-reduced-motion*.
- Kalau `app.js` gagal dimuat, animasi reveal dibatalkan setelah 3 detik sehingga konten tetap tampil.

## Testing dan format kode

```bash
php artisan test --compact
```

```bash
vendor/bin/pint --format agent
```
