# Portal Calon Karyawan — Laravel 13 + Vue + Tailwind

Rewrite dari dua arsip `yifang-applicant-front-master` dan `yifang-applicant-be-master`.
Backend multi-tenant dipertahankan. Tampilan dan alur UI/UX menggunakan kembali
frontend asli **Vue 3 + Vue Router + Pinia + Tailwind CSS**.

Tidak ada komponen UI bawaan Laravel, Inertia, atau PrimeVue. Laravel berfungsi
sebagai backend API dan SPA shell, sedangkan seluruh halaman dirender oleh
frontend lama.

## Fitur

- Multi-perusahaan berdasarkan domain (`tenant_domains`).
- Branding perusahaan dinamis: nama, logo, dan warna utama.
- Registrasi, verifikasi email, login sesi, lupa password, dan reset password.
- Formulir empat bagian: data pribadi, kontak darurat, identitas/alamat, pendidikan.
- Unggah, ganti, dan hapus dokumen JPG/PNG/WebP.
- Kompresi gambar di browser, resize + konversi WebP di server, metadata dihapus.
- Privasi dokumen per pelamar dan isolasi data per perusahaan.
- Tinjauan data sebelum kirim, progres profil, status draft/terkirim.
- Layout responsif desktop dan mobile.
- API admin lama tetap tersedia untuk integrasi yang sudah ada.

## Stack

| Lapisan | Teknologi |
|---|---|
| Backend | Laravel 13, PHP 8.3+ |
| Router halaman | Vue Router 4 |
| State | Pinia 2 |
| Frontend | Vue 3.5, Vite 7, Tailwind CSS 3 |
| Font | Public Sans + Bricolage Grotesque |
| Database | MySQL/MariaDB di produksi, SQLite untuk pengujian |
| File | Local public disk untuk development, S3 opsional di produksi |

Laravel 13 membutuhkan PHP 8.3–8.5. Konfigurasi proyek sudah memakai default
keamanan Laravel 13: session diserialisasi sebagai JSON dan unserialisasi objek
dari cache dinonaktifkan.

## Struktur penting

```text
app/Http/Controllers/Api/       API autentikasi, profil, dokumen, dan tenant
resources/legacy-src/           source UI asli yang dipakai langsung
routes/web.php                  SPA shell, API tenant, dan API admin
tailwind.config.js              konfigurasi tampilan lama
public/build/                   hasil build frontend produksi
```

## Menjalankan lokal

1. Pasang dependensi dan sinkronkan versi framework:

```bash
composer update --with-all-dependencies
npm install
```

Laravel 13 membutuhkan PHP 8.3–8.5. Verifikasi dengan:

```bash
php -v
php artisan --version
```

2. Buat environment:

```bash
cp .env.example .env
php artisan key:generate
```

Untuk development cepat, gunakan SQLite setelah ekstensi `pdo_sqlite` aktif:

```dotenv
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/database/database.sqlite
APPLICANT_FILE_DISK=public
APPLICANT_FILE_VISIBILITY=public-policy
```

3. Siapkan database dan tenant awal:

```bash
php artisan migrate --seed
php artisan storage:link
```

4. Jalankan aplikasi:

```bash
composer run dev
```

Buka `http://localhost:8000` atau `http://127.0.0.1:8000`. Seeder mendaftarkan
keduanya sebagai tenant Payroll, ditambah beberapa subdomain development
(`payroll.localhost`, `sti.localhost`, `bai.localhost`, `salary.localhost`).

## Konfigurasi produksi

Gunakan MySQL/MariaDB dan isi SMTP pada `.env`. Untuk dokumen privat di S3:

```bash
composer require league/flysystem-aws-s3-v3
```

```dotenv
APPLICANT_FILE_DISK=applicant_s3
APPLICANT_FILE_VISIBILITY=private
APPLICANT_AWS_ACCESS_KEY_ID=...
APPLICANT_AWS_SECRET_ACCESS_KEY=...
APPLICANT_AWS_DEFAULT_REGION=ap-southeast-1
```

Setiap tenant disimpan pada bucket S3 tersendiri yang namanya mengikuti
`tenants.code`, misalnya `factory`, `office`, `sti`, atau `bai`. Pengecualian:
tenant `officev2` menggunakan bucket `officeyfv2`. Kredensial S3 harus memiliki
akses ke seluruh bucket tenant. Pastikan setiap bucket tidak publik; file privat
dibuka melalui presigned URL berumur pendek. Jalankan:

```bash
npm run build
php artisan optimize
```

## Pengujian dan build

```bash
php artisan test
npm run build
```

Test memakai SQLite in-memory dan menolak database lain. Build Vite memakai
`--configLoader runner` karena konfigurasi Vue tidak perlu di-bundle
ulang oleh esbuild.

### Halaman blank setelah Vite berhenti

Jika aplikasi menampilkan halaman kosong, pastikan Vite sedang berjalan atau
hapus penanda dev yang basi sebelum memakai build produksi:

```bash
rm public/hot
php artisan optimize:clear
```

File `public/hot` hanya boleh ada selama `npm run dev` aktif. Jika Vite berhenti
secara tidak normal, Laravel dapat terus mengarahkan browser ke server Vite yang
sudah mati.

## Catatan migrasi

- Backend Laravel menyediakan API `/api/*`; frontend memakai Vue Router untuk navigasi.
- Tampilan menggunakan source asli dari `yifang-applicant-front-master`.
- PrimeVue dan Inertia sudah dihapus dari dependensi frontend.
- Password lama plain text tetap ditolak. Pelamar lama perlu menggunakan reset password.
- Data pelamar lama tanpa `company_id` perlu dipindahkan dengan command
  `company:adopt` sebelum dapat login.
