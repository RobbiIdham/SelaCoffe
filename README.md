# Sela Coffee Space — Landing Page & Custom CMS

Aplikasi web **Sela Coffee Space** yang terdiri dari landing page publik dan CMS kustom (tanpa panel admin pihak ketiga) untuk mengelola konten, ketersediaan menu, promo, galeri, testimoni, reservasi, media, akun staf, dan audit log.

Dokumen kebutuhan produk ada di `plan/product_requirements_document_sela_coffee_space_cms.md` dan acuan desain landing page di `plan/sela_coffee_space_landing_page.html`.

## Stack

- Laravel 13 (PHP 8.5)
- Blade + Tailwind CSS 3.4 + Vite
- PostgreSQL
- Zona waktu operasional `Asia/Jakarta`, locale `id`

## Fitur Utama

### Halaman Publik

- Hero dengan status buka/tutup otomatis berdasarkan jam operasional dan banner pengumuman / tutup sementara.
- Katalog menu dinamis: tab kategori, pencarian, filter preferensi (`Signature`, `Less Sugar`, `Dairy-Free`), badge stok (`Tersedia`, `Stok Menipis`, `Habis Hari Ini`). Menu habis tetap tampil.
- Promo & event otomatis tampil hanya bila berstatus `published` dan berada dalam rentang `starts_at`–`ends_at`.
- Form reservasi dengan validasi (tidak boleh masa lalu, 1–20 tamu, nomor WhatsApp Indonesia, honeypot, rate limit), kode referensi `SL-YYYYMMDD-NNN`, dan halaman konfirmasi dengan tautan WhatsApp.
- Galeri & testimoni, info fasilitas, lokasi, jam operasional, meta SEO/OG dinamis.
- Cache konten publik yang otomatis diinvalidasi dari observer saat data CMS berubah.

### CMS (`/admin`)

- **Dashboard** statistik menu, promo, dan reservasi.
- **Menu & Stok**: pencarian/filter, CRUD menu (owner), quick toggle stok (staff & owner), arsip/restore, hapus permanen (owner).
- **Kategori Menu**: CRUD (owner), kategori yang masih memiliki menu tidak dapat dihapus.
- **Promo & Event**: draft/published/archived, validasi `ends_at > starts_at`, pratinjau via signed URL 30 menit.
- **Inbox Reservasi**: filter status/tanggal/pencarian, state machine `pending → confirmed/cancelled`, `confirmed → completed/cancelled` (status final terkunci), catatan internal, tautan WhatsApp.
- **Media Library** (owner): upload JPG/PNG/WEBP maks. 2 MB dengan nama file UUID dan `alt_text`, mencegah hapus media yang masih dipakai.
- **Galeri & Testimoni** (owner): CRUD dan toggle tampil.
- **Site Settings** (owner): hero, tentang, fasilitas, kontak, jam operasional, pengumuman, tutup sementara, SEO.
- **Akun Staf** (owner): buat/ubah/nonaktifkan/hapus akun dengan hashing password.
- **Audit Log** (owner): jejak `create`, `update`, `status_change`, `soft_delete`, `restore`, `hard_delete` lengkap dengan `before_data`/`after_data` JSONB.

### RBAC

- `owner`: akses penuh.
- `staff`: dashboard, daftar menu + quick toggle stok, inbox reservasi. Selain itu mendapat `403`.

## Menjalankan Proyek

Prasyarat: PHP 8.5 dengan ekstensi `pdo_pgsql`, Composer, Node.js + npm, PostgreSQL.

```bash
composer install
cp .env.example .env
php artisan key:generate

# Sesuaikan koneksi database di .env (default proyek memakai PostgreSQL)
php artisan migrate:fresh --seed
php artisan storage:link

npm install
npm run build

php artisan serve
```

Buka `http://localhost:8000`. Halaman CMS ada di `http://localhost:8000/admin/login`.

> Pada lingkungan ini ekstensi PostgreSQL berada di direktori konfigurasi khusus, sehingga perintah PHP dijalankan dengan prefix `PHP_INI_SCAN_DIR=/etc/php/conf.d:/home/robbi/.config/php/conf.d`. Di lingkungan standar prefix tersebut tidak diperlukan.

## Akun Demo

| Peran | Email | Password |
| --- | --- | --- |
| Owner | `owner@sela.coffee` | `password` |
| Staff | `staff@sela.coffee` | `password` |

> Ganti kata sandi akun demo sebelum dipakai di lingkungan produksi.

## Pengujian

Test menggunakan PHPUnit dengan database PostgreSQL terpisah (`sela_coffee_testing`, lihat `phpunit.xml`).

```bash
php artisan test --compact
```

Cakupan test mencakup landing page & cache, toggle stok, promo auto-expire & signed preview, validasi & rate limit reservasi, kode referensi, state machine reservasi, RBAC staff/owner, validasi upload media, batasan hapus kategori, invalidasi cache Site Settings, serta audit log `before_data`/`after_data`.

## Media

Foto contoh pada seeder disimpan di `database/seeders/images/` (gambar stok dari Unsplash) dan disalin ke `storage/app/public/media/` saat menjalankan `php artisan db:seed`. Ganti dengan foto asli Sela Coffee Space melalui Media Library untuk produksi.
