# Laporan Audit Fase 6 — Kedai Iteng

Tanggal audit: 17 Desember 2026

## Ringkasan

Fase 6 menguji alur pelanggan, pembayaran, dashboard kasir, hak akses, keamanan, dan integritas data. Pengujian automated dijalankan terhadap database MySQL lokal dengan transaksi rollback.

## Fitur yang berhasil

- Scan QR meja valid dan pengenalan meja melalui session.
- Token QR invalid dan meja nonaktif ditolak.
- Menu produk diambil dari database.
- Produk unavailable tidak dapat ditambahkan.
- Keranjang per session dan update quantity/note.
- Checkout menghitung harga di backend.
- Nomor pesanan unik dan database transaction.
- Checkout berulang dicegah dengan checkout token dan cache lock.
- Midtrans Snap transaction dibuat oleh backend.
- Webhook Midtrans memvalidasi signature, nominal, order, dan status server.
- Webhook duplikat bersifat idempotent.
- Pembayaran pending, settlement, expire, cancel, deny, dan fraud challenge dipetakan.
- Pesanan hanya masuk status paid setelah verifikasi backend.
- Dashboard kasir menampilkan pesanan paid.
- Kasir dapat mengubah status menjadi processing, ready, completed.
- Pelanggan dapat melihat perubahan status.
- Hak akses admin dan kasir dibatasi di backend.
- Akun inactive diblokir.
- Public API order creation yang rentan IDOR dihapus.
- Laporan CSV dan cetak browser tersedia.

## Perbaikan yang dilakukan

- Login dashboard diberi rate limit 10 percobaan per menit.
- Checkout menggunakan cache lock untuk mencegah race checkout.
- Midtrans API failure menandai payment/order sebagai failed/cancelled.
- Session customer identity dipindahkan ke session key yang konsisten.
- Public API order creation/show dihapus untuk menghindari table_id/customer_session_id yang dapat dipalsukan.
- Slug kategori dan produk divalidasi sebagai unique.
- `SESSION_SECURE_COOKIE=false` ditambahkan pada `.env.example`; production wajib mengubahnya menjadi `true` melalui HTTPS.
- Test alur lengkap pelanggan → webhook → kasir → status dibuat.
- Test login rate limit dan public API order exposure dibuat.

## Security audit

### SQL Injection

Tidak ditemukan query SQL mentah yang menerima input pelanggan. Query menggunakan Eloquent, Query Builder, dan validation.

### XSS

Blade memakai escaping default. Tidak ditemukan penggunaan `{!! ... !!}` untuk input pelanggan. SVG QR dicetak dari generator server dan dianggap trusted.

### CSRF

Route web menggunakan middleware `web` dan token CSRF. Webhook Midtrans tidak menggunakan CSRF karena adalah server-to-server endpoint.

### Broken access control

Route admin/kasir dilindungi `auth`, `active-user`, dan `role`. Pengujian admin/kasir berhasil.

### IDOR

Public API order creation/show yang menerima `table_id` atau `customer_session_id` bebas telah dihapus. Status pelanggan web tetap membatasi order menggunakan session identity server.

### Session

Session regeneration dilakukan saat login, logout meng-invalidate session, cookie HTTP-only dan SameSite lax. Production harus memakai HTTPS dan `SESSION_SECURE_COOKIE=true`.

### Authentication

Password menggunakan hash Laravel. Akun inactive ditolak. Login dashboard diberi throttle.

### Authorization

Kasir tidak dapat mengubah payment status menjadi paid. Route update status kasir memvalidasi status operasional dan payment status paid.

### Mass assignment

Model memakai `$fillable` yang terbatas. Controller admin menggunakan request validation.

### Upload gambar

Upload produk memakai rule `image`, maksimal 4 MB, dan disimpan ke disk public. Production sebaiknya menambah MIME allowlist dan image resize/optimization.

### Nominal dan webhook

Nominal dihitung server. Webhook memvalidasi signature, nominal, order, transaction ID, status, dan Status API Midtrans.

### Rate limiting

API memakai throttle Laravel. Login dashboard memakai throttle 10 per menit. Webhook juga berada dalam API throttle.

### Error handling

Midtrans transaction failure dilaporkan dan mengubah order/payment menjadi cancelled/failed. Validation errors tidak menampilkan credential. Production harus menonaktifkan `APP_DEBUG`.

## Business logic

- Harga produk selalu dibaca dari database saat checkout.
- Snapshot nama dan harga disimpan pada order_items.
- Produk unavailable ditolak.
- Paid order tidak dapat ditimpa pending oleh webhook out-of-order.
- Checkout berulang dicegah.
- Webhook duplikat tidak diproses ulang.
- Status pesanan memakai transisi yang konsisten.
- Pesanan tidak masuk proses dapur sebelum paid.

## Automated test

Hasil akhir:

```text
23 tests passed
72 assertions
```

Coverage utama:

- QR valid, invalid, dan meja nonaktif.
- Keranjang, quantity, unavailable product.
- Checkout harga server dan double checkout.
- Snapshot harga produk.
- Payment settlement, pending, expire, cancel, deny.
- Fraud challenge.
- Duplicate webhook.
- Invalid signature.
- Nominal mismatch.
- Transaction not found.
- Admin/cashier access.
- Inactive user.
- Login rate limit.
- Public API order exposure.
- Alur lengkap customer → webhook → kasir → status.

## Performance

- Relasi utama menggunakan eager loading.
- Data admin/kasir memakai pagination.
- Index foreign key, status, session, tanggal, dan slug tersedia.
- Menu dan dashboard menghindari query N+1 yang terlihat.
- Product card memakai lazy loading.
- Uploaded image belum di-resize; production disarankan menggunakan WebP dan responsive image.

## Dependency security

`composer audit --no-dev` melaporkan 37 advisories pada:

- `laravel/framework`
- `nesbot/carbon`

Project saat ini PHP 8.1.10 dan Laravel 10.50.5. Upgrade Laravel 12 memerlukan PHP 8.2+, sehingga upgrade framework tidak dapat dilakukan tanpa upgrade runtime. Ini merupakan blocker production dan wajib ditangani sebelum deployment.

`npm audit` menunjukkan 0 kerentanan.

## Fitur masih bermasalah / batas fase

- Midtrans belum diuji dengan credential Sandbox nyata.
- Webhook production belum diuji melalui HTTPS publik.
- Reverb/broadcasting belum diaktifkan; kasir memakai polling 15 detik.
- Upload image belum di-resize/convert.
- Production cache/config optimization belum dilakukan.
- Tidak ada deployment atau production environment setup.

## Rekomendasi sebelum production

1. Upgrade PHP minimum ke 8.2+ dan Laravel 12.
2. Atur `APP_ENV=production`, `APP_DEBUG=false`, HTTPS, dan `SESSION_SECURE_COOKIE=true`.
3. Isi Midtrans Sandbox key lalu uji webhook publik.
4. Set notification URL Midtrans ke endpoint HTTPS.
5. Gunakan Redis untuk cache/session jika traffic meningkat.
6. Tambah image resize/WebP dan CDN.
7. Tambah monitoring/error alert untuk webhook dan Midtrans API.
8. Jalankan penetration test eksternal dan backup/restore drill.

Fase 6 adalah audit dan testing, bukan deployment.
