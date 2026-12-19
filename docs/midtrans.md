# Integrasi Midtrans

## Konfigurasi

Gunakan variabel berikut di `.env`:

```env
MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
MIDTRANS_IS_PRODUCTION=false
```

- `MIDTRANS_SERVER_KEY` adalah secret dan hanya boleh digunakan oleh backend.
- `MIDTRANS_CLIENT_KEY` boleh digunakan frontend untuk Snap JS.
- `MIDTRANS_IS_PRODUCTION=false` untuk Sandbox.

Jangan commit nilai credential production ke repository.

## Alur pembayaran

1. Checkout membuat order dan payment dengan status pending.
2. Backend membuat Snap transaction menggunakan Server Key.
3. Backend menyimpan Snap token dan redirect URL di `payments.raw_response`.
4. Pelanggan membuka halaman pembayaran dan memilih QRIS atau kartu.
5. Midtrans mengirim webhook ke `/api/v1/payments/midtrans/notification`.
6. Backend memvalidasi signature, nominal, order, dan status server.
7. Backend memperbarui payment dan order secara idempotent.
8. Pesanan baru muncul pada endpoint staff setelah status paid.

## Webhook

Webhook mengvalidasi:

- signature `SHA512(order_id + status_code + gross_amount + server_key)`;
- `order_id` ada pada payment Midtrans;
- nominal sesuai `payments.amount`;
- `transaction_id` dan `transaction_status` cocok dengan Status API Midtrans;
- notifikasi duplikat tidak diproses ulang.

Notification ID dibentuk dari transaction ID, status, dan nominal. Payload disanitasi sebelum disimpan dan field sensitif seperti masked card, token kartu, VA number, payment code, dan bill key tidak disimpan.

## Mapping status

| Midtrans | Payment internal | Order internal |
|---|---|---|
| `pending` | `pending` | `pending_payment` |
| `settlement` | `paid` | `paid` |
| `capture` + fraud accept | `paid` | `paid` |
| `capture` + fraud challenge/deny | `pending` | `pending_payment` |
| `expire` | `failed` | `expired` |
| `cancel`, `deny`, `failure` | `failed` | `cancelled` |
| `refund`, `partial_refund`, `chargeback`, `partial_chargeback` | `refunded` | `cancelled` |

Status yang lebih tua tidak boleh menimpa status paid. Pesanan tidak masuk proses dapur sebelum payment status paid.

## Verifikasi browser

Redirect browser hanya mengarahkan pelanggan ke halaman hasil. Bukti pembayaran selalu berasal dari webhook atau Status API server-to-server.

## Sandbox

1. Isi Server Key dan Client Key Sandbox.
2. Jalankan `php artisan serve`.
3. Buka checkout dan pilih QRIS atau kartu.
4. Gunakan simulator pembayaran Midtrans Sandbox.
5. Pastikan webhook dapat dijangkau melalui HTTPS publik.

Untuk development lokal, gunakan tunnel publik untuk webhook. Jangan mengirim webhook ke localhost.
