# Laporan Kesiapan Production — Kedai Iteng

Tanggal: 17 Desember 2026

## Status

**BELUM SIAP DEPLOYMENT**

Project telah lolos pengujian fungsi dan cache production, tetapi masih memiliki blocker security lifecycle dan konfigurasi production yang belum disetujui.

## Pekerjaan yang sudah selesai

- Route cache berhasil.
- Config cache berhasil.
- View cache berhasil.
- `npm run build` berhasil.
- `php artisan test` lulus: 23 test, 72 assertion.
- Route closure diganti dengan controller agar route cache dapat dibuat.
- `.env.production.example` dibuat tanpa credential.
- Deployment, backup, restore, rollback, queue, scheduler, dan webhook didokumentasikan.
- Storage link dibuat.
- HTTPS/session secure ditulis dalam contoh production.
- Timezone production diubah ke `Asia/Jakarta`.

## Blocker production

### 1. Security lifecycle dependency

`composer audit --no-dev` melaporkan 37 advisories pada:

- `laravel/framework`
- `nesbot/carbon`

Project saat ini:

- PHP 8.1.10
- Laravel 10.50.5

Upgrade Laravel 12 memerlukan PHP 8.2+. Sebelum production, lakukan upgrade runtime/framework dan uji ulang seluruh fitur.

### 2. Credential production belum disetujui

Belum ada:

- production database credential;
- production Midtrans Server/Client Key;
- production domain HTTPS;
- production `APP_KEY`.

Credential tidak boleh dimasukkan ke Git.

### 3. Midtrans production belum diuji

Belum diuji:

- webhook HTTPS publik;
- status API production;
- pembayaran QRIS production;
- settlement dan expire nyata.

### 4. Backup/restore belum dilakukan

Prosedur telah didokumentasikan, tetapi backup/restore actual belum diuji.

### 5. Queue dan scheduler

Project saat ini memakai queue sync dan tidak memiliki scheduled task. Worker dan cron belum diperlukan.

## Final checklist

### Wajib sebelum deploy

- [ ] Upgrade PHP 8.2+ dan Laravel 12.
- [ ] Jalankan ulang seluruh automated test.
- [ ] Isi credential production melalui `.env` server.
- [ ] Set `APP_ENV=production`.
- [ ] Set `APP_DEBUG=false`.
- [ ] Set `APP_URL=https://domain`.
- [ ] Set `SESSION_SECURE_COOKIE=true`.
- [ ] Set Midtrans production key dan `MIDTRANS_IS_PRODUCTION=true`.
- [ ] Uji webhook HTTPS publik.
- [ ] Backup database.
- [ ] Jalankan migration inkremental.
- [ ] Uji restore.
- [ ] Jalankan config/route/view cache.
- [ ] Jalankan frontend production build.
- [ ] Pastikan storage permission.
- [ ] Pastikan QR Code dan pesanan.
- [ ] Pastikan admin/kasir role.
- [ ] Pastikan payment success/pending/expire.

### Setelah deploy

- [ ] Jalankan smoke test customer.
- [ ] Jalankan smoke test kasir.
- [ ] Periksa log error.
- [ ] Periksa webhook Midtrans.
- [ ] Periksa storage upload.
- [ ] Verifikasi backup otomatis.
- [ ] Uji rollback.

## Dokumentasi

- [Deployment guide](/C:/laragon/www/app-barcode/docs/deployment.md)
- [Environment example](/C:/laragon/www/app-barcode/.env.production.example)
- [Security audit](/C:/laragon/www/app-barcode/docs/security-audit.md)

Tidak ada deployment atau perubahan credential production dilakukan pada fase ini.
