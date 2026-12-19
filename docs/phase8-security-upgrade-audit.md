# Fase 8 — Security Remediation dan Upgrade Audit

Status: **AUDIT READ-ONLY — BELUM ADA UPGRADE**

Tanggal audit: 18 Desember 2026

## 1. Hasil Composer Audit

Runtime saat ini:

- PHP 8.1.10
- Laravel Framework 10.50.5
- Composer 2.8.12

`composer audit --no-dev --format=summary` saat ini melaporkan:

```text
Found 37 security vulnerability advisories affecting 2 packages.
```

`composer audit` penuh melaporkan satu advisory tambahan pada dependency development:

- `laravel/pint` 1.20.0

Sehingga:

- 37 advisories production: 35 Laravel Framework + 2 Carbon.
- 1 advisory development: Pint.
- 38 advisories total pada full audit.

Tidak ada advisory pada Midtrans, QR Code, Sanctum, Guzzle, Tinker, Faker, Mockery, PHPUnit, Ignition, atau Sail pada audit saat ini.

## 2. Daftar 37 advisories production

### Laravel Framework — 35 advisories

Versi terpasang: `laravel/framework` v10.50.5.

| ID | Advisory |
|---|---|
| PKSA-t3j2-z489-s8s7 | Operator injection pada `whereRelation()`, `wherePivot()`, dan `whereNot()` |
| PKSA-3hwq-8887-7jyg | TrustProxies menerima X-Forwarded-Prefix non-path |
| PKSA-5dj2-fd25-jhbd | Memory exhaustion pada formatting validation wildcard |
| PKSA-wc5q-4dzj-9kcd | URL injection melalui X-Forwarded-Prefix |
| PKSA-xdzw-wz88-g4fr | HTML injection pada Vite asset attributes |
| PKSA-h3t8-9js4-fnmt | Open redirect melalui parser mismatch backslash |
| PKSA-8xww-thk8-8pd2 | Bypass distinct validation dengan UTF-8 invalid |
| PKSA-72qz-99bg-gc1h | Denial of service pada distinct validation |
| PKSA-9k58-88tz-n56v | Bypass distinct validation dengan empty keys |
| PKSA-7567-ypy7-f3yn | Numeric validation exhaustion via extreme exponent |
| PKSA-sgm8-1xcp-bj7c | Cross-origin auth token leakage melalui broadcasting JSONP |
| PKSA-ckqv-7yzv-gvdp | Sanctum guard dapat memilih user ID terendah pada eager load |
| PKSA-sr9t-nhyt-2gqs | Rule::exists/unique where dapat dianggap reserved predicate |
| PKSA-16fm-tg19-kz9f | Regex backtracking pada decimal validation |
| PKSA-4zx3-v5y3-4kd2 | File validation bypass melalui collision input/upload |
| PKSA-c3qv-pyjx-rn63 | XSS pada Stringable dalam Blade attribute bag |
| PKSA-zqv1-wb2k-m778 | Denial of service pada JSON Schema `$ref` chain |
| PKSA-nrwf-drgv-dtyn | Exists rule bypass pada MySQL/MariaDB |
| PKSA-3x2y-3rbt-8qtd | XSS pada Blade dynamic component bound attributes |
| PKSA-zz6c-99qn-3hnd | Markdown encoding bypass pada cached Blade views |
| PKSA-2jm5-zg8t-gmsk | IP spoofing via host header pada TrustProxies |
| PKSA-qvhs-ry2j-51w5 | Eloquent mass-assignment guard bypass |
| PKSA-nbbk-znnv-3y2b | Empty array key validation bypass |
| PKSA-ttj4-387d-f4dg | Temporary signed URL expiration bypass |
| PKSA-z7tc-rpn4-1cc2 | Signed URL bypass melalui numeric route parameter |
| PKSA-6gnv-zb3x-x4nv | Nested `sometimes` validation dilewati |
| PKSA-xggw-63vc-6cjz | Email validation DoS via Unicode domain besar |
| PKSA-yxbx-3c9s-cjt9 | Task output injection pada concurrency process |
| PKSA-273f-gxck-7gpy | Denial of service via crafted JSON body |
| PKSA-d5tc-s1qs-h781 | XSS pada debug page information |
| PKSA-7fhc-d1t3-wccc | Bypass `in` / `Rule::in` via loose comparison |
| PKSA-4wqj-2k6d-zyg3 | Storage signed URL mode confusion |
| PKSA-gzfy-jkc7-87gz | SQL injection pada PostgreSQL query grammar |
| PKSA-m5cs-t1y6-qpcs | Temporary signed URL path confusion |
| PKSA-mdq4-51ck-6kdq | CRLF injection pada default email rule |

Semua advisories tersebut berkaitan dengan versi Laravel lama. Laravel 10.50.5 berada di bawah fixed threshold yang ditentukan oleh advisories.

### Nesbot Carbon — 2 advisories

Versi terpasang: `nesbot/carbon` 2.73.0.

| ID | Advisory |
|---|---|
| PKSA-f7y1-63y2-26n7 | `isoFormat()` dan `translatedFormat()` membutuhkan waktu kuadratik |
| PKSA-4m8w-st5d-6d84 | `CarbonInterval::fromString()` membutuhkan waktu kuadratik |

Carbon 2.73.0 termasuk range yang terdampak. Carbon 3.15.2 memperbaiki advisories tersebut.

## 3. Advisory development

`laravel/pint` 1.20.0:

| ID | Advisory |
|---|---|
| PKSA-dsy9-9bhh-pkx6 | Arbitrary file write outside project |

Pint adalah dev dependency, tetapi tetap harus diperbarui sebelum production build.

## 4. Penyebab masalah

- Laravel 10 telah melewati jalur security updates yang dibutuhkan untuk advisories terbaru.
- Composer constraint `laravel/framework ^10.10` mengunci framework ke Laravel 10.
- `laravel/sanctum ^3.3` mengunci Sanctum ke versi Laravel 10.
- `nunomaduro/collision ^7.0` konflik dengan Laravel 11/12.
- PHP 8.1.10 tidak memenuhi Laravel 12 yang membutuhkan PHP `^8.2`.
- Carbon 2.73.0 tidak memenuhi Laravel 12 yang membutuhkan Carbon 3.
- Symfony 6.4, Laravel Prompts 0.1.x, dan Termwind 1.x tidak memenuhi Laravel 12.
- `composer.json` menggunakan constraint exact untuk Midtrans dan QR Code, sehingga patch update tidak otomatis.

## 5. Versi dependency saat ini

| Package | Versi saat ini |
|---|---|
| laravel/framework | 10.50.5 |
| laravel/sanctum | 3.3.3 |
| nesbot/carbon | 2.73.0 |
| nunomaduro/collision | 7.12.0 |
| phpunit/phpunit | 10.5.67 |
| laravel/pint | 1.20.0 |
| laravel/sail | 1.70.0 |
| laravel/tinker | 2.11.1 |
| spatie/laravel-ignition | 2.9.1 |
| midtrans/midtrans-php | 2.6.0 |
| chillerlan/php-qrcode | 5.0.0 |
| guzzlehttp/guzzle | 7.19.1 |
| fakerphp/faker | 1.24.1 |
| mockery/mockery | 1.6.15 |

## 6. Kompatibilitas dependency

### Compatible setelah upgrade

- `midtrans/midtrans-php` 2.6.2: PHP `>=5.4`, kompatibel PHP 8.2/8.3.
- `chillerlan/php-qrcode` 5.0.5: PHP `^7.4 || ^8.0`, kompatibel. QR 6.0.1 membutuhkan PHP 8.2 dan tidak diperlukan.
- `laravel/tinker` 2.11.1: mendukung Illuminate 12.
- `laravel/sail` 1.51.0: mendukung Illuminate 12.
- `spatie/laravel-ignition` 2.9.1: mendukung Illuminate 12.
- `guzzlehttp/guzzle` 7.19.1: memenuhi Laravel 12 (`^7.8.2`).
- `fakerphp/faker` 1.24.1: kompatibel PHP 8.2.
- `mockery/mockery` 1.6.15: kompatibel PHP 8.2.

### Harus diperbarui

- `laravel/framework`: 10.50.5 → 12.77.0.
- `laravel/sanctum`: 3.3.3 → 4.5.0.
- `nesbot/carbon`: 2.73.0 → 3.15.2.
- `nunomaduro/collision`: 7.12.0 → 8.9.6.
- `phpunit/phpunit`: 10.5.67 → 11.5.58.
- `laravel/pint`: 1.20.0 → 1.30.7 untuk PHP 8.2 atau 1.32.2 untuk PHP 8.3.
- `midtrans/midtrans-php`: 2.6.0 → 2.6.2.
- `chillerlan/php-qrcode`: 5.0.0 → 5.0.5.
- `laravel/prompts`: 0.1.25 → ^0.3.0 melalui Laravel 12.
- `nunomaduro/termwind`: 1.17.0 → ^2.0 melalui Laravel 12.
- Symfony 6.4 → 7.2 melalui Laravel 12.

## 7. PHP dan Laravel target

### PHP

- Minimum: PHP 8.2.
- Direkomendasikan: PHP 8.3.
- PHP 8.4 dapat dipertimbangkan setelah verifikasi extension dan dependency.

PHP 8.3 memberi:

- kompatibilitas Laravel 12;
- Pint 1.32.2;
- PHPunit 11;
- lifecycle security yang lebih panjang daripada PHP 8.2 pada tanggal audit.

### Laravel

Target awal:

```text
laravel/framework ^12.77
```

Laravel 12.77.0 membutuhkan:

- PHP `^8.2`
- Carbon `^3.8.4`
- Guzzle `^7.8.2`
- Symfony `^7.2`
- Laravel Prompts `^0.3`
- Termwind `^2.0`

## 8. Breaking changes dan risiko

### Risiko tinggi

- PHP 8.1 tidak dapat menjalankan Laravel 12.
- Sanctum 4 membutuhkan Laravel 12 dan PHP 8.2.
- Collision 8.9 membutuhkan PHPUnit 11.5.50+.
- PHPUnit 11 mengubah schema/test runner dan dapat memerlukan penyesuaian `phpunit.xml`.
- Carbon 3 memiliki perubahan API/behavior pada date formatting.
- Symfony 7 mengubah dependency transitive.
- Laravel 12 framework behavior dapat memengaruhi validation, middleware, routing, signed URL, dan exception handling.

### Risiko menengah

- Skeleton Laravel 10 lama menggunakan `bootstrap/app.php`, `app/Http/Kernel.php`, dan `RouteServiceProvider`.
- Laravel 12 mendukung struktur lama dalam banyak kasus, tetapi upgrade guide mendorong skeleton baru. Refactor skeleton harus dilakukan bertahap dan diuji.
- `app/Exceptions/Handler.php` dan middleware custom perlu diuji.
- `AuthServiceProvider` policy mapping perlu diuji.
- `phpunit.xml` mungkin perlu schema/version update.
- `Rule::enum`, `Auth::attempt`, `DB::statement`, dan enum casts perlu diuji.

### Risiko rendah

- Midtrans SDK 2.6.2 kompatibel dan API static config tidak berubah.
- QR 5.0.5 API tetap kompatibel dengan 5.0.0.
- Tinker, Sail, Ignition, Faker, Mockery, Guzzle, dan Sanctum API utama kompatibel.

## 9. Strategi upgrade bertahap

### Tahap A — Runtime

1. Install PHP 8.3 pada environment development terpisah.
2. Jalankan `composer check-platform-reqs`.
3. Jalankan baseline test pada PHP 8.1 sebelum perubahan.

### Tahap B — Dependency resolution

1. Update `composer.json` secara eksplisit.
2. Update package secara terkelompok:
   - framework + Carbon;
   - Sanctum;
   - PHPUnit + Collision;
   - Pint;
   - Midtrans + QR patch.
3. Jangan gunakan `composer update --with-all-dependencies`.
4. Gunakan `--dry-run` dan periksa conflict sebelum commit.

Target constraint proposal:

```json
"php": "^8.2",
"laravel/framework": "^12.77",
"laravel/sanctum": "^4.5",
"midtrans/midtrans-php": "^2.6.2",
"chillerlan/php-qrcode": "^5.0.5"
```

Dev proposal:

```json
"laravel/pint": "^1.32",
"laravel/sail": "^1.51",
"nunomaduro/collision": "^8.9",
"phpunit/phpunit": "^11.5"
```

Jika PHP 8.2 digunakan, Pint harus dibatasi ke `^1.30.7` bukan 1.32.

### Tahap C — Skeleton compatibility

1. Jalankan aplikasi dengan Laravel 12 tanpa refactor skeleton terlebih dahulu.
2. Perbaiki error dari middleware, providers, exception handler, dan route.
3. Setelah stabil, pertimbangkan migrasi ke skeleton Laravel 12.

### Tahap D — Test

1. Jalankan `php artisan test`.
2. Jalankan route cache/config cache/view cache.
3. Jalankan test QR, checkout, webhook, admin/kasir.
4. Jalankan `composer audit --no-dev`.
5. Jalankan `composer audit`.

### Tahap E — Production gate

1. Upgrade PHP production.
2. Backup database.
3. Jalankan migration hanya jika ada migration baru.
4. Tidak menjalankan `migrate:fresh`.

## 10. Backup dan rollback

### Backup source

Karena project saat ini bukan Git repository, buat:

- ZIP source code lengkap;
- salinan `composer.json`;
- salinan `composer.lock`;
- salinan `vendor`;
- salinan `.env` secara aman dan terenkripsi;
- salinan `public/build`.

### Backup database

```bash
mysqldump -u <user> -p --single-transaction --routines --triggers <database> > backup-before-phase8.sql
```

### Rollback

1. Restore `composer.json` dan `composer.lock`.
2. Jalankan `composer install`.
3. Restore source ZIP atau branch Git.
4. Jalankan `php artisan optimize:clear`.
5. Jalankan test.
6. Restore database hanya jika perubahan schema/data benar-benar terjadi.

Tidak ada migration baru yang dibutuhkan untuk upgrade framework, sehingga rollback database seharusnya tidak diperlukan.

## 11. Estimasi file terdampak

Perubahan pasti:

- `composer.json`
- `composer.lock`
- `phpunit.xml`

Kemungkinan perubahan:

- `bootstrap/app.php`
- `app/Http/Kernel.php`
- `app/Console/Kernel.php`
- `app/Exceptions/Handler.php`
- `app/Providers/RouteServiceProvider.php`
- `app/Providers/AuthServiceProvider.php`
- `app/Http/Middleware/Authenticate.php`
- `app/Http/Middleware/RedirectIfAuthenticated.php`
- `tests/CreatesApplication.php`
- `tests/TestCase.php`
- `config/app.php`
- `config/auth.php`
- `config/session.php`
- `config/database.php`

Kemungkinan perubahan kecil pada controller/services:

- `app/Http/Controllers/Api/AuthController.php`
- `app/Http/Controllers/Api/Admin/OrderController.php`
- `app/Services/OrderStatusService.php`
- `app/Services/MidtransService.php`
- `app/Services/QrCodeService.php`

Estimasi total:

- 12–22 file.
- Jika skeleton Laravel 12 diterapkan penuh, dapat mencapai 25–35 file.

## 12. Kesimpulan

Upgrade Laravel 12 adalah langkah yang diperlukan untuk mengatasi 37 advisories production. PHP 8.3 direkomendasikan, dengan minimum PHP 8.2.

Dependency utama yang wajib berubah:

- Laravel Framework
- Sanctum
- Carbon
- Collision
- PHPUnit
- Pint

Dependency tambahan seperti Midtrans, QR Code, Tinker, Sail, Ignition, Guzzle, Faker, dan Mockery kompatibel atau hanya membutuhkan patch update.

Tahap ini belum melakukan upgrade, perubahan dependency, perubahan database, atau perubahan credential.
