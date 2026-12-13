# Golden Combat Sport — Website Pendaftaran (Laravel 11)

Laravel 11 · Blade · Bootstrap 5.3 · MySQL (phpMyAdmin) · Eloquent · DataTables · Chart.js

## 1. Cara menjalankan (langkah seperti materi PWTM)

```bash
composer install
copy .env.example .env          # Windows  (Mac/Linux: cp .env.example .env)
php artisan key:generate
```

1. Buka **phpMyAdmin** → buat database kosong bernama `golden_combat_sport` (collation `utf8mb4_unicode_ci`).
2. Cek `.env`: `DB_DATABASE=golden_combat_sport`, `DB_USERNAME=root`, `DB_PASSWORD=` (sesuaikan dengan XAMPP/Laragon Anda).
3. Jalankan migrasi + data awal:

```bash
php artisan migrate --seed
php artisan serve
```

Buka http://localhost:8000 · Admin: http://localhost:8000/admin/login

(Opsional) data contoh untuk mencoba dashboard: `php artisan db:seed --class=PendaftarDemoSeeder`

| Role | Email | Password |
|------|-------|----------|
| Admin / Owner | admin@gcs.test | admin123 |
| Karyawan | karyawan@gcs.test | karyawan123 |

**Ganti password setelah deploy** (menu Pengguna).

## 2. Pemetaan ke materi PWTM

| Materi | Penerapan di project |
|--------|----------------------|
| P3 Blade | `layouts/app`, `layouts/admin`, `@include` navbar/footer/sidebar, Blade Component `x-form-input`, `x-alert`, `x-status-badge`, `x-program-tile` |
| P4 Migration, Seeder, Factory | `database/migrations/*` (11 tabel), `seeders/*`, `PendaftarFactory` |
| P5 Eloquent & relasi | `Pendaftar belongsTo Program/Paket/Jadwal`, `hasMany Invoice/Pembayaran`, `Pembayaran belongsTo User` |
| P6 CRUD | Resource controller, `FormRequest`, `@error`, `old()`, `is-invalid`, search/filter/sort/pagination, SoftDeletes (arsip pendaftar), DataTables |
| P7 Auth & Role | Login tabel `users` + kolom `role`, `RoleMiddleware` (alias `role:admin,karyawan`), menu sidebar per role |
| Bootstrap 5 | CDN 5.3.3 + Bootstrap Icons |

Modul CRUD: Program, Pelatih, Paket, Jadwal, Pengguna, Pendaftar (+ arsip), Pembayaran, Pesan Kontak. Role: `admin` dan `karyawan`.

## 3. Fitur sesuai permintaan

- **Tampilan publik** mengikuti website deploy (navbar hitam, kuning `#F5EB18`, Oswald + Plus Jakarta Sans) dengan tambahan hero berfoto, marquee, statistik, galeri foto asli, kalender jadwal interaktif.
- **Notifikasi (ikon lonceng) dihapus** di website dan admin.
- **Profil pelatih**: kartu di Beranda & About Us → tombol **Lihat Profil Lengkap** → `/pelatih/isaac-abdika-deviraldy` (timeline, sekolah binaan, pencapaian). Isi dikelola di admin menu *Profil Pelatih*.
- **Program**: 4 kotak kecil (Silat, Muay Thai, Karate, Taekwondo). Klik kotak → detail program + deskripsi di bawahnya.
  Admin → menu *Program*: ganti foto, deskripsi, manfaat, dan tombol cepat **Segera Hadir ⇄ Aktif**. Program yang Aktif otomatis bisa dipilih di formulir pendaftaran.
- **Foto asli** program & pelatih ada di `public/images/` (tidak lagi placeholder).
- **Admin bertema putih** (bukan hitam).
- Pendaftaran 3 langkah (Data Anak → Orang Tua → Program) + Free Trial (1x per nomor WhatsApp), invoice, bayar transfer (unggah bukti) / tunai, konfirmasi admin → status Aktif, Cek Status.
- Tautan kontak: Instagram, WhatsApp `wa.me/6281807851183`, Google Maps, email — diatur di `app/Helpers/Gcs.php`.

## 4. Penyebab error di versi lama (sudah diperbaiki)

1. `app/Http/Controllers/Controller.php` **tidak ada** → semua controller gagal (`Class "Controller" not found`).
2. `config/auth.php` menunjuk `App\Models\User` yang **tidak ada**.
3. Database SQLite tanpa file `database.sqlite` → diganti **MySQL** sesuai materi.
4. Rute admin dikecualikan dari CSRF → sekarang CSRF aktif penuh.
5. Gambar program (Karate) hilang & placeholder → foto asli.
6. Paket "belum tersedia" karena seeder tidak jalan → `php artisan migrate --seed`.
7. Link pembayaran/invoice memakai nomor urut yang bisa ditebak → sekarang token acak.

## 5. Struktur penting

```
app/Http/Controllers/            controller publik
app/Http/Controllers/Admin/      controller admin (CRUD)
app/Http/Middleware/RoleMiddleware.php
app/Http/Requests/StorePendaftaranRequest.php
app/Models/                      Eloquent + relasi
app/Helpers/Gcs.php              kontak, rupiah, link WhatsApp, upload file
database/migrations|seeders|factories
resources/views/{layouts,components,public,admin}
public/css (gcs.css, admin.css) · public/js/app.js · public/images · public/uploads
```

Upload foto/bukti disimpan di `public/uploads/` (tanpa `storage:link`, aman untuk Windows). Pastikan folder itu bisa ditulis saat deploy.

## 6. Deploy singkat

1. Upload project, arahkan document root ke folder `public/`.
2. `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain-anda`, isi kredensial MySQL.
3. `composer install --no-dev --optimize-autoloader` · `php artisan key:generate` · `php artisan migrate --seed --force`
4. Isi **No. rekening** di admin → *Rekening & Pembayaran*.

## 7. Perlu dikonfirmasi ke mitra

- Nomor rekening transfer (belum ada di data → admin mengisi sendiri).
- Teks Visi/Misi (About Us) dan deskripsi Muay Thai/Karate/Taekwondo adalah **draf**.
- Aturan Free Trial "3 kali pertemuan" mengikuti jawaban mitra sebelumnya.
