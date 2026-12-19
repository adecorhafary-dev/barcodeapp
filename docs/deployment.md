# Deployment Kedai Iteng

Dokumen ini adalah prosedur deployment production. Jangan jalankan deployment atau mengubah credential production tanpa persetujuan.

## Persyaratan server

- Linux dengan HTTPS aktif.
- PHP 8.2+ direkomendasikan untuk upgrade Laravel 12.
- PHP extensions: BCMath, Ctype, CURL, DOM, Fileinfo, Filter, Hash, Mbstring, OpenSSL, PDO MySQL, Session, Tokenizer, XML.
- Composer 2.
- MySQL 8 atau MariaDB 10.6+.
- Node.js 20+ dan NPM untuk build frontend.
- Nginx atau Apache.
- Writable `storage/` dan `bootstrap/cache/`.
- Cron untuk scheduler bila scheduler digunakan.

Project saat ini berjalan pada PHP 8.1/Laravel 10. Karena `composer audit --no-dev` masih melaporkan advisories, upgrade PHP/Laravel wajib dilakukan sebelum production.

## Upload project

1. Buat release directory, contoh `/var/www/kedai-iteng/releases/<timestamp>`.
2. Upload source tanpa `.env`, `vendor`, `node_modules`, `public/build`, dan `public/storage`.
3. Buat symlink `current` ke release aktif.
4. Pertahankan shared `.env`, `storage`, dan backup.

Contoh:

```bash
mkdir -p /var/www/kedai-iteng/releases
mkdir -p /var/www/kedai-iteng/shared/storage
```

## Konfigurasi `.env`

Salin `.env.production.example` menjadi `.env` pada server, lalu isi credential.

Wajib:

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://domain-kedai-iteng`
- `APP_KEY` dari `php artisan key:generate`
- database production
- Midtrans production key
- `SESSION_SECURE_COOKIE=true`

Jangan commit `.env`, key, atau credential ke Git.

## Database

1. Buat backup sebelum migration:

```bash
mysqldump -u <user> -p --single-transaction --routines --triggers <database> > backup.sql
```

2. Verifikasi backup:

```bash
mysql -u <user> -p -e "SHOW DATABASES"
```

3. Jalankan migration inkremental:

```bash
php artisan migrate --force
```

Jangan menjalankan `migrate:fresh` atau `migrate:refresh`.

4. Periksa migration:

```bash
php artisan migrate:status
```

## Build dan install dependencies

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan storage:link
```

Sebelum `composer install --no-dev`, hapus cache package yang tidak lagi sesuai:

```bash
php artisan optimize:clear
```

## Laravel optimization

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

Jika route cache gagal, periksa route closure dan cache package sebelum deployment.

## Permission

```bash
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R ug+rwX storage bootstrap/cache
```

Gunakan user web server yang benar pada server.

## Queue

Project saat ini memakai `QUEUE_CONNECTION=sync`, sehingga queue worker tidak diperlukan.

Jika queue diubah menjadi Redis/database:

```bash
php artisan queue:work --tries=3 --timeout=90
```

Atur supervisor untuk worker, retry, dan failed jobs.

## Scheduler

Project saat ini tidak memiliki scheduled task. Scheduler cron belum diperlukan.

Jika scheduler ditambahkan:

```cron
* * * * * cd /var/www/kedai-iteng/current && php artisan schedule:run >> /dev/null 2>&1
```

## Webhook Midtrans

Atur Payment Notification URL pada Midtrans MAP:

```text
https://domain-kedai-iteng/api/v1/payments/midtrans/notification
```

Pastikan:

- URL dapat dijangkau publik.
- HTTPS aktif.
- Server key production sesuai.
- Webhook signature valid.
- Midtrans Status API dapat dipanggil dari server.

Jangan menguji pembayaran production dengan transaksi nyata tanpa persetujuan.

## Backup dan restore

Backup harian:

```bash
mysqldump -u <user> -p --single-transaction --routines --triggers <database> | gzip > backup-$(date +%F).sql.gz
```

Restore:

```bash
gunzip -c backup.sql.gz | mysql -u <user> -p <database>
```

Simpan backup terenkripsi dan uji restore secara berkala.

## Rollback

1. Tahan traffic atau aktifkan maintenance mode:

```bash
php artisan down
```

2. Pindahkan symlink `current` ke release sebelumnya.
3. Restore `.env` shared yang sesuai.
4. Restore database backup jika migration baru merusak data.
5. Jalankan cache optimization kembali.
6. Keluarkan maintenance mode:

```bash
php artisan up
```

Jangan menjalankan rollback migration destructively tanpa backup.

## Final preflight

```bash
php artisan about
php artisan migrate:status
php artisan route:list
php artisan test
npm audit
composer audit --no-dev
```

Deployment belum boleh dilakukan sampai:

- PHP/Laravel upgrade selesai.
- Credential production disetujui.
- Midtrans production webhook diuji.
- Backup dan restore berhasil.
- Semua test relevan lulus.
